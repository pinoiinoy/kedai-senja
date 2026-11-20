{{-- Sidebar sesuai desain Figma. Variabel: $brand, $items = [['label','route','aktif'=>[pola route]]] --}}
<aside class="print:hidden flex min-h-screen w-[220px] shrink-0 flex-col gap-1.5 border-r border-[#e0dad4] bg-white p-4">
    <p class="text-sm font-semibold text-[#261e1a]">{{ $brand }}</p>

    @foreach ($items as $item)
        @php $aktif = request()->routeIs(...$item['aktif']); @endphp
        <a
            href="{{ route($item['route']) }}"
            class="rounded-md px-3 py-[9px] text-[13px] {{ $aktif ? 'bg-[#f0e4d8] font-semibold text-[#6f4424]' : 'text-[#261e1a] hover:bg-[#f8f5f1]' }}"
        >
            {{ $item['label'] }}
        </a>
    @endforeach

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-[9px] text-left text-[13px] text-[#261e1a] hover:bg-[#f8f5f1]">
            Logout
        </button>
    </form>
</aside>
