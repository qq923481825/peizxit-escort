<?php
declare(strict_types=1);
namespace app\api\middleware;

use app\common\exception\BusinessException;
use app\common\library\Jwt;
use think\Request;
use Closure;

class ApiAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('Authorization', '');
        $token = preg_replace('/^Bearer\s+/i', '', $token);

        if (!$token) {
            throw new BusinessException(40100, '未登录或登录已过期');
        }

        try {
            $payload = Jwt::decode($token);
        } catch (\Throwable $e) {
            throw new BusinessException(40100, '登录凭证已失效，请重新登录');
        }

        $request->userId = (int) ($payload['user_id'] ?? 0);
        $request->userType = $payload['user_type'] ?? 'member';
        $request->adminId = (int) ($payload['admin_id'] ?? 0);
        $request->companionId = (int) ($payload['companion_id'] ?? 0);

        return $next($request);
    }
}
