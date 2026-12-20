<?php
declare(strict_types=1);
namespace app\api\controller;

use app\common\library\Result;
use think\facade\Config;

class Index
{
    public function index()
    {
        return Result::success([
            'site'    => Config::get('app.app_name', '智慧陪诊平台'),
            'version' => 'V1.0.0',
            'time'    => date('Y-m-d H:i:s'),
        ], 'API 服务运行中');
    }
}
