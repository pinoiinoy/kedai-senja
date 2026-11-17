@extends('layouts.kasir')

@section('title', 'Detail Pesanan')
@section('heading', 'Detail Pesanan #' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT))

@section('content')
    @if ($errors->any())
        <div role="alert" class="rounded-lg border border-[#e0dad4] bg-white p-3 text-sm text-[#c0392b]">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
        <div class="flex min-w-0 flex-1 flex-col">
            <x-ui.card class="text-[13px]">
                <div class="flex gap-2 font-semibold"><p class="flex-1">Meja</p><p>{{ $pesanan->nomor_meja }}</p></div>
                @foreach ($pesanan->detailPesanan as $detail)
                    <div class="flex gap-2">
                        <p class="flex-1">{{ $detail->jumlah }}x {{ $detail->nama_menu }}</p>
                        <p>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
                <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Subtotal</p><p>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</p></div>
                <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Service 5%</p><p>Rp {{ number_format($pesanan->biaya_layanan, 0, ',', '.') }}</p></div>
                <div class="flex gap-2 text-[#7d736c]"><p class="flex-1">Pajak 10% (subtotal + service)</p><p>Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</p></div>
                <div class="flex gap-2 font-semibold"><p class="flex-1">Total</p><p>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</p></div>
            </x-ui.card>
        </div>

        <div class="flex min-w-0 flex-1 flex-col gap-3">
            <x-ui.card>
                <p class="text-xs text-[#7d736c]">Alur status: Baru &gt; Diproses &gt; Siap diambil &gt; Selesai</p>
                <div class="flex gap-2 text-[13px] font-semibold"><p class="flex-1">Status saat ini</p><p>{{ $pesanan->status }}</p></div>
                <p class="text-[13px]">Pembayaran: {{ $pesanan->pembayaran?->status ?? 'Belum tercatat' }} ({{ $pesanan->metode_pembayaran }})</p>

                @if ($pesanan->status === 'Baru')
                    <div class="flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('kasir.pesanan.status', $pesanan->id_pesanan) }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="Diproses">
                            <x-ui.button type="submit">Proses</x-ui.button>
                        </form>
                        <x-ui.button variant="danger" :href="route('kasir.pesanan.batal', $pesanan->id_pesanan)">Batalkan</x-ui.button>
                    </div>
                @elseif ($pesanan->status === 'Diproses')
                    <form method="POST" action="{{ route('kasir.pesanan.status', $pesanan->id_pesanan) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="Siap diambil">
                        <x-ui.button type="submit">Siap diambil</x-ui.button>
                    </form>
                @elseif ($pesanan->status === 'Siap diambil')
                    <form method="POST" action="{{ route('kasir.pesanan.status', $pesanan->id_pesanan) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="Selesai">
                        <x-ui.button type="submit">Pesanan selesai</x-ui.button>
                    </form>
                @endif
            </x-ui.card>

            <x-ui.card>
                <p class="text-[13px] font-semibold">Log perubahan status</p>
                @forelse ($pesanan->logStatus as $log)
                    <div class="flex gap-2 text-xs">
                        <p class="flex-1">{{ $log->status_sebelum ? $log->status_sebelum . ' → ' : '' }}{{ $log->status_sesudah }} ({{ $log->user?->name ?? 'Sistem' }})</p>
                        <p>{{ $log->waktu?->format('d/m/Y H:i') }}</p>
                    </div>
                @empty
                    <p class="text-xs text-[#7d736c]">Belum ada log status.</p>
                @endforelse
            </x-ui.card>
        </div>
    </div>

    <div class="flex flex-wrap gap-2">
        <x-ui.button variant="secondary" :href="route('kasir.pesanan.pembayaran', $pesanan->id_pesanan)">Pembayaran &amp; Struk</x-ui.button>
        <x-ui.button variant="secondary" :href="route('kasir.dashboard')">Kembali ke daftar pesanan</x-ui.button>
    </div>
@endsection
