<?php
/**
 * 限流配置
 *
 * 可根据环境切换配置（如开发环境可放宽限流以便调试）
 * 环境变量覆盖优先级：.env > config/rate_limit.php > 默认值
 */
return [
    // 是否启用限流（生产环境必须开启）
    'enabled' => (bool) env('RATE_LIMIT_ENABLED', true),

    // 默认限流策略（全局后台路由组使用）
    // 加固: 60次/分钟偏宽松（1秒1次可能不够防爬虫），收紧到 30次/分钟
    'default' => [
        'limit'  => (int) env('RATE_LIMIT_DEFAULT_LIMIT', 30),  // 窗口内最大请求数
        'window' => (int) env('RATE_LIMIT_DEFAULT_WINDOW', 60), // 时间窗口（秒）
    ],

    // 登录接口限流（防爆破，独立于默认限流）
    'login' => [
        'limit'  => (int) env('RATE_LIMIT_LOGIN_LIMIT', 10),
        'window' => (int) env('RATE_LIMIT_LOGIN_WINDOW', 60),
    ],

    // 验证码接口限流（防刷图形验证码）
    'captcha' => [
        'limit'  => (int) env('RATE_LIMIT_CAPTCHA_LIMIT', 30),
        'window' => (int) env('RATE_LIMIT_CAPTCHA_WINDOW', 60),
    ],

    // 群发单次发送上限（业务层校验，防止单次群发过大）
    'mass_send_max_recipients' => (int) env('MASS_SEND_MAX_RECIPIENTS', 100000),

    // 微信消息回调限流（外部接口，无鉴权保护，需严格限流）
    'wechat_handle' => [
        'limit'  => (int) env('RATE_LIMIT_WECHAT_HANDLE_LIMIT', 30),
        'window' => (int) env('RATE_LIMIT_WECHAT_HANDLE_WINDOW', 60),
    ],

    // 微信群发限流（防止误发和滥用）
    'mass_send' => [
        'limit'  => (int) env('RATE_LIMIT_MASS_SEND_LIMIT', 5),
        'window' => (int) env('RATE_LIMIT_MASS_SEND_WINDOW', 60),
    ],

    // 微信高级群发限流
    'mass_send_plus' => [
        'limit'  => (int) env('RATE_LIMIT_MASS_SEND_PLUS_LIMIT', 10),
        'window' => (int) env('RATE_LIMIT_MASS_SEND_PLUS_WINDOW', 60),
    ],

    // 微信客服消息限流
    'custom_message' => [
        'limit'  => (int) env('RATE_LIMIT_CUSTOM_MSG_LIMIT', 20),
        'window' => (int) env('RATE_LIMIT_CUSTOM_MSG_WINDOW', 60),
    ],

    // 微信模板消息限流（防止触发微信频次限制）
    'template_send' => [
        'limit'  => (int) env('RATE_LIMIT_TEMPLATE_SEND_LIMIT', 10),
        'window' => (int) env('RATE_LIMIT_TEMPLATE_SEND_WINDOW', 60),
    ],

    // 前台公开写接口限流（无需登录的 POST，防监刷）
    'guestbook_submit' => [
        'limit'  => (int) env('RATE_LIMIT_GUESTBOOK_SUBMIT_LIMIT', 10),
        'window' => (int) env('RATE_LIMIT_GUESTBOOK_SUBMIT_WINDOW', 60),
    ],
    'advert_click' => [
        'limit'  => (int) env('RATE_LIMIT_ADVERT_CLICK_LIMIT', 60),
        'window' => (int) env('RATE_LIMIT_ADVERT_CLICK_WINDOW', 60),
    ],
    'order_create' => [
        'limit'  => (int) env('RATE_LIMIT_ORDER_CREATE_LIMIT', 10),
        'window' => (int) env('RATE_LIMIT_ORDER_CREATE_WINDOW', 60),
    ],

    // Cache 故障降级策略：true=放行(fail-open)，false=拒绝(fail-closed)
    'fail_open' => (bool) env('RATE_LIMIT_FAIL_OPEN', true),
];
