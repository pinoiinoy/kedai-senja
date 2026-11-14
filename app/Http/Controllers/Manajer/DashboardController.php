<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman Dashboard Manajer.
     */
    public function index()
    {
        // Menampilkan halaman dashboard manajer
        return view('manajer.dashboard');
    }
    
}
