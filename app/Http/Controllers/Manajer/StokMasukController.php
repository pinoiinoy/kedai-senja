<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        $bahanBaku = BahanBaku::orderBy('nama_bahan')->get();
        $riwayat = RiwayatStok::with('bahanBaku')
            ->where('jenis_transaksi', 'stok_masuk')
            ->orderByDesc('tanggal')
            ->limit(100)
            ->get();

        return view('manajer.stok-masuk', compact('bahanBaku', 'riwayat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_bahan' => ['required', 'integer', 'exists:bahan_baku,id_bahan'],
            'jumlah' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'tanggal' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated): void {
            $bahan = BahanBaku::query()
                ->lockForUpdate()
                ->findOrFail($validated['id_bahan']);

            $bahan->increment('stok', $validated['jumlah'], ['updated_at' => now()]);

            RiwayatStok::create([
                'id_bahan' => $bahan->id_bahan,
                'id_manajer' => Auth::id(),
                'jenis_transaksi' => 'stok_masuk',
                'jumlah' => $validated['jumlah'],
                'tanggal' => $validated['tanggal'],
                'keterangan' => 'Pencatatan stok masuk oleh manajer',
            ]);
        });

        return redirect()
            ->route('manajer.stok-masuk')
            ->with('success', 'Stok masuk berhasil dicatat.');
    }
}
