@extends('layouts.kasir')

@section('title', 'Batalkan Pesanan')
@section('heading', 'Batalkan Pesanan #' . str_pad($id, 4, '0', STR_PAD_LEFT))

@section('content')
    <x-ui.card class="max-w-[460px] gap-3">
        <p class="text-[15px] font-semibold">Batalkan pesanan ini?</p>
        <p class="text-xs">Stok bahan dikembalikan sesuai resep. Status menjadi Dibatalkan. Pesanan berstatus Diproses atau lebih tidak dapat dibatalkan.</p>

        <div class="flex gap-2">
            {{-- TODO: hubungkan ke controller pembatalan --}}
            <x-ui.button type="button" variant="danger">Ya, Batalkan</x-ui.button>
            <x-ui.button variant="secondary" :href="route('kasir.pesanan.show', $id)">Kembali</x-ui.button>
        </div>
    </x-ui.card>
@endsection
