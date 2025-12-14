<?php
session_start();
// If user is already logged in, redirect to dashboard
if (isset($_SESSION['status']) && $_SESSION['status'] == 'login') {
    header('Location: index.php');
    exit;
}

// Database configuration
$host = "localhost";
$username_db = "root"; // Sesuaikan dengan konfigurasi Anda
$password_db = ""; // Sesuaikan dengan konfigurasi Anda
$dbname = "donasi_online"; // Nama database Anda

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username_db, $password_db);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Validasi input
        if (empty($username) || empty($password) || empty($confirm_password)) {
            $error = "Semua field harus diisi!";
        } elseif ($password !== $confirm_password) {
            $error = "Password dan konfirmasi password tidak cocok!";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter!";
        } else {
            // Check if username already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $error = "Username sudah digunakan!";
            } else {
                // Hash password using password_hash (more secure than MD5)
                // This provides backward compatibility with MD5 while using better security
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
                $stmt->bindParam(':username', $username);
                $stmt->bindParam(':password', $hashed_password);

                if ($stmt->execute()) {
                    $success = "Registrasi berhasil! Silakan login.";
                } else {
                    $error = "Terjadi kesalahan saat registrasi!";
                }
            }
        }
    } catch(PDOException $e) {
        $error = "Error dalam sistem: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Akun - Donasi Online</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body
    class="bg-gradient-to-b from-sky-50 to-white min-h-screen flex flex-col"
  >
    <header class="bg-white shadow-sm sticky top-0 z-50">
      <div
        class="container mx-auto flex items-center justify-between px-6 py-4"
      >
        <a class="text-2xl font-bold text-sky-600" href="index.php">
          DonasiOnline<span class="text-gray-700">.id</span>
        </a>
      </div>
    </header>

    <main class="flex-grow flex items-center justify-center px-4">
      <div class="w-full max-w-sm bg-white rounded-2xl shadow-lg p-8 mt-8">
        <h2 class="text-2xl font-bold text-center text-sky-700 mb-6">
          Buat Akun Baru
        </h2>

        <?php if (!empty($error)): ?>
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md text-sm">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md text-sm">
            <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>

        <form id="register-form" method="POST" class="space-y-5">
          <div>
            <label
              for="email"
              class="block text-sm font-medium text-gray-700 mb-1"
            >
              Username
            </label>
            <input
              type="text"
              id="email"
              name="username"
              autocomplete="username"
              value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
            />
          </div>

          <div>
            <label
              for="password"
              class="block text-sm font-medium text-gray-700 mb-1"
            >
              Kata Sandi
            </label>
            <input
              type="password"
              id="password"
              name="password"
              autocomplete="new-password"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
            />
          </div>

          <div>
            <label
              for="confirm"
              class="block text-sm font-medium text-gray-700 mb-1"
            >
              Konfirmasi Kata Sandi
            </label>
            <input
              type="password"
              id="confirm"
              name="confirm_password"
              autocomplete="new-password"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
            />
          </div>

          <button
            type="submit"
            class="w-full bg-sky-600 hover:bg-sky-700 text-white font-semibold py-2 rounded-lg transition duration-200"
          >
            Daftar
          </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
          Sudah punya akun?
          <a href="login.php" class="text-sky-600 font-medium hover:underline">
            Masuk sekarang
          </a>
        </p>
      </div>
    </main>

    <script src="assets/js/script.js" defer></script>
  </body>
</html>