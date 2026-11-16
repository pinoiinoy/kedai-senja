@extends('layouts.manajer')

@section('title', 'Buat PO')
@section('heading', 'Buat Surat Pesanan Pembelian')

@php
    // DATA CONTOH sesuai desain Figma - ganti dengan data supplier & bahan menipis dari controller.
    $bahanMenipis = [
        ['nama' => 'Susu', 'jumlah' => '5000 ml'],
        ['nama' => 'Biji kopi', 'jumlah' => '2000 g'],
    ];
@endphp

@section('content')
    <x-ui.card class="max-w-[560px] gap-3">
        {{-- TODO: hubungkan ke controller (tabel pembelian_bahan) --}}
        <form class="flex flex-col gap-3">
            <x-ui.field label="Supplier" name="id_supplier">
                <select id="id_supplier" name="id_supplier" class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none">
                    <option value="">Pilih supplier</option>
                </select>
            </x-ui.field>

            <p class="text-[13px] font-semibold">Bahan stok menipis</p>

            @foreach ($bahanMenipis as $b)
                <div class="flex items-center gap-2 text-xs">
                    <p class="flex-1">{{ $b['nama'] }}</p>
                    <p class="whitespace-nowrap">Jumlah: {{ $b['jumlah'] }}</p>
                </div>
            @endforeach

            <div class="flex gap-2">
                <x-ui.button type="button">Kirim PO ke Supplier</x-ui.button>
                <x-ui.button variant="secondary" :href="route('manajer.pengadaan.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
