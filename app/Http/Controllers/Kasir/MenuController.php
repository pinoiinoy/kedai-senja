<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('resep.detailResep.bahanBaku')
            ->orderBy('id_menu', 'desc')
            ->get()
            ->map(fn (Menu $menu): array => [
                'nama' => $menu->nama_menu,
                'harga' => $menu->harga,
                'status' => $this->availabilityStatus($menu),
            ]);

        return view('kasir.menu', compact('menus'));
    }

    private function hasAvailableStock(Menu $menu): bool
    {
        $details = $menu->resep?->detailResep;

        if (!$details || $details->isEmpty()) {
            return false;
        }

        foreach ($details->groupBy('id_bahan') as $requirements) {
            $detail = $requirements->first();
            $bahan = $detail?->bahanBaku;

            if (!$bahan) {
                return false;
            }

            foreach ($requirements as $requirement) {
                if (
                    strtolower(trim((string) $requirement->satuan))
                    !== strtolower(trim((string) $bahan->satuan))
                    || trim((string) $bahan->satuan) === ''
                ) {
                    return false;
                }
            }

            $requiredStock = $requirements->sum(
                fn ($requirement): int => $this->toHundredths($requirement->jumlah_kebutuhan)
            );

            if ($requiredStock <= 0 || $this->toHundredths($bahan->stok) < $requiredStock) {
                return false;
            }
        }

        return true;
    }

    private function availabilityStatus(Menu $menu): string
    {
        if ($menu->status_menu !== 'Tersedia') {
            return 'Tidak Aktif';
        }

        return $this->hasAvailableStock($menu) ? 'Aktif' : 'Habis';
    }

    private function toHundredths(int|float|string $amount): int
    {
        return (int) round((float) $amount * 100);
    }
}
