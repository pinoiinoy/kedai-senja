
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

    <p>Login sebagai: {{ Auth::user()->name }}</p>
    <p>Role: {{ Auth::user()->role }}</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
