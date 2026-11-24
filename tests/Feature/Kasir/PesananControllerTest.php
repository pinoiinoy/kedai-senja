<?php

namespace Tests\Feature\Kasir;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesananControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_creation_calculates_total_and_records_stock_usage_atomically(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        [$menu, $bahan] = $this->createMenuWithRecipe(stock: 100);

        $this->post(route('kasir.pesanan.store'), [
            'items' => [['id_menu' => $menu->id_menu, 'jumlah' => 2]],
            'nomor_meja' => 4,
            'metode_pembayaran' => 'Tunai',
        ])->assertRedirect(route('kasir.pesanan.show', 1));

        $pesanan = Pesanan::with(['pembayaran', 'logStatus'])->firstOrFail();
        $this->assertSame('Baru', $pesanan->status);
        $this->assertEquals(40000, (float) $pesanan->subtotal);
        $this->assertEquals(2000, (float) $pesanan->biaya_layanan);
        $this->assertEquals(4200, (float) $pesanan->pajak);
        $this->assertEquals(46200, (float) $pesanan->total);
        $this->assertEquals(80, (float) $bahan->fresh()->stok);
        $this->assertDatabaseHas('detail_penggunaan_bahan', [
            'id_pesanan' => $pesanan->id_pesanan,
            'id_bahan' => $bahan->id_bahan,
            'jumlah' => 20,
        ]);
        $this->assertDatabaseHas('pembayaran', [
            'id_pesanan' => $pesanan->id_pesanan,
            'status' => 'Menunggu',
            'jumlah_tagihan' => 46200,
        ]);
        $this->assertDatabaseHas('log_status_pesanan', [
            'id_pesanan' => $pesanan->id_pesanan,
            'status_sebelum' => null,
            'status_sesudah' => 'Baru',
        ]);
    }

    public function test_insufficient_stock_rejects_order_without_mutating_stock_or_creating_payment(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        [$menu, $bahan] = $this->createMenuWithRecipe(stock: 15);

        $this->from(route('kasir.pesanan.create'))
            ->post(route('kasir.pesanan.store'), [
                'items' => [['id_menu' => $menu->id_menu, 'jumlah' => 2]],
                'nomor_meja' => 4,
                'metode_pembayaran' => 'Tunai',
            ])
            ->assertRedirect(route('kasir.pesanan.create'))
            ->assertSessionHasErrors('items');

        $this->assertDatabaseCount('pesanan', 0);
        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertEquals(15, (float) $bahan->fresh()->stok);
    }

    public function test_order_status_cannot_skip_a_stage_and_each_transition_is_logged(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        [$pesanan] = $this->createOrder();

        $this->put(route('kasir.pesanan.status', $pesanan->id_pesanan), [
            'status' => 'Selesai',
        ])->assertSessionHasErrors('status');
        $this->assertSame('Baru', $pesanan->fresh()->status);

        foreach (['Diproses', 'Selesai'] as $status) {
            $this->put(route('kasir.pesanan.status', $pesanan->id_pesanan), [
                'status' => $status,
            ])->assertRedirect(route('kasir.pesanan.show', $pesanan->id_pesanan));
        }

        $this->assertSame('Selesai', $pesanan->fresh()->status);
        $this->assertDatabaseCount('log_status_pesanan', 3);
    }

    public function test_cancellation_restores_the_original_recipe_usage_once(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        [$pesanan, $bahan] = $this->createOrder();
        $this->assertEquals(30, (float) $bahan->fresh()->stok);

        $this->post(route('kasir.pesanan.batal.proses', $pesanan->id_pesanan))
            ->assertRedirect(route('kasir.pesanan.show', $pesanan->id_pesanan));

        $this->assertSame('Dibatalkan', $pesanan->fresh()->status);
        $this->assertEquals(50, (float) $bahan->fresh()->stok);
        $this->assertDatabaseHas('riwayat_stok', [
            'id_bahan' => $bahan->id_bahan,
            'jenis_transaksi' => 'stok_masuk',
            'jumlah' => 20,
        ]);

        $this->post(route('kasir.pesanan.batal.proses', $pesanan->id_pesanan))
            ->assertSessionHasErrors('pesanan');
        $this->assertEquals(50, (float) $bahan->fresh()->stok);
    }

    public function test_new_order_can_be_cancelled_even_when_payment_is_recorded(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        [$pesanan, $bahan] = $this->createOrder();

        $this->post(route('kasir.pesanan.pembayaran.proses', $pesanan->id_pesanan), [
            'uang_diterima' => 50000,
        ]);

        $this->post(route('kasir.pesanan.batal.proses', $pesanan->id_pesanan))
            ->assertRedirect(route('kasir.pesanan.show', $pesanan->id_pesanan));

        $this->assertSame('Dibatalkan', $pesanan->fresh()->status);
        $this->assertEquals(50, (float) $bahan->fresh()->stok);
    }

    public function test_processed_order_cannot_be_cancelled(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        [$pesanan, $bahan] = $this->createOrder();

        $this->put(route('kasir.pesanan.status', $pesanan->id_pesanan), [
            'status' => 'Diproses',
        ]);

        $this->post(route('kasir.pesanan.batal.proses', $pesanan->id_pesanan))
            ->assertSessionHasErrors('pesanan');

        $this->assertSame('Diproses', $pesanan->fresh()->status);
        $this->assertEquals(30, (float) $bahan->fresh()->stok);
    }

    public function test_cash_payment_rejects_short_payment_and_records_change_when_paid(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        [$pesanan] = $this->createOrder();

        $this->post(route('kasir.pesanan.pembayaran.proses', $pesanan->id_pesanan), [
            'uang_diterima' => 100,
        ])->assertSessionHasErrors('uang_diterima');

        $this->assertDatabaseHas('pembayaran', [
            'id_pesanan' => $pesanan->id_pesanan,
            'status' => 'Menunggu',
        ]);

        $this->post(route('kasir.pesanan.pembayaran.proses', $pesanan->id_pesanan), [
            'uang_diterima' => 50000,
        ])->assertRedirect(route('kasir.pesanan.pembayaran', $pesanan->id_pesanan));

        $this->assertDatabaseHas('pembayaran', [
            'id_pesanan' => $pesanan->id_pesanan,
            'status' => 'Lunas',
            'uang_diterima' => 50000,
            'kembalian' => 3800,
        ]);
    }

    public function test_cashier_pages_render_database_orders_and_receipt_values(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
        [$pesanan] = $this->createOrder();

        $this->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertSee('#' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT))
            ->assertDontSee('Kopi Susu Senja');

        $this->get(route('kasir.pesanan.show', $pesanan->id_pesanan))
            ->assertOk()
            ->assertSee('Menu Uji')
            ->assertSee('Rp 46.200')
            ->assertSee('Log perubahan status');

       $this->get(route('kasir.pesanan.pembayaran', $pesanan->id_pesanan))
           ->assertOk()
           ->assertSee('Rp 46.200')
           ->assertSee('Struk pembayaran tersedia setelah pembayaran lunas.');
        $this->get(route('kasir.pesanan.batal', $pesanan->id_pesanan))
            ->assertOk()
            ->assertSee('Stok bahan dikembalikan');
        $this->get(route('kasir.pesanan.create'))
            ->assertOk()
            ->assertSee('Menu Uji');
    }

    private function createOrder(): array
    {
        [$menu, $bahan] = $this->createMenuWithRecipe(stock: 50);

        $this->post(route('kasir.pesanan.store'), [
            'items' => [['id_menu' => $menu->id_menu, 'jumlah' => 2]],
            'nomor_meja' => 4,
            'metode_pembayaran' => 'Tunai',
        ])->assertRedirect();

        return [Pesanan::firstOrFail(), $bahan];
    }

    private function createMenuWithRecipe(int $stock): array
    {
        $menu = Menu::create([
            'nama_menu' => 'Menu Uji',
            'kategori' => 'Kopi',
            'harga' => 20000,
            'status_menu' => 'Tersedia',
        ]);
        $bahan = BahanBaku::create([
            'nama_bahan' => 'Kopi Uji',
            'stok' => $stock,
            'satuan' => 'gram',
            'batas_minimum' => 5,
        ]);
        $resep = $menu->resep()->create([]);
        $resep->detailResep()->create([
            'id_bahan' => $bahan->id_bahan,
            'jumlah_kebutuhan' => 10,
            'satuan' => 'gram',
        ]);

        return [$menu, $bahan];
    }
}
