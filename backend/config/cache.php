<?php

return [
    'default' => env('CACHE_DRIVER', 'auto_redis'),

    'stores' => [
        'file' => [
            'type' => 'File',
            'path' => runtime_path() . 'cache',
            'prefix' => '',
            // 修复 P1-38: 默认 expire=0 改为 3600（1 小时），避免永久缓存导致配置不更新
            'expire' => 3600,
            'tag_prefix' => 'tag:',
            'serialize' => ['serialize', 'unserialize'],
        ],

        'redis' => [
            'type' => 'redis',
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'port' => env('REDIS_PORT', 6379),
            'password' => env('REDIS_PASSWORD', null),
            'select' => env('REDIS_SELECT', 0),
            'timeout' => env('REDIS_TIMEOUT', 0),
            'pool' => env('REDIS_POOL', 5),
            'prefix' => 'rskycms:',
            'expire' => 7200,
            'persistent' => false,
            'serialize' => ['serialize', 'unserialize'],
        ],

        'auto_redis' => [
            'type'       => 'redis',
            'host'       => env('REDIS_HOST', '127.0.0.1'),
            'port'       => env('REDIS_PORT', 6379),
            'password'   => env('REDIS_PASSWORD', null),
            'select'     => env('REDIS_SELECT', 0),
            'timeout'    => env('REDIS_TIMEOUT', 0),
            'prefix'     => 'rskycms:',
            'expire'     => 7200,
            'persistent' => false,
            'tag_prefix' => 'tag:',
            'serialize'  => ['serialize', 'unserialize'],
            'connect_timeout' => 2,
        ],
    ],
];
