1. Database: Tabel users (username, password - di-hash MD5/bcrypt).
2. login.php: Form login (POST).
3. proses_login.php:
    -  Cek username & password di DB.
    -  Jika cocok, buat Session ($_SESSION['status'] = 'login').
    -  Redirect ke index.php.
4. cek_login.php: File helper yang di-include di halaman yang dilindungi. Isinya mengecek apakah $_SESSION['status'] ada. Jika tidak, redirect kembali ke login.
5. logout.php: Menghancurkan session.