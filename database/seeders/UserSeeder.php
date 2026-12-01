<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Admin
        User::updateOrCreate(
            ['email' => env('SEED_ADMIN_EMAIL', 'admin@portal-rfq.test')],
            [
                'name'         => 'Administrator',
                'password'     => Hash::make(env('SEED_ADMIN_PASSWORD', 'Admin@12345')),
                'role'         => 'admin',
                'company_name' => 'PT Distribusi Utama B2B',
                'phone'        => '081122334455',
            ]
        );

        // 1 Klien Contoh
        User::updateOrCreate(
            ['email' => env('SEED_KLIEN_EMAIL', 'klien@contoh.test')],
            [
                'name'         => 'Budi Santoso',
                'password'     => Hash::make(env('SEED_KLIEN_PASSWORD', 'Klien@12345')),
                'role'         => 'klien',
                'company_name' => 'PT Maju Bersama',
                'phone'        => '081234567890',
            ]
        );
    }
}
