<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    <title>@yield('title') - Kedai Senja</title>
</head>
<body class="bg-[#f8f5f1] font-[family-name:Inter,ui-sans-serif,system-ui,sans-serif] text-[#261e1a]">
    <div class="flex min-h-screen">
        @include('layouts.partials.sidebar', [
            'brand' => 'Kedai Kopi Senja - Manajer',
            'items' => [
                ['label' => 'Dashboard',            'route' => 'manajer.dashboard',          'aktif' => ['manajer.dashboard']],
                ['label' => 'Kelola Menu',          'route' => 'manajer.menu.index',         'aktif' => ['manajer.menu.*']],
                ['label' => 'Kelola Bahan Baku',    'route' => 'manajer.bahan-baku.index',   'aktif' => ['manajer.bahan-baku.*']],
                ['label' => 'Pengadaan Bahan Baku', 'route' => 'manajer.pengadaan.index',    'aktif' => ['manajer.pengadaan.*']],
                ['label' => 'Kelola Supplier',       'route' => 'manajer.supplier.index',     'aktif' => ['manajer.supplier.*']],
                ['label' => 'Catat Stok Masuk',     'route' => 'manajer.stok-masuk',         'aktif' => ['manajer.stok-masuk']],
                ['label' => 'Laporan',              'route' => 'manajer.laporan',            'aktif' => ['manajer.laporan']],
                ['label' => 'Ganti Password',       'route' => 'manajer.password',           'aktif' => ['manajer.password']],
            ],
        ])

        <main class="flex min-w-0 flex-1 flex-col gap-4 p-6">
            <h1 class="text-[22px] font-semibold">@yield('heading')</h1>

            @if (session('success') || session('succes'))
                <p class="rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#2e7d32]">{{ session('success') ?? session('succes') }}</p>
            @endif
            @if (session('error'))
                <p class="rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#c0392b]">{{ session('error') }}</p>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
