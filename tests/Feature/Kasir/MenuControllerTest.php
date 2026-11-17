<?php

namespace Tests\Feature\Kasir;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_menu_with_complete_recipe_and_sufficient_stock_is_available(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        $menu = $this->createMenu('Kopi Siap', 'Tersedia');
        $this->addRecipeDetail($menu, 'Biji Rahasia', 25, 30);

        $this->get(route('kasir.menu'))
            ->assertOk()
            ->assertSeeInOrder(['Kopi Siap', 'Rp 20.000', 'Aktif'])
            ->assertDontSee('Biji Rahasia');
    }

    public function test_inactive_menu_is_unavailable_even_when_stock_is_sufficient(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        $menu = $this->createMenu('Menu Nonaktif', 'Tidak Tersedia');
        $this->addRecipeDetail($menu, 'Biji Kopi', 10, 20);

        $this->get(route('kasir.menu'))
            ->assertOk()
            ->assertSeeInOrder(['Menu Nonaktif', 'Rp 20.000', 'Tidak Aktif']);
    }

    public function test_menu_without_recipe_is_unavailable(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        $this->createMenu('Tanpa Resep', 'Tersedia');

        $this->get(route('kasir.menu'))
            ->assertOk()
            ->assertSeeInOrder(['Tanpa Resep', 'Rp 20.000', 'Habis']);
    }

    public function test_menu_with_recipe_without_details_is_unavailable(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        $menu = $this->createMenu('Resep Kosong', 'Tersedia');
        $menu->resep()->create([]);

        $this->get(route('kasir.menu'))
            ->assertOk()
            ->assertSeeInOrder(['Resep Kosong', 'Rp 20.000', 'Habis']);
    }

    public function test_menu_is_unavailable_when_a_material_stock_is_insufficient(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        $menu = $this->createMenu('Stok Kurang', 'Tersedia');
        $this->addRecipeDetail($menu, 'Susu', 25, 10);

        $this->get(route('kasir.menu'))
            ->assertOk()
            ->assertSeeInOrder(['Stok Kurang', 'Rp 20.000', 'Habis']);
    }

    public function test_duplicate_material_requirements_are_summed_for_stock_check(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        $menu = $this->createMenu('Takaran Gabungan', 'Tersedia');
        $resep = $menu->resep()->create([]);
        $bahan = $this->createBahan('Gula', 15);

        foreach ([10, 10] as $jumlah) {
            $resep->detailResep()->create([
                'id_bahan' => $bahan->id_bahan,
                'jumlah_kebutuhan' => $jumlah,
                'satuan' => $bahan->satuan,
            ]);
        }

        $this->get(route('kasir.menu'))
            ->assertOk()
            ->assertSeeInOrder(['Takaran Gabungan', 'Rp 20.000', 'Habis']);
    }

    public function test_menu_with_a_recipe_unit_that_does_not_match_stock_is_unavailable(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        $menu = $this->createMenu('Satuan Tidak Cocok', 'Tersedia');
        $resep = $menu->resep()->create([]);
        $bahan = $this->createBahan('Susu Satuan Uji', 100);
        $resep->detailResep()->create([
            'id_bahan' => $bahan->id_bahan,
            'jumlah_kebutuhan' => 10,
            'satuan' => 'ml',
        ]);

        $this->get(route('kasir.menu'))
            ->assertOk()
            ->assertSeeInOrder(['Satuan Tidak Cocok', 'Rp 20.000', 'Habis']);
    }

    private function createMenu(string $name, string $status): Menu
    {
        return Menu::create([
            'nama_menu' => $name,
            'kategori' => 'Kopi',
            'harga' => 20000,
            'status_menu' => $status,
        ]);
    }

    private function addRecipeDetail(Menu $menu, string $materialName, int $required, int $stock): void
    {
        $resep = $menu->resep()->create([]);
        $bahan = $this->createBahan($materialName, $stock);

        $resep->detailResep()->create([
            'id_bahan' => $bahan->id_bahan,
            'jumlah_kebutuhan' => $required,
            'satuan' => $bahan->satuan,
        ]);
    }

    private function createBahan(string $name, int $stock): BahanBaku
    {
        return BahanBaku::create([
            'nama_bahan' => $name,
            'stok' => $stock,
            'satuan' => 'gram',
            'batas_minimum' => 0,
        ]);
    }
}
