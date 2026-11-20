@extends('layouts.manajer')

@section('title', 'Laporan')
@section('heading', 'Laporan')

@section('content')
    @php
        $tabs = ['penjualan' => 'Penjualan per Menu', 'menipis' => 'Bahan Menipis', 'margin' => 'Margin per Menu'];
    @endphp

    <div class="flex flex-wrap gap-2">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('manajer.laporan', ['tab' => $key, 'dari' => $dari, 'sampai' => $sampai]) }}"
                class="rounded-2xl border border-[#e0dad4] px-3.5 py-[7px] text-xs font-semibold {{ $tab === $key ? 'bg-[#6f4424] text-white' : 'bg-white text-[#261e1a]' }}">{{ $label }}</a>
        @endforeach
    </div>

    @if ($tab !== 'menipis')
        <form method="GET" action="{{ route('manajer.laporan') }}" class="flex flex-wrap items-end gap-3 rounded-lg border border-[#e0dad4] bg-white p-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <x-ui.field label="Dari tanggal" type="date" name="dari" :value="$dari" required />
            <x-ui.field label="Sampai tanggal" type="date" name="sampai" :value="$sampai" required />
            <x-ui.button type="submit">Tampilkan</x-ui.button>
        </form>
    @endif

    @if ($tab === 'penjualan')
        <div class="overflow-x-auto rounded-lg border border-[#e0dad4] bg-white">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#f0e4d8] font-semibold">
                    <tr><th class="px-3.5 py-[11px]">Menu</th><th class="px-3.5 py-[11px]">Jumlah terjual</th><th class="px-3.5 py-[11px]">Total penjualan</th></tr>
                </thead>
                <tbody>
                    @forelse ($penjualan as $item)
                        <tr class="border-t border-[#f0e4d8]">
                            <td class="px-3.5 py-[11px]">{{ $item->nama_menu }}</td>
                            <td class="px-3.5 py-[11px]">{{ number_format($item->jumlah_terjual, 0, ',', '.') }}</td>
                            <td class="px-3.5 py-[11px]">Rp {{ number_format($item->total_penjualan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada penjualan pada periode tersebut.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="text-xs text-[#7d736c]">Periode {{ \Illuminate\Support\Carbon::parse($dari)->format('d/m/Y') }} – {{ \Illuminate\Support\Carbon::parse($sampai)->format('d/m/Y') }}. Pesanan yang dibatalkan tidak dihitung.</p>
    @elseif ($tab === 'menipis')
        <div class="overflow-x-auto rounded-lg border border-[#e0dad4] bg-white">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#f0e4d8] font-semibold">
                    <tr><th class="px-3.5 py-[11px]">Bahan</th><th class="px-3.5 py-[11px]">Stok</th><th class="px-3.5 py-[11px]">Batas minimum</th><th class="px-3.5 py-[11px]">Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($bahanMenipis as $bahan)
                        <tr class="border-t border-[#f0e4d8]">
                            <td class="px-3.5 py-[11px]">{{ $bahan->nama_bahan }}</td>
                            <td class="px-3.5 py-[11px]">{{ number_format($bahan->stok, 2, ',', '.') }} {{ $bahan->satuan }}</td>
                            <td class="px-3.5 py-[11px]">{{ number_format($bahan->batas_minimum, 2, ',', '.') }} {{ $bahan->satuan }}</td>
                            <td class="px-3.5 py-[11px] text-[#c0392b]">{{ $bahan->alasanMenipis() ?? 'Menipis' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3.5 py-[11px] text-[#7d736c]">Semua stok bahan aman (di atas batas minimum dan cukup untuk resep).</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="overflow-x-auto rounded-lg border border-[#e0dad4] bg-white">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#f0e4d8] font-semibold">
                    <tr><th class="px-3.5 py-[11px]">Menu</th><th class="px-3.5 py-[11px]">Harga Jual</th><th class="px-3.5 py-[11px]">HPP/porsi</th><th class="px-3.5 py-[11px]">Margin/porsi</th></tr>
                </thead>
                <tbody>
                    @forelse ($marginMenu as $item)
                        <tr class="border-t border-[#f0e4d8]">
                            <td class="px-3.5 py-[11px]">{{ $item['menu'] }}</td>
                            <td class="px-3.5 py-[11px]">Rp {{ number_format($item['harga_jual'], 0, ',', '.') }}</td>
                            <td class="px-3.5 py-[11px]">{{ $item['hpp'] === null ? 'Belum tersedia' : 'Rp ' . number_format($item['hpp'], 2, ',', '.') }}</td>
                            <td class="px-3.5 py-[11px]">{{ $item['margin'] === null ? 'Belum tersedia' : 'Rp ' . number_format($item['margin'], 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada data menu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p class="text-xs text-[#7d736c]">HPP dihitung dari resep dan harga per satuan bahan terakhir yang tersimpan. Perbarui harga pada data bahan atau lewat tombol Sinkronisasi Harga Supplier di halaman Kelola Bahan Baku.</p>
    @endif
@endsection