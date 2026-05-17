<?php

return [
    'driver' => 'stack',
    'channels' => ['single'],
    'deprecations' => [
        'channel' => null,
        'trace' => false,
    ],
    'channels' => [
        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
        ],
    ],
];
