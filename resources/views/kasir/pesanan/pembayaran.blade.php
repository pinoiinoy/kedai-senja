@extends('layouts.kasir')

@section('title', 'Pembayaran & Struk')
@section('heading', 'Pembayaran Pesanan #' . str_pad($id, 4, '0', STR_PAD_LEFT))

@section('content')
    {{-- DATA CONTOH sesuai desain Figma - ganti dengan data pesanan dari controller. --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="gap-3">
                <p class="text-[13px] font-semibold">Terima uang tunai</p>
                <div class="flex gap-2 text-[13px]"><p class="flex-1">Total</p><p>Rp 37.000</p></div>

                {{-- TODO: hubungkan ke controller pembayaran --}}
                <form class="flex flex-col gap-3">
                    <x-ui.field label="Uang diterima" type="number" name="uang_diterima" placeholder="Rp 0" min="0" />
                    <p class="text-[11px] text-[#7d736c]">Sistem memvalidasi jumlah &amp; metode, lalu status menjadi Lunas</p>
                    <x-ui.button type="button" class="w-full">Input Pembayaran ke Sistem</x-ui.button>
                </form>
            </x-ui.card>
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="gap-3">
                <p class="text-[13px] font-semibold">Struk (Cetak)</p>
                <div class="flex gap-2 text-xs"><p class="flex-1">#{{ str_pad($id, 4, '0', STR_PAD_LEFT) }} / Meja 2</p><p>Lunas</p></div>
                <div class="flex gap-2 text-[13px]"><p class="flex-1">2x Kopi Susu Senja</p><p>Rp 44.000</p></div>
                <div class="flex gap-2 text-[13px]"><p class="flex-1">1x Croissant</p><p>Rp 25.000</p></div>
                <div class="flex gap-2 text-[13px] text-[#7d736c]"><p class="flex-1">Subtotal</p><p>Rp 69.000</p></div>
                <div class="flex gap-2 text-[13px] text-[#7d736c]"><p class="flex-1">Service 5%</p><p>Rp 3.450</p></div>
                <div class="flex gap-2 text-[13px] text-[#7d736c]"><p class="flex-1">Pajak 10% (subtotal + service)</p><p>Rp 7.245</p></div>
                <div class="flex gap-2 text-[13px] font-semibold"><p class="flex-1">Total</p><p>Rp 79.695</p></div>

                <x-ui.button type="button" variant="secondary" class="w-full" onclick="window.print()">Cetak Struk</x-ui.button>
            </x-ui.card>
        </div>
    </div>
@endsection
