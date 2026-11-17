<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\BahanBaku;
use App\Models\CatatanRestok;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totalBahanBaku = BahanBaku::count();

        // Menghitung jumlah bahan baku yang stoknya menipis
        $bahanMenipis = BahanBaku::whereColumn(
            'stok',
            '<=',
            'batas_minimum'
        )->count();

        // Mengambil daftar bahan baku yang stoknya menipis
        $daftarBahanMenipis = BahanBaku::whereColumn(
            'stok',
            '<=',
            'batas_minimum'
        )->orderBy('nama_bahan')->get();

        $totalPesanan = Pesanan::count();
        $catatanRestok = CatatanRestok::with('bahanBaku')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('manajer.dashboard', compact(
            'totalMenu',
            'totalBahanBaku',
            'bahanMenipis',
            'totalPesanan',
            'daftarBahanMenipis',
            'catatanRestok'
        ));
    }
}
