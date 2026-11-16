<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
}
