@extends('layouts.kasir')

@section('title', 'Daftar Menu')
@section('heading', 'Daftar Menu')

@section('content')
    <div class="overflow-hidden rounded-lg border border-[#e0dad4] bg-white">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#f0e4d8] font-semibold">
                <tr>
                    <th class="px-3.5 py-[11px]">Menu</th>
                    <th class="px-3.5 py-[11px]">Harga</th>
                    <th class="px-3.5 py-[11px]">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $m)
                    <tr>
                        <td class="px-3.5 py-[11px]">{{ $m['nama'] }}</td>
                        <td class="px-3.5 py-[11px]">Rp {{ number_format($m['harga'], 0, ',', '.') }}</td>
                        <td class="px-3.5 py-[11px] {{ $m['status'] !== 'Aktif' ? 'text-[#c0392b]' : '' }}">{{ $m['status'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="text-[11px] text-[#7d736c]">Tanpa resep, HPP, dan margin keuntungan</p>
@endsection
