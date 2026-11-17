@extends('layouts.manajer')

@section('title', 'Retur Barang')
@section('heading', 'Retur Barang PB-' . str_pad($id, 3, '0', STR_PAD_LEFT))

@section('content')
    <x-ui.card class="max-w-[480px] gap-3">
        <p class="text-[13px]">Barang tidak sesuai pemeriksaan. Ajukan retur dan kembalikan barang ke Supplier.</p>
        <p class="text-xs text-[#7d736c]">Stok tidak bertambah dari barang yang diretur</p>

        <div class="flex gap-2">
            {{-- TODO: hubungkan ke controller --}}
            <x-ui.button type="button">Ajukan Retur</x-ui.button>
            <x-ui.button variant="secondary" :href="route('manajer.pengadaan.show', $id)">Batal</x-ui.button>
        </div>
    </x-ui.card>
@endsection
