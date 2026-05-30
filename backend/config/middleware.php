<?php
use app\middleware\Cors;
use app\middleware\ModuleCheck;

return [
    'alias'    => [
        'cors' => Cors::class,
        'module_check' => ModuleCheck::class,
    ],
    'priority' => [
        Cors::class,
    ],
    'global' => [
        Cors::class,
    ],
];
