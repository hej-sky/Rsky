<?php

return [
    'rate_limit' => [
        'enabled' => true,
        'requests' => 60,
        'window' => 60,
    ],

    'result_sensitive_fields' => [
        'password', 'salt', 'token', 'api_key', 'secret',
        'private_key', 'access_token', 'refresh_token',
    ],

    'max_rows_default' => 1000,

    'max_rows_limit' => 5000,

    'rule_key_pattern' => '/^[a-zA-Z0-9\-]+$/',
];
