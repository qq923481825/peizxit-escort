<?php
declare(strict_types=1);
namespace app\common\exception;

use app\common\library\Result;
use think\exception\Handle as BaseHandle;
use think\facade\Log;
use think\Response;
use Throwable;

class Handle extends BaseHandle
{
    public function render($request, Throwable $e): Response
    {
        if ($e instanceof BusinessException) {
            return Result::error($e->getCode() ?: 50000, $e->getMessage());
        }

        if (env('app_debug', true)) {
            return parent::render($request, $e);
        }

        Log::error('[system] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        return Result::error(50000, '服务器内部错误');
    }
}
