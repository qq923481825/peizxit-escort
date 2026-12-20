<?php
declare(strict_types=1);
namespace app\merchant\controller;

use app\common\library\Result;
use think\facade\Db;

class Merchant
{
    public function dashboard()
    {
        $today = date('Y-m-d');
        return Result::success([
            'order_today'    => Db::name('order')->whereDay('create_time', $today)->count(),
            'order_total'    => Db::name('order')->count(),
            'income_total'   => (int) Db::name('account_ledger')->where('direction', 1)->sum('amount'),
            'companion_num'  => Db::name('companion')->where('audit_status', 1)->count(),
        ]);
    }

    public function orders()
    {
        $list = Db::name('order')->order('create_time desc')->paginate(10);
        return Result::success($list);
    }

    public function companions()
    {
        return Result::success(Db::name('companion')->order('id desc')->select());
    }

    public function statistics()
    {
        return Result::success([
            'status_dist' => Db::name('order')->field('status,count(*) as cnt')->group('status')->select(),
        ]);
    }
}
