<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Menanam pengguna superadmin (email & kata sandi dari config/sencha.php → .env).
     * Jalankan: php artisan db:seed
     */
    public function run(): void
    {
        $email = config('sencha.superadmin_email');
        $plain = config('sencha.superadmin_password');

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($plain),
                'role' => User::ROLE_SUPERADMIN,
                'email_verified_at' => now(),
            ]
        );
    }
}
