<?php

return [
    'app_namespace'    => 'app',

    'with_route'       => true,

    'route_path'       => __DIR__ . '/../route/',

    // 默认应用（单应用模式留空）
    'default_app'      => '',

    'default_timezone' => 'Asia/Shanghai',

    'app_map'          => [],

    'domain_bind'      => [],

    'deny_app_list'    => [],

    'exception_tmpl'   => __DIR__ . '/../vendor/topthink/framework/src/tpl/think_exception.tpl',

    'error_message'    => '页面错误！请稍后再试～',

    'show_error_msg'   => env('APP_DEBUG', false),

    'request_cache'    => false,

    'request_cache_expire' => 60,

    'request_cache_except' => [],

    'default_return_type'   => 'json',

    'default_ajax_return'  => 'json',

    'default_jsonp_handler' => 'jsonpReturn',

    'var_jsonp_handler'     => 'callback',

    'display_error_trace'   => env('APP_DEBUG', false),

    // 404错误模板（单应用模式使用默认JSON响应）
    // 'http_exception_template' => [
    //     404 => __DIR__ . '/../app/view/error/404.html',
    // ],
];
