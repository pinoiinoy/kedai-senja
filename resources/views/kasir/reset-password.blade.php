@extends('layouts.kasir')

@section('title', 'Reset Password Pelanggan')
@section('heading', 'Reset Password Pelanggan')

@section('content')
    <x-ui.card class="max-w-[480px] gap-3">
        {{-- TODO: hubungkan ke controller reset password pelanggan --}}
        <form class="flex flex-col gap-3">
            <x-ui.field label="Cari akun pelanggan (nomor HP)" name="no_hp" placeholder="08xxxxxxxxxx" />

            <x-ui.button type="button" class="w-full">Reset Password</x-ui.button>

            <p class="text-[11px] text-[#7d736c]">Password menjadi sementara; pelanggan wajib menggantinya saat login berikutnya</p>
        </form>
    </x-ui.card>
@endsection
