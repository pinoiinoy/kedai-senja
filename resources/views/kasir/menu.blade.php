@extends('layouts.kasir')

@section('title', 'Daftar Menu')
@section('heading', 'Daftar Menu')

@php
    // DATA CONTOH sesuai desain Figma - ganti dengan App\Models\Menu dari controller.
    $menus = [
        ['nama' => 'Kopi Susu Senja', 'harga' => 22000, 'status' => 'Tersedia'],
        ['nama' => 'Americano', 'harga' => 18000, 'status' => 'Tersedia'],
        ['nama' => 'Es Teh Lemon', 'harga' => 15000, 'status' => 'Habis'],
    ];
@endphp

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
                        <td class="px-3.5 py-[11px] {{ $m['status'] === 'Habis' ? 'text-[#c0392b]' : '' }}">{{ $m['status'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="text-[11px] text-[#7d736c]">Tanpa resep, HPP, dan margin keuntungan</p>
@endsection
