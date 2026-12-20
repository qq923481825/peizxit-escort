<?php
declare(strict_types=1);
namespace app\common\service\payment;

use app\common\exception\BusinessException;
use app\common\model\Order;
use app\common\model\PaymentTransaction;
use app\common\service\order\OrderStateService;
use app\common\constants\OrderStatus;
use think\facade\Db;
use Throwable;

class PaymentService
{
    /**
     * 创建支付单（V1.0 提供余额/模拟支付通道，预留微信支付接入位）
     */
    public function createPayment(int $orderId, string $channel = 'wechat'): PaymentTransaction
    {
        $order = Order::find($orderId);
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        if ((int) $order->status !== OrderStatus::UNPAID) {
            throw new BusinessException(41000, '订单当前状态不可支付');
        }

        $paymentNo = 'PAY' . date('YmdHis') . random_int(100000, 999999);
        $payment = PaymentTransaction::create([
            'payment_no' => $paymentNo,
            'order_id'   => $orderId,
            'user_id'    => $order->user_id,
            'channel'    => $channel,
            'amount'     => $order->payable_amount,
            'status'     => 1,
            'create_time'=> date('Y-m-d H:i:s'),
        ]);

        return $payment;
    }

    /**
     * 支付成功回调（验签/金额校验由渠道适配层完成后调用）
     * @throws Throwable
     */
    public function handlePaidCallback(int $orderId, int $paidAmount, string $thirdPartyNo = '', string $notifyContent = ''): void
    {
        Db::transaction(function () use ($orderId, $paidAmount, $thirdPartyNo, $notifyContent) {
            $order = Order::where('id', $orderId)->lock(true)->find();
            if (!$order) {
                throw new BusinessException(40400, '订单不存在');
            }
            if ((int) $order->pay_status === 2) {
                // 重复回调，幂等返回
                return;
            }
            if ($paidAmount !== (int) $order->payable_amount) {
                throw new BusinessException(51000, '支付金额与订单金额不一致');
            }

            PaymentTransaction::where('order_id', $orderId)->update([
                'status'         => 2,
                'third_party_no' => $thirdPartyNo,
                'notify_content' => $notifyContent,
                'paid_time'      => date('Y-m-d H:i:s'),
            ]);

            // 待支付 → 已支付，回写支付状态，再进入待派单
            (new OrderStateService())->transition($orderId, OrderStatus::PAID, 'system', 0, '支付成功');
            Order::where('id', $orderId)->update(['pay_status' => 2]);
            (new OrderStateService())->transition($orderId, OrderStatus::WAIT_DISPATCH, 'system', 0, '进入待派单');
        });
    }

    /**
     * 模拟支付（演示环境，直连成功）
     * @throws Throwable
     */
    public function mockPay(int $orderId): void
    {
        $order = Order::find($orderId);
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        $this->handlePaidCallback($orderId, (int) $order->payable_amount, 'MOCK' . $order->order_no, 'mock pay');
    }
}
