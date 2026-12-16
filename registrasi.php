<?php
require_once "koneksi.php";

$pesan = "";
$tipe_pesan = "danger";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_lengkap = trim($_POST["nama_lengkap"] ?? "");
    $username     = trim($_POST["username"] ?? "");
    $password     = $_POST["password"] ?? "";
    $konfirmasi_password = $_POST["confirmPassword"] ?? "";

    if ($nama_lengkap === "" || $username === "" || $password === "" || $konfirmasi_password === "") {
        $pesan = "Nama lengkap, username, password, dan konfirmasi password wajib diisi.";
    } elseif ($password !== $konfirmasi_password) {
        $pesan = "Konfirmasi password tidak sama dengan password.";
    } elseif (preg_match('/\A[\p{L} ]+\z/u', $nama_lengkap) !== 1) {
        $pesan = "Nama lengkap hanya boleh berisi huruf dan spasi.";
    } elseif (preg_match('/\A[A-Za-z]+\z/', $username) !== 1) {
        $pesan = "Username hanya boleh berisi huruf.";
    } elseif (preg_match('/\A(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+\z/', $password) !== 1) {
        $pesan = "Password harus berisi huruf dan angka, tanpa simbol.";
    } else {
        // Cek apakah username sudah dipakai
        $cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $pesan = "Username sudah terdaftar, gunakan username lain.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "sss", $nama_lengkap, $username, $password_hash);

            if (mysqli_stmt_execute($stmt)) {
                $pesan = "Registrasi berhasil! Akun sudah tersimpan di database.";
                $tipe_pesan = "success";
            } else {
                $pesan = "Gagal menyimpan akun: " . mysqli_error($koneksi);
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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


</head>

<body>
    <!---header--->
    <nav class="navbar">
        <div class="container ms-0 align-items-center">
            <a class="navbar-brand d-flex" href="#">
                <div class="logo">
                    <img src="logo.png" alt="Logo">
                </div>
                <b>Aplikasi
                    Pencatatan Tanaman dan
                    <br> Jadwal Perawatan</b>
            </a>
        </div>
    </nav>
    <!---form--->
    <div class="form-container">
        <div class="logo"></div>
        <img src="logo.png" alt="Logo">
        <h3>Aplikasi Pencatatan Tanaman dan Jadwal Perawatan</h3>
        <h1>Registrasi</h1>
        <p>Buat akun baru untuk mulai mengelola tanaman harian Anda</p>
        <?php if ($pesan !== ''): ?>
            <div class="alert alert-<?= htmlspecialchars($tipe_pesan) ?>">
                <?= htmlspecialchars($pesan) ?>
                <?php if ($tipe_pesan === "success"): ?>
                    <a href="login.php">Masuk sekarang</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <form id="registrationForm" method="POST" action="">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <div class="input-box">
                    <i class="fas fa-user"></i>
                    <input type="text" id="name" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda"
                        title="Nama hanya boleh berisi huruf dan spasi" required>
                </div>
                <div class="error-message" id="nameError">Nama hanya boleh berisi huruf dan spasi</div>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-box">
                    <i class="fas fa-user"></i>
                    <input type="text" id="username" name="username" placeholder="Masukkan username"
                        pattern="[A-Za-z]+" title="Username hanya boleh berisi huruf saja" required>
                </div>
                <div class="error-message" id="usernameError">Username hanya boleh berisi huruf saja</div>
            </div>
            <div class="form-group">
                <label for="email">Password</label>
                <div class="input-box">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan Password"
                        pattern="(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+"
                        title="Password harus berisi huruf dan angka, tanpa simbol" required>
                    <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                </div>
                <div class="error-message" id="passwordError">Password tidak boleh kosong</div>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Konfirmasi Password</label>
                <div class="input-box">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="confirmPassword" name="confirmPassword"
                        placeholder="Masukkan kembali password" required>
                    <i class="fas fa-eye toggle-password" id="toggleConfirmPassword"></i>
                </div>
                <div class="error-message" id="confirmPasswordError">password tidak valid</div>
            </div>
            <div class="terms-group">
                <button type="submit" class="btn-daftar" id="registerButton">Daftar</button>
                <div class="d-flex align-items-center my-3">
                    <div class="flex-grow-1 border-bottom border-dark"></div>
                    <span class="px-3">Sudah punya akun? <a href="login.php" class="fw-bold text-dark">Login</a></span>
                    <div class="flex-grow-1 border-bottom border-dark"></div>
                </div>
            </div>
        </form>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/registrasi.js"></script>
</body>

</html>