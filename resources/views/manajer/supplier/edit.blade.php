@extends('layouts.manajer')

@section('title', 'Ubah Supplier')
@section('heading', 'Ubah Supplier')

@section('content')
    <x-ui.card class="max-w-[560px] gap-3">
        <form action="{{ route('manajer.supplier.update', $supplier->id_supplier) }}" method="POST" class="flex flex-col gap-3">
            @csrf
            @method('PUT')
            <x-ui.field label="Nama supplier" name="nama_supplier" :value="old('nama_supplier', $supplier->nama_supplier)" required />
            <x-ui.field label="No. HP" name="no_hp" :value="old('no_hp', $supplier->no_hp)" required />
            <x-ui.field label="Alamat" name="alamat" :value="old('alamat', $supplier->alamat)" required />
            <div class="flex gap-2">
                <x-ui.button>Simpan Perubahan</x-ui.button>
                <x-ui.button variant="secondary" :href="route('manajer.supplier.index')">Batal</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
