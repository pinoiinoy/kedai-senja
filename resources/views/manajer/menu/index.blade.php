<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Menu - Kedai Senja</title>
</head>
<body>
    <h1>Kelola Menu Kedai Senja</h1>
    <p>Daftar seluruh menu yang tersedia.</p>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $menu)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $menu->nama_menu }}</td>
                <td>{{ $menu->kategori }}</td>
                <td>{{ number_format($menu->harga, 0, ',', '.') }}</td>
                <td>{{ $menu->status_menu }}</td>
<td>
    <a href="{{ route('manajer.menu.edit', $menu->id_menu) }}">
        Edit
    </a>

    <form
        action="{{ route('manajer.menu.destroy', $menu->id_menu) }}"
        method="POST"
        onsubmit="return confirm('Apakah kamu yakin ingin menghapus menu ini?')"
    >
        @csrf
        @method('DELETE')

        <button type="submit">Hapus</button>
    </form>
</td>
</tr>
            @empty
            <tr>
                <td colspan="6">Belum ada data menu.</td>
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
