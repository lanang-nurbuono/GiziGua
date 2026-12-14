<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'GIZIGue')</title>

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
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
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
    </style>
</head>

<body>

    <nav>
        <a href="/home">Home</a>
        <a href="{{ route('makanan.index') }}">Daftar Makanan</a>
        <a href="{{ route('gizis.index') }}">Detail Gizi</a>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        &copy; 2026 GIZIGue
    </footer>

</body>
</html>