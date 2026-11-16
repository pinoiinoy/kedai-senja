@extends('layouts.manajer')

@section('title', 'Kelola Menu')
@section('heading', 'Kelola Menu')

@section('content')
    <div>
        <x-ui.button :href="route('manajer.menu.create')">+ Tambah Menu</x-ui.button>
    </div>

    <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f0e4d8] font-semibold">
                <tr>
                    <th class="px-3.5 py-[11px]">No</th>
                    <th class="px-3.5 py-[11px]">Menu</th>
                    <th class="px-3.5 py-[11px]">Kategori</th>
                    <th class="px-3.5 py-[11px]">Harga</th>
                    <th class="px-3.5 py-[11px]">Status</th>
                    <th class="px-3.5 py-[11px]">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $menu)
                    <tr>
                        <td class="px-3.5 py-[11px]">{{ $loop->iteration }}</td>
                        <td class="px-3.5 py-[11px]">{{ $menu->nama_menu }}</td>
                        <td class="px-3.5 py-[11px]">{{ $menu->kategori }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px]">
                            @if ($menu->status_menu == 'Tersedia')
                                <span>Aktif</span>
                            @else
                                <span class="text-[#7d736c]">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-3.5 py-[11px]">
                            <a href="{{ route('manajer.menu.edit', $menu->id_menu) }}" class="font-semibold text-[#6f4424] hover:underline">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada data menu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
