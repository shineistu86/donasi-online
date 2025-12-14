<?php
require_once 'cek_login.php';

// Note: In a real application, you would check for admin privileges here
// For now, we'll assume anyone can access this page, but in a real scenario,
// you should check if the user has admin rights
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Donasi Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Dashboard Admin - Donasi Online</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="donasi.php">Donasi</a>
            <a href="myakun.php">Akun Saya</a>
            <a href="dashboard-admin.php">Admin</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <section class="admin-section">
            <h2>Manajemen Donasi</h2>
            <div class="admin-controls">
                <button onclick="alert('Fitur manajemen donatur sedang dalam pengembangan.');">Lihat Daftar Donatur</button>
                <button onclick="alert('Fitur manajemen kampanye sedang dalam pengembangan.');">Manajemen Kampanye</button>
                <button onclick="alert('Fitur laporan sedang dalam pengembangan.');">Generate Laporan</button>
            </div>
        </section>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>