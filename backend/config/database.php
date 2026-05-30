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
            'trigger_sql'     => env('APP_DEBUG', true),
            'fields_cache'    => false,
            'break_match_str' => [],
        ],

        'sqlite' => [
            'type'            => 'sqlite',
            'database'        => root_path() . env('DB_NAME', 'database') . '.db',
            'prefix'          => env('DB_PREFIX', ''),
            'fields_strict'   => true,
            'trigger_sql'     => env('APP_DEBUG', true),
            'fields_cache'    => false,
        ],
    ],
];
