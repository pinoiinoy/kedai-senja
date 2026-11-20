@extends('layouts.manajer')

@section('title', 'Dashboard Manajer')
@section('heading', 'Dashboard - Peringatan Stok Menipis')

@section('content')
    {{-- Ringkasan data dari DashboardController, dipadatkan agar konten utama tetap dekat dengan desain Figma. --}}
    <div class="grid grid-cols-2 gap-2 lg:grid-cols-4">
        <div class="flex items-center justify-between gap-2 rounded-[10px] border border-[#e0dad4] bg-white px-3 py-2">
            <p class="text-[11px] text-[#7d736c]">Total Menu</p>
            <p class="text-[16px] font-semibold">{{ $totalMenu }}</p>
        </div>
        <div class="flex items-center justify-between gap-2 rounded-[10px] border border-[#e0dad4] bg-white px-3 py-2">
            <p class="text-[11px] text-[#7d736c]">Total Bahan Baku</p>
            <p class="text-[16px] font-semibold">{{ $totalBahanBaku }}</p>
        </div>
        <div class="flex items-center justify-between gap-2 rounded-[10px] border border-[#e0dad4] bg-white px-3 py-2">
            <p class="text-[11px] text-[#7d736c]">Bahan Baku Menipis</p>
            <p class="text-[16px] font-semibold text-[#c0392b]">{{ $bahanMenipis }}</p>
        </div>
        <div class="flex items-center justify-between gap-2 rounded-[10px] border border-[#e0dad4] bg-white px-3 py-2">
            <p class="text-[11px] text-[#7d736c]">Total Pesanan</p>
            <p class="text-[16px] font-semibold">{{ $totalPesanan }}</p>
        </div>
    </div>

    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
        {{-- Kolom 1: tabel bahan menipis (stok <= batas minimum atau kurang untuk 1 porsi resep) --}}
        <div class="flex min-w-0 flex-1 flex-col gap-3">
            <p class="text-[13px] font-semibold">Bahan menipis (stok &lt;= batas minimum atau tidak cukup untuk 1 porsi resep)</p>

            <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#f0e4d8] font-semibold">
                        <tr>
                            <th class="px-3.5 py-[11px]">Bahan</th>
                            <th class="px-3.5 py-[11px]">Stok</th>
                            <th class="px-3.5 py-[11px]">Batas Min</th>
                            <th class="px-3.5 py-[11px]">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($daftarBahanMenipis ?? collect()) as $bahan)
                            <tr>
                                <td class="px-3.5 py-[11px]">{{ $bahan->nama_bahan }}</td>
                                <td class="px-3.5 py-[11px]">{{ rtrim(rtrim(number_format($bahan->stok, 2, ',', '.'), '0'), ',') }} {{ $bahan->satuan }}</td>
                                <td class="px-3.5 py-[11px]">{{ rtrim(rtrim(number_format($bahan->batas_minimum, 2, ',', '.'), '0'), ',') }} {{ $bahan->satuan }}</td>
                                <td class="px-3.5 py-[11px] text-[#c0392b]">{{ $bahan->alasanMenipis() ?? 'Menipis' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3.5 py-[11px] text-[#7d736c]">Semua bahan berstatus Aman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="text-[11px] text-[#7d736c]">Daftar kosong jika semua bahan berstatus Aman</p>
        </div>

        {{-- Kolom 2: catatan pengajuan restok --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card>
                <p class="text-[13px] font-semibold">Catatan Pengajuan Restok</p>

                <form action="{{ route('manajer.catatan-restok.store') }}" method="POST" class="flex flex-col gap-2">
                    @csrf
                    <x-ui.field label="Bahan" name="id_bahan">
                        <select id="id_bahan" name="id_bahan" class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none">
                            <option value="">Pilih bahan menipis</option>
                            @foreach (($daftarBahanMenipis ?? collect()) as $bahan)
                                <option value="{{ $bahan->id_bahan }}">{{ $bahan->nama_bahan }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>

                    <x-ui.field label="Catatan" name="catatan" placeholder="Tulis catatan pengajuan" required />

                    <x-ui.button class="w-full">Simpan Catatan</x-ui.button>
                </form>

                @if ($errors->any())
                    <div role="alert" class="text-xs text-[#c0392b]">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if ($catatanRestok->isNotEmpty())
                    <div class="mt-3 flex flex-col gap-2 border-t border-[#e0dad4] pt-3">
                        <p class="text-xs font-semibold">Catatan terbaru</p>
                        @foreach ($catatanRestok as $catatan)
                            <p class="text-xs">{{ $catatan->bahanBaku->nama_bahan }}: {{ $catatan->catatan }}</p>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>
    </div>
@endsection