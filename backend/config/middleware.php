<?php
use app\middleware\Cors;
use app\middleware\Csrf;
use app\middleware\ModuleCheck;
use app\middleware\RateLimit;

return [
    'alias'    => [
        'cors' => Cors::class,
        'module_check' => ModuleCheck::class,
        'csrf' => Csrf::class,
        'rate_limit' => RateLimit::class,
    ],
    'priority' => [
        Cors::class,
    ],
    'global' => [
        Cors::class,
    ],
];
