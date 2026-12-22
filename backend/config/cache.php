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
            /* 自定义子类：构造时归一化 Predis 前缀，修复首次操作双前缀问题
             * （见 app/library/cache/RedisDriver.php） */
            'type' => '\app\library\cache\RedisDriver',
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
            /* 自定义智能驱动：Redis 优先，故障自动降级 File，恢复自动切回。
             * type 写完整类名，ThinkPHP 会用它实例化（见 app/library/cache/AutoRedis.php） */
            'type'       => '\app\library\cache\AutoRedis',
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
            /* 探测超时（秒）：驱动内部映射为 Redis 的 timeout，实现真正的连接超时 */
            'connect_timeout' => max(1, (int) env('REDIS_CONNECT_TIMEOUT', 2)),
            /* 降级冷却期（秒）：Redis 故障后这段时间直接走 File，避免反复连故障节点 */
            'fallback_retry' => max(1, (int) env('REDIS_FALLBACK_RETRY', 60)),
        ],
    ],
];
