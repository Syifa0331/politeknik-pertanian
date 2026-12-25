<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    | Dibaca oleh AdminUserSeeder saat `php artisan db:seed`.
    | Isi nilainya di .env, jangan pernah menulis kredensial di kode.
    */
    'name' => env('ADMIN_NAME', 'Administrator'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
];
