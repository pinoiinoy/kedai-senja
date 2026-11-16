@extends('layouts.kasir')

@section('title', 'Dashboard Kasir')
@section('heading', 'Daftar Pesanan')

@php
    // DATA CONTOH sesuai desain Figma - ganti dengan data dari tabel pesanan lewat controller.
    $status = request('status', 'Baru');
    $tabs = ['Baru', 'Diproses', 'Siap diambil'];
    $semuaPesanan = [
        ['id' => 3, 'meja' => 5, 'total' => 79695, 'bayar' => 'Lunas', 'status' => 'Baru'],
        ['id' => 4, 'meja' => 2, 'total' => 37000, 'bayar' => 'Belum bayar', 'status' => 'Baru'],
        ['id' => 2, 'meja' => 3, 'total' => 37000, 'bayar' => 'Lunas', 'status' => 'Siap diambil'],
    ];
    $pesanan = array_filter($semuaPesanan, fn ($p) => $p['status'] === $status);
@endphp

@section('content')
    <div class="flex gap-2">
        @foreach ($tabs as $tab)
            <a
                href="{{ route('kasir.dashboard', ['status' => $tab]) }}"
                class="rounded-2xl border border-[#e0dad4] px-3.5 py-[7px] text-xs font-semibold {{ $status === $tab ? 'bg-[#6f4424] text-white' : 'bg-white text-[#261e1a]' }}"
            >{{ $tab }}</a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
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
                @forelse ($pesanan as $p)
                    <tr>
                        <td class="px-3.5 py-[11px]">#{{ str_pad($p['id'], 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-3.5 py-[11px]">{{ $p['meja'] }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($p['total'], 0, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px]">{{ $p['bayar'] }}</td>
                        <td class="px-3.5 py-[11px]">{{ $p['status'] }}</td>
                        <td class="px-3.5 py-[11px]">
                            <a href="{{ route('kasir.pesanan.show', $p['id']) }}" class="font-semibold text-[#6f4424] hover:underline">Lihat detail</a>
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
