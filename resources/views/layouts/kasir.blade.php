<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    <title>@yield('title') - Kedai Senja</title>
</head>
<body class="bg-[#f8f5f1] font-[family-name:Inter,ui-sans-serif,system-ui,sans-serif] text-[#261e1a]">
    <div class="flex min-h-screen print:block print:min-h-0">
        @include('layouts.partials.sidebar', [
            'brand' => 'Kedai Kopi Senja - Kasir',
            'items' => [
                ['label' => 'Pesanan',                  'route' => 'kasir.dashboard',      'aktif' => ['kasir.dashboard', 'kasir.pesanan.show', 'kasir.pesanan.batal', 'kasir.pesanan.pembayaran']],
                ['label' => 'Buat Pesanan',             'route' => 'kasir.pesanan.create', 'aktif' => ['kasir.pesanan.create']],
                ['label' => 'Daftar Menu',              'route' => 'kasir.menu',           'aktif' => ['kasir.menu']],
                ['label' => 'Reset Password Pelanggan', 'route' => 'kasir.reset-password', 'aktif' => ['kasir.reset-password']],
                ['label' => 'Ganti Password',           'route' => 'kasir.password',       'aktif' => ['kasir.password']],
            ],
        ])

        <main class="flex min-w-0 flex-1 flex-col gap-4 p-6 print:block print:p-0">
            <h1 class="text-[22px] font-semibold print:hidden">@yield('heading')</h1>

            @if (session('success'))
                <p class="rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#2e7d32] print:hidden">{{ session('success') }}</p>
            @endif
            @if (session('error'))
                <p class="rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#c0392b] print:hidden">{{ session('error') }}</p>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>