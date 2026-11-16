
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu - Kedai Senja</title>
</head>
<body>

    <h1>Tambah Menu Kedai Senja</h1>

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

    <form action="{{ route('manajer.menu.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Menu:</label>
            <input
                type="text"
                name="nama_menu"
                value="{{ old('nama_menu') }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Kategori:</label>
            <input
                type="text"
                name="kategori"
                value="{{ old('kategori') }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Harga:</label>
            <input
                type="number"
                name="harga"
                value="{{ old('harga') }}"
                min="0"
                step="0.01"
                required
            >
        </div>

        <br>

        <div>
            <label>Status Menu:</label>
            <select name="status_menu" required>
                <option value="">-- Pilih Status --</option>
                <option value="Tersedia">Tersedia</option>
                <option value="Tidak Tersedia">Tidak Tersedia</option>
            </select>
        </div>

        <br>

        <button type="submit">Simpan Menu</button>

        <a href="{{ route('manajer.menu.index') }}">Batal</a>
    </form>

</body>
</html>
