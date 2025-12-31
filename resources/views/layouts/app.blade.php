<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Oleh-Oleh Khas Bogor</title>
    <style>
        body { font-family: Arial; margin: 0; }
        nav { background: #2c3e50; padding: 15px; color: white; }
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        .container { padding: 20px; }
        .card { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('shops.index') }}">Daftar Toko</a>

    <form style="display:inline" method="GET" action="{{ route('shops.index') }}">
        <input type="text" name="search" placeholder="Cari toko / makanan">
        <button type="submit">Cari</button>
    </form>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
