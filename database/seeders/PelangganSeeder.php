<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggan = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'no_hp' => '081234567890',
                'wajib_ganti_password' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@example.com',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'no_hp' => '085678901234',
                'wajib_ganti_password' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rian Pratama',
                'email' => 'rian@example.com',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'no_hp' => '089876543210',
                'wajib_ganti_password' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Masukkan data ke tabel users
        DB::table('users')->insert($pelanggan);
    }
}