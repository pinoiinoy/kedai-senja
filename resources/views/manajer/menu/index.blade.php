    @extends('layouts.manajer')

    @section('title', 'Kelola Menu')
    @section('heading', 'Kelola Menu')

    @section('content')
        <div>
            <x-ui.button :href="route('manajer.menu.create')">+ Tambah Menu</x-ui.button>
        </div>

        <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
            <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#f0e4d8] font-semibold">
                            <tr>
                                <th class="px-3.5 py-[11px]">No</th>
                                <th class="px-3.5 py-[11px]">Menu</th>
                                <th class="px-3.5 py-[11px]">Kategori</th>
                                <th class="px-3.5 py-[11px]">Harga</th>
                                <th class="px-3.5 py-[11px]">Status</th>
                                <th class="px-3.5 py-[11px]">Formula resep</th>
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
                                <div class="flex flex-col items-start gap-1">
                                    @if ($menu->resep)
                                        @php($jumlahBahan = $menu->resep->detailResep->count())
                                        <span>{{ $jumlahBahan }} bahan</span>
                                    @else
                                        <span class="text-[#7d736c]">Belum ada resep</span>
                                        <a href="{{ route('manajer.menu.resep.edit', $menu->id_menu) }}" class="font-semibold text-[#6f4424] hover:underline">Tambah formula resep</a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-3.5 py-[11px]">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('manajer.menu.edit', $menu->id_menu) }}" class="font-semibold text-[#6f4424] hover:underline">Ubah</a>
                                    @if (!$menu->resep && !$menu->detailPesanan()->exists())
                                        <form action="{{ route('manajer.menu.destroy', $menu->id_menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer font-semibold text-[#c0392b] hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada data menu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
            </div>
        </div>

        <section class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
            <div class="border-b border-[#e0dad4] px-4 py-3">
                <h2 class="text-sm font-semibold">Formula Resep</h2>
                <p class="mt-1 text-xs text-[#7d736c]">Daftar bahan dan takaran untuk setiap menu.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#f0e4d8] font-semibold">
                        <tr>
                            <th class="px-3.5 py-[11px]">No</th>
                            <th class="px-3.5 py-[11px]">Menu</th>
                            <th class="px-3.5 py-[11px]">Bahan formula</th>
                            <th class="px-3.5 py-[11px]">Jumlah bahan</th>
                            <th class="px-3.5 py-[11px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $menu)
                            @php($detailResep = $menu->resep?->detailResep ?? collect())
                            <tr class="border-t border-[#f0e4d8] align-top">
                                <td class="px-3.5 py-[11px]">{{ $loop->iteration }}</td>
                                <td class="px-3.5 py-[11px] font-medium">{{ $menu->nama_menu }}</td>
                                <td class="px-3.5 py-[11px]">
                                    @if ($detailResep->isNotEmpty())
                                        <ul class="flex flex-col gap-1">
                                            @foreach ($detailResep as $detail)
                                                <li>{{ $detail->bahanBaku->nama_bahan }} - {{ number_format((float) $detail->jumlah_kebutuhan, 2, ',', '.') }} {{ $detail->satuan }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-[#7d736c]">Belum ada resep</span>
                                    @endif
                                </td>
                                <td class="px-3.5 py-[11px]">{{ $detailResep->count() }} bahan</td>
                                <td class="px-3.5 py-[11px]">
                                    @if ($menu->resep)
                                        <a href="{{ route('manajer.menu.resep.edit', $menu->id_menu) }}" class="font-semibold text-[#6f4424] hover:underline">Ubah formula</a>
                                    @else
                                        <a href="{{ route('manajer.menu.resep.edit', $menu->id_menu) }}" class="font-semibold text-[#6f4424] hover:underline">Tambah formula resep</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3.5 py-[11px] text-[#7d736c]">Belum ada data menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endsection
