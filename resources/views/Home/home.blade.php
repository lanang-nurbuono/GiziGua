<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIZIGue - Informasi Gizi Makanan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f5;
            color: #333;
        }

        /* Navbar */
        nav {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #239b56;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-size: 14px;
        }

        nav ul li a:hover {
            color: #239b56;
        }

        /* Hero */
        .hero {
            background: #239b56;
            color: white;
            padding: 70px 8%;
            text-align: center;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.6;
        }

        .hero button {
            margin-top: 25px;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            background: white;
            color: #239b56;
            font-weight: bold;
            cursor: pointer;
        }

        /* Content */
        .container {
            padding: 45px 8%;
        }

        .container h2 {
            margin-bottom: 25px;
            font-size: 24px;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .category {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .category h3 {
            color: #239b56;
            margin-bottom: 8px;
        }

        /* Food */
        .foods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .food {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .food h3 {
            margin-bottom: 10px;
        }

        .food p {
            color: #777;
            font-size: 14px;
        }

        /* Footer */
        footer {
            background: #239b56;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
        }

        @media(max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }

            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }

            .categories, .foods {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav>
        <div class="logo">GIZIGue</div>

        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="#">Daftar Makanan</a></li>
            <li><a href="#">Kategori</a></li>
            <li><a href="#">Kandungan Gizi</a></li>
            <li><a href="#">Resep</a></li>
            <li><a href="#">Profile</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Kenali Kandungan Gizi Makananmu!</h1>

        <p>
            GIZIGue membantu kamu mengenal berbagai jenis makanan
            <br>
            beserta informasi kandungan gizinya.
        </p>

        <button>Lihat Daftar Makanan</button>
    </section>

    <!-- Kategori -->
    <section class="container">
        <h2>Kategori Makanan</h2>

        <div class="categories">

            <div class="category">
                <h3>Karbohidrat</h3>
                <p>Sumber energi tubuh</p>
            </div>

            <div class="category">
                <h3>Protein</h3>
                <p>Membantu pertumbuhan</p>
            </div>

            <div class="category">
                <h3>Sayuran</h3>
                <p>Kaya vitamin dan mineral</p>
            </div>

            <div class="category">
                <h3>Buah-buahan</h3>
                <p>Sumber vitamin alami</p>
            </div>

        </div>
    </section>

    <!-- Daftar Makanan -->
    <section class="container">
        <h2>Informasi Makanan</h2>

        <div class="foods">

            <div class="food">
                <h3>Nasi Putih</h3>
                <p>Kategori: Karbohidrat</p>
                <p>Makanan pokok sumber energi.</p>
            </div>

            <div class="food">
                <h3>Telur Ayam</h3>
                <p>Kategori: Protein</p>
                <p>Mengandung protein yang baik bagi tubuh.</p>
            </div>

            <div class="food">
                <h3>Bayam</h3>
                <p>Kategori: Sayuran</p>
                <p>Mengandung vitamin dan mineral.</p>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 GIZIGue. Informasi Gizi Makanan.</p>
    </footer>

</body>
</html>