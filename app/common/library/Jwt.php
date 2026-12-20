<?php
declare(strict_types=1);
namespace app\common\library;

use Firebase\JWT\JWT as FJwt;
use Firebase\JWT\Key;
use think\facade\Env;

class Jwt
{
    private static function secret(): string
    {
        return (string) Env::get('jwt.secret', 'peizxit_default_secret');
    }

    public static function issue(array $payload): string
    {
        $expire = (int) Env::get('jwt.expire', 7200);
        $now = time();
        $payload['iat'] = $now;
        $payload['exp'] = $now + $expire;
        return FJwt::encode($payload, self::secret(), 'HS256');
    }

    public static function decode(string $token): array
    {
        FJwt::$leeway = 60;
        $decoded = FJwt::decode($token, new Key(self::secret(), 'HS256'));
        return (array) $decoded;
    }
}
