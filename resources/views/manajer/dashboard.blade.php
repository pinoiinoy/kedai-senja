
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manajer - Kedai Senja</title>
</head>
<body>
    <h1>Dashboard Manajer</h1>

    <p>Selamat datang di halaman Manajer Kedai Senja.</p>

    <hr>
    
    <h2>Ringkasan Data</h2>

    <div>
        <h3>Total Menu</h3>
        <p>{{ $totalMenu }}</p>
    </div>

    <div>
        <h3>Total Bahan Baku</h3>
        <p>{{ $totalBahanBaku }}</p>
    </div>

    <div>
        <h3>Bahan Baku Menipis</h3>
        <p>{{ $bahanMenipis }}</p>
    </div>

    <div>
        <h3>Total Pesanan</h3>
        <p>{{ $totalPesanan }}</p>
    </div>

    <p>Login sebagai: {{ Auth::user()->name }}</p>
    <p>Role: {{ Auth::user()->role }}</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
