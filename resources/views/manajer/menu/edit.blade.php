@extends('layouts.manajer')

@section('title', 'Edit Menu')
@section('heading', 'Form Menu')

@section('content')
    <x-ui.card class="max-w-[560px] gap-3">
        {{-- Form untuk mengubah data menu --}}
        <form action="{{ route('manajer.menu.update', $menu->id_menu) }}" method="POST" class="flex flex-col gap-3">
            @csrf
            @method('PUT')

            <x-ui.field label="Nama menu" name="nama_menu" :value="old('nama_menu', $menu->nama_menu)" placeholder="Nama menu" required />
            <x-ui.field label="Kategori" name="kategori" :value="old('kategori', $menu->kategori)" placeholder="Kategori" required />
            <x-ui.field label="Harga jual" type="number" name="harga" :value="old('harga', $menu->harga)" placeholder="Rp 0" min="0" step="0.01" required />

            <x-ui.field label="Status menu" name="status_menu">
                <select id="status_menu" name="status_menu" required class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none">
                    <option value="Tersedia" @selected(old('status_menu', $menu->status_menu) == 'Tersedia')>Tersedia</option>
                    <option value="Tidak Tersedia" @selected(old('status_menu', $menu->status_menu) == 'Tidak Tersedia')>Tidak Tersedia</option>
                </select>
            </x-ui.field>

            <div class="flex gap-2">
                <x-ui.button>Simpan Perubahan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('manajer.menu.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
