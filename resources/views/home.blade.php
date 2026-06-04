<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Tugas Kelompok</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f6f9;
        }

        nav {
            background: #1e293b;
            color: white;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .hero {
            height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            flex-direction: column;
            padding: 20px;
        }

        .hero h1 {
            font-size: 50px;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 20px;
            color: #555;
            margin-bottom: 25px;
        }

        .about {
            padding: 80px 50px;
            background: white;
            text-align: center;
        }

        .about h2 {
            margin-bottom: 20px;
            color: #1e293b;
        }

        .about p {
            max-width: 700px;
            margin: auto;
            line-height: 1.8;
        }

        footer {
            background: #1e293b;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

    <nav>
        <h2>Laravel 12</h2>

        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/about">About</a></li>
        </ul>
    </nav>

    <section class="hero">
        <h1>Selamat Datang</h1>

        <p>
            Website sederhana Laravel 12 yang dibuat oleh
            Rohman Aditiana.
        </p>
    </section>

    <section class="about">
        <h2>Tentang Website</h2>

        <p>
            Website ini dibuat menggunakan Laravel 12 sebagai
            tugas mata kuliah Pemrograman Web.
            Halaman ini berfungsi sebagai halaman utama
            yang menampilkan informasi singkat mengenai
            proyek yang sedang dikembangkan.
        </p>
    </section>

    <footer>
        © 2026 Rohman Aditiana | Laravel 12
    </footer>

</body>

</html>