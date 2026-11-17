<?php

namespace Tests\Feature\Kasir;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ResetPasswordControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_reset_a_customer_password_and_mark_it_for_change(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        $pelanggan = User::factory()->create([
            'role' => 'pelanggan',
            'no_hp' => '081234567890',
            'wajib_ganti_password' => false,
            'password' => Hash::make('PasswordLama123'),
        ]);

        $response = $this->post(route('kasir.reset-password.process'), [
            'no_hp' => '+6281234567890',
        ])->assertRedirect(route('kasir.reset-password'));

        $temporaryPassword = $response->getSession()->get('temporary_password');
        $this->assertNotEmpty($temporaryPassword);
        $this->assertNotSame('PasswordLama123', $temporaryPassword);

        $pelanggan->refresh();
        $this->assertTrue($pelanggan->wajib_ganti_password);
        $this->assertTrue(Hash::check($temporaryPassword, $pelanggan->password));
    }

    public function test_unknown_customer_phone_is_reported_without_creating_a_password(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));

        $this->from(route('kasir.reset-password'))
            ->post(route('kasir.reset-password.process'), [
                'no_hp' => '081234567890',
            ])
            ->assertRedirect(route('kasir.reset-password'))
            ->assertSessionHasErrors('no_hp');
    }
}
