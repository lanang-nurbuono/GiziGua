<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Resep')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow mb-6">
        <div class="max-w-5xl mx-auto px-4 py-3 flex gap-4">
            <a href="{{ route('recipes.index') }}">Resep</a>
            <a href="/profile">Profil</a>
        </div>
    </nav>
    <main class="max-w-5xl mx-auto px-4">
        @yield('content')
    </main>
</body>
</html>