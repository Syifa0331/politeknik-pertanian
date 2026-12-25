<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Akun Editor Awal
    |--------------------------------------------------------------------------
    | Dibaca oleh EditorSeeder saat `php artisan db:seed`.
    | Isi nilainya di .env, jangan pernah menulis kredensial di kode.
    */
    'name' => 'Editor',
    'email' => env('EDITOR_EMAIL'),
    'password' => env('EDITOR_PASSWORD'),
];
