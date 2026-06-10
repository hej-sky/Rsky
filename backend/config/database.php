<?php

return [
    'default'         => env('DB_TYPE', 'mysql'),

    'time_query_rule' => [],

    'auto_timestamp'  => true,

    'datetime_format' => 'Y-m-d H:i:s',

    'datetime_field'  => '',

    'connections'     => [
        'mysql' => [
            'type'            => 'mysql',
            'hostname'        => env('DB_HOST', '127.0.0.1'),
            'database'        => env('DB_NAME', ''),
            'username'        => env('DB_USER', 'root'),
            'password'        => env('DB_PASS', ''),
            'hostport'        => env('DB_PORT', '3306'),
            'params'          => [
                PDO::ATTR_PERSISTENT => false,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
            ],
            'charset'         => env('DB_CHARSET', 'utf8mb4'),
            'prefix'          => env('DB_PREFIX', ''),
            'deploy'          => 0,
            'rw_separate'     => false,
            'master_num'      => 1,
            'slave_no'        => '',
            'fields_strict'   => true,
            'break_reconnect' => true,
            // 修复 P1-34: trigger_sql 在生产环境强制关闭，防止 SQL 日志泄露敏感数据（密码/token 字段值）
            // 默认值改为 false（与 ThinkPHP 默认一致），仅在显式开启 APP_DEBUG=true && APP_ENV=development 时记录
            'trigger_sql'     => env('APP_DEBUG', false) && env('APP_ENV', 'production') !== 'production',
            'fields_cache'    => false,
            'break_match_str' => [],
        ],

        'sqlite' => [
            'type'            => 'sqlite',
            'database'        => root_path() . env('DB_NAME', 'database') . '.db',
            'prefix'          => env('DB_PREFIX', ''),
            'fields_strict'   => true,
            // 修复 P1-34: 同上，trigger_sql 默认 false
            'trigger_sql'     => env('APP_DEBUG', false) && env('APP_ENV', 'production') !== 'production',
            'fields_cache'    => false,
        ],
    ],
];
