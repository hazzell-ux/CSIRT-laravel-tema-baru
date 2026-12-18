<?php

return [
    // Akun admin awal yang dibuat oleh `php artisan db:seed`. Atur lewat .env.
    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@csirt.local'),
        'password' => env('ADMIN_PASSWORD', 'ganti-password-ini'),
    ],
];
