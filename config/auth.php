<?php

return [

    'defaults' => [
        'guard' => 'adherent',
        'passwords' => 'adherents',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'adherent' => [
            'driver' => 'session',
            'provider' => 'adherents',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
        'adherents' => [
            'driver' => 'eloquent',
            'model' => App\Models\Adherent::class,
        ],
    ],

    'passwords' => [
        'adherents' => [
            'provider' => 'adherents',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
