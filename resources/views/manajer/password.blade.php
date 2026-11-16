@extends('layouts.manajer')

@section('title', 'Ganti Password')
@section('heading', 'Ganti Password')

@section('content')
    <x-ui.card class="max-w-[420px] gap-3">
        {{-- TODO: hubungkan ke controller ganti password --}}
        <form class="flex flex-col gap-3">
            <x-ui.field label="Password lama" type="password" name="password_lama" placeholder="Password lama" />
            <x-ui.field label="Password baru" type="password" name="password_baru" placeholder="Minimal 8 karakter" />

            <x-ui.button type="button" class="w-full">Simpan</x-ui.button>
        </form>
    </x-ui.card>
@endsection
