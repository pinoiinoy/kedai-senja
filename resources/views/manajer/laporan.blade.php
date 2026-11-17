@extends('layouts.manajer')

@section('title', 'Laporan')
@section('heading', 'Laporan')

@php
    // DATA CONTOH sesuai desain Figma - ganti dengan data laporan dari controller.
    $tab = request('tab', 'margin');
    $tabs = ['penjualan' => 'Penjualan per Menu', 'menipis' => 'Bahan Menipis', 'margin' => 'Margin per Menu'];
    $margin = [
        ['menu' => 'Kopi Susu Senja', 'jual' => 22000, 'hpp' => 8500],
        ['menu' => 'Croissant', 'jual' => 25000, 'hpp' => 11000],
    ];
@endphp

@section('content')
    <div class="flex gap-2">
        @foreach ($tabs as $kunci => $label)
            <a
                href="{{ route('manajer.laporan', ['tab' => $kunci]) }}"
                class="rounded-2xl border border-[#e0dad4] px-3.5 py-[7px] text-xs font-semibold {{ $tab === $kunci ? 'bg-[#6f4424] text-white' : 'bg-white text-[#261e1a]' }}"
            >{{ $label }}</a>
        @endforeach
    </div>

    <div class="flex items-center gap-4">
        <p class="flex-1 text-[13px]">Periode: 01 - 11 Nov 2026</p>
        {{-- TODO: hubungkan ke layanan supplier --}}
        <x-ui.button type="button" variant="secondary">Sinkronkan Harga Bahan dari Supplier</x-ui.button>
    </div>

    <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f0e4d8] font-semibold">
                <tr>
                    <th class="px-3.5 py-[11px]">Menu</th>
                    <th class="px-3.5 py-[11px]">Harga Jual</th>
                    <th class="px-3.5 py-[11px]">HPP</th>
                    <th class="px-3.5 py-[11px]">Margin</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($margin as $m)
                    <tr>
                        <td class="px-3.5 py-[11px]">{{ $m['menu'] }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($m['jual'], 0, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($m['hpp'], 0, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($m['jual'] - $m['hpp'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="text-[11px] text-[#7d736c]">Jika Layanan Supplier tidak dapat dihubungi: memakai harga terakhir tersimpan + tanggal pembaruannya</p>
@endsection
