@extends('layouts.kasir')

@section('title', 'Pembayaran & Struk')
@section('heading', 'Pembayaran Pesanan #' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT))

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start print:block">
        <div class="flex min-w-0 flex-1 flex-col print:hidden">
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

        <div class="flex min-w-0 flex-1 flex-col print:block">
            @if ($pesanan->pembayaran?->status === 'Lunas')
                @php
                    $rp = fn ($n) => number_format($n, 0, ',', '.');
                    $noStruk = str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT);
                @endphp

                {{-- STRUK: hanya bagian ini yang ikut tercetak --}}
                <div
                    id="struk"
                    class="mx-auto w-full max-w-[320px] rounded-[10px] border border-[#e0dad4] bg-white p-4 font-mono text-[12px] leading-snug text-black print:mx-auto print:w-[100mm] print:max-w-[100mm] print:rounded-none print:border-0 print:p-[4mm]"
                >
                    <div class="text-center">
                        
                        <p class="text-[15px] font-bold tracking-wide">KEDAI KOPI SENJA</p>
                        {{-- Tambahkan alamat / no. telp kedai di sini bila ada --}}
                    </div>

                    <hr class="my-2 border-t border-dashed border-black">

                    <div class="flex justify-between gap-2"><span>No. Pesanan</span><span>#{{ $noStruk }}</span></div>
                    <div class="flex justify-between gap-2"><span>Meja</span><span>{{ $pesanan->nomor_meja }}</span></div>
                    <div class="flex justify-between gap-2"><span>Tanggal</span><span>{{ $pesanan->pembayaran->dibayar_pada?->format('d/m/Y H:i') }}</span></div>
                    @if ($pesanan->pembayaran->kasir)
                        <div class="flex justify-between gap-2"><span>Kasir</span><span>{{ $pesanan->pembayaran->kasir->name }}</span></div>
                    @endif

                    <hr class="my-2 border-t border-dashed border-black">

                    @foreach ($pesanan->detailPesanan as $detail)
                        <div class="mb-1.5">
                            <p>{{ $detail->nama_menu }}{{ $detail->ukuran === 'Large' ? ' (Large)' : '' }}</p>
                            <div class="flex justify-between gap-2">
                                <span>&nbsp;&nbsp;{{ $detail->jumlah }} x {{ $rp($detail->harga_satuan) }}</span>
                                <span>{{ $rp($detail->subtotal) }}</span>
                            </div>
                        </div>
                    @endforeach

                    <hr class="my-2 border-t border-dashed border-black">

                    <div class="flex justify-between gap-2"><span>Subtotal</span><span>{{ $rp($pesanan->subtotal) }}</span></div>
                    @if ($pesanan->diskon > 0)
                        <div class="flex justify-between gap-2"><span>Diskon Happy Hour</span><span>-{{ $rp($pesanan->diskon) }}</span></div>
                    @endif
                    <div class="flex justify-between gap-2"><span>Service 5%</span><span>{{ $rp($pesanan->biaya_layanan) }}</span></div>
                    <div class="flex justify-between gap-2"><span>Pajak 10%</span><span>{{ $rp($pesanan->pajak) }}</span></div>
                    <div class="mt-1 flex justify-between gap-2 border-t border-black pt-1 text-[14px] font-bold">
                        <span>TOTAL</span><span>{{ $rp($pesanan->total) }}</span>
                    </div>

                    <hr class="my-2 border-t border-dashed border-black">

                    @if ($pesanan->metode_pembayaran === 'Tunai')
                        <div class="flex justify-between gap-2"><span>Tunai</span><span>{{ $rp($pesanan->pembayaran->uang_diterima) }}</span></div>
                        <div class="flex justify-between gap-2"><span>Kembalian</span><span>{{ $rp($pesanan->pembayaran->kembalian) }}</span></div>
                    @else
                        <div class="flex justify-between gap-2"><span>Metode</span><span>{{ $pesanan->metode_pembayaran }}</span></div>
                    @endif

                    <hr class="my-2 border-t border-dashed border-black">

                    <p class="text-center font-bold">*** LUNAS ***</p>
                    <p class="mt-1 text-center">Terima kasih atas kunjungan Anda!</p>
                </div>

                <x-ui.button type="button" variant="secondary" class="mx-auto mt-3 w-full max-w-[320px] print:hidden" onclick="window.print()">Cetak Struk</x-ui.button>
            @else
                <x-ui.card class="gap-3 print:hidden">
                    <p class="text-[13px] font-semibold">Struk</p>
                    <p class="text-xs text-[#7d736c]">Struk pembayaran tersedia setelah pembayaran lunas.</p>
                </x-ui.card>
            @endif
        </div>
    </div>
@endsection