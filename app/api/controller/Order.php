<?php
declare(strict_types=1);
namespace app\api\controller;

use app\common\constants\OrderStatus;
use app\common\exception\BusinessException;
use app\common\library\Result;
use app\common\model\Order as OrderModel;
use app\common\service\order\OrderCreateService;
use app\common\service\order\OrderStateService;
use app\common\service\order\PricingService;
use app\common\service\payment\PaymentService;
use think\Request;

class Order
{
    /**
     * 试算价格
     */
    public function price(Request $request)
    {
        $productId = (int) $request->post('product_id', 0);
        $duration = (int) $request->post('service_duration', 60);
        $distance = (int) $request->post('distance', 0);
        return Result::success((new PricingService())->quote($productId, $duration, $distance));
    }

    /**
     * 创建订单
     */
    public function create(Request $request)
    {
        $data = $request->post();
        $order = (new OrderCreateService())->create((int) $request->userId, $data);
        return Result::success([
            'order_no'        => $order->order_no,
            'payable_amount' => $order->payable_amount,
            'status'         => $order->status,
        ], '下单成功');
    }

    /**
     * 我的订单列表
     */
    public function lists(Request $request)
    {
        $status = (int) $request->param('status', 0);
        $query = OrderModel::where('user_id', $request->userId)->order('create_time desc');
        if ($status) {
            $query->where('status', $status);
        }
        $list = $query->paginate(10)->each(function ($item) {
            $item->status_label = OrderStatus::label((int) $item->status);
            return $item;
        });
        return Result::success($list);
    }

    public function detail(string $orderNo)
    {
        $order = OrderModel::where('order_no', $orderNo)->where('user_id', request()->userId)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        $order->status_label = OrderStatus::label((int) $order->status);
        $order->extend = \think\facade\Db::name('order_extend')->where('order_id', $order->id)->find();
        $order->logs = \think\facade\Db::name('order_status_log')->where('order_id', $order->id)->order('id desc')->select();
        $order->records = \think\facade\Db::name('order_service_record')->where('order_id', $order->id)->order('id asc')->select();
        return Result::success($order);
    }

    /**
     * 取消订单
     */
    public function cancel(string $orderNo, Request $request)
    {
        $order = OrderModel::where('order_no', $orderNo)->where('user_id', $request->userId)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        $allow = [OrderStatus::UNPAID, OrderStatus::PAID, OrderStatus::WAIT_DISPATCH, OrderStatus::WAIT_ACCEPT];
        if (!in_array((int) $order->status, $allow, true)) {
            throw new BusinessException(41000, '当前状态不可取消订单');
        }
        (new OrderStateService())->transition((int) $order->id, OrderStatus::CANCELLED, 'user', $request->userId, '用户取消订单');
        return Result::success(null, '订单已取消');
    }

    /**
     * 确认完成
     */
    public function confirm(string $orderNo, Request $request)
    {
        $order = OrderModel::where('order_no', $orderNo)->where('user_id', $request->userId)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        (new OrderStateService())->transition((int) $order->id, OrderStatus::COMPLETED, 'user', $request->userId, '用户确认完成');
        return Result::success(null, '已确认完成');
    }

    /**
     * 评价
     */
    public function evaluate(string $orderNo, Request $request)
    {
        $order = OrderModel::where('order_no', $orderNo)->where('user_id', $request->userId)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        if ((int) $order->status !== OrderStatus::COMPLETED) {
            throw new BusinessException(41000, '订单完成后才可评价');
        }
        $score = (int) $request->post('score', 5);
        \think\facade\Db::name('order_evaluate')->insert([
            'order_id'     => $order->id,
            'user_id'      => $request->userId,
            'companion_id' => $order->companion_id,
            'score'        => min(5, max(1, $score)),
            'tags'         => json_encode($request->post('tags', []), JSON_UNESCAPED_UNICODE),
            'content'      => $request->post('content', ''),
            'status'       => 1,
            'create_time'  => date('Y-m-d H:i:s'),
        ]);
        return Result::success(null, '评价成功');
    }

    /**
     * 申请退款
     */
    public function refund(Request $request)
    {
        $orderNo = (string) $request->post('order_no', '');
        $reason = (string) $request->post('reason', '');
        $order = OrderModel::where('order_no', $orderNo)->where('user_id', $request->userId)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        if (!in_array((int) $order->status, [OrderStatus::PAID, OrderStatus::WAIT_DISPATCH, OrderStatus::WAIT_ACCEPT, OrderStatus::ACCEPTED], true)) {
            throw new BusinessException(41000, '当前状态不可申请退款');
        }
        (new OrderStateService())->transition((int) $order->id, OrderStatus::REFUNDING, 'user', $request->userId, $reason);
        \think\facade\Db::name('refund_order')->insert([
            'refund_no'     => 'RF' . date('YmdHis') . random_int(100000, 999999),
            'order_id'      => $order->id,
            'refund_amount' => $order->payable_amount,
            'reason'        => $reason,
            'audit_status' => 0,
            'refund_status' => 0,
            'apply_time'    => date('Y-m-d H:i:s'),
        ]);
        return Result::success(null, '退款申请已提交，等待审核');
    }

    /**
     * 模拟支付（演示）
     */
    public function pay(string $orderNo)
    {
        $order = OrderModel::where('order_no', $orderNo)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        (new PaymentService())->mockPay((int) $order->id);
        return Result::success(['order_no' => $orderNo], '支付成功（演示通道）');
    }
}
