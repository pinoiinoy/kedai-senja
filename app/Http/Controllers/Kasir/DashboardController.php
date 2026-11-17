<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private const ORDER_STATUSES = [
        'Baru',
        'Diproses',
        'Siap diambil',
        'Selesai',
        'Dibatalkan',
    ];

    public function index(Request $request)
    {
        $requestedStatus = $request->query('status', 'Baru');
        $status = in_array($requestedStatus, self::ORDER_STATUSES, true)
            ? $requestedStatus
            : 'Baru';

        $pesanan = Pesanan::with('pembayaran')
            ->where('status', $status)
            ->orderByDesc('created_at')
            ->get();

        return view('kasir.dashboard', compact('pesanan', 'status'));
    }
}
