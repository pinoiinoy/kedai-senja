<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('resep.detailResep.bahanBaku')
            ->orderBy('id_menu', 'desc')
            ->get();

        return view('manajer.menu.index', compact('menus'));
    }

    // Menampilkan formulir tambah menu.
    public function create()
    {
        return view('manajer.menu.create');
    }

    // Menyimpan menu baru.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status_menu' => ['required', 'in:Tersedia,Tidak Tersedia'],
        ]);

        Menu::create($validated);

        return redirect()
            ->route('manajer.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Menampilkan formulir edit menu.
    public function edit(Menu $menu)
    {
        return view('manajer.menu.edit', compact('menu'));
    }

    // Memperbarui data menu.
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status_menu' => ['required', 'in:Tersedia,Tidak Tersedia'],
        ]);

        $menu->update($validated);

        return redirect()
            ->route('manajer.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Menghapus menu jika belum memiliki resep atau riwayat pesanan.
    public function destroy(Menu $menu)
    {
        if ($menu->resep()->exists()) {
            return redirect()
                ->route('manajer.menu.index')
                ->with(
                    'error',
                    'Menu tidak dapat dihapus karena masih memiliki formula resep.'
                );
        }

        if ($menu->detailPesanan()->exists()) {
            return redirect()
                ->route('manajer.menu.index')
                ->with(
                    'error',
                    'Menu tidak dapat dihapus karena sudah memiliki riwayat pesanan.'
                );
        }

        $menu->delete();

        return redirect()
            ->route('manajer.menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
