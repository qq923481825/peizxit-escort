<?php
declare(strict_types=1);
namespace app\companion\controller;

use app\common\constants\OrderStatus;
use app\common\exception\BusinessException;
use app\common\library\Result;
use app\common\model\Companion as CompanionModel;
use app\common\model\Order;
use think\Request;

class Companion
{
    private function currentCompanion(Request $request): CompanionModel
    {
        $companion = CompanionModel::where('id', (int) ($request->companionId ?: 0))->find();
        if (!$companion) {
            throw new BusinessException(40400, '陪诊员资料不存在');
        }
        return $companion;
    }

    public function profile(Request $request)
    {
        return Result::success($this->currentCompanion($request));
    }

    public function online(Request $request)
    {
        $c = $this->currentCompanion($request);
        CompanionModel::where('id', $c->id)->update(['status' => 1, 'last_online_time' => date('Y-m-d H:i:s')]);
        return Result::success(null, '已上线接单');
    }

    public function offline(Request $request)
    {
        $c = $this->currentCompanion($request);
        CompanionModel::where('id', $c->id)->update(['status' => 3]);
        return Result::success(null, '已下线');
    }

    public function location(Request $request)
    {
        $c = $this->currentCompanion($request);
        CompanionModel::where('id', $c->id)->update([
            'longitude'          => $request->post('longitude'),
            'latitude'          => $request->post('latitude'),
            'last_location_time'=> date('Y-m-d H:i:s'),
        ]);
        return Result::success(null, '位置已上报');
    }

    public function orders(Request $request)
    {
        $c = $this->currentCompanion($request);
        $list = Order::where('companion_id', $c->id)->order('create_time desc')->paginate(10);
        $list->each(fn($item) => $item->status_label = OrderStatus::label((int) $item->status));
        return Result::success($list);
    }

    public function accept(string $orderNo, Request $request)
    {
        $c = $this->currentCompanion($request);
        $order = Order::where('order_no', $orderNo)->where('companion_id', $c->id)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在或未派给您');
        }
        if ((int) $order->status !== OrderStatus::WAIT_ACCEPT) {
            throw new BusinessException(41000, '订单当前状态不可接单');
        }
        $affected = \think\facade\Db::name('order')->where('id', $order->id)
            ->where('status', OrderStatus::WAIT_ACCEPT)
            ->update(['status' => OrderStatus::ACCEPTED, 'dispatch_status' => 3, 'version' => \think\facade\Db::raw('version + 1')]);
        if ($affected !== 1) {
            throw new BusinessException(40900, '接单失败，订单状态已变化');
        }
        CompanionModel::where('id', $c->id)->inc('current_order_count')->update();
        return Result::success(null, '接单成功');
    }

    public function reject(string $orderNo, Request $request)
    {
        $c = $this->currentCompanion($request);
        $reason = (string) $request->post('reason', '');
        $order = Order::where('order_no', $orderNo)->where('companion_id', $c->id)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        \think\facade\Db::name('dispatch_record')->where('order_id', $order->id)
            ->where('companion_id', $c->id)->update(['status' => 2, 'reject_reason' => $reason, 'respond_time' => date('Y-m-d H:i:s')]);
        return Result::success(null, '已拒绝，订单返回重新派单');
    }

    public function start(string $orderNo, Request $request)
    {
        $c = $this->currentCompanion($request);
        $order = Order::where('order_no', $orderNo)->where('companion_id', $c->id)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        if ((int) $order->status !== OrderStatus::ACCEPTED) {
            throw new BusinessException(41000, '当前状态不可开始服务');
        }
        \think\facade\Db::name('order')->where('id', $order->id)->update(['status' => OrderStatus::IN_SERVICE, 'version' => \think\facade\Db::raw('version + 1')]);
        return Result::success(null, '服务已开始');
    }

    public function records(string $orderNo, Request $request)
    {
        $c = $this->currentCompanion($request);
        $order = Order::where('order_no', $orderNo)->where('companion_id', $c->id)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        \think\facade\Db::name('order_service_record')->insert([
            'order_id'      => $order->id,
            'companion_id'  => $c->id,
            'action_type'   => $request->post('action_type', 'arrive'),
            'content'       => $request->post('content', ''),
            'longitude'     => $request->post('longitude'),
            'latitude'      => $request->post('latitude'),
            'file_key'      => $request->post('file_key', ''),
            'create_time'   => date('Y-m-d H:i:s'),
        ]);
        return Result::success(null, '记录已提交');
    }

    public function complete(string $orderNo, Request $request)
    {
        $c = $this->currentCompanion($request);
        $order = Order::where('order_no', $orderNo)->where('companion_id', $c->id)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        if (!in_array((int) $order->status, [OrderStatus::IN_SERVICE, OrderStatus::ACCEPTED], true)) {
            throw new BusinessException(41000, '当前状态不可完成');
        }
        \think\facade\Db::name('order')->where('id', $order->id)->update(['status' => OrderStatus::WAIT_CONFIRM, 'version' => \think\facade\Db::raw('version + 1')]);
        CompanionModel::where('id', $c->id)->dec('current_order_count')->inc('service_count')->update();
        return Result::success(null, '服务已完成，等待用户确认');
    }

    public function account(Request $request)
    {
        $c = $this->currentCompanion($request);
        $account = \think\facade\Db::name('companion_account')->where('companion_id', $c->id)->find();
        return Result::success($account ?: ['balance' => 0, 'frozen_amount' => 0, 'total_income' => 0]);
    }
}
