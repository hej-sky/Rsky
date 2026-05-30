<?php

function parseCorsOrigins($envValue) {
    if (empty($envValue)) {
        return ['http://localhost:8000'];
    }
    
    if ($envValue === '*') {
        return ['*'];
    }
    
    $origins = array_map('trim', explode(',', $envValue));
    return array_filter($origins, function($origin) {
        return !empty($origin);
    });
}

return [
    'paths'                     => [],
    'origin'                    => parseCorsOrigins(env('CORS_ORIGINS', 'http://localhost:8000')),
    'allow_credentials'         => env('CORS_ALLOW_CREDENTIALS', true),
    'allow_methods'             => array_map('trim', explode(',', env('CORS_ALLOWED_METHODS', 'GET,POST,PUT,DELETE,OPTIONS'))),
    'allow_headers'             => array_map('trim', explode(',', env('CORS_ALLOWED_HEADERS', 'Content-Type,Authorization,X-Requested-With'))),
    'exposed_headers'           => [],
    'max_age'                   => env('CORS_MAX_AGE', 3600),
    'supports_credentials'      => env('CORS_ALLOW_CREDENTIALS', true),
];
