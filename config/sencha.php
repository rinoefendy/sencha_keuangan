<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun superadmin (seeder)
    |--------------------------------------------------------------------------
    |
    | Dibuat/ diperbarui oleh `php artisan db:seed`.
    | Di produksi: isi SENCHA_SUPERADMIN_PASSWORD di .env dengan kata sandi kuat,
    | lalu jalankan seeder sekali (atau update manual di database).
    |
    */
    'superadmin_email' => env('SENCHA_SUPERADMIN_EMAIL', 'admin@sencha.local'),

    'superadmin_password' => env('SENCHA_SUPERADMIN_PASSWORD', 'SenchaSuper2026!'),

];
