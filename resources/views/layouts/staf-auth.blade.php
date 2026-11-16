<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    <title>@yield('title') - Kedai Senja</title>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#f8f5f1] p-4 font-[family-name:Inter,ui-sans-serif,system-ui,sans-serif] text-[#261e1a]">
    <div class="flex w-[380px] max-w-full flex-col gap-3 rounded-[10px] border border-[#e0dad4] bg-white p-4">
        <h1 class="text-xl font-semibold">@yield('heading')</h1>
        @yield('content')
    </div>
</body>
</html>
