@extends('layouts.kasir')

@section('title', 'Pembayaran & Struk')
@section('heading', 'Pembayaran Pesanan #' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT))

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="gap-3">
                @if ($errors->any())
                    <div role="alert" class="text-sm text-[#c0392b]">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                @if (session('success'))
                    <p role="status" class="text-sm text-green-700">{{ session('success') }}</p>
                @endif

                <p class="text-[13px] font-semibold">Metode: {{ $pesanan->metode_pembayaran }}</p>
                <div class="flex gap-2 text-[13px]"><p class="flex-1">Total tagihan</p><p>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</p></div>
                <p class="text-xs">Status pembayaran: {{ $pesanan->pembayaran?->status ?? 'Belum tercatat' }}</p>

                @if ($pesanan->metode_pembayaran === 'QRIS')
                    <p class="text-xs text-[#7d736c]">Konfirmasi di bawah hanya mencatat konfirmasi manual kasir. Integrasi payment gateway QRIS belum dikonfigurasi.</p>
                @endif

                @if ($pesanan->pembayaran?->status !== 'Lunas' && $pesanan->status !== 'Dibatalkan')
                    <form
                        action="{{ route('kasir.pesanan.pembayaran.proses', $pesanan->id_pesanan) }}"
                        method="POST"
                        class="flex flex-col gap-3"
                    >
                        @csrf
                        @if ($pesanan->metode_pembayaran === 'Tunai')
                            <x-ui.field label="Uang diterima" type="number" name="uang_diterima" :value="old('uang_diterima')" min="{{ $pesanan->total }}" step="0.01" required />
                        @endif
                        <x-ui.button type="submit" class="w-full">
                            {{ $pesanan->metode_pembayaran === 'Tunai' ? 'Catat Pembayaran Tunai' : 'Konfirmasi QRIS diterima' }}
                        </x-ui.button>
                    </form>
                @elseif ($pesanan->pembayaran?->status === 'Lunas')
                    <p class="text-sm font-semibold text-green-700">Lunas pada {{ $pesanan->pembayaran->dibayar_pada?->format('d/m/Y H:i') }}</p>
                    @if ($pesanan->metode_pembayaran === 'Tunai')
                        <p class="text-sm">Uang diterima: Rp {{ number_format($pesanan->pembayaran->uang_diterima, 0, ',', '.') }}</p>
                        <p class="text-sm">Kembalian: Rp {{ number_format($pesanan->pembayaran->kembalian, 0, ',', '.') }}</p>
                    @endif
                @endif
            </x-ui.card>
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="gap-3">
                <p class="text-[13px] font-semibold">Struk</p>
                <div class="flex gap-2 text-xs"><p class="flex-1">#{{ str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) }} / Meja {{ $pesanan->nomor_meja }}</p><p>{{ $pesanan->pembayaran?->status ?? 'Menunggu' }}</p></div>
                @foreach ($pesanan->detailPesanan as $detail)
                    <div class="flex gap-2 text-[13px]"><p class="flex-1">{{ $detail->jumlah }}x {{ $detail->nama_menu }}</p><p>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p></div>
                @endforeach
                <div class="flex gap-2 text-[13px] text-[#7d736c]"><p class="flex-1">Subtotal</p><p>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</p></div>
                <div class="flex gap-2 text-[13px] text-[#7d736c]"><p class="flex-1">Service 5%</p><p>Rp {{ number_format($pesanan->biaya_layanan, 0, ',', '.') }}</p></div>
                <div class="flex gap-2 text-[13px] text-[#7d736c]"><p class="flex-1">Pajak 10% (subtotal + service)</p><p>Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</p></div>
                <div class="flex gap-2 text-[13px] font-semibold"><p class="flex-1">Total</p><p>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</p></div>
                @if ($pesanan->pembayaran?->status === 'Lunas')
                    <x-ui.button type="button" variant="secondary" class="w-full" onclick="window.print()">Cetak Struk</x-ui.button>
                @else
                    <p class="text-xs text-[#7d736c]">Struk pembayaran tersedia setelah pembayaran lunas.</p>
                @endif
            </x-ui.card>
        </div>
    </div>
@endsection
