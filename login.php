<?php
session_start();
// If user is already logged in, redirect to dashboard
if (isset($_SESSION['status']) && $_SESSION['status'] == 'login') {
    header('Location: index.php');
    exit;
}

// Check for any error or success messages
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']); // Clear the error message

$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['success']); // Clear the success message
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Donasi Online</title>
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
          Masuk ke Akun Anda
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

        <form id="login-form" action="proses_login.php" method="post" class="space-y-5">
          <div>
            <label
              for="email"
              class="block text-sm font-medium text-gray-700 mb-1"
              >Email</label
            >
            <input
              type="text"
              id="email"
              name="username"
              autocomplete="username"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
            />
          </div>

          <div>
            <label
              for="password"
              class="block text-sm font-medium text-gray-700 mb-1"
              >Kata Sandi</label
            >
            <input
              type="password"
              id="password"
              name="password"
              autocomplete="current-password"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500"
            />
          </div>

          <button
            type="submit"
            class="w-full bg-sky-600 hover:bg-sky-700 text-white font-semibold py-2 rounded-lg transition duration-200"
          >
            Masuk
          </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
          Belum punya akun?
          <a href="register.php" class="text-sky-600 font-medium hover:underline">
            Daftar sekarang
          </a>
        </p>
      </div>
    </main>

    <script src="assets/js/script.js" defer></script>
  </body>
</html>