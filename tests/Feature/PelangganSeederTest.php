<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PelangganSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PelangganSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_can_run_repeatedly_without_overwriting_existing_customer_data(): void
    {
        $seeder = new PelangganSeeder();
        $seeder->run();

        $this->assertDatabaseCount('users', 3);

        $pelanggan = User::where('no_hp', '081234567890')->firstOrFail();
        $pelanggan->update([
            'name' => 'Nama yang sudah diperbarui',
            'password' => Hash::make('kata-sandi-baru'),
        ]);

        $seeder->run();

        $this->assertDatabaseCount('users', 3);
        $this->assertSame('Nama yang sudah diperbarui', $pelanggan->fresh()->name);
        $this->assertTrue(Hash::check('kata-sandi-baru', $pelanggan->fresh()->password));
    }
}
