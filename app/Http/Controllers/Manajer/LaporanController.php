<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pesanan; // O4
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tab' => ['nullable', 'in:penjualan,menipis,margin,jam'], // O4: tambah "jam"
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $tab = $validated['tab'] ?? 'margin';
        $dari = $validated['dari'] ?? now()->startOfMonth()->toDateString();
        $sampai = $validated['sampai'] ?? now()->toDateString();

        $penjualan = collect();
        $bahanMenipis = collect();
        $marginMenu = collect();
        $jamRamai = collect(); // O4

        if ($tab === 'penjualan') {
            $penjualan = DetailPesanan::query()
                // 2f: total penjualan dihitung setelah diskon happy hour
                ->selectRaw('nama_menu, SUM(jumlah) as jumlah_terjual, SUM(subtotal - diskon) as total_penjualan')
                ->whereHas('pesanan', function ($query) use ($dari, $sampai): void {
                    $query->whereNotIn('status', ['Dibatalkan'])
                        ->whereDate('created_at', '>=', $dari)
                        ->whereDate('created_at', '<=', $sampai);
                })
                ->groupBy('nama_menu')
                ->orderBy('nama_menu')
                ->get();
        } elseif ($tab === 'jam') {
            // O4: jumlah pesanan per jam (pesanan dibatalkan tidak dihitung)
            $perJam = Pesanan::query()
                ->where('status', '!=', 'Dibatalkan')
                ->whereDate('created_at', '>=', $dari)
                ->whereDate('created_at', '<=', $sampai)
                ->pluck('created_at')
                ->countBy(fn ($waktu) => (int) $waktu->format('G'));

            $jamRamai = collect(range(0, 23))
                ->map(fn (int $jam): array => [
                    'jam' => $jam,
                    'jumlah' => $perJam->get($jam, 0),
                ])
                ->filter(fn (array $row): bool => $row['jumlah'] > 0)
                ->values();
        } elseif ($tab === 'menipis') {
            $bahanMenipis = BahanBaku::menipis()
                ->denganKebutuhanResep()
                ->orderBy('nama_bahan')
                ->get();
        } else {
            $marginMenu = Menu::with('resep.detailResep.bahanBaku')
                ->orderBy('nama_menu')
                ->get()
                ->map(function (Menu $menu): array {
                    $hpp = 0.0;
                    $details = $menu->resep?->detailResep ?? collect();
                    $hppTersedia = $details->isNotEmpty();

                    foreach ($details as $detail) {
                        $hargaBahan = (float) ($detail->bahanBaku?->harga_per_satuan ?? 0);

                        if (!$detail->bahanBaku || $hargaBahan <= 0) {
                            $hppTersedia = false;
                            continue;
                        }

                        $hpp += (float) $detail->jumlah_kebutuhan * $hargaBahan;
                    }

                    $hargaJual = (float) $menu->harga;

                    return [
                        'menu' => $menu->nama_menu,
                        'harga_jual' => $hargaJual,
                        'hpp' => $hppTersedia ? round($hpp, 2) : null,
                        'margin' => $hppTersedia ? round($hargaJual - $hpp, 2) : null,
                        'jumlah_bahan' => $details->count(),
                    ];
                });
        }

        return view('manajer.laporan', compact(
            'tab',
            'dari',
            'sampai',
            'penjualan',
            'bahanMenipis',
            'marginMenu',
            'jamRamai' // O4
        ));
    }
}