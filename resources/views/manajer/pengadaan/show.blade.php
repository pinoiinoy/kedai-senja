@extends('layouts.manajer')

@section('title', 'Detail Pengadaan')
@section('heading', 'Detail PO PB-' . str_pad($pembelian->id_pembelian, 3, '0', STR_PAD_LEFT))

@section('content')
    @if ($errors->any())
        <div role="alert" class="rounded-lg bg-white p-3 text-sm text-[#c0392b]">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <x-ui.card class="max-w-[760px] gap-3">
        <div class="flex gap-2 text-sm"><p class="flex-1">Supplier</p><p>{{ $pembelian->supplier->nama_supplier }}</p></div>
        <div class="flex gap-2 text-sm"><p class="flex-1">Tanggal PO</p><p>{{ $pembelian->tanggal_pembelian->format('d/m/Y') }}</p></div>
        <div class="flex gap-2 text-sm"><p class="flex-1">Status</p><p>{{ $pembelian->status_pembelian }}</p></div>
        @if ($pembelian->catatan_pengajuan)
            <p class="text-sm">Catatan: {{ $pembelian->catatan_pengajuan }}</p>
        @endif

        <div class="overflow-x-auto rounded-lg border border-[#e0dad4]">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#f0e4d8] font-semibold">
                    <tr><th class="px-3 py-2">Bahan</th><th class="px-3 py-2">Jumlah</th><th class="px-3 py-2">Harga/satuan</th><th class="px-3 py-2">Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach ($pembelian->detailPembelian as $detail)
                        <tr class="border-t border-[#f0e4d8]">
                            <td class="px-3 py-2">{{ $detail->bahanBaku->nama_bahan }} ({{ $detail->bahanBaku->satuan }})</td>
                            <td class="px-3 py-2">{{ number_format($detail->jumlah_dipesan, 2, ',', '.') }}</td>
                            <td class="px-3 py-2">Rp {{ number_format($detail->harga_satuan, 2, ',', '.') }}</td>
                            <td class="px-3 py-2">Rp {{ number_format($detail->subtotal, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot><tr class="font-semibold"><td colspan="3" class="px-3 py-2 text-right">Total</td><td class="px-3 py-2">Rp {{ number_format($pembelian->total_pembelian, 2, ',', '.') }}</td></tr></tfoot>
            </table>
        </div>

        @if ($pembelian->status_pembelian === 'PO dibuat')
            <div class="flex flex-wrap gap-2">
                <form action="{{ route('manajer.pengadaan.terima', $pembelian->id_pembelian) }}" method="POST" onsubmit="return confirm('Konfirmasi semua barang sesuai dan catat stok masuk?');">
                    @csrf
                    <x-ui.button>Barang sesuai - terima</x-ui.button>
                </form>
                <x-ui.button variant="danger" :href="route('manajer.pengadaan.retur', $pembelian->id_pembelian)">Barang tidak sesuai - retur</x-ui.button>
            </div>
        @endif
        <x-ui.button variant="secondary" :href="route('manajer.pengadaan.index')">Kembali</x-ui.button>
    </x-ui.card>
@endsection
