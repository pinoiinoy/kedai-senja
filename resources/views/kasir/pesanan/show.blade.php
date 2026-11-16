@extends('layouts.kasir')

@section('title', 'Detail Pesanan')
@section('heading', 'Detail Pesanan #' . str_pad($id, 4, '0', STR_PAD_LEFT))

@section('content')
    {{-- DATA CONTOH sesuai desain Figma - ganti dengan data pesanan dari controller. --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="text-[13px]">
                <div class="flex gap-2 font-semibold"><p class="flex-1">Meja</p><p>5</p></div>
                <div class="flex gap-2"><p class="flex-1">2x Kopi Susu Senja</p><p>Rp 44.000</p></div>
                <div class="flex gap-2"><p class="flex-1">1x Croissant</p><p>Rp 25.000</p></div>
                <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Subtotal</p><p>Rp 69.000</p></div>
                <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Service 5%</p><p>Rp 3.450</p></div>
                <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Pajak 10% (subtotal + service)</p><p>Rp 7.245</p></div>
                <div class="flex gap-2 font-semibold"><p class="flex-1">Total</p><p>Rp 79.695</p></div>
            </x-ui.card>
        </div>

        <div class="flex min-w-0 flex-1 flex-col gap-3">
            <x-ui.card>
                <p class="text-xs text-[#7d736c]">Alur status: Baru &gt; Diproses &gt; Siap diambil &gt; Selesai (tidak boleh dilompati)</p>
                <div class="flex gap-2 text-[13px] font-semibold"><p class="flex-1">Status saat ini</p><p>Baru</p></div>

                {{-- TODO: hubungkan ke controller perubahan status --}}
                <div class="flex flex-wrap gap-2">
                    <x-ui.button type="button">Proses</x-ui.button>
                    <x-ui.button type="button">Siap diambil</x-ui.button>
                    <x-ui.button type="button">Pesanan selesai</x-ui.button>
                    <x-ui.button variant="danger" :href="route('kasir.pesanan.batal', $id)">Batalkan</x-ui.button>
                </div>

                <p class="text-[11px] text-[#7d736c]">Batalkan hanya aktif jika status Baru. Siap diambil: antar ke meja &amp; serahkan ke pelanggan</p>
            </x-ui.card>

            <x-ui.card>
                <p class="text-[13px] font-semibold">Log perubahan status</p>
                <div class="flex gap-2 text-xs"><p class="flex-1">Baru (oleh kasir)</p><p>10:02</p></div>
            </x-ui.card>
        </div>
    </div>

    <div>
        <x-ui.button variant="secondary" :href="route('kasir.pesanan.pembayaran', $id)">Pembayaran &amp; Struk</x-ui.button>
    </div>
@endsection
