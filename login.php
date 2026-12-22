<?php
session_start();
include 'koneksi.php';


$error = "";
$success = "";

if (!empty($_SESSION['registration_success'])) {
    $success = "Registrasi berhasil! Silakan login dengan akun baru Anda.";
    unset($_SESSION['registration_success']);
}

if (isset($_POST['login'])) {
    $username_input = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (preg_match('/\A[A-Za-z]+\z/', $username_input) !== 1) {
        $error = "Username hanya boleh berisi huruf.";
    } else {
        $username = mysqli_real_escape_string($koneksi, $username_input);

        // Mencari data user berdasarkan username di tabel users
        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

        if (mysqli_num_rows($query) === 1) {
            $row = mysqli_fetch_assoc($query);

            // Mengecek kecocokan password (mendukung password biasa maupun password_hash)
            if ($password === $row['password'] || password_verify($password, $row['password'])) {
                $_SESSION['login'] = true;
                $_SESSION['id_user'] = $row['id_user'] ?? $row['id'] ?? '';
                $_SESSION['username'] = $row['username'];
                $_SESSION['nama'] = $row['nama_lengkap'] ?? $row['nama'] ?? $row['username'];

                header("Location: dashboard.php");
                exit;
            }
        }

        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Plantify</title>

    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <style>
      body {
        /* Gradasi soft hijau pastel ke kuning lembut dengan cahaya hangat di sudut */
        background-color: #f3f7e8;
        background-image: 
          radial-gradient(at 12% 18%, rgba(165, 214, 167, 0.55) 0px, transparent 55%),
          radial-gradient(at 88% 15%, rgba(255, 245, 157, 0.75) 0px, transparent 55%),
          radial-gradient(at 82% 88%, rgba(255, 236, 179, 0.65) 0px, transparent 55%),
          radial-gradient(at 15% 85%, rgba(200, 230, 201, 0.6) 0px, transparent 55%),
          linear-gradient(135deg, #dff0df 0%, #f1f7e1 50%, #fdf3cf 100%);
        min-height: 100vh;
      }

      /* Navbar krem lembut menyatu dengan gradasi */
      .navbar {
        background: rgba(232, 224, 209, 0.8) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.6);
      }

      /* Kartu form putih bersih dengan sentuhan garis gradasi hijau-kuning di atas */
      .register-card, .container form {
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(12px);
        padding: 40px 42px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.9);
        border-top: 6px solid #7cb342;
        box-shadow: 
          0 18px 40px rgba(104, 159, 56, 0.12),
          0 4px 12px rgba(251, 192, 45, 0.08);
      }

      /* Efek halus saat kolom input diklik */
      .form-control:focus {
        border-color: #7cb342;
        box-shadow: 0 0 0 4px rgba(124, 179, 66, 0.15);
      }

      
    </style>
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>

<header class="top-header">
    <img src="logo.png" alt="Logo" class="header-logo">

    <div class="header-title">
        <b>Plantify</b>
    </div>
</header>

<main class="page">

    <div class="login-card">

        <img src="logo.png" alt="Logo Plantify" class="main-logo">

        <h3>Plantify</h3>

        <h1>LOGIN</h1>

        <p class="subtitle">
            Login untuk memulai mengelola tanaman harian<br>
            Anda
        </p>

        <form method="POST" action="">

            <div class="form-group">
                <label for="username">Username</label>

                <div class="input-box">
                    <i class="fa-regular fa-user"></i>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan Username"
                        pattern="[A-Za-z]+"
                        title="Username hanya boleh berisi huruf saja"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan Password"
                        required
                    >

                    <i class="fa-regular fa-eye toggle-password"
                       id="togglePassword"
                       onclick="lihatPassword()"></i>
                </div>
            </div>

            <?php if ($error != "") : ?>
                <p id="errorMessage" style="color: #dc2626; font-size: 13px; margin-bottom: 10px; font-weight: 600;">
                    <?= $error; ?>
                </p>
            <?php endif; ?>

            <?php if ($success != "") : ?>
                <p id="successMessage" style="color: #16a34a; font-size: 13px; margin-bottom: 10px; font-weight: 600;">
                    <?= $success; ?>
                </p>
            <?php endif; ?>

            <button type="submit" name="login" class="login-button">
                Login
            </button>

        </form>

        <div class="register-link">
            <span>Belum punya akun?</span>
            <a href="registrasi.php">Buat akun</a>
        </div>

    </div>

</main>

<script>
// Fitur ikon mata untuk intip/sembunyikan password
function lihatPassword() {
    const passInput = document.getElementById('password');
    const toggleIcon = document.getElementById('togglePassword');
    if (passInput.type === 'password') {
        passInput.type = 'text';
        toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        passInput.type = 'password';
        toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

</body>
</html>
