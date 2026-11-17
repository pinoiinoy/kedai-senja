
@extends('layouts.manajer')

@section('title', 'Ganti Password')
@section('heading', 'Ganti Password')

@section('content')
    <x-ui.card class="max-w-[420px] gap-3">

        @if (session('success'))
            <p class="text-sm text-green-600">
                {{ session('success') }}
            </p>
        @endif

        <form
            action="{{ route('manajer.password.update') }}"
            method="POST"
            class="flex flex-col gap-3"
        >
            @csrf

            <x-ui.field
                label="Password lama"
                type="password"
                name="password_lama"
                placeholder="Masukkan password lama"
            />

            @error('password_lama')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <x-ui.field
                label="Password baru"
                type="password"
                name="password_baru"
                placeholder="Minimal 8 karakter"
            />

            @error('password_baru')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <x-ui.field
                label="Konfirmasi password baru"
                type="password"
                name="password_baru_confirmation"
                placeholder="Ulangi password baru"
            />

            <x-ui.button type="submit" class="w-full">
                Simpan
            </x-ui.button>
        </form>

    </x-ui.card>
@endsection
