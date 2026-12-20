<?php
declare(strict_types=1);
namespace app\admin\controller;

use app\common\library\Result;
use think\facade\Db;

class Dashboard
{
    public function statistics()
    {
        $today = date('Y-m-d');
        $month = date('Y-m');
        return Result::success([
            'user_total'        => Db::name('member')->count(),
            'companion_total'   => Db::name('companion')->count(),
            'companion_online'  => Db::name('companion')->where('status', 1)->count(),
            'order_today'       => Db::name('order')->whereDay('create_time', $today)->count(),
            'order_total'       => Db::name('order')->count(),
            'gmv_today'         => (int) Db::name('order')->whereDay('create_time', $today)->where('pay_status', 2)->sum('payable_amount'),
            'gmv_month'         => (int) Db::name('order')->whereMonth('create_time', $month)->where('pay_status', 2)->sum('payable_amount'),
            'refund_pending'    => Db::name('refund_order')->where('audit_status', 0)->count(),
            'withdraw_pending'  => Db::name('withdraw_order')->where('audit_status', 0)->count(),
            'order_status_dist' => Db::name('order')->field('status,count(*) as cnt')->group('status')->select(),
        ]);
    }
}
