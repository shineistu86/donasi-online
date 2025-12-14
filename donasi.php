<?php
require_once 'cek_login.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donasi - Donasi Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Platform Donasi Online</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="donasi.php">Donasi</a>
            <a href="myakun.php">Akun Saya</a>
            <a href="dashboard-admin.php">Admin</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <section class="donation-section">
            <h2>Formulir Donasi</h2>
            <form>
                <div class="input-group">
                    <label for="nominal">Nominal Donasi (Rp):</label>
                    <input type="number" id="nominal" name="nominal" required>
                </div>
                
                <div class="input-group">
                    <label for="pesan">Pesan (Opsional):</label>
                    <textarea id="pesan" name="pesan"></textarea>
                </div>
                
                <button type="submit">Proses Donasi</button>
            </form>
        </section>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>