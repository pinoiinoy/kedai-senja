@extends('layouts.manajer')

@section('title', 'Pengadaan Bahan Baku')
@section('heading', 'Pengadaan Bahan Baku')

@section('content')
    <div class="flex flex-wrap gap-2">
        <x-ui.button :href="route('manajer.pengadaan.create')">+ Buat PO</x-ui.button>
        <x-ui.button variant="secondary" :href="route('manajer.supplier.index')">Kelola Supplier</x-ui.button>
    </div>

    <div class="overflow-x-auto rounded-lg border border-[#e0dad4] bg-white">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f0e4d8] font-semibold">
                <tr>
                    <th class="px-3.5 py-[11px]">No PO</th>
                    <th class="px-3.5 py-[11px]">Supplier</th>
                    <th class="px-3.5 py-[11px]">Tanggal</th>
                    <th class="px-3.5 py-[11px]">Total</th>
                    <th class="px-3.5 py-[11px]">Status</th>
                    <th class="px-3.5 py-[11px]">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pembelian as $po)
                    <tr class="border-t border-[#f0e4d8]">
                        <td class="px-3.5 py-[11px]">PB-{{ str_pad($po->id_pembelian, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-3.5 py-[11px]">{{ $po->supplier->nama_supplier }}</td>
                        <td class="px-3.5 py-[11px]">{{ $po->tanggal_pembelian->format('d M Y') }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($po->total_pembelian, 0, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px]">{{ $po->status_pembelian }}</td>
                        <td class="px-3.5 py-[11px]">
                            <a href="{{ route('manajer.pengadaan.show', $po->id_pembelian) }}" class="font-semibold text-[#6f4424] hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada PO.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
