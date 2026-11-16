
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Bahan Baku - Kedai Senja</title>
</head>
<body>
    <h1>Kelola Bahan Baku Kedai Senja</h1>

    <p>Daftar seluruh bahan baku yang tersedia.</p>

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Pesan gagal --}}
    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    <p>
        <a href="{{ route('manajer.bahan-baku.create') }}">
            Tambah Bahan Baku
        </a>
    </p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Batas Minimum</th>
                <th>Status Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bahanBaku as $bahan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bahan->nama_bahan }}</td>
                    <td>{{ $bahan->stok }}</td>
                    <td>{{ $bahan->satuan }}</td>
                    <td>{{ $bahan->batas_minimum }}</td>

                    <td>
                        @if ($bahan->stok <= $bahan->batas_minimum)
                            Stok Menipis
                        @else
                            Aman
                        @endif
                    </td>

                    <td>
                        {{-- Tombol Edit --}}
                        <a href="{{ route('manajer.bahan-baku.edit', $bahan->id_bahan) }}">
                            Edit
                        </a>

                        {{-- Tombol Hapus --}}
                        <form
                            action="{{ route('manajer.bahan-baku.destroy', $bahan->id_bahan) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus bahan baku ini?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Belum ada data bahan baku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>
        <a href="{{ route('manajer.dashboard') }}">
            Kembali ke Dashboard
        </a>
    </p>
</body>
</html>
