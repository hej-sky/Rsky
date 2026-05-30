<?php

return [
    'default' => env('CACHE_DRIVER', 'auto_redis'),

    'stores' => [
        'file' => [
            'type' => 'File',
            'path' => runtime_path() . 'cache',
            'prefix' => '',
            'expire' => 0,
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
            'type'       => '\\rskycms\\cache\\AutoRedis',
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
