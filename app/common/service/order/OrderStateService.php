<?php
declare(strict_types=1);
namespace app\common\service\order;

use app\common\constants\OrderStatus;
use app\common\exception\BusinessException;
use app\common\model\Order;
use app\common\model\OrderStatusLog;
use think\facade\Db;
use Throwable;

class OrderStateService
{
    /**
     * @throws Throwable
     */
    public function transition(int $orderId, int $toStatus, string $operatorType, int $operatorId, string $remark = ''): Order
    {
        return Db::transaction(function () use ($orderId, $toStatus, $operatorType, $operatorId, $remark) {
            $order = Order::where('id', $orderId)->find();
            if (!$order) {
                throw new BusinessException(40400, '订单不存在');
            }
            $fromStatus = (int) $order->status;
            if (!OrderStatus::canTransition($fromStatus, $toStatus)) {
                throw new BusinessException(41000, "订单不允许从「" . OrderStatus::label($fromStatus) . "」变更为「" . OrderStatus::label($toStatus) . "」");
            }

            $affected = Order::where('id', $orderId)
                ->where('version', $order->version)
                ->update([
                    'status'      => $toStatus,
                    'version'     => $order->version + 1,
                    'update_time' => date('Y-m-d H:i:s'),
                ]);
            if ($affected !== 1) {
                throw new BusinessException(40900, '订单已被其他操作修改，请刷新重试');
            }

            OrderStatusLog::create([
                'order_id'      => $orderId,
                'from_status'   => $fromStatus,
                'to_status'      => $toStatus,
                'operator_type' => $operatorType,
                'operator_id'   => $operatorId,
                'remark'        => $remark,
                'create_time'   => date('Y-m-d H:i:s'),
            ]);

            return Order::find($orderId);
        });
    }
}
