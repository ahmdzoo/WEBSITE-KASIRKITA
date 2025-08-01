<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserRoleEnum;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => UserRoleEnum::Admin,
                'tenant_id' => null,
                'no_whatsapp' => '081234567890',
                'alamat' => 'Alamat Admin',
            ]
        );

        // Kasir
        User::updateOrCreate(
            ['email' => 'kasir@example.com'],
            [
                'name' => 'Kasir',
                'password' => Hash::make('password'),
                'role' => UserRoleEnum::Kasir,
                'tenant_id' => null,
                'no_whatsapp' => '081234567891',
                'alamat' => 'Alamat Kasir',
            ]
        );

        // Produksi
        User::updateOrCreate(
            ['email' => 'produksi@example.com'],
            [
                'name' => 'Produksi',
                'password' => Hash::make('password'),
                'role' => UserRoleEnum::Produksi,
                'tenant_id' => null,
                'no_whatsapp' => '081234567892',
                'alamat' => 'Alamat Produksi',
            ]
        );

        // Kurir
        User::updateOrCreate(
            ['email' => 'kurir@example.com'],
            [
                'name' => 'Kurir',
                'password' => Hash::make('password'),
                'role' => UserRoleEnum::Kurir,
                'tenant_id' => null,
                'no_whatsapp' => '081234567893',
                'alamat' => 'Alamat Kurir',
            ]
        );
    }
}