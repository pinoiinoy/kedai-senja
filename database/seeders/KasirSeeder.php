<?php namespace Database\Seeders;
use App\Models\User; use Illuminate\Database\Seeder;
class KasirSeeder extends Seeder {     public function run(): void     {         $kasir = User::firstOrNew(['username' => 'kasir']);
        if (!$kasir->exists) {             $kasir->name     = 'Kasir Kedai Kopi Senja';
            $kasir->email    = 'kasir@kedaikopisenja.com';
            $kasir->password = 'Senja123!';     // di-hash otomatis oleh cast 'hashed'
            $kasir->role     = 'kasir';
        }
        $kasir->save();
    }
}

