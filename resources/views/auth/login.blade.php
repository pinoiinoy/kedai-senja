@extends('layouts.staf-auth')

@section('title', 'Login')
@section('heading', 'Kedai Kopi Senja')

@section('content')
    <p class="-mt-2 text-[13px] text-[#7d736c]">Login Kasir dan Manajer</p>

    {{-- Form untuk mengirim email dan password ke Laravel --}}
    <form action="{{ url('/login') }}" method="POST" class="flex flex-col gap-3">
        {{-- Token keamanan Laravel untuk melindungi form dari CSRF --}}
        @csrf

        <x-ui.field label="Email" type="email" name="email" :value="old('email')" placeholder="email@contoh.com" required autocomplete="username" />
        <x-ui.field label="Password" type="password" name="password" placeholder="Password" required autocomplete="current-password" />

        <x-ui.button class="w-full">Login</x-ui.button>
    </form>
@endsection
