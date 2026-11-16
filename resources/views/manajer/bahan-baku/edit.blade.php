
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Bahan Baku - Kedai Senja</title>
</head>
<body>
    <h1>Edit Bahan Baku Kedai Senja</h1>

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

    <form action="{{ route('manajer.bahan-baku.update', $bahan->id_bahan) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Bahan:</label>
            <input
                type="text"
                name="nama_bahan"
                value="{{ old('nama_bahan', $bahan->nama_bahan) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Stok:</label>
            <input
                type="number"
                name="stok"
                value="{{ old('stok', $bahan->stok) }}"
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
                value="{{ old('satuan', $bahan->satuan) }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Batas Minimum:</label>
            <input
                type="number"
                name="batas_minimum"
                value="{{ old('batas_minimum', $bahan->batas_minimum) }}"
                min="0"
                step="0.01"
                required
            >
        </div>

        <br>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('manajer.bahan-baku.index') }}">Batal</a>
    </form>
</body>
</html>
