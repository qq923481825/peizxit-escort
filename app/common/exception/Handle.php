<?php
declare(strict_types=1);
namespace app\common\exception;

use app\common\library\Result;
use think\exception\Handle as BaseHandle;
use think\facade\Log;
use Throwable;

class Handle extends BaseHandle
{
    public function render($request, Throwable $e)
    {
        // 调试：落盘真实异常信息
        @file_put_contents(
            root_path() . 'runtime/debug_ex.log',
            date('Y-m-d H:i:s') . ' [' . get_class($e) . '] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine() . "\n" . $e->getTraceAsString() . "\n\n",
            FILE_APPEND
        );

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
