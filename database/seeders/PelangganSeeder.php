<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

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

        foreach ($pelanggan as $data) {
            User::firstOrCreate(
                ['no_hp' => $data['no_hp']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role' => $data['role'],
                    'wajib_ganti_password' => $data['wajib_ganti_password'],
                ]
            );
        }
    }
}