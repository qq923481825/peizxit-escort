<?php
declare(strict_types=1);
namespace app\admin\controller;

use app\common\exception\BusinessException;
use app\common\library\Result;
use app\common\service\dispatch\DispatchService;
use app\common\service\order\OrderStateService;
use app\common\constants\OrderStatus;
use think\facade\Db;
use think\Request;

/**
 * 平台运营管理：用户 / 陪诊员 / 商户 / 订单 / 商品 / 医院 / 财务 / 配置
 */
class Manage
{
    // ---------- 用户 ----------
    public function users(Request $request)
    {
        $keyword = trim((string) $request->get('keyword', ''));
        $query = Db::name('member')->order('id desc');
        if ($keyword) {
            $query->whereLike('nickname|mobile', "%{$keyword}%");
        }
        return Result::success($query->paginate(15));
    }

    public function userStatus(Request $request, int $id)
    {
        Db::name('member')->where('id', $id)->update(['status' => (int) $request->post('status', 1)]);
        return Result::success(null, '已更新');
    }

    // ---------- 陪诊员 ----------
    public function companions(Request $request)
    {
        $audit = (int) $request->get('audit_status', -1);
        $query = Db::name('companion')->order('id desc');
        if ($audit >= 0) {
            $query->where('audit_status', $audit);
        }
        return Result::success($query->paginate(15));
    }

    public function companionAudit(Request $request, int $id)
    {
        $status = (int) $request->post('audit_status', 1);
        Db::name('companion')->where('id', $id)->update(['audit_status' => $status, 'status' => $status == 1 ? 1 : 4]);
        return Result::success(null, $status == 1 ? '已通过审核' : '已驳回');
    }

    // ---------- 商户 ----------
    public function merchants()
    {
        return Result::success(Db::name('merchant')->order('id desc')->paginate(15));
    }

    // ---------- 订单 ----------
    public function orders(Request $request)
    {
        $query = Db::name('order')->order('create_time desc');
        if ($status = (int) $request->get('status', 0)) {
            $query->where('status', $status);
        }
        if ($keyword = trim((string) $request->get('keyword', ''))) {
            $query->whereLike('order_no|patient_name|patient_mobile', "%{$keyword}%");
        }
        return Result::success($query->paginate(15));
    }

    public function orderDetail(string $orderNo)
    {
        $order = Db::name('order')->where('order_no', $orderNo)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        $order['extend'] = Db::name('order_extend')->where('order_id', $order['id'])->find();
        $order['logs'] = Db::name('order_status_log')->where('order_id', $order['id'])->order('id desc')->select();
        return Result::success($order);
    }

    /**
     * 人工派单
     */
    public function orderDispatch(Request $request, string $orderNo)
    {
        $order = Db::name('order')->where('order_no', $orderNo)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        $companionId = (int) $request->post('companion_id', 0);
        if (!$companionId) {
            throw new BusinessException(40000, '请选择陪诊员');
        }
        (new DispatchService())->assign((int) $order['id'], $companionId, 'manual', $request->adminId);
        return Result::success(null, '派单成功');
    }

    /**
     * 审核退款
     */
    public function orderRefund(Request $request, string $orderNo)
    {
        $order = Db::name('order')->where('order_no', $orderNo)->find();
        if (!$order) {
            throw new BusinessException(40400, '订单不存在');
        }
        $pass = (int) $request->post('pass', 1);
        $refund = Db::name('refund_order')->where('order_id', $order['id'])->order('id desc')->find();
        if ($refund) {
            Db::name('refund_order')->where('id', $refund['id'])->update([
                'audit_status' => $pass == 1 ? 2 : 6,
                'refund_status' => $pass == 1 ? 4 : 6,
                'finish_time'  => date('Y-m-d H:i:s'),
            ]);
        }
        if ($pass == 1) {
            Db::name('order')->where('id', $order['id'])->update([
                'status' => OrderStatus::REFUNDED,
                'pay_status' => 5,
                'refund_amount' => $order['payable_amount'],
            ]);
        } else {
            Db::name('order')->where('id', $order['id'])->update(['status' => OrderStatus::WAIT_DISPATCH]);
        }
        return Result::success(null, $pass == 1 ? '已同意退款' : '已驳回退款');
    }

    // ---------- 服务商品 / 分类 ----------
    public function products()
    {
        return Result::success(Db::name('service_product')->order('sort asc')->select());
    }

    public function productSave(Request $request)
    {
        $data = $request->post();
        $id = (int) ($data['id'] ?? 0);
        $row = [
            'category_id'    => (int) ($data['category_id'] ?? 0),
            'name'           => $data['name'] ?? '',
            'subtitle'       => $data['subtitle'] ?? '',
            'pricing_mode'   => (int) ($data['pricing_mode'] ?? 1),
            'base_price'     => (int) ($data['base_price'] ?? 0),
            'unit_price'     => (int) ($data['unit_price'] ?? 0),
            'unit_name'      => $data['unit_name'] ?? '项',
            'service_notice' => $data['service_notice'] ?? '',
            'status'         => (int) ($data['status'] ?? 1),
            'service_type'   => $data['service_type'] ?? '',
        ];
        if ($id) {
            Db::name('service_product')->where('id', $id)->update($row);
        } else {
            $row['create_time'] = date('Y-m-d H:i:s');
            Db::name('service_product')->insert($row);
        }
        return Result::success(null, '保存成功');
    }

    public function categories()
    {
        return Result::success(Db::name('service_category')->order('sort asc')->select());
    }

    // ---------- 医院 ----------
    public function hospitals()
    {
        return Result::success(Db::name('hospital')->order('sort asc')->select());
    }

    public function hospitalSave(Request $request)
    {
        $data = $request->post();
        $id = (int) ($data['id'] ?? 0);
        $row = [
            'name'          => $data['name'] ?? '',
            'city_code'     => $data['city_code'] ?? '',
            'address'       => $data['address'] ?? '',
            'level'         => $data['level'] ?? '',
            'contact_phone' => $data['contact_phone'] ?? '',
            'status'        => (int) ($data['status'] ?? 1),
        ];
        if ($id) {
            Db::name('hospital')->where('id', $id)->update($row);
        } else {
            Db::name('hospital')->insert($row);
        }
        return Result::success(null, '保存成功');
    }

    // ---------- 财务 ----------
    public function ledgers(Request $request)
    {
        return Result::success(Db::name('account_ledger')->order('id desc')->paginate(15));
    }

    public function withdraws(Request $request)
    {
        return Result::success(Db::name('withdraw_order')->order('id desc')->paginate(15));
    }

    public function withdrawAudit(Request $request, int $id)
    {
        $pass = (int) $request->post('pass', 1);
        Db::name('withdraw_order')->where('id', $id)->update([
            'audit_status' => $pass == 1 ? 1 : 2,
            'pay_status'   => $pass == 1 ? 1 : 2,
            'finish_time'  => date('Y-m-d H:i:s'),
        ]);
        return Result::success(null, $pass == 1 ? '已通过并打款' : '已驳回');
    }

    // ---------- 系统配置 ----------
    public function configs()
    {
        return Result::success(Db::name('system_config')->select());
    }

    public function configSave(Request $request)
    {
        $configs = $request->post('config', []);
        foreach ($configs as $key => $value) {
            Db::name('system_config')->where('config_key', $key)->update(['config_value' => (string) $value, 'update_time' => date('Y-m-d H:i:s')]);
        }
        return Result::success(null, '配置已保存');
    }
}
