<?php

namespace App\Http\Controllers\Manajer;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\CatatanRestok;
use App\Models\DetailPembelianBahan;
use App\Models\DetailPenggunaanBahan;
use App\Models\DetailResep;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BahanBakuController extends Controller
{
    public function index()
    {
        $bahanBaku = BahanBaku::orderBy('id_bahan', 'desc')->get();

        return view('manajer.bahan-baku.index', compact('bahanBaku'));
    }

    public function sinkronisasiHargaSupplier()
    {
        $url = env('LAYANAN_URL', 'https://ukksmkn1katapang.next-it.co.id/kafe') . '/harga-bahan';
        $apiKey = env('LAYANAN_API_KEY', 'lVWMc6V2SXhkeXjRMioax61WUuRhy2VW');

        try {
            // Melakukan request GET ke layanan supplier dengan header X-API-Key dan timeout 5 detik
            $response = Http::withHeaders([
                'X-API-Key' => $apiKey,
            ])->timeout(5)->get($url);

            // Jika berhasil (Status 200)
            if ($response->successful()) {
                $result = $response->json();
                $tanggalPembaruan = $result['diperbarui'] ?? now();
                $dataBahan = $result['data'] ?? [];

                DB::transaction(function () use ($dataBahan, $tanggalPembaruan) {
                    foreach ($dataBahan as $item) {
                        // Update berdasarkan kecocokan nama bahan di database lokal
                        BahanBaku::where('nama_bahan', 'LIKE', '%' . $item['nama'] . '%')
                            ->update([
                                'harga_per_satuan' => $item['harga_per_satuan'],
                                'satuan' => $item['satuan_dasar'],
                                'harga_diperbarui_pada' => $tanggalPembaruan,
                            ]);
                    }
                });

                return redirect()
                    ->route('manajer.bahan-baku.index')
                    ->with('success', 'Harga bahan baku berhasil disinkronkan dengan Supplier.');
            }

            // Jika status 401 atau error lain dari server, jalankan fallback
            return $this->handleFallbackSupplier('API key tidak valid atau akses ditolak oleh server.');

        } catch (\Exception $e) {
            // Jika koneksi timeout atau layanan mati, jalankan fallback
            return $this->handleFallbackSupplier($e->getMessage());
        }
    }

    private function handleFallbackSupplier(string $pesanError)
    {
        // Perilaku fallback Varian C: Sistem tetap berfungsi menggunakan harga terakhir yang tersimpan
        Log::warning('Layanan Supplier Kafe tidak tersedia: ' . $pesanError);

        return redirect()
            ->route('manajer.bahan-baku.index')
            ->with('warning', 'Layanan supplier tidak tersedia. Sistem menggunakan harga terakhir yang tersimpan.');
    }

    public function create()
    {
        return view('manajer.bahan-baku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0|max:99999999.99',
            'satuan' => 'required|string|max:255',
            'batas_minimum' => 'required|numeric|min:0|max:99999999.99',
            'harga_per_satuan' => 'required|numeric|min:0|max:9999999999.99',
        ]);

        $this->ensureUniqueName($validated['nama_bahan']);

        DB::transaction(function () use ($validated) {
            $bahan = BahanBaku::create([
                'nama_bahan' => $validated['nama_bahan'],
                'stok' => $validated['stok'],
                'satuan' => $validated['satuan'],
                'batas_minimum' => $validated['batas_minimum'],
                'harga_per_satuan' => $validated['harga_per_satuan'],
                'harga_diperbarui_pada' => (float) $validated['harga_per_satuan'] > 0 ? now() : null,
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
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0|max:99999999.99',
            'satuan' => 'required|string|max:255',
            'batas_minimum' => 'required|numeric|min:0|max:99999999.99',
            'harga_per_satuan' => 'required|numeric|min:0|max:9999999999.99',
        ]);

        $this->ensureUniqueName($validated['nama_bahan'], $id);

        DB::transaction(function () use ($id, $validated) {
            $bahan = BahanBaku::query()->lockForUpdate()->findOrFail($id);
            if (
                $bahan->satuan !== $validated['satuan']
                && DetailResep::where('id_bahan', $bahan->id_bahan)->exists()
            ) {
                throw ValidationException::withMessages([
                    'satuan' => 'Satuan tidak dapat diubah selama bahan ini digunakan pada resep. Perbarui resep dengan konversi yang benar terlebih dahulu.',
                ]);
            }

            $selisih = round((float) $validated['stok'] - (float) $bahan->stok, 2);
            $hargaBerubah = (float) $validated['harga_per_satuan']
                !== (float) $bahan->harga_per_satuan;

            $bahan->update([
                ...$validated,
                'harga_diperbarui_pada' => $hargaBerubah
                    ? now()
                    : $bahan->harga_diperbarui_pada,
            ]);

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

    private function ensureUniqueName(string $name, ?int $ignoreId = null): void
    {
        $normalize = static fn (string $value): string => mb_strtolower(
            preg_replace('/\s+/', ' ', trim($value)) ?? ''
        );
        $normalizedName = $normalize($name);

        $existingNames = BahanBaku::query()
            ->when($ignoreId !== null, fn ($query) => $query->where('id_bahan', '!=', $ignoreId))
            ->pluck('nama_bahan');

        foreach ($existingNames as $existingName) {
            if ($normalize($existingName) === $normalizedName) {
                throw ValidationException::withMessages([
                    'nama_bahan' => 'Nama bahan baku tersebut sudah terdaftar.',
                ]);
            }
        }
    }

    public function destroy($id)
    {
        $bahan = BahanBaku::findOrFail($id);

        $memilikiRiwayat = RiwayatStok::where('id_bahan', $bahan->id_bahan)->exists()
            || DetailResep::where('id_bahan', $bahan->id_bahan)->exists()
            || DetailPenggunaanBahan::where('id_bahan', $bahan->id_bahan)->exists()
            || DetailPembelianBahan::where('id_bahan', $bahan->id_bahan)->exists()
            || CatatanRestok::where('id_bahan', $bahan->id_bahan)->exists();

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