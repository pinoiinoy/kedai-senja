<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\BahanBaku;
use App\Models\Pesanan;
class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totalBahanBaku = BahanBaku::count();
        $bahanMenipis = BahanBaku::whereColumn(
            'stok',
            '<=',
            'batas_minimum'
        )->count();

        $totalPesanan = Pesanan::count();
        return view('manajer.dashboard', compact(
            'totalMenu',
            'totalBahanBaku',
            'bahanMenipis',
            'totalPesanan'
        ));
    }
    
}
