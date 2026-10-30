<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 4 Akun dev lokal untuk pengujian skenario demo (SPEC.md bagian 7)
        $devAccounts = [
            [
                'name' => 'Budi Santoso',
                'email' => 'pembeli@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'pembeli',
                'phone' => '081234567890',
            ],
            [
                'name' => 'Pak Joko Suryo',
                'email' => 'penjual@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'penjual',
                'phone' => '081234567891',
            ],
            [
                'name' => 'Admin Dinas Koperasi DIY',
                'email' => 'admin@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567892',
            ],
            [
                'name' => 'Pengelola Pusat Pesona Daerah',
                'email' => 'super@pesonajogja.test',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'phone' => '081234567893',
            ],
        ];

        foreach ($devAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                $account
            );
        }
    }
}
