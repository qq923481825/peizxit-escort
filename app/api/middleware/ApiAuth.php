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
            throw new BusinessException(40100, 'Not logged in or session expired');
        }

        try {
            $payload = Jwt::decode($token);
        } catch (\Throwable $e) {
            @file_put_contents(root_path() . 'runtime/jwt_debug.log', date('Y-m-d H:i:s') . ' ' . get_class($e) . ': ' . $e->getMessage() . ' token=' . $token . "\n", FILE_APPEND);
            throw new BusinessException(40100, 'Login credential expired, please sign in again');
        }

        $request->userId = (int) ($payload['user_id'] ?? 0);
        $request->userType = $payload['user_type'] ?? 'member';
        $request->adminId = (int) ($payload['admin_id'] ?? 0);
        $request->companionId = (int) ($payload['companion_id'] ?? 0);

        return $next($request);
    }
}
