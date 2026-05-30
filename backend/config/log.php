<?php

return [
    'default'      => env('LOG_CHANNEL', 'file'),

    'level'        => [
        'emergency',
        'alert',
        'critical',
        'error',
        'warning',
        'notice',
        'info',
        'debug',
    ],

    'type_channel' => [],

    'close'        => false,

    'processor'    => null,

    'channels'     => [
        'file' => [
            'type'           => 'File',
            'path'           => runtime_path() . 'log',
            'single'         => false,
            'apart_level'    => ['error', 'warning', 'critical', 'alert', 'emergency'],
            'max_files'      => (int) env('LOG_MAX_FILES', 30),
            'json'           => false,
            'processor'      => null,
            'close'          => false,
            'format'         => '[%s][%s] %s',
            'realtime_write' => false,
            'time_format'    => 'Y-m-d H:i:s',
        ],

        'daily' => [
            'type'           => 'File',
            'path'           => runtime_path() . 'log',
            'single'         => false,
            'apart_level'    => [],
            'max_files'      => (int) env('LOG_MAX_FILES', 30),
            'json'           => false,
            'close'          => false,
            'format'         => '[%s][%s] %s',
            'realtime_write' => false,
            'time_format'    => 'Y-m-d H:i:s',
        ],

        'error' => [
            'type'           => 'File',
            'path'           => runtime_path() . 'log' . DIRECTORY_SEPARATOR . 'error',
            'single'         => false,
            'apart_level'    => ['error', 'warning', 'critical', 'alert', 'emergency'],
            'max_files'      => (int) env('LOG_MAX_FILES', 30),
            'json'           => false,
            'close'          => false,
            'format'         => '[%s][%s] %s',
            'realtime_write' => false,
            'time_format'    => 'Y-m-d H:i:s',
        ],
    ],
];
