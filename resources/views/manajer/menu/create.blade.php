@extends('layouts.manajer')

@section('title', 'Tambah Menu')
@section('heading', 'Form Menu')

@section('content')
    <x-ui.card class="max-w-[560px] gap-3">
        <form action="{{ route('manajer.menu.store') }}" method="POST" class="flex flex-col gap-3">
            @csrf

            <x-ui.field label="Nama menu" name="nama_menu" :value="old('nama_menu')" placeholder="Nama menu" required />
            <x-ui.field label="Kategori" name="kategori" :value="old('kategori')" placeholder="Kategori" required />
            <x-ui.field label="Harga jual" type="number" name="harga" :value="old('harga')" placeholder="Rp 0" min="0" step="0.01" required />

            <x-ui.field label="Status menu" name="status_menu">
                <select id="status_menu" name="status_menu" required class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none">
                    <option value="">-- Pilih Status --</option>
                    <option value="Tersedia" @selected(old('status_menu') == 'Tersedia')>Tersedia</option>
                    <option value="Tidak Tersedia" @selected(old('status_menu') == 'Tidak Tersedia')>Tidak Tersedia</option>
                </select>
            </x-ui.field>

            <div class="flex gap-2">
                <x-ui.button>Simpan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('manajer.menu.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
