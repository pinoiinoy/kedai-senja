@props(['label', 'name' => null, 'type' => 'text'])

{{-- Field form sesuai desain Figma: label kecil + input rounded. Jika ada slot (mis. <select>), slot dipakai menggantikan <input>. --}}
<div class="flex w-full flex-col gap-1">
    <label @if ($name) for="{{ $name }}" @endif class="text-[11px] text-[#7d736c]">{{ $label }}</label>

    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <input
            type="{{ $type }}"
            @if ($name) id="{{ $name }}" name="{{ $name }}" @endif
            {{ $attributes->merge(['class' => 'w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[13px] text-[#261e1a] placeholder:text-[#7d736c] focus:border-[#6f4424] focus:outline-none']) }}
        >
    @endif

    @if ($name)
        @error($name)
            <p class="text-[11px] text-[#c0392b]">{{ $message }}</p>
        @enderror
    @endif
</div>
