<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Password awal Super Admin
    |--------------------------------------------------------------------------
    |
    | Dibaca oleh AdminSeeder hanya saat akun Super Admin belum ada. Isi lewat
    | ADMIN_INITIAL_PASSWORD di .env (minimal 8 karakter). Bila kosong, seeder
    | membuat password acak dan menampilkannya satu kali di terminal.
    | Password akun yang sudah ada tidak pernah ditimpa.
    |
    */

    'initial_password' => env('ADMIN_INITIAL_PASSWORD'),

];
