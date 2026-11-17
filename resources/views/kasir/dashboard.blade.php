@extends('layouts.kasir')

@section('title', 'Dashboard Kasir')
@section('heading', 'Daftar Pesanan')

@section('content')
    @php
        $tabs = ['Baru', 'Diproses', 'Siap diambil', 'Selesai', 'Dibatalkan'];
    @endphp

    <div class="flex flex-wrap gap-2">
        @foreach ($tabs as $tab)
            <a
                href="{{ route('kasir.dashboard', ['status' => $tab]) }}"
                class="rounded-2xl border border-[#e0dad4] px-3.5 py-[7px] text-xs font-semibold {{ $status === $tab ? 'bg-[#6f4424] text-white' : 'bg-white text-[#261e1a]' }}"
            >{{ $tab }}</a>
        @endforeach
    </div>

    <div class="overflow-x-auto rounded-lg border border-[#e0dad4] bg-white">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f0e4d8] font-semibold">
                <tr>
                    <th class="px-3.5 py-[11px]">No</th>
                    <th class="px-3.5 py-[11px]">Meja</th>
                    <th class="px-3.5 py-[11px]">Total</th>
                    <th class="px-3.5 py-[11px]">Pembayaran</th>
                    <th class="px-3.5 py-[11px]">Status</th>
                    <th class="px-3.5 py-[11px]">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanan as $order)
                    <tr class="border-t border-[#f0e4d8]">
                        <td class="px-3.5 py-[11px]">#{{ str_pad($order->id_pesanan, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-3.5 py-[11px]">{{ $order->nomor_meja }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px]">{{ $order->pembayaran?->status ?? 'Belum tercatat' }}</td>
                        <td class="px-3.5 py-[11px]">{{ $order->status }}</td>
                        <td class="px-3.5 py-[11px]">
                            <a href="{{ route('kasir.pesanan.show', $order->id_pesanan) }}" class="font-semibold text-[#6f4424] hover:underline">Lihat detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada pesanan berstatus {{ $status }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
