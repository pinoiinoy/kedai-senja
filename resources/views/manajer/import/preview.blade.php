
@extends('layouts.manajer')

@section('title', 'Preview Import CSV')
@section('heading', 'Preview Data Menu')

@section('content')

<div class="flex flex-col gap-4">

    {{-- =====================================
         RINGKASAN HASIL IMPORT
    ====================================== --}}

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

        {{-- Data Siap Import --}}
        <div class="rounded-lg border border-[#e0dad4] bg-white p-4">
            <p class="text-xs text-[#7d736c]">
                Siap Import
            </p>

            <p class="mt-1 text-xl font-semibold text-[#2e7d32]">
                {{ $validCount }}
            </p>
        </div>

        {{-- Data Duplikat --}}
        <div class="rounded-lg border border-[#e0dad4] bg-white p-4">
            <p class="text-xs text-[#7d736c]">
                Dilewati (Duplikat)
            </p>

            <p class="mt-1 text-xl font-semibold text-[#b7791f]">
                {{ $skippedCount }}
            </p>
        </div>

        {{-- Data Bermasalah --}}
        <div class="rounded-lg border border-[#e0dad4] bg-white p-4">
            <p class="text-xs text-[#7d736c]">
                Data Bermasalah
            </p>

            <p class="mt-1 text-xl font-semibold text-[#c0392b]">
                {{ $invalidCount }}
            </p>
        </div>

    </div>


    {{-- =====================================
         INFORMASI PEMERIKSAAN
    ====================================== --}}

    <div class="rounded-lg border border-[#e0dad4] bg-white p-4">

        <h2 class="text-sm font-semibold">
            Hasil Pemeriksaan CSV
        </h2>

        <p class="mt-2 text-xs leading-5 text-[#7d736c]">
            Periksa kembali data menu berikut sebelum melanjutkan
            ke proses import. Menu yang sudah tersedia di database
            akan dilewati secara otomatis dan tidak akan ditimpa.
        </p>

    </div>


    {{-- =====================================
         TABEL HASIL PREVIEW
    ====================================== --}}

    <div class="overflow-x-auto rounded-lg border border-[#e0dad4] bg-white">

        <table class="w-full text-left text-xs">

            <thead class="bg-[#f0e4d8] font-semibold">

                <tr>
                    <th class="px-3 py-3">No.</th>
                    <th class="px-3 py-3">Kode</th>
                    <th class="px-3 py-3">Nama Menu</th>
                    <th class="px-3 py-3">Kategori</th>
                    <th class="px-3 py-3">Harga</th>
                    <th class="px-3 py-3">Status</th>
                </tr>

            </thead>

            <tbody>

                @foreach ($rows as $row)

                    <tr class="border-t border-[#e0dad4]">

                        {{-- Nomor Baris --}}
                        <td class="px-3 py-3">
                            {{ $row['nomor'] }}
                        </td>

                        {{-- Kode Menu --}}
                        <td class="px-3 py-3">
                            {{ $row['kode'] }}
                        </td>

                        {{-- Nama Menu --}}
                        <td class="px-3 py-3">
                            {{ $row['nama_menu'] }}
                        </td>

                        {{-- Kategori --}}
                        <td class="px-3 py-3">
                            {{ $row['kategori'] }}
                        </td>

                        {{-- Harga --}}
                        <td class="px-3 py-3">
                            Rp
                            {{ is_numeric($row['harga_jual'])
                                ? number_format(
                                    (float) $row['harga_jual'],
                                    0,
                                    ',',
                                    '.'
                                )
                                : $row['harga_jual']
                            }}
                        </td>

                        {{-- Status --}}
                        <td class="px-3 py-3">

                            @if ($row['status'] === 'Siap Import')

                                <span class="font-semibold text-[#2e7d32]">
                                    Siap Import
                                </span>

                            @elseif ($row['status'] === 'Dilewati')

                                <span class="font-semibold text-[#b7791f]">
                                    Dilewati (Duplikat)
                                </span>

                            @else

                                <span class="font-semibold text-[#c0392b]">
                                    Bermasalah
                                </span>

                            @endif

                        </td>

                    </tr>


                    {{-- =====================================
                         DETAIL KESALAHAN
                    ====================================== --}}

                    @if (!empty($row['errors']))

                        <tr class="bg-[#fff8f6]">

                            <td colspan="6"
                                class="px-3 py-2 text-[#c0392b]">

                                <ul class="list-disc pl-5">

                                    @foreach ($row['errors'] as $error)

                                        <li>
                                            Baris {{ $row['nomor'] }}:
                                            {{ $error }}
                                        </li>

                                    @endforeach

                                </ul>

                            </td>

                        </tr>

                    @endif

                @endforeach

            </tbody>

        </table>

    </div>


    {{-- =====================================
         KETERANGAN STATUS
    ====================================== --}}

    <div class="rounded-lg border border-[#e0dad4] bg-white p-4">

        <h3 class="text-xs font-semibold">
            Keterangan Import
        </h3>

        <div class="mt-3 flex flex-col gap-2 text-xs leading-5">

            <p class="text-[#2e7d32]">
                <strong>Siap Import:</strong>
                Data menu baru yang sudah lolos pemeriksaan.
            </p>

            <p class="text-[#b7791f]">
                <strong>Dilewati:</strong>
                Menu sudah tersedia di database sehingga tidak
                dimasukkan ulang.
            </p>

            <p class="text-[#c0392b]">
                <strong>Bermasalah:</strong>
                Data tidak memenuhi ketentuan dan perlu diperbaiki
                pada file CSV.
            </p>

        </div>

        <div class="mt-3 border-t border-[#e0dad4] pt-3">

            <p class="text-xs leading-5 text-[#7d736c]">
                Catatan: Tahap ini hanya melakukan pemeriksaan data.
                Belum ada data yang disimpan atau diubah di database.
            </p>

        </div>

    </div>


    {{-- =====================================
         TOMBOL KEMBALI
    ====================================== --}}

    <div class="flex justify-end">

        <a
            href="{{ route('manajer.import.index') }}"
            class="rounded-lg border border-[#e0dad4] bg-white px-5 py-2.5 text-xs font-semibold text-[#6f4424] hover:bg-[#f8f5f1]"
        >
            Kembali
        </a>

    </div>

</div>

@endsection
