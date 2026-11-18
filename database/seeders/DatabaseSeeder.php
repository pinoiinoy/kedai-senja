<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ManagerSeeder::class,
            BahanBakuSeeder::class,
            MenuSeeder::class,
            ResepSeeder::class,
            PelangganSeeder::class,
        ]);
    }
}