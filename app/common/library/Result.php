<?php
declare(strict_types=1);
namespace app\common\library;

use think\facade\Request;

class Result
{
    public static function success($data = null, string $message = 'success')
    {
        return self::response(0, $message, $data);
    }

    public static function error(int $code, string $message, $data = null)
    {
        return self::response($code, $message, $data);
    }

    private static function response(int $code, string $message, $data)
    {
        return json([
            'code'       => $code,
            'message'    => $message,
            'data'       => $data,
            'request_id' => Request::header('X-Request-Id', uniqid()),
        ]);
    }
}
