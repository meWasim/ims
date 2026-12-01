<?php

return [
    'name' => 'Auth',
    'slug' => 'auth',
    'scope' => 'Central',
    'description' => 'API authentication and Sanctum token management',
    'version' => '1.0.0',
    'namespace' => 'App\\Modules\\Central\\Auth',
    'installed' => true,
    'enabled' => true,
    'provider' => 'App\\Modules\\Central\\Auth\\Providers\\AuthServiceProvider',
    'routes' => [
        'api' => app_path('Modules/Central/Auth/Routes/api.php'),
    ],
];
