@extends('layouts.manajer')

@section('title', 'Catat Stok Masuk')
@section('heading', 'Catat Stok Masuk')

@php
    // DATA CONTOH riwayat stok sesuai desain Figma - ganti dengan data tabel riwayat_stok dari controller.
    $riwayat = [
        ['bahan' => 'Susu', 'jenis' => 'Masuk', 'jumlah' => '5000 ml', 'tanggal' => '10 Nov 2026'],
        ['bahan' => 'Biji kopi', 'jenis' => 'Masuk', 'jumlah' => '2000 g', 'tanggal' => '10 Nov 2026'],
    ];
@endphp

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="gap-3">
                {{-- TODO: hubungkan ke controller --}}
                <form class="flex flex-col gap-3">
                    <x-ui.field label="Bahan" name="id_bahan">
                        <select id="id_bahan" name="id_bahan" class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none">
                            <option value="">Pilih bahan</option>
                        </select>
                    </x-ui.field>
                    <x-ui.field label="Jumlah bahan baru" type="number" name="jumlah" placeholder="0" min="0" step="0.01" />
                    <x-ui.field label="Tanggal terima" type="date" name="tanggal" />

                    <x-ui.button type="button" class="w-full">Simpan</x-ui.button>
                </form>
            </x-ui.card>
        </div>

        <div class="flex min-w-0 flex-1 flex-col gap-3">
            <p class="text-[13px] font-semibold">Riwayat Stok</p>

            <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#f0e4d8] font-semibold">
                        <tr>
                            <th class="px-3.5 py-[11px]">Bahan</th>
                            <th class="px-3.5 py-[11px]">Jenis</th>
                            <th class="px-3.5 py-[11px]">Jumlah</th>
                            <th class="px-3.5 py-[11px]">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $r)
                            <tr>
                                <td class="px-3.5 py-[11px]">{{ $r['bahan'] }}</td>
                                <td class="px-3.5 py-[11px]">{{ $r['jenis'] }}</td>
                                <td class="px-3.5 py-[11px]">{{ $r['jumlah'] }}</td>
                                <td class="px-3.5 py-[11px]">{{ $r['tanggal'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
