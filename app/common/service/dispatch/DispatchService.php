<?php
declare(strict_types=1);
namespace app\common\service\dispatch;

use app\common\exception\BusinessException;
use app\common\model\Companion;
use app\common\model\Order;
use think\facade\Db;

class DispatchService
{
    /**
     * 智能匹配候选陪诊员（规则评分，V1.0）
     */
    public function matchCandidates(Order $order, int $limit = 5): array
    {
        $query = Companion::where('audit_status', 1)
            ->where('status', 1)
            ->where('merchant_id', $order->merchant_id)
            ->where('current_order_count', '<', Db::raw('max_order_count'));

        if (!empty($order->city_code)) {
            $query->where('city_code', $order->city_code);
        }

        $list = $query->select()->toArray();

        $candidates = [];
        foreach ($list as $c) {
            $types = json_decode($c['service_types'] ?? '[]', true) ?: [];
            if (!empty($order->service_type) && !in_array($order->service_type, $types, true)) {
                continue;
            }
            $score = $this->calculateScore($c, $order);
            $c['match_score'] = round($score, 2);
            $candidates[] = $c;
        }

        usort($candidates, fn($a, $b) => $b['match_score'] <=> $a['match_score']);
        return array_slice($candidates, 0, $limit);
    }

    public function calculateScore(array $candidate, array $order): float
    {
        $loadScore = max(0, 100 - ($candidate['current_order_count'] / max(1, $candidate['max_order_count'])) * 100);
        $ratingScore = min(100, (float) $candidate['score'] * 20);
        $abilityScore = 100;
        $responseScore = 80;
        $distanceScore = 90;

        return $distanceScore * 0.35
            + $abilityScore * 0.20
            + $ratingScore * 0.15
            + $loadScore * 0.15
            + $responseScore * 0.10;
    }

    /**
     * 人工/智能派单：将订单指派给指定陪诊员（乐观锁 + 条件更新防并发）
     */
    public function assign(int $orderId, int $companionId, string $mode = 'manual', int $operatorId = 0): Order
    {
        $order = Order::find($orderId);
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        if (!in_array($order->status, [20, 30, 40], true)) {
            throw new BusinessException(41000, '当前订单状态不可派单');
        }

        $affected = Db::name('order')->where('id', $orderId)
            ->where('companion_id', 0)
            ->update([
                'companion_id'   => $companionId,
                'dispatch_status' => 2,
                'status'         => 40,
                'version'        => Db::raw('version + 1'),
                'update_time'    => date('Y-m-d H:i:s'),
            ]);
        if ($affected !== 1) {
            throw new BusinessException(40900, '订单已被派发，请刷新重试');
        }

        Db::name('dispatch_record')->insert([
            'order_id'      => $orderId,
            'companion_id'  => $companionId,
            'dispatch_mode' => $mode,
            'score'         => 0,
            'distance'      => 0,
            'status'        => 0,
            'push_time'     => date('Y-m-d H:i:s'),
            'create_time'   => date('Y-m-d H:i:s'),
        ]);

        return Order::find($orderId);
    }
}
