@extends('layouts.manajer')

@section('title', 'Import CSV')
@section('heading', 'Import Data CSV')

@section('content')

<div class="flex flex-col gap-4">

    {{-- Informasi Import --}}
    <div class="rounded-lg border border-[#e0dad4] bg-white p-4">
        <h2 class="text-[13px] font-semibold">
            Import Data Kedai Senja
        </h2>

        <p class="mt-1.5 text-[11px] leading-5 text-[#7d736c]">
            Gunakan fitur ini untuk memasukkan data bahan baku,
            menu, dan resep melalui file CSV. Pastikan format file
            sesuai dengan template sebelum melakukan import.
        </p>
    </div>

    {{-- Form Upload --}}
    <div class="rounded-lg border border-[#e0dad4] bg-white p-5">

        <h2 class="mb-1 text-[13px] font-semibold">
            Upload File CSV
        </h2>

        <p class="mb-4 text-[11px] text-[#7d736c]">
            Lengkapi informasi berikut untuk memeriksa data CSV.
        </p>

        <form
            action="{{ route('manajer.import.preview') }}"
            method="POST"
            enctype="multipart/form-data"
            class="flex flex-col gap-3"
        >
            @csrf

            {{-- Jenis Data --}}
            <div class="flex flex-col gap-1.5">

                <label for="jenis_import"
                    class="text-[11px] font-medium">
                    Jenis Data
                </label>

                <select
                    id="jenis_import"
                    name="jenis_import"
                    required
                    class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-xs text-[#261e1a] focus:border-[#6f4424] focus:outline-none"
                >
                    <option value="">Pilih jenis data</option>
                    <option value="bahan_baku">Bahan Baku</option>
                    <option value="menu">Menu</option>
                    <option value="resep">Resep</option>
                </select>

                @error('jenis_import')
                    <p class="text-[11px] text-[#c0392b]">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- File CSV --}}
            <div class="flex flex-col gap-1.5">

                <label for="file_csv"
                    class="text-[11px] font-medium">
                    Pilih File CSV
                </label>

                <input
                    type="file"
                    id="file_csv"
                    name="file_csv"
                    accept=".csv,text/csv"
                    required
                    class="w-full rounded-lg border border-[#e0dad4] bg-white px-3 py-2.5 text-[11px]"
                >

                <p class="text-[10px] text-[#7d736c]">
                    Format CSV, ukuran maksimal 2 MB.
                </p>

                @error('file_csv')
                    <p class="text-[11px] text-[#c0392b]">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- Informasi Format --}}
            <div class="rounded-lg bg-[#f8f5f1] p-3">

                <p class="text-[11px] font-semibold">
                    Ketentuan File
                </p>

                <ul class="mt-1.5 list-disc pl-4 text-[11px] leading-5 text-[#7d736c]">
                    <li>File harus menggunakan format CSV.</li>
                    <li>Header kolom harus sesuai dengan template.</li>
                    <li>Pastikan data wajib sudah terisi.</li>
                    <li>Periksa hasil Preview sebelum melakukan import.</li>
                </ul>

            </div>

            {{-- Tombol --}}
            <div class="flex justify-end border-t border-[#e0dad4] pt-3">

                <button
                    type="submit"
                    class="rounded-lg bg-[#6f4424] px-5 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#54331c]"
                >
                    Preview Data
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
