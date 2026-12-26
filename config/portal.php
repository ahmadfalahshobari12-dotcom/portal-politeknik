<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    | Nilai diambil dari .env melalui config agar tidak di-hardcode di seeder.
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin Politeknik Nusantara'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Akun Editor Contoh
    |--------------------------------------------------------------------------
    */

    'editor' => [
        'name' => env('EDITOR_NAME', 'Editor Portal'),
        'email' => env('EDITOR_EMAIL', 'editor@politekniknusantara.ac.id'),
        'password' => env('EDITOR_PASSWORD') ?: 'editor12345',
    ],

];
