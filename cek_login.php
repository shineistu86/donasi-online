<?php
session_start();

// Fungsi untuk mengecek apakah user sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    // Jika belum login, redirect ke halaman login
    header('Location: login.php');
    exit;
}

// Optional: Fungsi untuk mendapatkan informasi user saat ini
function get_current_user() {
    global $pdo;
    if (isset($_SESSION['user_id'])) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :user_id");
            $stmt->bindParam(':user_id', $_SESSION['user_id']);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }
    return null;
}