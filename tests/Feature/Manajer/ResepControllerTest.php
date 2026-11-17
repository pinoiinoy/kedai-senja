<?php

namespace Tests\Feature\Manajer;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResepControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_without_recipe_shows_add_formula_action(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manajer']));
        $menu = $this->createMenu();

        $this->get(route('manajer.menu.index'))
            ->assertOk()
            ->assertSee('Belum ada resep')
            ->assertSee(route('manajer.menu.resep.edit', $menu->id_menu));
    }

    public function test_formula_page_starts_with_no_selected_ingredients(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manajer']));
        $menu = $this->createMenu();
        $this->createBahan('Susu', 'ml');

        $this->get(route('manajer.menu.resep.edit', $menu->id_menu))
            ->assertOk()
            ->assertSee('Jumlah bahan:')
            ->assertSee('<strong id="jumlah-bahan">0</strong>', false)
            ->assertSee('+ Tambah bahan');
    }

    public function test_adding_an_ingredient_updates_saved_recipe_details(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manajer']));
        $menu = $this->createMenu();
        $bahanSusu = $this->createBahan('Susu', 'ml');
        $bahanKopi = $this->createBahan('Kopi', 'gram');

        $this->post(route('manajer.menu.resep.store', $menu->id_menu), [
            'bahan' => [
                ['id_bahan' => $bahanSusu->id_bahan, 'jumlah_kebutuhan' => 100],
            ],
        ])->assertRedirect(route('manajer.menu.index'));

        $this->assertDatabaseCount('detail_resep', 1);

        $this->put(route('manajer.menu.resep.update', $menu->id_menu), [
            'bahan' => [
                ['id_bahan' => $bahanSusu->id_bahan, 'jumlah_kebutuhan' => 100],
                ['id_bahan' => $bahanKopi->id_bahan, 'jumlah_kebutuhan' => 15],
            ],
        ])->assertRedirect(route('manajer.menu.index'));

        $this->assertDatabaseCount('detail_resep', 2);
        $this->assertDatabaseHas('detail_resep', [
            'id_bahan' => $bahanSusu->id_bahan,
            'jumlah_kebutuhan' => 100,
            'satuan' => 'ml',
        ]);
        $this->assertDatabaseHas('detail_resep', [
            'id_bahan' => $bahanKopi->id_bahan,
            'jumlah_kebutuhan' => 15,
            'satuan' => 'gram',
        ]);

        $response = $this->get(route('manajer.menu.index'));
        $response
            ->assertOk()
            ->assertSee('2 bahan')
            ->assertSee('Susu - 100,00 ml')
            ->assertSee('Kopi - 15,00 gram');

        $this->assertSame(1, substr_count($response->getContent(), 'Ubah formula'));
    }

    private function createMenu(): Menu
    {
        return Menu::create([
            'nama_menu' => 'Menu Uji',
            'kategori' => 'Kopi',
            'harga' => 18000,
            'status_menu' => 'Tersedia',
        ]);
    }

    private function createBahan(string $nama, string $satuan): BahanBaku
    {
        return BahanBaku::create([
            'nama_bahan' => $nama,
            'stok' => 1000,
            'satuan' => $satuan,
            'batas_minimum' => 50,
        ]);
    }
}
