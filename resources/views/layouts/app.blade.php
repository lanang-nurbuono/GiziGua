<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'GIZIGue')</title>

    {{-- Vite Tailwind CSS & JS (dari layout Resep & Profil) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Style bawaan tim (Home & Daftar Makanan) --}}
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f4;
            color: #333;
        }

        nav {
            background: #26734d;
            padding: 18px 40px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        .table-bordered {
            border: 1px solid #000000 !important;
            border-collapse: collapse !important;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000000 !important;
        }
    </style>
</head>

<body>

    <nav>
        <a href="/home">Home</a>
        <a href="{{ route('makanan.index') }}">Daftar Makanan</a>
        <a href="{{ route('gizis.index') }}">Detail Gizi</a>
        <div>
            <a href="/home">Home</a>
            <a href="{{ route('makanan.index') }}">Daftar Makanan</a>
            <a href="{{ route('recipes.index') }}">Daftar Resep</a>
            
        </div>
        <div>
            <a href="{{ route('profile.edit') }}" style="margin-right: 0;">Profil</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        &copy; 2026 GIZIGue
    </footer>

</body>
</html>
