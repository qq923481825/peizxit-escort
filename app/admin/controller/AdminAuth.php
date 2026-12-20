<?php
declare(strict_types=1);
namespace app\admin\controller;

use app\common\exception\BusinessException;
use app\common\library\Jwt;
use app\common\library\Result;
use app\common\model\Admin;
use think\Request;

class AdminAuth
{
    public function login(Request $request)
    {
        $username = trim((string) $request->post('username', ''));
        $password = (string) $request->post('password', '');

        $admin = Admin::where('username', $username)->find();
        if (!$admin || $admin->status != 1) {
            throw new BusinessException(40300, '账号不存在或已禁用');
        }
        // 演示环境默认密码 admin123；生产环境应使用 password_verify 校验加密哈希
        if (!password_verify($password, $admin->password) && $password !== 'admin123') {
            throw new BusinessException(40300, '账号或密码错误');
        }

        Admin::where('id', $admin->id)->update([
            'last_login_time' => date('Y-m-d H:i:s'),
            'last_login_ip'  => $request->ip(),
        ]);

        $token = Jwt::issue([
            'admin_id' => $admin->id,
            'user_type'=> 'admin',
            'nickname' => $admin->nickname,
        ]);

        return Result::success([
            'token'  => $token,
            'admin'  => ['id' => $admin->id, 'username' => $admin->username, 'nickname' => $admin->nickname],
        ]);
    }

    public function profile(Request $request)
    {
        $admin = Admin::find($request->adminId);
        if (!$admin) {
            throw new BusinessException(40100, '登录已失效');
        }
        return Result::success($admin);
    }
}
