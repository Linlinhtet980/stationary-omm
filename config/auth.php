<?php

return [

    'defaults' => [
        'guard' => 'customer',
        'passwords' => 'customers',
    ],

    'guards' => [
        // 'web' kept for framework defaults (unused directly by this app)
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // Customer-facing storefront. Used as auth:customer / guest:customer
        // in routes/web.php
        'customer' => [
            'driver' => 'session',
            'provider' => 'customers',
        ],

        // Admin module (staff/admin accounts). Used as auth:staff / guest:staff
        // in routes/admin.php
        'staff' => [
            'driver' => 'session',
            'provider' => 'staff',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'customers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Customer::class,
        ],

        'staff' => [
            'driver' => 'eloquent',
            'model' => App\Models\Staff::class,
        ],
    ],

    'passwords' => [
        'customers' => [
            'provider' => 'customers',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],

        'staff' => [
            'provider' => 'staff',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
