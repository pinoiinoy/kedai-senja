@extends('layouts.kasir')

@section('title', 'Batalkan Pesanan')
@section('heading', 'Batalkan Pesanan #' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT))

@section('content')
    <x-ui.card class="max-w-[460px] gap-3">
        @if ($errors->any())
            <div role="alert" class="text-sm text-[#c0392b]">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <p class="text-[15px] font-semibold">Batalkan pesanan ini?</p>
        <p class="text-xs">Pesanan harus berstatus Baru dan belum dibayar. Stok bahan dikembalikan sesuai pemakaian yang dicatat saat pesanan dibuat.</p>

        <div class="flex gap-2">
            @if ($pesanan->status === 'Baru' && $pesanan->pembayaran?->status !== 'Lunas')
                <form method="POST" action="{{ route('kasir.pesanan.batal.proses', $pesanan->id_pesanan) }}">
                    @csrf
                    <x-ui.button type="submit" variant="danger">Ya, Batalkan</x-ui.button>
                </form>
            @else
                <p class="text-sm text-[#c0392b]">Pesanan tidak dapat dibatalkan pada status saat ini.</p>
            @endif
            <x-ui.button variant="secondary" :href="route('kasir.pesanan.show', $pesanan->id_pesanan)">Kembali</x-ui.button>
        </div>
    </x-ui.card>
@endsection
