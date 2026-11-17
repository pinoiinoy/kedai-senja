<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BahanBakuController extends Controller
{
    public function index()
    {
        $bahanBaku = BahanBaku::orderBy('id_bahan', 'desc')->get();

        return view('manajer.bahan-baku.index', compact('bahanBaku'));
    }

    public function create()
    {
        return view('manajer.bahan-baku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:255',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $bahan = BahanBaku::create([
                'nama_bahan' => $validated['nama_bahan'],
                'stok' => $validated['stok'],
                'satuan' => $validated['satuan'],
                'batas_minimum' => $validated['batas_minimum'],
            ]);

            RiwayatStok::create([
                'id_bahan' => $bahan->id_bahan,
                'id_manajer' => Auth::id(),
                'jenis_transaksi' => 'stok_awal',
                'jumlah' => $validated['stok'],
                'tanggal' => now(),
                'keterangan' => 'Pencatatan stok awal bahan baku',
            ]);
        });

        return redirect()
            ->route('manajer.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        return view('manajer.bahan-baku.edit', compact('bahan'));
    }

    public function update(Request $request, $id)
    {
        // Mengambil data bahan baku.
        $bahan = BahanBaku::findOrFail($id);

        // Validasi data dari form.
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:255',
            'batas_minimum' => 'required|numeric|min:0',
        ]);

        // Menyimpan stok sebelum diperbarui.
        $stokLama = (float) $bahan->stok;
        $stokBaru = (float) $validated['stok'];

        // Menghitung selisih stok.
        $selisih = round($stokBaru - $stokLama, 2);

        // Memperbarui bahan dan mencatat riwayat.
        DB::transaction(function () use ($bahan, $validated, $selisih) {
            $bahan->update($validated);

            // Jika stok berubah, buat riwayat stok.
            if ($selisih != 0) {
                RiwayatStok::create([
                    'id_bahan' => $bahan->id_bahan,
                    'id_manajer' => Auth::id(),
                    'jenis_transaksi' => $selisih > 0
                        ? 'stok_masuk'
                        : 'stok_keluar',
                    'jumlah' => abs($selisih),
                    'tanggal' => now(),
                    'keterangan' => 'Penyesuaian stok melalui edit bahan baku',
                ]);
            }
        });

        return redirect()
            ->route('manajer.bahan-baku.index')
            ->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        $memilikiRiwayat = RiwayatStok::where(
            'id_bahan',
            $bahan->id_bahan
        )->exists();

        if ($memilikiRiwayat) {
            return redirect()
                ->route('manajer.bahan-baku.index')
                ->with(
                    'error',
                    'Bahan baku tidak dapat dihapus karena sudah memiliki riwayat stok.'
                );
        }

        $bahan->delete();

        return redirect()
            ->route('manajer.bahan-baku.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }
}
