<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $manager = User::firstOrNew([
            'email' => 'manajer@kedaikopisenja.com',
        ]);

        if (!$manager->exists) {
            $manager->name = 'Manajer Kedai Kopi Senja';
            $manager->password = Hash::make('Senja123!');
            $manager->role = 'manajer';
        }

        if (!$manager->username) {
            $manager->username = 'manajer';
        }

        $manager->save();
    }
}
