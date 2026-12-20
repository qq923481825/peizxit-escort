<?php
declare(strict_types=1);
namespace app\api\controller;

use app\common\exception\BusinessException;
use app\common\library\Jwt;
use app\common\library\Result;
use app\common\model\Member;
use think\facade\Db;
use think\Request;

class Auth
{
    /**
     * H5 快速登录（演示账号 / 手机号验证码登录占位，预留微信 code 登录）
     */
    public function login(Request $request)
    {
        $mobile = trim((string) $request->post('mobile', ''));
        $nickname = trim((string) $request->post('nickname', '陪诊用户'));

        if (!$mobile || !preg_match('/^1\d{10}$/', $mobile)) {
            // 演示环境允许手机号为空时创建匿名访客
            $mobile = '';
        }

        $member = null;
        if ($mobile) {
            $member = Member::where('mobile', $mobile)->find();
        }
        if (!$member) {
            $id = Db::name('member')->insertGetId([
                'mobile'          => $mobile,
                'nickname'        => $nickname,
                'avatar'          => '',
                'status'          => 1,
                'register_channel'=> 'h5',
                'create_time'     => date('Y-m-d H:i:s'),
                'update_time'     => date('Y-m-d H:i:s'),
            ]);
            $member = Member::find($id);
        }

        $token = Jwt::issue([
            'user_id'   => $member->id,
            'user_type' => 'member',
            'mobile'    => $member->mobile,
        ]);

        return Result::success([
            'token'  => $token,
            'member' => [
                'id'       => $member->id,
                'nickname' => $member->nickname,
                'avatar'   => $member->avatar,
                'mobile'   => $member->mobile,
                'vip_level'=> $member->vip_level,
                'balance'  => $member->balance,
            ],
        ]);
    }

    public function profile(Request $request)
    {
        $member = Member::find($request->userId);
        if (!$member) {
            throw new BusinessException(40400, '用户不存在');
        }
        return Result::success($member);
    }

    public function refreshToken(Request $request)
    {
        $member = Member::find($request->userId);
        if (!$member) {
            throw new BusinessException(40100, '登录已失效');
        }
        $token = Jwt::issue(['user_id' => $member->id, 'user_type' => 'member']);
        return Result::success(['token' => $token]);
    }

    /**
     * Companion login by mobile (audit approved)
     */
    public function companionLogin(Request $request)
    {
        $mobile = trim((string) $request->post('mobile', ''));
        if (!$mobile) {
            throw new BusinessException(40000, 'Mobile number required');
        }
        $companion = Db::name('companion')->where('mobile', $mobile)->where('audit_status', 1)->find();
        if (!$companion) {
            throw new BusinessException(40400, 'Companion not found or not approved');
        }
        $token = Jwt::issue([
            'user_type'   => 'companion',
            'companion_id' => (int) $companion['id'],
            'user_id'     => (int) $companion['user_id'],
            'mobile'      => $mobile,
        ]);
        return Result::success([
            'token'    => $token,
            'companion' => [
                'id'         => $companion['id'],
                'companion_no' => $companion['companion_no'],
                'real_name'  => $companion['real_name'],
                'mobile'     => $companion['mobile'],
                'status'     => $companion['status'],
                'score'      => $companion['score'],
            ],
        ]);
    }
}
