<?php
require_once 'cek_login.php';

// Get user info from session
$username = $_SESSION['username'];
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya - Donasi Online</title>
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
        <section class="account-section">
            <h2>Profil Akun Saya</h2>
            <div class="profile-info">
                <p><strong>ID Pengguna:</strong> <?php echo htmlspecialchars($user_id); ?></p>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
            </div>
            
            <div class="account-actions">
                <h3>Aksi Akun</h3>
                <button onclick="alert('Fitur ubah profil sedang dalam pengembangan.');">Ubah Profil</button>
                <button onclick="alert('Fitur ganti password sedang dalam pengembangan.');">Ganti Password</button>
            </div>
        </section>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>