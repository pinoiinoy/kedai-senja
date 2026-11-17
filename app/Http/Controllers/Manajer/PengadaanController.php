<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use App\Models\RiwayatStok;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengadaanController extends Controller
{
    public function index()
    {
        $pembelian = PembelianBahan::with('supplier')
            ->orderByDesc('tanggal_pembelian')
            ->orderByDesc('id_pembelian')
            ->get();

        return view('manajer.pengadaan.index', compact('pembelian'));
    }

    public function create()
    {
        $supplier = Supplier::orderBy('nama_supplier')->get();
        $bahanBaku = BahanBaku::orderBy('nama_bahan')->get();

        return view('manajer.pengadaan.create', compact('supplier', 'bahanBaku'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_supplier' => ['required', 'integer', 'exists:supplier,id_supplier'],
            'tanggal_pembelian' => ['required', 'date'],
            'catatan_pengajuan' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => [
                'required',
                'integer',
                'distinct',
                'exists:bahan_baku,id_bahan',
            ],
            'items.*.jumlah_dipesan' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'items.*.harga_satuan' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
        ]);

        $pembelian = DB::transaction(function () use ($validated): PembelianBahan {
            $bahanBaku = BahanBaku::query()
                ->whereIn('id_bahan', collect($validated['items'])->pluck('id_bahan'))
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            if ($bahanBaku->count() !== count($validated['items'])) {
                throw ValidationException::withMessages([
                    'items' => 'Salah satu bahan baku sudah tidak tersedia.',
                ]);
            }

            $items = [];
            $total = 0.0;

            foreach ($validated['items'] as $item) {
                $subtotal = round((float) $item['jumlah_dipesan'] * (float) $item['harga_satuan'], 2);

                if (!is_finite($subtotal) || $subtotal > 999999999999.99 - $total) {
                    throw ValidationException::withMessages([
                        'items' => 'Total pengadaan melebihi batas yang dapat disimpan.',
                    ]);
                }

                $total += $subtotal;
                $items[] = [
                    'id_bahan' => $item['id_bahan'],
                    'jumlah_dipesan' => $item['jumlah_dipesan'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $subtotal,
                ];
            }

            $pembelian = PembelianBahan::create([
                'id_supplier' => $validated['id_supplier'],
                'id_manajer' => Auth::id(),
                'tanggal_pembelian' => $validated['tanggal_pembelian'],
                'total_pembelian' => $total,
                'status_pembelian' => 'PO dibuat',
                'catatan_pengajuan' => $validated['catatan_pengajuan'] ?? null,
            ]);

            $pembelian->detailPembelian()->createMany($items);

            return $pembelian;
        }, 3);

        return redirect()
            ->route('manajer.pengadaan.show', $pembelian->id_pembelian)
            ->with('success', 'PO berhasil dicatat.');
    }

    public function show(int $id)
    {
        $pembelian = PembelianBahan::with([
            'supplier',
            'manajer',
            'detailPembelian.bahanBaku',
        ])->findOrFail($id);

        return view('manajer.pengadaan.show', compact('pembelian'));
    }

    public function receive(int $id)
    {
        DB::transaction(function () use ($id): void {
            $pembelian = PembelianBahan::query()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($pembelian->status_pembelian !== 'PO dibuat') {
                throw ValidationException::withMessages([
                    'pembelian' => 'PO hanya dapat diterima satu kali saat statusnya PO dibuat.',
                ]);
            }

            $details = $pembelian->detailPembelian()
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get();
            $materials = BahanBaku::query()
                ->whereIn('id_bahan', $details->pluck('id_bahan'))
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            foreach ($details as $detail) {
                $bahan = $materials->get($detail->id_bahan);

                if (!$bahan) {
                    throw ValidationException::withMessages([
                        'pembelian' => 'Bahan pada PO tidak lagi tersedia.',
                    ]);
                }

                if (
                    (float) $bahan->stok + (float) $detail->jumlah_dipesan
                    > 99999999.99
                ) {
                    throw ValidationException::withMessages([
                        'pembelian' => "Stok {$bahan->nama_bahan} melebihi kapasitas penyimpanan setelah penerimaan PO.",
                    ]);
                }

                $bahan->increment('stok', $detail->jumlah_dipesan, ['updated_at' => now()]);
                $bahan->update([
                    'harga_per_satuan' => $detail->harga_satuan,
                    'harga_diperbarui_pada' => now(),
                ]);

                RiwayatStok::create([
                    'id_bahan' => $bahan->id_bahan,
                    'id_manajer' => Auth::id(),
                    'jenis_transaksi' => 'stok_masuk',
                    'jumlah' => $detail->jumlah_dipesan,
                    'tanggal' => now(),
                    'keterangan' => "Penerimaan PO #{$pembelian->id_pembelian}",
                ]);
            }

            $pembelian->update(['status_pembelian' => 'Barang diterima']);
        }, 3);

        return redirect()
            ->route('manajer.pengadaan.show', $id)
            ->with('success', 'Barang diterima; stok dan riwayat stok telah diperbarui.');
    }

    public function showReturn(int $id)
    {
        $pembelian = PembelianBahan::with('supplier')->findOrFail($id);

        return view('manajer.pengadaan.retur', compact('pembelian'));
    }

    public function markReturned(int $id)
    {
        DB::transaction(function () use ($id): void {
            $pembelian = PembelianBahan::query()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($pembelian->status_pembelian !== 'PO dibuat') {
                throw ValidationException::withMessages([
                    'pembelian' => 'Retur hanya dapat dicatat sebelum stok dari PO diterima.',
                ]);
            }

            $pembelian->update(['status_pembelian' => 'Diretur']);
        }, 3);

        return redirect()
            ->route('manajer.pengadaan.show', $id)
            ->with('success', 'Retur berhasil dicatat; stok tidak berubah.');
    }
}
