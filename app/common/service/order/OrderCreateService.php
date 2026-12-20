<?php
declare(strict_types=1);
namespace app\common\service\order;

use app\common\constants\OrderStatus;
use app\common\exception\BusinessException;
use app\common\model\Order;
use app\common\model\OrderExtend;
use app\common\model\ServiceProduct;
use think\facade\Db;
use Throwable;

class OrderCreateService
{
    /**
     * @throws Throwable
     */
    public function create(int $userId, array $data): Order
    {
        return Db::transaction(function () use ($userId, $data) {
            $product = ServiceProduct::where('id', $data['product_id'])->where('status', 1)->find();
            if (!$product) {
                throw new BusinessException(40400, '服务项目不存在或已下架');
            }
            if (!empty($data['appointment_time']) && strtotime($data['appointment_time']) <= time()) {
                throw new BusinessException(40000, '预约时间必须晚于当前时间');
            }

            // 服务端重新计价
            $pricing = (new PricingService())->quote(
                (int) $data['product_id'],
                (int) ($data['service_duration'] ?? 60),
                (int) ($data['distance'] ?? 0)
            );

            $orderNo = $this->generateOrderNo();
            $now = date('Y-m-d H:i:s');

            $order = Order::create([
                'order_no'         => $orderNo,
                'user_id'          => $userId,
                'merchant_id'      => (int) $product->merchant_id,
                'product_id'       => $product->id,
                'service_type'     => $product->service_type,
                'city_code'        => $data['city_code'] ?? '',
                'hospital_id'      => (int) ($data['hospital_id'] ?? 0),
                'department_id'    => (int) ($data['department_id'] ?? 0),
                'patient_name'     => $data['patient_name'] ?? '',
                'patient_mobile'   => $data['patient_mobile'] ?? '',
                'appointment_time' => $data['appointment_time'] ?? null,
                'service_duration' => $pricing['duration'],
                'amount'           => $pricing['amount'],
                'discount_amount'  => $pricing['discount_amount'],
                'payable_amount'   => $pricing['payable_amount'],
                'status'           => OrderStatus::UNPAID,
                'pay_status'       => 0,
                'dispatch_status'  => 0,
                'source'           => $data['source'] ?? 'h5',
                'remark'           => $data['remark'] ?? '',
                'version'          => 1,
                'create_time'      => $now,
                'update_time'      => $now,
            ]);

            OrderExtend::create([
                'order_id'          => $order->id,
                'service_type'      => $product->service_type,
                'disease_desc'      => $data['disease_desc'] ?? '',
                'medical_history'   => $data['medical_history'] ?? '',
                'has_registration'  => (int) ($data['has_registration'] ?? 0),
                'doctor_name'       => $data['doctor_name'] ?? '',
                'check_items'       => $data['check_items'] ?? '',
                'medicine_list'     => $data['medicine_list'] ?? '',
                'pickup_address'    => $data['pickup_address'] ?? '',
                'delivery_address'  => $data['delivery_address'] ?? '',
                'distance'          => $pricing['distance'],
                'consent_status'    => (int) ($data['consent_status'] ?? 0),
                'recording_consent' => (int) ($data['recording_consent'] ?? 0),
                'extend_json'       => json_encode($data['extend'] ?? [], JSON_UNESCAPED_UNICODE),
            ]);

            return $order;
        });
    }

    private function generateOrderNo(): string
    {
        return 'PZ' . date('YmdHis') . random_int(100000, 999999);
    }
}
