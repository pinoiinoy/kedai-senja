<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::orderBy('nama_supplier')->get();

        return view('manajer.supplier.index', compact('supplier'));
    }

    public function create()
    {
        return view('manajer.supplier.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatedSupplier($request);
        $this->ensureUniqueName($validated['nama_supplier']);
        Supplier::create($validated);

        return Redirect::route('manajer.supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $supplier = Supplier::findOrFail($id);

        return view('manajer.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, int $id)
    {
        $supplier = Supplier::findOrFail($id);
        $validated = $this->validatedSupplier($request);
        $this->ensureUniqueName($validated['nama_supplier'], $id);
        $supplier->update($validated);

        return Redirect::route('manajer.supplier.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $supplier = Supplier::withCount('pembelianBahan')->findOrFail($id);

        if ($supplier->pembelian_bahan_count > 0) {
            return Redirect::route('manajer.supplier.index')
                ->with('error', 'Supplier tidak dapat dihapus karena sudah digunakan pada PO.');
        }

        $supplier->delete();

        return Redirect::route('manajer.supplier.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }

    private function validatedSupplier(Request $request): array
    {
        return $request->validate([
            'nama_supplier' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:50'],
            'alamat' => ['required', 'string', 'max:2000'],
        ]);
    }

    private function ensureUniqueName(string $name, ?int $ignoreId = null): void
    {
        $normalize = static fn (string $value): string => mb_strtolower(
            preg_replace('/\s+/', ' ', trim($value)) ?? ''
        );
        $existingNames = Supplier::query()
            ->when($ignoreId !== null, fn ($query) => $query->where('id_supplier', '!=', $ignoreId))
            ->pluck('nama_supplier');

        foreach ($existingNames as $existingName) {
            if ($normalize($existingName) === $normalize($name)) {
                throw ValidationException::withMessages([
                    'nama_supplier' => 'Nama supplier tersebut sudah terdaftar.',
                ]);
            }
        }
    }
}
