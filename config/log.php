<?php
// 日志配置
return [
    'default' => env('log.channel', 'file'),
    'channels'  => [
        'file' => [
            'type'      => 'File',
            'path'      => '',
            'level'     => [],
            'channel'   => 'default',
            'file_name' => '',
            'apart_level' => [],
            'max_files' => 30,
            'json'      => false,
        ],
        'redis' => [
            'type'     => 'redis',
            'host'     => env('redis.hostname', '127.0.0.1'),
            'port'     => env('redis.port', 6379),
            'password' => env('redis.password', ''),
            'select'   => env('redis.select', 0),
            'channel'  => 'log',
            'level'    => [],
        ],
    ],
];
