<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\CatatanRestok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CatatanRestokController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_bahan' => ['required', 'integer', 'exists:bahan_baku,id_bahan'],
            'catatan' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $bahan = BahanBaku::query()
                ->lockForUpdate()
                ->findOrFail($validated['id_bahan']);

            if ((float) $bahan->stok > (float) $bahan->batas_minimum) {
                throw ValidationException::withMessages([
                    'id_bahan' => 'Catatan restok hanya dapat dibuat untuk bahan yang stoknya menipis.',
                ]);
            }

            CatatanRestok::create([
                'id_bahan' => $validated['id_bahan'],
                'id_manajer' => Auth::id(),
                'catatan' => $validated['catatan'],
            ]);
        });

        return redirect()
            ->route('manajer.dashboard')
            ->with('success', 'Catatan restok berhasil disimpan.');
    }
}
