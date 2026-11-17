@extends('layouts.manajer')

@section('title', 'Catat Stok Masuk')
@section('heading', 'Catat Stok Masuk')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="gap-3">
                @if ($errors->any())
                    <div role="alert" class="text-sm text-[#c0392b]">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <form action="{{ route('manajer.stok-masuk.store') }}" method="POST" class="flex flex-col gap-3">
                    @csrf
                    <x-ui.field label="Bahan" name="id_bahan">
                        <select id="id_bahan" name="id_bahan" required class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px]">
                            <option value="">Pilih bahan</option>
                            @foreach ($bahanBaku as $bahan)
                                <option value="{{ $bahan->id_bahan }}" @selected((string) old('id_bahan') === (string) $bahan->id_bahan)>{{ $bahan->nama_bahan }} ({{ $bahan->satuan }})</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                    <x-ui.field label="Jumlah bahan baru" type="number" name="jumlah" :value="old('jumlah')" placeholder="0" min="0.01" step="0.01" required />
                    <x-ui.field label="Tanggal terima" type="date" name="tanggal" :value="old('tanggal', now()->toDateString())" required />
                    <x-ui.button class="w-full">Simpan stok masuk</x-ui.button>
                </form>
            </x-ui.card>
        </div>

        <div class="flex min-w-0 flex-1 flex-col gap-3">
            <p class="text-[13px] font-semibold">Riwayat Stok Masuk</p>
            <div class="overflow-x-auto rounded-lg border border-[#e0dad4] bg-white">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#f0e4d8] font-semibold">
                        <tr><th class="px-3.5 py-[11px]">Bahan</th><th class="px-3.5 py-[11px]">Jumlah</th><th class="px-3.5 py-[11px]">Tanggal</th><th class="px-3.5 py-[11px]">Keterangan</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $item)
                            <tr class="border-t border-[#f0e4d8]">
                                <td class="px-3.5 py-[11px]">{{ $item->bahanBaku->nama_bahan }} ({{ $item->bahanBaku->satuan }})</td>
                                <td class="px-3.5 py-[11px]">{{ number_format($item->jumlah, 2, ',', '.') }}</td>
                                <td class="px-3.5 py-[11px]">{{ $item->tanggal->format('d/m/Y') }}</td>
                                <td class="px-3.5 py-[11px]">{{ $item->keterangan }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada riwayat stok masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
