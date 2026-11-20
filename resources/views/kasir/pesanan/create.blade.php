@extends('layouts.kasir')

@section('title', 'Buat Pesanan')
@section('heading', 'Buat Pesanan')

@section('content')
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">

        {{-- Kolom 1: daftar menu --}}
        <div class="flex min-w-0 flex-1 flex-col gap-3">
            <p class="text-[13px] font-semibold">
                Daftar Menu (aktif, memiliki resep, stok cukup)
            </p>

            @forelse ($menus as $m)
                <x-ui.card class="gap-1">
                    <div class="flex items-center gap-2 text-[13px] font-semibold">
                        <p class="flex-1">{{ $m['nama'] }}</p>

                        <p class="text-xs font-normal {{ $m['tersedia'] ? '' : 'text-[#c0392b]' }}">
                            {{ $m['tersedia'] ? 'Tersedia' : 'Habis / Tidak tersedia' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 text-xs">
                        <p class="flex-1">
                            Rp {{ number_format($m['harga'], 0, ',', '.') }}
                        </p>

                        @if ($m['tersedia'])
                            <button
                                type="button"
                                data-add-menu="{{ $m['id'] }}"
                                class="cursor-pointer font-semibold text-[#6f4424] hover:underline"
                            >
                                + Tambah
                            </button>
                        @else
                            <p class="text-[#7d736c]">Tidak dapat dipilih</p>
                        @endif
                    </div>
                </x-ui.card>
            @empty
                <x-ui.card>
                    <p class="text-[13px] text-[#7d736c]">
                        Belum ada menu yang tersedia untuk dipesan.
                    </p>
                </x-ui.card>
            @endforelse
        </div>

        {{-- Kolom 2: keranjang pesanan --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="gap-3">
                <p class="text-[13px] font-semibold">Pesanan</p>

                {{-- Isi keranjang dibuat oleh JavaScript --}}
                <div id="keranjang" class="flex flex-col gap-3">
                    <p class="text-[13px] text-[#7d736c]">
                        Belum ada menu yang ditambahkan.
                    </p>
                </div>

                {{-- Form pesanan --}}
                <form
                    id="form-pesanan"
                    method="POST"
                    action="{{ route('kasir.pesanan.store') }}"
                    class="flex flex-col gap-3"
                >
                    @csrf

                    @if ($errors->any())
                        <div role="alert" class="flex flex-col gap-1 text-[12px] text-[#c0392b]">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    {{-- Tempat menyimpan data menu dan jumlah --}}
                    <div id="input-items"></div>

                    <x-ui.field label="Nomor Meja (1 - 10)" name="nomor_meja">
                        <select
                            id="nomor_meja"
                            name="nomor_meja"
                            required
                            class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none"
                        >
                            <option value="">Pilih meja</option>
                            @for ($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" @selected((string) old('nomor_meja') === (string) $i)>{{ $i }}</option>
                            @endfor
                        </select>
                    </x-ui.field>

                    <x-ui.field label="Metode Pembayaran" name="metode_pembayaran">
                        <select
                            id="metode_pembayaran"
                            name="metode_pembayaran"
                            required
                            class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] focus:border-[#6f4424] focus:outline-none"
                        >
                            <option value="Tunai" @selected(old('metode_pembayaran', 'Tunai') === 'Tunai')>Tunai</option>
                            <option value="QRIS" @selected(old('metode_pembayaran') === 'QRIS')>QRIS</option>
                        </select>
                    </x-ui.field>

                    {{-- Perhitungan harga --}}
                    <div class="flex flex-col gap-2 text-[13px]">
                        <div class="flex gap-2 text-[#7d736c]">
                            <p class="flex-1">Subtotal</p>
                            <p id="subtotal">Rp 0</p>
                        </div>

                        <div class="flex gap-2 text-[#7d736c]">
                            <p class="flex-1">Service 5%</p>
                            <p id="service">Rp 0</p>
                        </div>

                        <div class="flex gap-2 text-[#7d736c]">
                            <p class="flex-1">Pajak 10% (subtotal + service)</p>
                            <p id="pajak">Rp 0</p>
                        </div>

                        <div class="flex gap-2 font-semibold">
                            <p class="flex-1">Total</p>
                            <p id="total">Rp 0</p>
                        </div>
                    </div>

                    <p class="text-[11px] text-[#7d736c]">
                        Jika stok kurang: pesanan ditolak dan bahan yang kurang ditampilkan.
                    </p>

                    <x-ui.button id="tombol-buat-pesanan" type="submit" disabled class="w-full">
                        Buat Pesanan
                    </x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </div>

    {{-- JavaScript keranjang --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const menus = @json($menus);
            const keranjang = new Map();
            const previousItems = @json($previousItems);

            const keranjangElement = document.getElementById('keranjang');
            const inputItems = document.getElementById('input-items');
            const formPesanan = document.getElementById('form-pesanan');
            const tombolSimpan = document.getElementById('tombol-buat-pesanan');

            const subtotalElement = document.getElementById('subtotal');
            const serviceElement = document.getElementById('service');
            const pajakElement = document.getElementById('pajak');
            const totalElement = document.getElementById('total');

            previousItems.forEach(({ id, jumlah }) => {
                const menu = menus.find(item => Number(item.id) === Number(id));

                if (menu) {
                    keranjang.set(Number(id), {
                        nama: menu.nama,
                        harga: Number(menu.harga),
                        jumlah: Number(jumlah)
                    });
                }
            });

            const formatRupiah = (angka) => {
                return 'Rp ' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(angka);
            };

            function renderKeranjang() {
                keranjangElement.innerHTML = '';
                inputItems.innerHTML = '';

                if (tombolSimpan) {
                    tombolSimpan.disabled = keranjang.size === 0;
                }

                if (keranjang.size === 0) {
                    keranjangElement.innerHTML = `
                        <p class="text-[13px] text-[#7d736c]">
                            Belum ada menu yang ditambahkan.
                        </p>
                    `;
                }

                let subtotal = 0;

                keranjang.forEach((item, id) => {
                    const jumlahHarga = item.harga * item.jumlah;
                    subtotal += jumlahHarga;

                    const baris = document.createElement('div');
                    baris.className = 'flex flex-col gap-2 border-b border-[#e0dad4] pb-3';

                    const nama = document.createElement('p');
                    nama.className = 'text-[13px] font-semibold';
                    nama.textContent = item.nama;

                    const bagianBawah = document.createElement('div');
                    bagianBawah.className = 'flex items-center gap-2 text-xs';

                    const harga = document.createElement('p');
                    harga.className = 'flex-1 text-[#7d736c]';
                    harga.textContent = formatRupiah(jumlahHarga);

                    const tombolKurang = document.createElement('button');
                    tombolKurang.type = 'button';
                    tombolKurang.textContent = '−';
                    tombolKurang.className = 'rounded border border-[#e0dad4] px-2 py-1';
                    tombolKurang.addEventListener('click', () => ubahJumlah(id, -1));

                    const jumlah = document.createElement('span');
                    jumlah.textContent = item.jumlah;

                    const tombolTambah = document.createElement('button');
                    tombolTambah.type = 'button';
                    tombolTambah.textContent = '+';
                    tombolTambah.className = 'rounded border border-[#e0dad4] px-2 py-1';
                    tombolTambah.addEventListener('click', () => ubahJumlah(id, 1));

                    const tombolHapus = document.createElement('button');
                    tombolHapus.type = 'button';
                    tombolHapus.textContent = 'Hapus';
                    tombolHapus.className = 'font-semibold text-[#c0392b]';
                    tombolHapus.addEventListener('click', () => {
                        keranjang.delete(id);
                        renderKeranjang();
                    });

                    bagianBawah.append(
                        harga,
                        tombolKurang,
                        jumlah,
                        tombolTambah,
                        tombolHapus
                    );

                    baris.append(nama, bagianBawah);
                    keranjangElement.appendChild(baris);

                    // Input tersembunyi untuk dikirim ke controller nanti.
                    const inputId = document.createElement('input');
                    inputId.type = 'hidden';
                    inputId.name = `items[${id}][id_menu]`;
                    inputId.value = id;

                    const inputJumlah = document.createElement('input');
                    inputJumlah.type = 'hidden';
                    inputJumlah.name = `items[${id}][jumlah]`;
                    inputJumlah.value = item.jumlah;

                    inputItems.append(inputId, inputJumlah);
                });

                const biayaLayanan = Math.round(subtotal * 0.05);
                const pajak = Math.round((subtotal + biayaLayanan) * 0.10);
                const total = subtotal + biayaLayanan + pajak;

                subtotalElement.textContent = formatRupiah(subtotal);
                serviceElement.textContent = formatRupiah(biayaLayanan);
                pajakElement.textContent = formatRupiah(pajak);
                totalElement.textContent = formatRupiah(total);
            }

            formPesanan.addEventListener('submit', function (event) {
                if (keranjang.size === 0) {
                    event.preventDefault();
                }
            });

            function ubahJumlah(id, perubahan) {
                const item = keranjang.get(id);

                if (!item) return;

                item.jumlah += perubahan;

                if (item.jumlah <= 0) {
                    keranjang.delete(id);
                }

                renderKeranjang();
            }

            // Tombol + Tambah pada daftar menu.
            document.querySelectorAll('[data-add-menu]').forEach(tombol => {
                tombol.addEventListener('click', function () {
                    const id = Number(this.dataset.addMenu);
                    const menu = menus.find(item => Number(item.id) === id);

                    if (!menu || !menu.tersedia) return;

                    if (keranjang.has(id)) {
                        keranjang.get(id).jumlah++;
                    } else {
                        keranjang.set(id, {
                            nama: menu.nama,
                            harga: Number(menu.harga),
                            jumlah: 1
                        });
                    }

                    renderKeranjang();
                });
            });

            renderKeranjang();
        });
    </script>
@endsection