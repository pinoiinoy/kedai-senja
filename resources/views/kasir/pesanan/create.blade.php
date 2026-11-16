@extends('layouts.kasir')

@section('title', 'Buat Pesanan')
@section('heading', 'Buat Pesanan')

@php
    // DATA CONTOH sesuai desain Figma - ganti dengan data tabel menu & stok dari controller.
    $menus = [
        ['nama' => 'Kopi Susu Senja', 'harga' => 22000, 'ada' => true],
        ['nama' => 'Americano', 'harga' => 18000, 'ada' => true],
        ['nama' => 'Croissant', 'harga' => 25000, 'ada' => true],
        ['nama' => 'Es Teh Lemon', 'harga' => 15000, 'ada' => false],
    ];
@endphp

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
        {{-- Kolom 1: daftar menu --}}
        <div class="flex min-w-0 flex-1 flex-col gap-3">
            <p class="text-[13px] font-semibold">Daftar Menu (aktif, memiliki resep, stok cukup)</p>

            @foreach ($menus as $m)
                <x-ui.card class="gap-1">
                    <div class="flex items-center gap-2 text-[13px] font-semibold">
                        <p class="flex-1">{{ $m['nama'] }}</p>
                        <p class="text-xs font-normal {{ $m['ada'] ? '' : 'text-[#c0392b]' }}">{{ $m['ada'] ? 'Tersedia' : 'Habis' }}</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <p class="flex-1">Rp {{ number_format($m['harga'], 0, ',', '.') }}</p>
                        @if ($m['ada'])
                            <button type="button" class="cursor-pointer font-semibold text-[#6f4424] hover:underline">+ Tambah</button>
                        @else
                            <p class="text-[#7d736c]">Tidak dapat dipilih</p>
                        @endif
                    </div>
                </x-ui.card>
            @endforeach
        </div>

        {{-- Kolom 2: keranjang pesanan --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="gap-3">
                <p class="text-[13px] font-semibold">Pesanan</p>
                <div class="flex gap-2 text-[13px]"><p class="flex-1">2x Kopi Susu Senja</p><p>Rp 44.000</p></div>
                <div class="flex gap-2 text-[13px]"><p class="flex-1">1x Croissant</p><p>Rp 25.000</p></div>

                {{-- TODO: hubungkan ke controller pesanan --}}
                <form class="flex flex-col gap-3">
                    <x-ui.field label="Nomor Meja (1 - 10)" name="nomor_meja">
                        <select id="nomor_meja" name="nomor_meja" class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none">
                            <option value="">Pilih meja</option>
                            @for ($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </x-ui.field>

                    <x-ui.field label="Metode Pembayaran" name="metode_pembayaran">
                        <select id="metode_pembayaran" name="metode_pembayaran" class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none">
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </x-ui.field>

                    <div class="flex flex-col gap-2 text-[13px]">
                        <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Subtotal</p><p>Rp 69.000</p></div>
                        <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Service 5%</p><p>Rp 3.450</p></div>
                        <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Pajak 10% (subtotal + service)</p><p>Rp 7.245</p></div>
                        <div class="flex gap-2 font-semibold"><p class="flex-1">Total</p><p>Rp 79.695</p></div>
                    </div>

                    <p class="text-[11px] text-[#7d736c]">Jika stok kurang: pesanan ditolak, bahan yang kurang ditampilkan</p>

                    <x-ui.button type="button" class="w-full">Simpan Pesanan</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </div>
@endsection
