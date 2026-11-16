@extends('layouts.manajer')

@section('title', 'Pengadaan Bahan Baku')
@section('heading', 'Pengadaan Bahan Baku')

@php
    // DATA CONTOH sesuai desain Figma - ganti dengan data dari controller (tabel pembelian_bahan).
    $pembelian = [
        ['id' => 1, 'no' => 'PB-001', 'supplier' => 'Supplier A', 'tanggal' => '10 Nov 2026', 'total' => 1200000, 'status' => 'PO dibuat'],
        ['id' => 2, 'no' => 'PB-002', 'supplier' => 'Supplier A', 'tanggal' => '05 Nov 2026', 'total' => 800000, 'status' => 'Barang diterima'],
        ['id' => 3, 'no' => 'PB-003', 'supplier' => 'Supplier B', 'tanggal' => '01 Nov 2026', 'total' => 450000, 'status' => 'Diretur'],
    ];
@endphp

@section('content')
    <div>
        <x-ui.button :href="route('manajer.pengadaan.create')">+ Buat Surat Pesanan (PO)</x-ui.button>
    </div>

    <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f0e4d8] font-semibold">
                <tr>
                    <th class="px-3.5 py-[11px]">No</th>
                    <th class="px-3.5 py-[11px]">Supplier</th>
                    <th class="px-3.5 py-[11px]">Tanggal</th>
                    <th class="px-3.5 py-[11px]">Total</th>
                    <th class="px-3.5 py-[11px]">Status</th>
                    <th class="px-3.5 py-[11px]">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pembelian as $p)
                    <tr>
                        <td class="px-3.5 py-[11px]">{{ $p['no'] }}</td>
                        <td class="px-3.5 py-[11px]">{{ $p['supplier'] }}</td>
                        <td class="px-3.5 py-[11px]">{{ $p['tanggal'] }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($p['total'], 0, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px]">{{ $p['status'] }}</td>
                        <td class="px-3.5 py-[11px]">
                            <a href="{{ route('manajer.pengadaan.show', $p['id']) }}" class="font-semibold text-[#6f4424] hover:underline">Lihat</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
