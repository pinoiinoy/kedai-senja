@extends('layouts.manajer')

@section('title', 'Buat PO')
@section('heading', 'Buat Surat Pesanan Pembelian')

@section('content')
    <x-ui.card class="max-w-[760px] gap-3">
        @if ($errors->any())
            <div role="alert" class="text-sm text-[#c0392b]">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($supplier->isEmpty())
            <p class="text-sm">Tambahkan supplier terlebih dahulu sebelum membuat PO.</p>
            <x-ui.button :href="route('manajer.supplier.create')">Tambah Supplier</x-ui.button>
        @elseif ($bahanBaku->isEmpty())
            <p class="text-sm">Tambahkan bahan baku terlebih dahulu sebelum membuat PO.</p>
        @else
            @php
                $baris = old('items', [['id_bahan' => '', 'jumlah_dipesan' => '', 'harga_satuan' => '']]);
            @endphp
            <form action="{{ route('manajer.pengadaan.store') }}" method="POST" class="flex flex-col gap-3">
                @csrf
                <x-ui.field label="Supplier" name="id_supplier">
                    <select id="id_supplier" name="id_supplier" required class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px]">
                        <option value="">Pilih supplier</option>
                        @foreach ($supplier as $vendor)
                            <option value="{{ $vendor->id_supplier }}" @selected((string) old('id_supplier') === (string) $vendor->id_supplier)>{{ $vendor->nama_supplier }}</option>
                        @endforeach
                    </select>
                </x-ui.field>

                <x-ui.field label="Tanggal PO" type="date" name="tanggal_pembelian" :value="old('tanggal_pembelian', now()->toDateString())" required />
                <x-ui.field label="Catatan pengajuan (opsional)" name="catatan_pengajuan" :value="old('catatan_pengajuan')" />

                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold">Bahan yang dipesan</p>
                    <button id="tambah-bahan" type="button" class="text-sm font-semibold text-[#6f4424]">+ Tambah bahan</button>
                </div>
                <div id="daftar-bahan" class="flex flex-col gap-3">
                    @foreach ($baris as $index => $item)
                        <div class="baris-bahan grid gap-2 rounded-lg border border-[#e0dad4] p-3 sm:grid-cols-[1fr_130px_150px_auto]">
                            <label class="flex flex-col gap-1 text-[11px] text-[#7d736c]">Bahan
                                <select name="items[{{ $index }}][id_bahan]" required class="rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px]">
                                    <option value="">Pilih bahan</option>
                                    @foreach ($bahanBaku as $bahan)
                                        <option value="{{ $bahan->id_bahan }}" @selected((string) ($item['id_bahan'] ?? '') === (string) $bahan->id_bahan)>{{ $bahan->nama_bahan }} ({{ $bahan->satuan }})</option>
                                    @endforeach
                                </select>
                            </label>
                            <x-ui.field label="Jumlah" type="number" name="items[{{ $index }}][jumlah_dipesan]" :value="$item['jumlah_dipesan'] ?? ''" min="0.01" step="0.01" required />
                            <x-ui.field label="Harga/satuan" type="number" name="items[{{ $index }}][harga_satuan]" :value="$item['harga_satuan'] ?? ''" min="0.01" step="0.01" required />
                            <button type="button" class="hapus-bahan self-end text-sm font-semibold text-[#c0392b]">Hapus</button>
                        </div>
                    @endforeach
                </div>

                <template id="template-baris-bahan">
                    <div class="baris-bahan grid gap-2 rounded-lg border border-[#e0dad4] p-3 sm:grid-cols-[1fr_130px_150px_auto]">
                        <label class="flex flex-col gap-1 text-[11px] text-[#7d736c]">Bahan
                            <select name="items[__INDEX__][id_bahan]" required class="rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px]">
                                <option value="">Pilih bahan</option>
                                @foreach ($bahanBaku as $bahan)
                                    <option value="{{ $bahan->id_bahan }}">{{ $bahan->nama_bahan }} ({{ $bahan->satuan }})</option>
                                @endforeach
                            </select>
                        </label>
                        <x-ui.field label="Jumlah" type="number" name="items[__INDEX__][jumlah_dipesan]" min="0.01" step="0.01" required />
                        <x-ui.field label="Harga/satuan" type="number" name="items[__INDEX__][harga_satuan]" min="0.01" step="0.01" required />
                        <button type="button" class="hapus-bahan self-end text-sm font-semibold text-[#c0392b]">Hapus</button>
                    </div>
                </template>

                <p class="text-xs text-[#7d736c]">PO dicatat di aplikasi. Pengiriman ke supplier dan sinkronisasi supplier API belum dikonfigurasi.</p>
                <div class="flex gap-2">
                    <x-ui.button>Simpan PO</x-ui.button>
                    <x-ui.button variant="secondary" :href="route('manajer.pengadaan.index')">Batal</x-ui.button>
                </div>
            </form>

            <script>
                (() => {
                    const list = document.getElementById('daftar-bahan');
                    const template = document.getElementById('template-baris-bahan');
                    let nextIndex = {{ count($baris) }};

                    list.addEventListener('click', (event) => {
                        if (!event.target.matches('.hapus-bahan')) return;
                        if (list.querySelectorAll('.baris-bahan').length <= 1) return;
                        event.target.closest('.baris-bahan').remove();
                    });

                    document.getElementById('tambah-bahan').addEventListener('click', () => {
                        list.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__INDEX__/g, nextIndex++));
                    });
                })();
            </script>
        @endif
    </x-ui.card>
@endsection
