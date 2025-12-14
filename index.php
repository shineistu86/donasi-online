<?php
require_once 'cek_login.php'; // Ini akan mengarahkan ke login.php jika user belum login

// Database configuration
$host = "localhost";
$username_db = "root"; // Sesuaikan dengan konfigurasi Anda
$password_db = ""; // Sesuaikan dengan konfigurasi Anda
$dbname = "donasi_online"; // Nama database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username_db, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Donasi Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Selamat Datang di Platform Donasi Online</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="donasi.php">Donasi</a>
            <a href="myakun.php">Akun Saya</a>
            <a href="dashboard-admin.php">Admin</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <section class="welcome-section">
            <h2>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p>Anda telah berhasil login ke sistem donasi online kami.</p>
        </section>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>