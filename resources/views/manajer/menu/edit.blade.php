
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Menu - Kedai Senja</title>
</head>

<body>

    <h1>Edit Menu Kedai Senja</h1>

    {{-- Menampilkan pesan kesalahan validasi --}}
    @if ($errors->any())
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form untuk mengubah data menu --}}
    <form action="{{ route('manajer.menu.update', $menu->id_menu) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Menu:</label>
            <input
                type="text"
                name="nama_menu"
                value="{{ old('nama_menu', $menu->nama_menu) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Kategori:</label>
            <input
                type="text"
                name="kategori"
                value="{{ old('kategori', $menu->kategori) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Harga:</label>
            <input
                type="number"
                name="harga"
                value="{{ old('harga', $menu->harga) }}"
                min="0"
                step="0.01"
                required
            >
        </div>

        <br>

        <div>
            <label>Status Menu:</label>
            <select name="status_menu" required>

                <option value="Tersedia"
                    {{ old('status_menu', $menu->status_menu) == 'Tersedia' ? 'selected' : '' }}>
                    Tersedia
                </option>

                <option value="Tidak Tersedia"
                    {{ old('status_menu', $menu->status_menu) == 'Tidak Tersedia' ? 'selected' : '' }}>
                    Tidak Tersedia
                </option>

            </select>
        </div>

        <br>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('manajer.menu.index') }}">Batal</a>

    </form>

</body>
</html>
