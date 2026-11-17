@extends('layouts.staf-auth')

@section('title', 'Login Kasir')
@section('heading', 'Login Kasir')

@section('content')
    <form action="{{ route('login.kasir.process') }}" method="POST" class="flex flex-col gap-3">
        @csrf

        <x-ui.field label="Username" name="username" :value="old('username')" placeholder="Username" required autocomplete="username" />
        <x-ui.field label="Password" type="password" name="password" placeholder="Password" required />

        <x-ui.button class="w-full">Login Kasir</x-ui.button>
    </form>
@endsection
