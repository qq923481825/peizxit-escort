<?php
declare(strict_types=1);
namespace app\common\service\order;

use app\common\exception\BusinessException;
use app\common\model\ServiceProduct;

/**
 * 计价服务：金额由服务端计算，不信任客户端传入价格。
 * 金额单位：分
 */
class PricingService
{
    public function quote(int $productId, int $durationMinutes, int $distanceMeters = 0): array
    {
        $product = ServiceProduct::where('id', $productId)->where('status', 1)->find();
        if (!$product) {
            throw new BusinessException(40400, '服务项目不存在或已下架');
        }

        $durationMinutes = max($product->min_duration, min($product->max_duration, $durationMinutes));
        $basePrice = (int) $product->base_price;
        $unitPrice = (int) $product->unit_price;
        $amount = $basePrice;

        if ($product->pricing_mode == 2) {
            // 时长价：超过1小时部分按单位价累加
            $extraHours = max(0, (int) ceil(($durationMinutes - 60) / 60));
            $amount += $extraHours * $unitPrice;
        } elseif ($product->pricing_mode == 3) {
            // 距离价
            $km = (int) ceil($distanceMeters / 1000);
            $amount += max(0, $km - 1) * $unitPrice;
        }

        return [
            'product_id'      => $product->id,
            'product_name'    => $product->name,
            'duration'        => $durationMinutes,
            'distance'        => $distanceMeters,
            'amount'          => $amount,
            'discount_amount' => 0,
            'payable_amount'  => $amount,
            'notice'          => $product->service_notice,
        ];
    }
}
