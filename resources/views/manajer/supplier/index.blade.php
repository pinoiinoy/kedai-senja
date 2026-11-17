@extends('layouts.manajer')

@section('title', 'Kelola Supplier')
@section('heading', 'Kelola Supplier')

@section('content')
    <x-ui.button :href="route('manajer.supplier.create')">+ Tambah Supplier</x-ui.button>
    <div class="overflow-x-auto rounded-lg border border-[#e0dad4] bg-white">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f0e4d8] font-semibold">
                <tr><th class="px-3.5 py-[11px]">Nama Supplier</th><th class="px-3.5 py-[11px]">No. HP</th><th class="px-3.5 py-[11px]">Alamat</th><th class="px-3.5 py-[11px]">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($supplier as $vendor)
                    <tr class="border-t border-[#f0e4d8]">
                        <td class="px-3.5 py-[11px]">{{ $vendor->nama_supplier }}</td>
                        <td class="px-3.5 py-[11px]">{{ $vendor->no_hp }}</td>
                        <td class="px-3.5 py-[11px]">{{ $vendor->alamat }}</td>
                        <td class="px-3.5 py-[11px]">
                            <div class="flex gap-3">
                                <a href="{{ route('manajer.supplier.edit', $vendor->id_supplier) }}" class="font-semibold text-[#6f4424]">Ubah</a>
                                <form action="{{ route('manajer.supplier.destroy', $vendor->id_supplier) }}" method="POST" onsubmit="return confirm('Hapus supplier ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cursor-pointer font-semibold text-[#c0392b]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
