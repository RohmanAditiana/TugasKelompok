<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Tugas Kelompok</title>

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

        nav h2 {
            color: white;
            margin-bottom: 0;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 50px 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1,
        h2 {
            color: #1e293b;
            margin-bottom: 15px;
        }

        p {
            line-height: 1.8;
        }

        ul {
            padding-left: 20px;
        }

        li {
            margin-bottom: 10px;
        }

        footer {
            background: #1e293b;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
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

    <div class="container">

        <div class="card">
            <h1>Tentang Kelompok</h1>

            <p>
                Website ini dibuat sebagai tugas mata kuliah
                Pemrograman Web menggunakan Laravel 12.
            </p>
        </div>

        <div class="card">
            <h2>Anggota Kelompok</h2>

            <ul>
                <li>Rohman Aditiana</li>
                <li>Ahmad Sobari</li>
            </ul>
        </div>

        <div class="card">
            <h2>Pembagian Tugas</h2>

            <ul>
                <li>Rohman Aditiana : Membuat halaman Home</li>
                <li>Ahmad Sobari : Membuat halaman About</li>
            </ul>
        </div>

        <div class="card">
            <h2>Skill yang Dipelajari</h2>

            <ul>
                <li>Laravel 12</li>
                <li>HTML</li>
                <li>CSS</li>
                <li>Git</li>
                <li>GitHub</li>
            </ul>
        </div>

        <div class="card">
            <h2>Pembuat Halaman</h2>

            <p>
                Halaman ini dibuat oleh Ahmad Sobari.
            </p>
        </div>

    </div>

    <footer>
        © 2026 Ahmad Sobari | Laravel 12
    </footer>

</body>

</html>