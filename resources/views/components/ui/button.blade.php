@props(['variant' => 'primary', 'href' => null, 'type' => 'submit'])

@php
    $base = 'inline-flex items-center justify-center rounded-lg px-4 py-2.5 text-[13px] font-semibold whitespace-nowrap cursor-pointer';
    $warna = [
        'primary'   => 'bg-[#6f4424] text-white hover:bg-[#5c371c]',
        'secondary' => 'border border-[#e0dad4] bg-white text-[#261e1a] hover:bg-[#f8f5f1]',
        'danger'    => 'bg-[#c0392b] text-white hover:bg-[#a83226]',
    ][$variant] ?? '';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$base $warna"]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$base $warna"]) }}>{{ $slot }}</button>
@endif
