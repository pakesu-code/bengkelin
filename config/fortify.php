<?php

use Laravel\Fortify\Features;

return [
    // Fortify Guard
    'guard' => 'web',

    // Fortify Password Broker
    'passwords' => 'users',

    // Username / Email field
    'username' => 'email',
    'email' => 'email',

    // Lowercase usernames before saving
    'lowercase_usernames' => true,

    // Home path after login
    'home' => '/dashboard',

    // Routes prefix / subdomain
    'prefix' => '',
    'domain' => null,

    // Routes middleware
    'middleware' => ['web'],

    // Rate limiting
    'limiters' => [
        'login' => 'login',
        'two-factor' => 'two-factor',
    ],

    // Register view routes
    'views' => true,

    // Enabled features
    'features' => [
        Features::registration(),
        Features::resetPasswords(),
        Features::emailVerification(),
        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]),
    ],
];
