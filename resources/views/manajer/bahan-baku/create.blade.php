<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Bahan Baku - Kedai Senja</title>
</head>
<body>
    <h1>Tambah Bahan Baku Kedai Senja</h1>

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

    <form action="{{ route('manajer.bahan-baku.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Bahan:</label>
            <input
            type="text"
            name="nama_bahan"
            value="{{ old('nama_bahan') }}"
            required
            >
        </div>

        <br>

        <div>
            <label>Stok Awal:</label>
            <input
            type="number"
            name="stok"
            value="{{ old('stok') }}"
            min="0"
            step="0.01"
            required
            >
        </div>
        <br>

        <div>
            <label>Satuan:</label>
            <input
            type="text"
            name="satuan"
            value="{{ old('satuan') }}"
            placeholder="Contoh: kg, gram. liter"
            required
            >
        </div>

        <br>

        <div>
            <label>Batas Minimum:</label>
            <input
            type="number"
            name="batas_minimum"
            value="{{ old('batas_minimum') }}"
            min="0"
            step="0.01"
            required
            >
        </div>

        <br>

        <button type="submit">Simpan Bahan Baku</button>

        <a href="{{ route('manajer.bahan-baku.index') }}">Batal</a>
    </form>
</body>
</html>