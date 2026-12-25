<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Email awal Super Admin
    |--------------------------------------------------------------------------
    |
    | Dibaca oleh AdminSeeder hanya saat akun Super Admin belum ada. Isi lewat
    | ADMIN_INITIAL_EMAIL di .env. Wajib berupa alamat email yang valid.
    |
    */

    'initial_email' => env('ADMIN_INITIAL_EMAIL'),

    /*
    |--------------------------------------------------------------------------
    | Password awal Super Admin
    |--------------------------------------------------------------------------
    |
    | Dibaca oleh AdminSeeder hanya saat akun Super Admin belum ada. Isi lewat
    | ADMIN_INITIAL_PASSWORD di .env (minimal 8 karakter). Bila kosong, seeder
    | menampilkan pesan error dan tidak membuat akun. Tidak ada password default.
    | Password akun yang sudah ada tidak pernah ditimpa.
    |
    */

    'initial_password' => env('ADMIN_INITIAL_PASSWORD'),

];
