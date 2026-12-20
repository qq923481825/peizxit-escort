<?php
return [
    'default'     => 'mysql',
    'connections' => [
        'mysql' => [
            'type'        => env('database.type', 'mysql'),
            'hostname'    => env('database.hostname', '127.0.0.1'),
            'database'    => env('database.database', 'peizxit'),
            'username'    => env('database.username', 'peizxit'),
            'password'    => env('database.password', ''),
            'hostport'    => env('database.hostport', '3306'),
            'charset'     => env('database.charset', 'utf8mb4'),
            'prefix'      => 'pz_',
            'deploy'      => 0,
            'rw_separate' => false,
            'fields_strict' => false,
            'auto_timestamp' => false,
            'datetime_format' => 'Y-m-d H:i:s',
            'sql_explain' => false,
        ],
    ],
];
