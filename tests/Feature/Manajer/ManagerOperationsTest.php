<?php

namespace Tests\Feature\Manajer;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagerOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_entry_increments_stock_and_records_a_manager_history_row(): void
    {
        $manager = User::factory()->create(['role' => 'manajer']);
        $this->actingAs($manager);
        $bahan = $this->createBahan(stock: 5);

        $this->post(route('manajer.stok-masuk.store'), [
            'id_bahan' => $bahan->id_bahan,
            'jumlah' => 12.5,
            'tanggal' => '2026-11-17',
        ])->assertRedirect(route('manajer.stok-masuk'));

        $this->assertEquals(17.5, (float) $bahan->fresh()->stok);
        $this->assertDatabaseHas('riwayat_stok', [
            'id_bahan' => $bahan->id_bahan,
            'id_manajer' => $manager->id,
            'jenis_transaksi' => 'stok_masuk',
            'jumlah' => 12.5,
        ]);
    }

    public function test_low_stock_note_is_persisted_and_notes_for_safe_stock_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manajer']));
        $bahan = $this->createBahan(stock: 2);

        $this->post(route('manajer.catatan-restok.store'), [
            'id_bahan' => $bahan->id_bahan,
            'catatan' => 'Pesan sebelum akhir minggu',
        ])->assertRedirect(route('manajer.dashboard'));

        $this->assertDatabaseHas('catatan_restok', [
            'id_bahan' => $bahan->id_bahan,
            'catatan' => 'Pesan sebelum akhir minggu',
        ]);

        $bahan->update(['stok' => 10]);
        $this->from(route('manajer.dashboard'))
            ->post(route('manajer.catatan-restok.store'), [
                'id_bahan' => $bahan->id_bahan,
                'catatan' => 'Catatan tidak valid',
            ])
            ->assertRedirect(route('manajer.dashboard'))
            ->assertSessionHasErrors('id_bahan');
    }

    public function test_live_report_uses_sales_and_recipe_cost_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manajer']));
        $menu = Menu::create([
            'nama_menu' => 'Menu Laporan',
            'kategori' => 'Kopi',
            'harga' => 20000,
            'status_menu' => 'Tersedia',
        ]);
        $bahan = $this->createBahan(stock: 2);
        $bahan->update(['harga_per_satuan' => 100]);
        $resep = $menu->resep()->create([]);
        $resep->detailResep()->create([
            'id_bahan' => $bahan->id_bahan,
            'jumlah_kebutuhan' => 10,
            'satuan' => 'gram',
        ]);

        $this->get(route('manajer.laporan', ['tab' => 'margin']))
            ->assertOk()
            ->assertSee('Menu Laporan')
            ->assertSee('Rp 1.000,00');

        $this->get(route('manajer.laporan', ['tab' => 'menipis']))
            ->assertOk()
            ->assertSee('Biji Kopi Uji');
    }

    public function test_sales_report_uses_the_selected_period_and_excludes_cancelled_orders(): void
    {
        $manager = User::factory()->create(['role' => 'manajer']);
        $this->actingAs($manager);
        $menu = Menu::create([
            'nama_menu' => 'Menu Terjual',
            'kategori' => 'Kopi',
            'harga' => 18000,
            'status_menu' => 'Tersedia',
        ]);
        foreach (['Baru', 'Dibatalkan'] as $status) {
            $order = Pesanan::create([
                'id_user' => $manager->id,
                'nomor_meja' => 2,
                'metode_pembayaran' => 'Tunai',
                'status' => $status,
                'subtotal' => 18000,
                'biaya_layanan' => 900,
                'pajak' => 1890,
                'total' => 20790,
            ]);
            $order->detailPesanan()->create([
                'id_menu' => $menu->id_menu,
                'nama_menu' => 'Menu Terjual',
                'harga_satuan' => 18000,
                'jumlah' => 1,
                'subtotal' => 18000,
            ]);
        }

        $this->get(route('manajer.laporan', [
            'tab' => 'penjualan',
            'dari' => now()->toDateString(),
            'sampai' => now()->toDateString(),
        ]))
            ->assertOk()
            ->assertSee('Menu Terjual')
            ->assertSee('Rp 18.000');
    }

    public function test_manager_cannot_change_a_recipe_ingredient_unit_without_revising_recipe(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manajer']));
        $bahan = $this->createBahan(stock: 20);
        $menu = Menu::create([
            'nama_menu' => 'Menu Satuan',
            'kategori' => 'Kopi',
            'harga' => 18000,
            'status_menu' => 'Tersedia',
        ]);
        $resep = $menu->resep()->create([]);
        $resep->detailResep()->create([
            'id_bahan' => $bahan->id_bahan,
            'jumlah_kebutuhan' => 10,
            'satuan' => 'gram',
        ]);

        $this->put(route('manajer.bahan-baku.update', $bahan->id_bahan), [
            'nama_bahan' => $bahan->nama_bahan,
            'stok' => 20,
            'satuan' => 'kg',
            'batas_minimum' => 5,
            'harga_per_satuan' => 100,
        ])->assertSessionHasErrors('satuan');

        $this->assertSame('gram', $bahan->fresh()->satuan);
    }

    public function test_ingredient_below_recipe_portion_appears_in_low_stock_report_even_with_zero_minimum(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manajer']));
        $bahan = BahanBaku::create([
            'nama_bahan' => 'Susu Uji',
            'stok' => 300,
            'satuan' => 'ml',
            'batas_minimum' => 0,
            'harga_per_satuan' => 18,
        ]);
        $menu = Menu::create([
            'nama_menu' => 'Latte Uji',
            'kategori' => 'Kopi',
            'harga' => 25000,
            'status_menu' => 'Tersedia',
        ]);
        $menu->resep()->create([])->detailResep()->create([
            'id_bahan' => $bahan->id_bahan,
            'jumlah_kebutuhan' => 150,
            'satuan' => 'ml',
        ]);

        $this->get(route('manajer.laporan', ['tab' => 'menipis']))
            ->assertOk()
            ->assertDontSee('Susu Uji');

        $this->put(route('manajer.bahan-baku.update', $bahan->id_bahan), [
            'nama_bahan' => 'Susu Uji',
            'stok' => 100,
            'satuan' => 'ml',
            'batas_minimum' => 0,
            'harga_per_satuan' => 18,
        ])->assertRedirect(route('manajer.bahan-baku.index'));

        $this->get(route('manajer.laporan', ['tab' => 'menipis']))
            ->assertOk()
            ->assertSee('Susu Uji')
            ->assertSee('Tidak cukup untuk 1 porsi resep');
        $this->get(route('manajer.dashboard'))
            ->assertOk()
            ->assertSee('Susu Uji');
    }

    public function test_manager_operation_pages_render_with_database_data(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'manajer']));
        $this->createBahan(stock: 2);

        $this->get(route('manajer.dashboard'))->assertOk()->assertSee('Catatan Pengajuan Restok');
        $this->get(route('manajer.bahan-baku.index'))->assertOk()->assertSee('Biji Kopi Uji');
        $this->get(route('manajer.stok-masuk'))->assertOk()->assertSee('Riwayat Stok Masuk');
        $this->get(route('manajer.laporan'))->assertOk();
    }

    private function createBahan(int $stock): BahanBaku
    {
        return BahanBaku::create([
            'nama_bahan' => 'Biji Kopi Uji',
            'stok' => $stock,
            'satuan' => 'gram',
            'batas_minimum' => 5,
            'harga_per_satuan' => 100,
        ]);
    }
}