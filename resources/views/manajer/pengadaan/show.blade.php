@extends('layouts.manajer')

@section('title', 'Penerimaan Barang')
@section('heading', 'Penerimaan Barang PB-' . str_pad($id, 3, '0', STR_PAD_LEFT))

@section('content')
    {{-- DATA CONTOH sesuai desain Figma - ganti dengan data dari controller. --}}
    <x-ui.card class="max-w-[560px] gap-3">
        <div class="flex items-center gap-2 text-[13px] font-semibold">
            <p class="flex-1">Supplier</p>
            <p>Supplier A</p>
        </div>
        <div class="flex items-center gap-2 text-xs">
            <p class="flex-1 text-[#7d736c]">Status</p>
            <p>PO dibuat &gt; Barang diterima &gt; Diretur</p>
        </div>

        <p class="text-xs text-[#7d736c]">Tagihan pembayaran dari Supplier diterima</p>
        <p class="text-[13px] font-semibold">Apakah barang sesuai pemeriksaan?</p>

        <div class="flex flex-wrap gap-2">
            {{-- TODO: hubungkan ke controller --}}
            <x-ui.button :href="route('manajer.stok-masuk')">Ya, Catat Stok Masuk</x-ui.button>
            <x-ui.button variant="secondary" :href="route('manajer.pengadaan.retur', $id)">Tidak, Retur Barang</x-ui.button>
        </div>
    </x-ui.card>
@endsection
