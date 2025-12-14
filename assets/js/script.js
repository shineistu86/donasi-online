// Updated script to fix all DOM selector errors - December 14, 2025
document.addEventListener("DOMContentLoaded", function () {

  /* HELPER*/
  // Fungsi untuk menampilkan error
  function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    if (errorElement) {
      errorElement.textContent = message;
      errorElement.classList.remove("hidden");
    }
  }

  // Fungsi untuk menyembunyikan error
  function hideError(elementId) {
    const errorElement = document.getElementById(elementId);
    if (errorElement) {
      errorElement.textContent = "";
      errorElement.classList.add("hidden");
    }
  }

  // Fungsi untuk validasi email
  function isValidEmail(email) {
    const re =
      /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
  }

  /* VALIDASI REGISTER (register.html)*/
  try {
    const registerForm = document.getElementById("register-form");

    if (registerForm) {
      registerForm.addEventListener("submit", function (event) {
        event.preventDefault();
        let isValid = true;

        // Ambil elemen (ID ini harus sama dengan di register.html)
        const nama = document.getElementById("nama");
        const email = document.getElementById("email"); // This is actually the username field
        const password = document.getElementById("password");
        const confirm = document.getElementById("confirm");

        // Check if all required elements exist (for compatibility with different form structures)
        const hasNamaField = !!nama;
        const hasEmailField = !!email;
        const hasPasswordField = !!password;
        const hasConfirmField = !!confirm;

        // Reset error
        if(hasNamaField) hideError("nama-error");
        if(hasEmailField) hideError("email-error");
        if(hasPasswordField) hideError("password-error");
        if(hasConfirmField) hideError("confirm-error");

        // Validasi - only check fields that exist
        if (hasNamaField && !nama.value.trim()) {
          if(document.getElementById("nama-error")) {
            showError("nama-error", "Nama lengkap wajib diisi.");
          }
          isValid = false;
        }
        // For username, just check if it's not empty (not email format)
        if (hasEmailField && !email.value.trim()) {
          if(document.getElementById("email-error")) {
            showError("email-error", "Username wajib diisi.");
          }
          isValid = false;
        }
        if (hasPasswordField && password.value.length < 6) {
          if(document.getElementById("password-error")) {
            showError("password-error", "Password minimal 6 karakter.");
          }
          isValid = false;
        }
        if (hasPasswordField && hasConfirmField && password.value !== confirm.value) {
          if(document.getElementById("confirm-error")) {
            showError("confirm-error", "Konfirmasi password tidak sama.");
          }
          isValid = false;
        }

        if (isValid) {
          // Simpan nama untuk dashboard - prefer username but fallback to 'Pengguna'
          const usernameValue = hasEmailField ? email.value : 'Pengguna';
          localStorage.setItem("username", usernameValue);
          // Arahkan ke dashboard
          window.location.href = registerForm.action;
        }
      });
    }
  } catch (e) {
    console.log("Could not set up register form:", e.message);
  }

  /* VALIDASI LOGIN (login.html) */
  try {
    const loginForm = document.getElementById("login-form");

    if (loginForm) {
      loginForm.addEventListener("submit", function (event) {
        event.preventDefault();
        let isValid = true;

        // Ambil elemen (ID ini harus sama dengan di login.html)
        const email = document.getElementById("email");
        const password = document.getElementById("password");

        // Check if required elements exist
        const hasEmailField = !!email;
        const hasPasswordField = !!password;

        // Reset error
        if(hasEmailField) {
          hideError("email-error");
        }
        if(hasPasswordField) {
          hideError("password-error");
        }

        // Validasi - adjust for username instead of email
        if (hasEmailField && !email.value.trim()) {
          if(document.getElementById("email-error")) {
            showError("email-error", "Username wajib diisi.");
          }
          isValid = false;
        }
        if (hasPasswordField && password.value.length < 1) {
          if(document.getElementById("password-error")) {
            showError("password-error", "Password wajib diisi.");
          }
          isValid = false;
        }

        if (isValid) {
          // Simpan nama (dari username) untuk dashboard
          const usernameValue = hasEmailField ? email.value : '';
          localStorage.setItem("username", usernameValue);
          // Arahkan ke dashboard
          window.location.href = loginForm.action; // This will submit to proses_login.php
        }
      });
    }
  } catch (e) {
    console.log("Could not set up login form:", e.message);
  }

  /* INTERAKTIVITAS DASHBOARD (myakun.html & dashboard_admin.html) */

  // Tombol Toggle Sidebar
  try {
    const toggleButton = document.getElementById("toggleSidebar");
    const sidebar = document.getElementById("sidebar");
    const mainContent = document.getElementById("main-content");

    if (toggleButton && sidebar && mainContent) {
      toggleButton.addEventListener("click", function () {
        sidebar.classList.toggle("hidden");
        if (window.innerWidth > 768) {
          mainContent.classList.toggle("sidebar-hidden");
        }
      });
    }
  } catch (e) {
    console.log("Could not set up sidebar toggle:", e.message);
  }

  // Pesan Selamat Datang
  try {
    const namaPenggunaSpan = document.getElementById("namaPengguna");

    if (namaPenggunaSpan) {
      // Cek apakah ini halaman admin (berdasarkan class text-red-600)
      if (namaPenggunaSpan.classList.contains("text-red-600")) {
        // Ini adalah DASHBOARD ADMIN
        namaPenggunaSpan.textContent = "Admin!";
      } else {
        // Ini adalah DASHBOARD PENGGUNA (myakun.html)
        const username = localStorage.getItem("username") || "Pengguna";
        namaPenggunaSpan.textContent = username;
      }
    }
  } catch (e) {
    console.log("Could not set up welcome message:", e.message);
  }

  // Efek Interaktif Kartu (Metode Click)
  try {
    const infoCards = document.querySelectorAll(
      "#main-content .grid .bg-white.shadow-md"
    );
    if (infoCards.length > 0) {
      infoCards.forEach((card) => {
        card.addEventListener("click", () => {
          infoCards.forEach((c) => c.classList.remove("ring-4", "ring-sky-300"));
          card.classList.add("ring-4", "ring-sky-300");
        });
      });
    }
  } catch (e) {
    console.log("Could not set up info cards:", e.message);
  }

  /* Fungsionalitas index.html & donasi.html*/

  // 1. Menu Mobile (index.html)
  try {
    const mobileMenuButton = document.querySelector("header button");  // Fixed selector
    const navMenu = document.querySelector("header nav");

    if (mobileMenuButton && navMenu) {
      mobileMenuButton.addEventListener("click", function () {
        navMenu.classList.toggle("hidden");
      });
    }
  } catch (e) {
    console.log("Could not set up mobile menu button:", e.message);
  }

  // 2. Tombol Nominal (donasi.html)
  try {
    const nominalInput = document.getElementById("nominal");
    const presetButtons = document.querySelectorAll(
      "div.grid.grid-cols-2.gap-3 a"
    );

    if (nominalInput && presetButtons.length > 0) {
      presetButtons.forEach(function (button) {
        button.addEventListener("click", function (event) {
          event.preventDefault();
          const buttonText = button.textContent;
          // Ambil angkanya saja
          const nominalValue = buttonText.replace(/[^0-9]/g, "");
          // Masukkan ke input
          nominalInput.value = nominalValue;
        });
      });
    }
  } catch (e) {
    console.log("Could not set up nominal buttons:", e.message);
  }

});