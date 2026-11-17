<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResepController extends Controller
{
    public function edit(Menu $menu)
    {
        $resep = $menu->resep()->with('detailResep')->first();
        $bahanBaku = BahanBaku::orderBy('nama_bahan')->get();

        return view('manajer.menu.resep', compact('menu', 'resep', 'bahanBaku'));
    }

    public function store(Request $request, Menu $menu)
    {
        $validated = $this->validateBahan($request);

        $resep = DB::transaction(function () use ($menu, $validated) {
            $menu = Menu::query()->lockForUpdate()->findOrFail($menu->id_menu);

            if ($menu->resep()->exists()) {
                return null;
            }

            $resep = $menu->resep()->create([]);
            $this->replaceDetailResep($resep, $validated['bahan']);

            return $resep;
        });

        if ($resep === null) {
            return redirect()
                ->route('manajer.menu.resep.edit', $menu->id_menu)
                ->with('error', 'Menu ini sudah memiliki formula resep.');
        }

        return redirect()
            ->route('manajer.menu.index')
            ->with('success', 'Formula resep berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $resep = $menu->resep()->firstOrFail();
        $validated = $this->validateBahan($request);

        DB::transaction(function () use ($resep, $validated) {
            $this->replaceDetailResep($resep, $validated['bahan']);
        });

        return redirect()
            ->route('manajer.menu.index')
            ->with('success', 'Formula resep berhasil diperbarui.');
    }

    private function validateBahan(Request $request): array
    {
        return $request->validate([
            'bahan' => ['required', 'array', 'min:1'],
            'bahan.*.id_bahan' => [
                'required',
                'integer',
                'distinct',
                'exists:bahan_baku,id_bahan',
            ],
            'bahan.*.jumlah_kebutuhan' => ['required', 'numeric', 'gt:0'],
        ]);
    }

    private function replaceDetailResep(Resep $resep, array $barisBahan): void
    {
        $bahanBaku = BahanBaku::whereIn(
            'id_bahan',
            collect($barisBahan)->pluck('id_bahan')
        )->get()->keyBy('id_bahan');

        if ($bahanBaku->count() !== count($barisBahan)) {
            throw ValidationException::withMessages([
                'bahan' => 'Salah satu bahan baku sudah tidak tersedia.',
            ]);
        }

        $resep->detailResep()->delete();

        foreach ($barisBahan as $baris) {
            $bahan = $bahanBaku->get($baris['id_bahan']);

            $resep->detailResep()->create([
                'id_bahan' => $bahan->id_bahan,
                'jumlah_kebutuhan' => $baris['jumlah_kebutuhan'],
                'satuan' => $bahan->satuan,
            ]);
        }
    }
}
