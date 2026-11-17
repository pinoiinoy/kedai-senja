<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;

class PesananController extends Controller
{
    public function create()
    {
        $menus = Menu::with('resep.detailResep.bahanBaku')
            ->orderBy('nama_menu')
            ->get()
            ->map(function (Menu $menu): array {
                $details = $menu->resep?->detailResep;

                $tersedia = $menu->status_menu === 'Tersedia'
                    && $details
                    && $details->isNotEmpty();

                if ($tersedia) {
                    foreach ($details->groupBy('id_bahan') as $requirements) {
                        $bahan = $requirements->first()?->bahanBaku;

                        if (!$bahan) {
                            $tersedia = false;
                            break;
                        }

                        $kebutuhan = $requirements->sum(
                            fn ($detail) => (int) round(
                                (float) $detail->jumlah_kebutuhan * 100
                            )
                        );

                        $stok = (int) round((float) $bahan->stok * 100);

                        if ($stok < $kebutuhan) {
                            $tersedia = false;
                            break;
                        }
                    }
                }

                return [
                    'id' => $menu->id_menu,
                    'nama' => $menu->nama_menu,
                    'harga' => (float) $menu->harga,
                    'tersedia' => $tersedia,
                ];
            });

        return view('kasir.pesanan.create', compact('menus'));
    }
}
