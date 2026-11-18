<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\ManagerSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffLoginTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', ['--force' => true])
            ->assertExitCode(0);
    }

    public function test_manager_can_log_in_with_username_and_is_redirected_to_manager_dashboard(): void
    {
        $manager = User::factory()->create([
            'email' => 'manager@example.test',
            'username' => 'manager',
            'password' => Hash::make('ManagerPass123!'),
            'role' => 'manajer',
        ]);

        $this->post(route('login.manajer.process'), [
            'username' => 'manager',
            'password' => 'ManagerPass123!',
        ])->assertRedirect('/manajer/dashboard');

        $this->assertAuthenticatedAs($manager);
    }

    public function test_cashier_can_log_in_with_username_and_is_redirected_to_cashier_dashboard(): void
    {
        $cashier = User::factory()->create([
            'email' => 'cashier@example.test',
            'username' => 'cashier',
            'password' => Hash::make('CashierPass123!'),
            'role' => 'kasir',
        ]);

        $this->post(route('login.kasir.process'), [
            'username' => 'cashier',
            'password' => 'CashierPass123!',
        ])->assertRedirect('/kasir/dashboard');

        $this->assertAuthenticatedAs($cashier);
    }

    public function test_staff_login_forms_use_username_instead_of_email(): void
    {
        foreach (['login.manajer', 'login.kasir', 'login'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('Username')
                ->assertSee('name="username"', false)
                ->assertDontSee('name="email"', false);
        }
    }

    public function test_manager_seeder_sets_username_without_resetting_existing_password(): void
    {
        $manager = User::factory()->create([
            'email' => 'manajer@kedaikopisenja.com',
            'username' => 'manajer',
            'password' => Hash::make('ExistingPassword123!'),
            'role' => 'manajer',
        ]);
        $passwordHash = $manager->password;

        (new ManagerSeeder())->run();

        $manager->refresh();

        $this->assertSame($passwordHash, $manager->password);
        $this->assertTrue(Hash::check('ExistingPassword123!', $manager->password));
    }

    public function test_manager_cannot_log_in_through_cashier_form(): void
    {
        User::factory()->create([
            'username' => 'manager',
            'password' => Hash::make('ManagerPass123!'),
            'role' => 'manajer',
        ]);

        $this->from(route('login.kasir'))
            ->post(route('login.kasir.process'), [
                'username' => 'manager',
                'password' => 'ManagerPass123!',
            ])
            ->assertRedirect(route('login.kasir'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_cashier_cannot_log_in_through_manager_form(): void
    {
        User::factory()->create([
            'username' => 'cashier',
            'password' => Hash::make('CashierPass123!'),
            'role' => 'kasir',
        ]);

        $this->from(route('login.manajer'))
            ->post(route('login.manajer.process'), [
                'username' => 'cashier',
                'password' => 'CashierPass123!',
            ])
            ->assertRedirect(route('login.manajer'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_staff_cannot_log_in_with_email_instead_of_username(): void
    {
        $manager = User::factory()->create([
            'email' => 'manager@example.test',
            'username' => 'manager',
            'password' => Hash::make('ManagerPass123!'),
            'role' => 'manajer',
        ]);

        $this->from(route('login.manajer'))
            ->post(route('login.manajer.process'), [
                'email' => $manager->email,
                'password' => 'ManagerPass123!',
            ])
            ->assertRedirect(route('login.manajer'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_username_migration_backfills_staff_and_leaves_customer_accounts_untouched(): void
    {
        DB::table('migrations')
            ->where('migration', '2026_11_17_063300_add_username_to_users_table')
            ->delete();

        $manager = User::factory()->create([
            'email' => 'Cafe+Ops@example.test',
            'role' => 'manajer',
        ]);
        $cashier = User::factory()->create([
            'email' => 'cafe_ops@example.test',
            'role' => 'kasir',
        ]);
        $customer = User::factory()->create([
            'email' => 'cafe-ops@example.test',
            'role' => 'pelanggan',
        ]);

        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_11_17_063300_add_username_to_users_table.php',
            '--force' => true,
        ])
            ->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'id' => $manager->id,
            'username' => 'cafe-ops',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $cashier->id,
            'username' => 'cafe-ops-2',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'username' => null,
        ]);
    }
}
