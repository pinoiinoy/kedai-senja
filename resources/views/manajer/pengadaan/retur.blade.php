@extends('layouts.manajer')

@section('title', 'Retur Barang')
@section('heading', 'Retur Barang PB-' . str_pad($pembelian->id_pembelian, 3, '0', STR_PAD_LEFT))

@section('content')
    <x-ui.card class="max-w-[520px] gap-3">
        @if ($errors->any())
            <div role="alert" class="text-sm text-[#c0392b]">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <p class="text-sm">Catat retur seluruh barang PO kepada {{ $pembelian->supplier->nama_supplier }}.</p>
        <p class="text-xs text-[#7d736c]">Stok tidak bertambah. Retur hanya dapat diproses sebelum PO diterima.</p>
        <div class="flex gap-2">
            @if ($pembelian->status_pembelian === 'PO dibuat')
                <form action="{{ route('manajer.pengadaan.retur.proses', $pembelian->id_pembelian) }}" method="POST" onsubmit="return confirm('Catat retur seluruh barang PO ini?');">
                    @csrf
                    <x-ui.button type="submit" variant="danger">Konfirmasi retur</x-ui.button>
                </form>
            @else
                <p class="text-sm text-[#c0392b]">Retur tidak dapat dilakukan pada status {{ $pembelian->status_pembelian }}.</p>
            @endif
            <x-ui.button variant="secondary" :href="route('manajer.pengadaan.show', $pembelian->id_pembelian)">Batal</x-ui.button>
        </div>
    </x-ui.card>
@endsection
