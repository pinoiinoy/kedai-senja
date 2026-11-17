@extends('layouts.manajer')

@section('title', 'Tambah Bahan Baku')
@section('heading', 'Form Bahan Baku')

@section('content')
    <x-ui.card class="max-w-[480px] gap-3">
        <form action="{{ route('manajer.bahan-baku.store') }}" method="POST" class="flex flex-col gap-3">
            @csrf

            <x-ui.field label="Nama bahan" name="nama_bahan" :value="old('nama_bahan')" placeholder="Nama bahan" required />
            <x-ui.field label="Stok awal" type="number" name="stok" :value="old('stok')" placeholder="0" min="0" step="0.01" required />
            <x-ui.field label="Satuan dasar" name="satuan" :value="old('satuan')" placeholder="g / ml / pcs" required />
            <x-ui.field label="Batas minimum" type="number" name="batas_minimum" :value="old('batas_minimum')" placeholder="0" min="0" step="0.01" required />
            <x-ui.field label="Harga per satuan dasar (Rp)" type="number" name="harga_per_satuan" :value="old('harga_per_satuan', 0)" placeholder="0" min="0" step="0.01" required />

            <div class="flex gap-2">
                <x-ui.button>Simpan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('manajer.bahan-baku.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
