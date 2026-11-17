@extends('layouts.manajer')

@section('title', 'Formula Resep')
@section('heading', 'Formula Resep')

@section('content')
    @php
        $barisBahan = old('bahan');

        if ($barisBahan === null || $barisBahan === []) {
            $barisBahan = $resep
                ? $resep->detailResep->map(fn ($detail) => [
                    'id_bahan' => $detail->id_bahan,
                    'jumlah_kebutuhan' => $detail->jumlah_kebutuhan,
                ])->all()
                : [];
        }

        if ($barisBahan === []) {
            $barisBahan = [['id_bahan' => '', 'jumlah_kebutuhan' => '']];
        }

        $jumlahBahanTerpilih = collect($barisBahan)
            ->filter(fn ($baris) => !empty($baris['id_bahan']))
            ->count();
    @endphp

    <x-ui.card class="max-w-[760px] gap-4">
        <div>
            <h2 class="text-base font-semibold">{{ $menu->nama_menu }}</h2>
            <p class="mt-1 text-[13px] text-[#7d736c]">Tambahkan bahan dan takaran untuk formula menu ini.</p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-[#e0dad4] bg-[#fff8f5] px-3 py-2 text-[13px] text-[#c0392b]">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($bahanBaku->isEmpty())
            <p class="rounded-lg border border-[#e0dad4] bg-[#fff8f5] px-3 py-2 text-[13px]">
                Belum ada bahan baku. Tambahkan bahan baku terlebih dahulu sebelum membuat formula.
                <a href="{{ route('manajer.bahan-baku.create') }}" class="font-semibold text-[#6f4424] hover:underline">Tambah bahan baku</a>
            </p>
        @endif

        <form
            action="{{ $resep
                ? route('manajer.menu.resep.update', $menu->id_menu)
                : route('manajer.menu.resep.store', $menu->id_menu) }}"
            method="POST"
            class="flex flex-col gap-4"
        >
            @csrf
            @if ($resep)
                @method('PUT')
            @endif

            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-semibold">Bahan formula</h3>
                <span class="text-[13px] text-[#7d736c]">Jumlah bahan: <strong id="jumlah-bahan">{{ $jumlahBahanTerpilih }}</strong></span>
            </div>

            <div id="daftar-bahan" class="flex flex-col gap-3">
                @foreach ($barisBahan as $index => $baris)
                    @php
                        $bahanTerpilih = $bahanBaku->firstWhere('id_bahan', $baris['id_bahan'] ?? null);
                    @endphp
                    <div class="baris-bahan grid gap-2 rounded-lg border border-[#e0dad4] p-3 sm:grid-cols-[1fr_150px_auto] sm:items-end">
                        <label class="flex flex-col gap-1 text-[13px] font-medium">
                            Bahan baku
                            <select name="bahan[{{ $index }}][id_bahan]" required class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px]">
                                <option value="">-- Pilih bahan --</option>
                                @foreach ($bahanBaku as $bahan)
                                    <option
                                        value="{{ $bahan->id_bahan }}"
                                        data-satuan="{{ $bahan->satuan }}"
                                        @selected((string) ($baris['id_bahan'] ?? '') === (string) $bahan->id_bahan)
                                    >{{ $bahan->nama_bahan }} ({{ $bahan->satuan }})</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="flex flex-col gap-1 text-[13px] font-medium">
                            Takaran
                            <div class="flex items-center gap-2">
                                <input
                                    type="number"
                                    name="bahan[{{ $index }}][jumlah_kebutuhan]"
                                    value="{{ $baris['jumlah_kebutuhan'] ?? '' }}"
                                    min="0.01"
                                    step="0.01"
                                    required
                                    class="w-full rounded-lg border border-[#e0dad4] px-3 py-2.5 text-[13px]"
                                >
                                <span class="satuan-bahan min-w-8 text-[#7d736c]">{{ $bahanTerpilih?->satuan ?? '' }}</span>
                            </div>
                        </label>

                        <button type="button" class="hapus-bahan cursor-pointer rounded-lg px-3 py-2.5 text-[13px] font-semibold text-[#c0392b] hover:bg-[#fff1ec]">Hapus</button>
                    </div>
                @endforeach
            </div>

            <template id="template-baris-bahan">
                <div class="baris-bahan grid gap-2 rounded-lg border border-[#e0dad4] p-3 sm:grid-cols-[1fr_150px_auto] sm:items-end">
                    <label class="flex flex-col gap-1 text-[13px] font-medium">
                        Bahan baku
                        <select name="bahan[__INDEX__][id_bahan]" required class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px]">
                            <option value="">-- Pilih bahan --</option>
                            @foreach ($bahanBaku as $bahan)
                                <option value="{{ $bahan->id_bahan }}" data-satuan="{{ $bahan->satuan }}">{{ $bahan->nama_bahan }} ({{ $bahan->satuan }})</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="flex flex-col gap-1 text-[13px] font-medium">
                        Takaran
                        <div class="flex items-center gap-2">
                            <input type="number" name="bahan[__INDEX__][jumlah_kebutuhan]" min="0.01" step="0.01" required class="w-full rounded-lg border border-[#e0dad4] px-3 py-2.5 text-[13px]">
                            <span class="satuan-bahan min-w-8 text-[#7d736c]"></span>
                        </div>
                    </label>
                    <button type="button" class="hapus-bahan cursor-pointer rounded-lg px-3 py-2.5 text-[13px] font-semibold text-[#c0392b] hover:bg-[#fff1ec]">Hapus</button>
                </div>
            </template>

            <div class="flex flex-wrap gap-2">
                <button id="tambah-bahan" type="button" @disabled($bahanBaku->isEmpty()) class="cursor-pointer rounded-lg border border-[#6f4424] px-3 py-2 text-[13px] font-semibold text-[#6f4424] hover:bg-[#f8f5f1] disabled:cursor-not-allowed disabled:opacity-50">+ Tambah bahan</button>
                <x-ui.button :disabled="$bahanBaku->isEmpty()">Simpan formula</x-ui.button>
                <x-ui.button variant="secondary" :href="route('manajer.menu.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <script>
        (() => {
            const list = document.getElementById('daftar-bahan');
            const template = document.getElementById('template-baris-bahan');
            const count = document.getElementById('jumlah-bahan');
            let nextIndex = {{ count($barisBahan) }};

            const updateCount = () => {
                count.textContent = [...list.querySelectorAll('.baris-bahan select')]
                    .filter((select) => select.value !== '')
                    .length;
            };

            list.addEventListener('change', (event) => {
                if (!event.target.matches('select')) return;

                const selected = event.target.options[event.target.selectedIndex];
                event.target.closest('.baris-bahan').querySelector('.satuan-bahan').textContent =
                    selected.dataset.satuan || '';
                updateCount();
            });

            list.addEventListener('click', (event) => {
                if (!event.target.matches('.hapus-bahan')) return;
                if (list.querySelectorAll('.baris-bahan').length <= 1) return;

                event.target.closest('.baris-bahan').remove();
                updateCount();
            });

            document.getElementById('tambah-bahan').addEventListener('click', () => {
                const html = template.innerHTML.replace(/__INDEX__/g, nextIndex++);
                list.insertAdjacentHTML('beforeend', html);
                updateCount();
            });

            updateCount();
        })();
    </script>
@endsection
