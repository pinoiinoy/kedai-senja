<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\Resep;
use App\Models\RiwayatStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function create(Request $request)
    {
        $menus = Menu::with('resep.detailResep.bahanBaku')
            ->orderBy('nama_menu')
            ->get()
            ->map(function (Menu $menu): array {
                $details = $menu->resep?->detailResep;

                // $large = false untuk Reguler, true untuk Large
                $cek = function (bool $large) use ($menu, $details): bool {
                    if ($menu->status_menu !== 'Tersedia' || !$details || $details->isEmpty()) {
                        return false;
                    }

                    foreach ($details->groupBy('id_bahan') as $requirements) {
                        $bahan = $requirements->first()?->bahanBaku;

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

                        $kebutuhan = $requirements->sum(
                            fn ($detail) => Pesanan::takaranHundredths(
                                $detail->jumlah_kebutuhan,
                                $detail->satuan,
                                $large
                            )
                        );

                        $stok = (int) round((float) $bahan->stok * 100);

                        if ($kebutuhan <= 0 || $stok < $kebutuhan) {
                            return false;
                        }
                    }

                    return true;
                };

                return [
                    'id' => $menu->id_menu,
                    'nama' => $menu->nama_menu,
                    'kategori' => $menu->kategori,
                    'harga' => (float) $menu->harga,
                    'tersedia' => $cek(false),
                    'tersedia_large' => $menu->kategori === 'Minuman' && $cek(true),
                ];
            });

        $previousItems = collect($request->old('items', []))
            ->filter(fn ($item): bool => is_array($item))
            ->map(function (array $item): ?array {
                $id = filter_var($item['id_menu'] ?? null, FILTER_VALIDATE_INT);
                $jumlah = filter_var($item['jumlah'] ?? null, FILTER_VALIDATE_INT);

                if ($id === false || $jumlah === false || $id < 1 || $jumlah < 1) {
                    return null;
                }

                $ukuran = ($item['ukuran'] ?? 'Reguler') === 'Large' ? 'Large' : 'Reguler';

                return ['id' => $id, 'jumlah' => $jumlah, 'ukuran' => $ukuran];
            })
            ->filter()
            ->values()
            ->all();

        $happyHour = Pesanan::happyHourAktif();

        return view('kasir.pesanan.create', compact('menus', 'previousItems', 'happyHour'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'array'],
            'items.*.id_menu' => ['required', 'integer', 'exists:menu,id_menu'],
            'items.*.ukuran' => ['nullable', 'in:Reguler,Large'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'nomor_meja' => ['required', 'integer', 'between:1,10'],
            'metode_pembayaran' => ['required', 'in:Tunai,QRIS'],
        ], [
            'items.required' => 'Pilih minimal satu menu untuk dipesan.',
            'items.min' => 'Pilih minimal satu menu untuk dipesan.',
            'items.*.id_menu.required' => 'Menu pesanan harus dipilih.',
            'items.*.id_menu.exists' => 'Salah satu menu sudah tidak tersedia.',
            'items.*.ukuran.in' => 'Ukuran harus Reguler atau Large.',
            'items.*.jumlah.required' => 'Jumlah setiap menu harus diisi.',
            'items.*.jumlah.integer' => 'Jumlah menu harus berupa bilangan bulat.',
            'items.*.jumlah.min' => 'Jumlah menu minimal satu.',
            'nomor_meja.required' => 'Nomor meja harus dipilih.',
            'nomor_meja.between' => 'Nomor meja harus berada antara 1 dan 10.',
            'metode_pembayaran.required' => 'Metode pembayaran harus dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran harus Tunai atau QRIS.',
        ]);

        $pesanan = DB::transaction(function () use ($validated) {
            // Menu + ukuran yang sama digabung menjadi satu baris
            $items = collect($validated['items'])
                ->map(fn (array $item): array => [
                    'id_menu' => (int) $item['id_menu'],
                    'ukuran' => $item['ukuran'] ?? 'Reguler',
                    'jumlah' => (int) $item['jumlah'],
                ])
                ->groupBy(fn (array $item): string => $item['id_menu'] . '|' . $item['ukuran'])
                ->map(fn ($group): array => [
                    'id_menu' => $group->first()['id_menu'],
                    'ukuran' => $group->first()['ukuran'],
                    'jumlah' => $group->sum('jumlah'),
                ])
                ->values();

            $menuIds = $items->pluck('id_menu')->unique()->sort()->values();

            $menus = Menu::query()
                ->whereIn('id_menu', $menuIds)
                ->orderBy('id_menu')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_menu');

            if ($menus->count() !== $menuIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Salah satu menu sudah tidak tersedia.',
                ]);
            }

            $recipes = Resep::query()
                ->whereIn('id_menu', $menuIds)
                ->orderBy('id_resep')
                ->lockForUpdate()
                ->get();

            $recipesByMenu = $recipes->groupBy('id_menu');

            foreach ($menuIds as $menuId) {
                if ($recipesByMenu->get($menuId, collect())->count() > 1) {
                    $menu = $menus->get($menuId);

                    throw ValidationException::withMessages([
                        'items' => "Menu {$menu->nama_menu} memiliki lebih dari satu resep. Periksa data resep sebelum memesan.",
                    ]);
                }
            }

            $recipes = $recipes->keyBy('id_menu');

            $recipeDetails = DetailResep::query()
                ->whereIn('id_resep', $recipes->pluck('id_resep'))
                ->orderBy('id_detail_resep')
                ->lockForUpdate()
                ->get();

            $detailsByRecipe = $recipeDetails->groupBy('id_resep');

            $ingredientIds = $recipeDetails
                ->pluck('id_bahan')
                ->unique()
                ->sort()
                ->values();

            $bahanBaku = BahanBaku::query()
                ->whereIn('id_bahan', $ingredientIds)
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            $requiredHundredths = [];

            foreach ($items as $index => $item) {
                $menu = $menus->get($item['id_menu']);

                if ($menu->status_menu !== 'Tersedia') {
                    throw ValidationException::withMessages([
                        "items.{$index}.id_menu" => "Menu {$menu->nama_menu} tidak tersedia.",
                    ]);
                }

                if ($item['ukuran'] === 'Large' && $menu->kategori !== 'Minuman') {
                    throw ValidationException::withMessages([
                        "items.{$index}.ukuran" => "Ukuran Large hanya untuk kategori Minuman ({$menu->nama_menu}).",
                    ]);
                }

                $recipe = $recipes->get($menu->id_menu);

                $details = $recipe
                    ? $detailsByRecipe->get($recipe->id_resep, collect())
                    : collect();

                if ($details->isEmpty()) {
                    throw ValidationException::withMessages([
                        "items.{$index}.id_menu" => "Menu {$menu->nama_menu} belum memiliki resep yang lengkap.",
                    ]);
                }

                foreach ($details as $detail) {
                    $bahan = $bahanBaku->get($detail->id_bahan);

                    if (!$bahan) {
                        throw ValidationException::withMessages([
                            "items.{$index}.id_menu" => "Bahan pada resep {$menu->nama_menu} sudah tidak tersedia.",
                        ]);
                    }

                    $satuanResep = strtolower(trim((string) $detail->satuan));
                    $satuanBahan = strtolower(trim((string) $bahan->satuan));

                    if (
                        $satuanResep === '' ||
                        $satuanBahan === '' ||
                        $satuanResep !== $satuanBahan
                    ) {
                        throw ValidationException::withMessages([
                            "items.{$index}.id_menu" => "Satuan resep {$menu->nama_menu} untuk {$bahan->nama_bahan} tidak cocok dengan satuan stok. Periksa resep sebelum memesan.",
                        ]);
                    }

                    // Large: takaran g dan ml dikali 1,5; pcs tidak berubah
                    $perServingHundredths = Pesanan::takaranHundredths(
                        $detail->jumlah_kebutuhan,
                        $detail->satuan,
                        $item['ukuran'] === 'Large'
                    );

                    if ($perServingHundredths <= 0) {
                        throw ValidationException::withMessages([
                            "items.{$index}.id_menu" => "Jumlah kebutuhan {$bahan->nama_bahan} pada resep {$menu->nama_menu} tidak valid.",
                        ]);
                    }

                    if ($perServingHundredths > intdiv(PHP_INT_MAX, $item['jumlah'])) {
                        throw ValidationException::withMessages([
                            "items.{$index}.jumlah" => "Jumlah pesanan {$menu->nama_menu} terlalu besar untuk dihitung dengan aman.",
                        ]);
                    }

                    $lineNeed = $perServingHundredths * $item['jumlah'];
                    $currentNeed = $requiredHundredths[$bahan->id_bahan] ?? 0;

                    if ($lineNeed > PHP_INT_MAX - $currentNeed) {
                        throw ValidationException::withMessages([
                            "items.{$index}.jumlah" => 'Total kebutuhan bahan terlalu besar untuk dihitung dengan aman.',
                        ]);
                    }

                    $requiredHundredths[$bahan->id_bahan] = $currentNeed + $lineNeed;
                }
            }

            $formatQuantity = static fn (int $hundredths): string => number_format(
                $hundredths / 100,
                2,
                ',',
                '.'
            );

            $stockErrors = [];

            foreach ($requiredHundredths as $idBahan => $required) {
                $bahan = $bahanBaku->get($idBahan);
                $available = (int) round((float) $bahan->stok * 100);

                if ($available < $required) {
                    $stockErrors[] = "{$bahan->nama_bahan}: perlu {$formatQuantity($required)} {$bahan->satuan}, stok tersedia {$formatQuantity($available)} {$bahan->satuan}.";
                }
            }

            if ($stockErrors !== []) {
                throw ValidationException::withMessages([
                    'items' => 'Stok bahan baku tidak mencukupi. ' . implode(' ', $stockErrors),
                ]);
            }

            $happyHour = Pesanan::happyHourAktif();
            $detailRows = [];
            $subtotal = 0.0;
            $totalDiskon = 0.0;
            $maximumMoney = 9999999999.99;

            foreach ($items as $index => $item) {
                $menu = $menus->get($item['id_menu']);
                $hargaSatuan = (float) $menu->harga
                    + ($item['ukuran'] === 'Large' ? Pesanan::TAMBAHAN_HARGA_LARGE : 0);
                $subtotalDetail = round($hargaSatuan * $item['jumlah'], 2);

                if (
                    !is_finite($subtotalDetail) ||
                    $hargaSatuan < 0 ||
                    $subtotalDetail > $maximumMoney
                ) {
                    throw ValidationException::withMessages([
                        "items.{$index}.jumlah" => "Nilai pesanan {$menu->nama_menu} melebihi batas yang dapat disimpan.",
                    ]);
                }

                // Happy hour: diskon 20% hanya untuk kategori Minuman
                $diskonDetail = ($happyHour && $menu->kategori === 'Minuman')
                    ? round($subtotalDetail * 0.20, 2)
                    : 0.0;

                $subtotal = round($subtotal + $subtotalDetail, 2);
                $totalDiskon = round($totalDiskon + $diskonDetail, 2);

                $detailRows[] = [
                    'id_menu' => $menu->id_menu,
                    'nama_menu' => $menu->nama_menu,
                    'ukuran' => $item['ukuran'],
                    'harga_satuan' => $hargaSatuan,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $subtotalDetail,
                    'diskon' => $diskonDetail,
                ];
            }

            // Service dan pajak dihitung dari subtotal SETELAH diskon
            $subtotalSetelahDiskon = $subtotal - $totalDiskon;
            $biayaLayanan = round($subtotalSetelahDiskon * 0.05);
            $pajak = round(($subtotalSetelahDiskon + $biayaLayanan) * 0.10);
            $total = $subtotalSetelahDiskon + $biayaLayanan + $pajak;

            if (!is_finite($total) || $total > $maximumMoney) {
                throw ValidationException::withMessages([
                    'items' => 'Total pesanan melebihi batas yang dapat disimpan.',
                ]);
            }

            $pesanan = Pesanan::create([
                'id_user' => Auth::id(),
                'nomor_meja' => $validated['nomor_meja'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status' => 'Baru',
                'subtotal' => $subtotal,
                'diskon' => $totalDiskon,
                'biaya_layanan' => $biayaLayanan,
                'pajak' => $pajak,
                'total' => $total,
            ]);

            $pesanan->pembayaran()->create([
                'metode' => $validated['metode_pembayaran'],
                'status' => 'Menunggu',
                'jumlah_tagihan' => $total,
            ]);

            $pesanan->logStatus()->create([
                'status_sebelum' => null,
                'status_sesudah' => 'Baru',
                'id_user' => Auth::id(),
                'waktu' => now(),
            ]);

            foreach ($detailRows as $detailRow) {
                $pesanan->detailPesanan()->create($detailRow);
            }

            foreach ($requiredHundredths as $idBahan => $required) {
                $jumlahKeluar = number_format($required / 100, 2, '.', '');
                $bahan = $bahanBaku->get($idBahan);

                $updated = BahanBaku::query()
                    ->where('id_bahan', $idBahan)
                    ->where('stok', '>=', $jumlahKeluar)
                    ->decrement('stok', $jumlahKeluar, [
                        'updated_at' => now(),
                    ]);

                if ($updated !== 1) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok bahan baku berubah saat pesanan diproses. Silakan periksa stok dan coba lagi.',
                    ]);
                }

                $pesanan->detailPenggunaanBahan()->create([
                    'id_bahan' => $idBahan,
                    'jumlah' => $jumlahKeluar,
                    'satuan' => $bahan->satuan,
                ]);

                RiwayatStok::create([
                    'id_bahan' => $idBahan,
                    'id_manajer' => null,
                    'id_kasir' => Auth::id(),
                    'jenis_transaksi' => 'stok_keluar',
                    'jumlah' => $jumlahKeluar,
                    'tanggal' => now(),
                    'keterangan' => "Penggunaan stok untuk pesanan #{$pesanan->id_pesanan}",
                ]);
            }

            return $pesanan;
        }, 3);

        return redirect()
            ->route('kasir.pesanan.show', $pesanan->id_pesanan)
            ->with('success', 'Pesanan berhasil disimpan.');
    }

    public function show(int $id)
    {
        $pesanan = Pesanan::with([
            'detailPesanan',
            'logStatus.user',
            'pembayaran',
        ])->findOrFail($id);

        return view('kasir.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Diproses,Selesai'],
        ]);

        DB::transaction(function () use ($validated, $id): void {
            $pesanan = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($id);

            $nextStatus = [
                'Baru' => 'Diproses',
                'Diproses' => 'Selesai',
            ][$pesanan->status] ?? null;

            if ($nextStatus !== $validated['status']) {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan hanya dapat dilanjutkan satu tahap pada satu waktu.',
                ]);
            }

            $previousStatus = $pesanan->status;
            $pesanan->update(['status' => $nextStatus]);
            $pesanan->logStatus()->create([
                'status_sebelum' => $previousStatus,
                'status_sesudah' => $nextStatus,
                'id_user' => Auth::id(),
                'waktu' => now(),
            ]);
        });

        return redirect()
            ->route('kasir.pesanan.show', $id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function showCancellation(int $id)
    {
        $pesanan = Pesanan::with('pembayaran')->findOrFail($id);

        return view('kasir.pesanan.batal', compact('pesanan'));
    }

    public function cancel(int $id)
    {
        DB::transaction(function () use ($id): void {
            $pesanan = Pesanan::query()
                ->with('pembayaran')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($pesanan->status !== 'Baru') {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan hanya dapat dibatalkan saat statusnya Baru.',
                ]);
            }

            $penggunaan = $pesanan->detailPenggunaanBahan()
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get();

            if ($penggunaan->isEmpty() && $pesanan->detailPesanan()->exists()) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Data penggunaan stok pesanan lama tidak tersedia; pembatalan otomatis ditolak agar stok tidak salah.',
                ]);
            }

            foreach ($penggunaan as $item) {
                BahanBaku::query()
                    ->where('id_bahan', $item->id_bahan)
                    ->increment('stok', $item->jumlah, ['updated_at' => now()]);

                RiwayatStok::create([
                    'id_bahan' => $item->id_bahan,
                    'id_manajer' => null,
                    'id_kasir' => Auth::id(),
                    'jenis_transaksi' => 'stok_masuk',
                    'jumlah' => $item->jumlah,
                    'tanggal' => now(),
                    'keterangan' => "Pengembalian stok pesanan #{$pesanan->id_pesanan} yang dibatalkan",
                ]);
            }

            $previousStatus = $pesanan->status;
            $pesanan->update(['status' => 'Dibatalkan']);
            $pesanan->pembayaran?->update(['status' => 'Dibatalkan']);
            $pesanan->logStatus()->create([
                'status_sebelum' => $previousStatus,
                'status_sesudah' => 'Dibatalkan',
                'id_user' => Auth::id(),
                'waktu' => now(),
            ]);
        }, 3);

        return redirect()
            ->route('kasir.pesanan.show', $id)
            ->with('success', 'Pesanan dibatalkan dan stok bahan telah dikembalikan.');
    }

    public function showPayment(int $id)
    {
       $pesanan = Pesanan::with(['detailPesanan', 'pembayaran.kasir'])->findOrFail($id);

        return view('kasir.pesanan.pembayaran', compact('pesanan'));
    }

    public function processPayment(Request $request, int $id)
    {
        $pesanan = Pesanan::with('pembayaran')->findOrFail($id);
        $rules = $pesanan->metode_pembayaran === 'Tunai'
            ? ['uang_diterima' => ['required', 'numeric', 'min:0']]
            : [];
        $validated = $request->validate($rules);

        DB::transaction(function () use ($id, $validated): void {
            $pesanan = Pesanan::query()
                ->with('pembayaran')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($pesanan->status === 'Dibatalkan') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pesanan yang dibatalkan tidak dapat dibayar.',
                ]);
            }

            $pembayaran = $pesanan->pembayaran;

            if (!$pembayaran || $pembayaran->status === 'Lunas') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pembayaran tidak ditemukan atau sudah lunas.',
                ]);
            }

            $uangDiterima = $pesanan->metode_pembayaran === 'Tunai'
                ? (float) $validated['uang_diterima']
                : (float) $pembayaran->jumlah_tagihan;

            if ($uangDiterima < (float) $pembayaran->jumlah_tagihan) {
                throw ValidationException::withMessages([
                    'uang_diterima' => 'Uang yang diterima kurang dari total tagihan.',
                ]);
            }

            $pembayaran->update([
                'id_kasir' => Auth::id(),
                'status' => 'Lunas',
                'uang_diterima' => $uangDiterima,
                'kembalian' => max(0, $uangDiterima - (float) $pembayaran->jumlah_tagihan),
                'dibayar_pada' => now(),
            ]);
        }, 3);

        return redirect()
            ->route('kasir.pesanan.pembayaran', $id)
            ->with('success', $pesanan->metode_pembayaran === 'QRIS'
                ? 'Pembayaran QRIS tercatat setelah dikonfirmasi secara manual oleh kasir.'
                : 'Pembayaran tunai berhasil dicatat.');
    }
}
