<?php
return [
    'default' => 'file',
    'stores' => [
        'file' => [
            'type'   => 'File',
            'path'   => '',
            'prefix' => '',
            'expire' => 0,
        ],
        'redis' => [
            'type'     => 'redis',
            'host'     => env('redis.hostname', '127.0.0.1'),
            'port'     => env('redis.port', 6379),
            'password' => env('redis.password', ''),
            'select'   => env('redis.select', 0),
            'prefix'   => 'pz:',
            'expire'   => 0,
        ],
    ],
];
