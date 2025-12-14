<?php
session_start();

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validasi input
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan password harus diisi!";
        header("location: login.php");
        exit;
    }

    try {
        // Cek apakah user ada di database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verifikasi password (mendukung MD5 dan bcrypt sesuai dokumentasi)
            $password_verified = false;

            // Cek dengan MD5 (untuk kompatibilitas dengan sistem lama)
            if (md5($password) === $user['password']) {
                $password_verified = true;
            }
            // Cek dengan password_verify (jika password di-hash dengan password_hash)
            elseif (password_verify($password, $user['password'])) {
                $password_verified = true;
            }

            if ($password_verified) {
                // Set session untuk user
                $_SESSION['status'] = 'login';
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];

                // Redirect ke halaman utama
                header("location: index.php");
                exit;
            } else {
                $_SESSION['error'] = "Password salah!";
            }
        } else {
            $_SESSION['error'] = "Username tidak ditemukan!";
        }
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error dalam sistem: " . $e->getMessage();
    }

    header("location: login.php");
    exit;
} else {
    header("location: login.php");
    exit;
}