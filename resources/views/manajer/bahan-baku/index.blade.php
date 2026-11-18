@extends('layouts.manajer')

@section('title', 'Kelola Bahan Baku')
@section('heading', 'Kelola Bahan Baku')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <x-ui.button :href="route('manajer.bahan-baku.create')">+ Tambah Bahan</x-ui.button>

        {{-- Tombol Sinkronisasi API Supplier Varian C --}}
        <form action="{{ route('manajer.bahan-baku.sinkronisasi') }}" method="POST">
            @csrf
            <button type="submit" class="bg-[#6f4424] hover:bg-[#58351b] text-white px-4 py-2 rounded-md text-xs font-semibold shadow transition duration-150">
                🔄 Sinkronisasi Harga Supplier
            </button>
        </form>
    </div>

    <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f0e4d8] font-semibold">
                <tr>
                    <th class="px-3.5 py-[11px]">No</th>
                    <th class="px-3.5 py-[11px]">Bahan</th>
                    <th class="px-3.5 py-[11px]">Satuan</th>
                    <th class="px-3.5 py-[11px]">Stok</th>
                    <th class="px-3.5 py-[11px]">Batas Min</th>
                    <th class="px-3.5 py-[11px]">Harga/Satuan</th>
                    <th class="px-3.5 py-[11px]">Status</th>
                    <th class="px-3.5 py-[11px]">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahanBaku as $bahan)
                    <tr>
                        <td class="px-3.5 py-[11px]">{{ $loop->iteration }}</td>
                        <td class="px-3.5 py-[11px]">{{ $bahan->nama_bahan }}</td>
                        <td class="px-3.5 py-[11px]">{{ $bahan->satuan }}</td>
                        <td class="px-3.5 py-[11px]">{{ $bahan->stok }}</td>
                        <td class="px-3.5 py-[11px]">{{ $bahan->batas_minimum }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($bahan->harga_per_satuan, 2, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px]">
                            @if ($bahan->stok <= $bahan->batas_minimum)
                                <span class="text-[#c0392b]">Menipis</span>
                            @else
                                <span>Aman</span>
                            @endif
                        </td>
                        <td class="px-3.5 py-[11px]">
                            <div class="flex items-center gap-3">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('manajer.bahan-baku.edit', $bahan->id_bahan) }}" class="font-semibold text-[#6f4424] hover:underline">Ubah</a>

                                {{-- Tombol Hapus --}}
                                <form
                                    action="{{ route('manajer.bahan-baku.destroy', $bahan->id_bahan) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus bahan baku ini?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cursor-pointer font-semibold text-[#c0392b] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada data bahan baku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection