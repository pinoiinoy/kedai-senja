@extends('layouts.manajer')

@section('title', 'Tambah Supplier')
@section('heading', 'Tambah Supplier')

@section('content')
    <x-ui.card class="max-w-[560px] gap-3">
        <form action="{{ route('manajer.supplier.store') }}" method="POST" class="flex flex-col gap-3">
            @csrf
            <x-ui.field label="Nama supplier" name="nama_supplier" :value="old('nama_supplier')" required />
            <x-ui.field label="No. HP" name="no_hp" :value="old('no_hp')" required />
            <x-ui.field label="Alamat" name="alamat" :value="old('alamat')" required />
            <div class="flex gap-2">
                <x-ui.button>Simpan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('manajer.supplier.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
