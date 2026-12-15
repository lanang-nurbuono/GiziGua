<!DOCTYPE html>
<html lang="id"> 
<head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GIZIGue - Informasi Gizi Makanan</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f5f7f5;
        color: #333;
    }

    nav {
        background: white;
        padding: 20px 8%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    nav h2 {
        color: #239b56;
    }

    nav a {
        text-decoration: none;
        color: #333;
        margin-left: 20px;
    }

    .hero {
        background: #239b56;
        color: white;
        text-align: center;
        padding: 60px 20px;
    }

    .hero a {
        display: inline-block;
        background: white;
        color: #239b56;
        padding: 12px 20px;
        margin-top: 15px;
        text-decoration: none;
        border-radius: 5px;
    }

    .container {
        padding: 30px 8%;
    }

    .content {
        display: flex;
        gap: 20px;
    }

    .card {
        background: white;
        padding: 20px;
        flex: 1;
        border-radius: 8px;
    }

    .card h3 {
        color: #239b56;
    }

    footer {
        background: #239b56;
        color: white;
        text-align: center;
        padding: 15px;
        margin-top: 30px;
    }

    @media(max-width: 768px) {
        nav {
            flex-direction: column;
        }

        nav a {
            margin: 5px;
        }

        .content {
            flex-direction: column;
        }
    }
</style>
</head>
<body>
<nav>
    <h2>GIZIGue</h2>
    <div>
        <a href="/home">Home</a>
        <a href="{{ route('makanan.index') }}">Daftar Makanan</a>
        <a href="{{ route('kategori.index') }}">Kategori</a>
        <a href="{{ route('recipes.index') }}">Daftar Resep</a>
        <a href="{{ route('profile.edit') }}">Profile</a>
    </div>
</nav>

<section class="hero">
    <h1>Kenali Kandungan Gizi Makananmu!</h1>

    <p>
        GIZIGue membantu kamu mengenal berbagai jenis makanan
        beserta informasi kandungan gizinya.
    </p>

    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('makanan.index') }}">Lihat Daftar Makanan</a>
        <a href="{{ route('recipes.index') }}">Lihat Daftar Resep</a>
        <a href="{{ route('gizis.index') }}">Lihat Detail Gizi</a>
    </div>
</section>

<section class="container">
    <h2>Kategori Makanan</h2>

    @php
    $ringkasanKategori = [
        'Karbohidrat' => 'Sumber energi tubuh.',
        'Protein' => 'Membantu pertumbuhan tubuh.',
        'Sayuran' => 'Kaya vitamin dan mineral.',
        'Buah-buahan' => 'Sumber vitamin alami.',
    ];
@endphp

<div class="content">
    @forelse ($kategoris as $kategori)
        <a class="card"
           href="{{ route('kategori.show', $kategori) }}"
           style="display: block; color: inherit; text-decoration: none;">
            <h3>{{ $kategori->nama_kategori }}</h3>

            @isset($ringkasanKategori[$kategori->nama_kategori])
                <p>{{ $ringkasanKategori[$kategori->nama_kategori] }}</p>
            @endisset
        </a>
    @empty
        <p>Belum ada kategori. <a href="{{ route('kategori.index') }}">Tambah kategori</a>.</p>
    @endforelse
</div>
</section>

<section class="container">
    <h2>Informasi Makanan</h2>

    <div class="content">
        <div class="card">
            <h3>Nasi Putih</h3>
            <p>Kategori: Karbohidrat</p>
            <p>Makanan pokok sumber energi.</p>
        </div>

        <div class="card">
            <h3>Telur Ayam</h3>
            <p>Kategori: Protein</p>
            <p>Mengandung protein bagi tubuh.</p>
        </div>

        <div class="card">
            <h3>Bayam</h3>
            <p>Kategori: Sayuran</p>
            <p>Mengandung vitamin dan mineral.</p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 GIZIGue. Informasi Gizi Makanan.</p>
</footer>
</body>
</html>