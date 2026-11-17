@extends('layouts.kasir')

@section('title', 'Reset Password Pelanggan')
@section('heading', 'Reset Password Pelanggan')

@section('content')
    <x-ui.card class="max-w-[460px] gap-3">
        <p class="text-sm">Masukkan nomor HP yang terdaftar untuk membuat password sementara.</p>
        @if ($errors->any())
            <div role="alert" class="text-sm text-[#c0392b]">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form action="{{ route('kasir.reset-password.process') }}" method="POST" class="flex flex-col gap-3">
            @csrf
            <x-ui.field label="Nomor HP pelanggan" name="no_hp" :value="old('no_hp')" placeholder="Contoh: 081234567890" required />
            <x-ui.button>Reset password</x-ui.button>
        </form>

        @if (session('temporary_password'))
            <div role="status" class="rounded-lg border border-[#e0dad4] bg-[#fff8f5] p-3">
                <p class="text-sm font-semibold">Password sementara (tampilkan hanya kepada pelanggan)</p>
                <p class="mt-1 select-all font-mono text-lg">{{ session('temporary_password') }}</p>
                <p class="mt-1 text-xs">Pelanggan wajib mengganti password saat fitur login pelanggan aktif.</p>
            </div>
        @endif
    </x-ui.card>
@endsection
