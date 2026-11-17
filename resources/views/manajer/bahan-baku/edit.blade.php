@extends('layouts.manajer')

@section('title', 'Edit Bahan Baku')
@section('heading', 'Form Bahan Baku')

@section('content')
    <x-ui.card class="max-w-[480px] gap-3">
        <form action="{{ route('manajer.bahan-baku.update', $bahan->id_bahan) }}" method="POST" class="flex flex-col gap-3">
            @csrf
            @method('PUT')

            <x-ui.field label="Nama bahan" name="nama_bahan" :value="old('nama_bahan', $bahan->nama_bahan)" placeholder="Nama bahan" required />
            <x-ui.field label="Stok" type="number" name="stok" :value="old('stok', $bahan->stok)" placeholder="0" min="0" step="0.01" required />
            <x-ui.field label="Satuan dasar" name="satuan" :value="old('satuan', $bahan->satuan)" placeholder="g / ml / pcs" required />
            <x-ui.field label="Batas minimum" type="number" name="batas_minimum" :value="old('batas_minimum', $bahan->batas_minimum)" placeholder="0" min="0" step="0.01" required />
            <x-ui.field label="Harga per satuan dasar (Rp)" type="number" name="harga_per_satuan" :value="old('harga_per_satuan', $bahan->harga_per_satuan)" placeholder="0" min="0" step="0.01" required />

            <div class="flex gap-2">
                <x-ui.button>Simpan Perubahan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('manajer.bahan-baku.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
