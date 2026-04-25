<?php

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'companies',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'companies',
        ],
        'company' => [
            'driver' => 'session',
            'provider' => 'companies',
        ],
    ],

    'providers' => [
        'companies' => [
            'driver' => 'eloquent',
            'model' => App\Company\Models\Company::class,
        ],
    ],

    'passwords' => [
        'companies' => [
            'provider' => 'companies',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];