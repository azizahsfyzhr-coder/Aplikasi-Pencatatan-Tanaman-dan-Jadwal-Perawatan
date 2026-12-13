<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once "koneksi.php";

$total_tanaman = 0;
$total_Minggu_Ini = 0;
$total_tanaman_butuh_perhatian = 0;
$total_tanaman_butuh_perhatian_baru = 0;
$result = mysqli_query($koneksi, "SELECT COUNT(*) AS total_tanaman FROM tanaman");
if ($row = mysqli_fetch_assoc($result)) {
    $total_tanaman = $row['total_tanaman'];
}

$result = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_butuh_perhatian
     FROM tanaman
     WHERE kondisi IN ('3', '4')"
);
if ($row = mysqli_fetch_assoc($result)) {
    $total_tanaman_butuh_perhatian = $row['total_butuh_perhatian'];
}

$result = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total_butuh_perhatian_baru
     FROM tanaman
     WHERE kondisi IN ('3', '4')
       AND tanggal_mulai >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
       AND tanggal_mulai <= CURDATE()"
);
if ($row = mysqli_fetch_assoc($result)) {
    $total_tanaman_butuh_perhatian_baru = $row['total_butuh_perhatian_baru'];
}

$sql = "SELECT
            t.id_tanaman,
            t.id_jenis,
            nama_tanaman,
            t.tanggal_mulai,
            t.lokasi,
            t.kondisi,
            jp.nama_perawatan,
            cp.keterangan,
            jt.nama_jenis AS jenis_tanaman
        FROM tanaman t
        JOIN jenis_tanaman jt ON t.id_jenis = jt.id_jenis
        LEFT JOIN catatan_perawatan cp ON t.id_tanaman = cp.id_tanaman
        LEFT JOIN jenis_perawatan jp ON cp.id_perawatan = jp.id_perawatan
        ORDER BY t.id_tanaman ASC";
$hasil = mysqli_query($koneksi, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar {
            background: #E8E0D1;
        }

        .logo img {
            height: 40px;
            vertical-align: middle;
            margin-right: 10px;
        }

        .sidebar {
            width: 165px;
            background-color: #C8E6C9;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            flex-shrink: 0;
        }

        .sidebar .nav-link.active {
            background-color: #c5e1a5 !important;
            color: #000 !important;
            font-weight: bold;
            margin-right: -1rem;
            width: calc(100% + 1rem);
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            width: 100%;
            border-top-left-radius: 20px;
            border-bottom-left-radius: 20px;
        }

        .card {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <!---header--->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <div class="logo">
                <img src="logo.png" alt="Logo">
            </div>
            <a class="navbar-brand text-black" href="#">
                <b style="max-width: 250px; display: inline-block; line-height: 1.2; font-size: 12px;">Aplikasi
                    Pencatatan Tanaman dan
                    <br> Jadwal Perawatan</b></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="input-group mx-auto" style="width: 480px; margin-left: auto;">
                <span class="input-group-text bg-white border-none">
                    <i class="fas fa-search text-secondary" style=" color: #888;"></i>
                </span>
                <input id="searchDashboard" type="text" class="form-control" placeholder="Cari tanaman, Perawatan, atau Lainnya...">
            </div>

            <!-- user icon and name -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <a class="fas fa-user-circle me-1 text-decoration-none" href="#"
                        style="font-size: 1.5rem; color: #888;"></a>
                   <p class="ms-1 me-2" style="margin: 0; font-size: 14px; color: black;"><?= htmlspecialchars($_SESSION['username']); ?></p>
                </div>

                <!-- notification and settings icons -->
                <div class="icon-bell">
                    <a
                        id="bellIcon"
                        class="fas fa-bell text-decoration-none"
                        href="#"
                        aria-expanded="false"
                        aria-controls="notificationDropdown"
                        style="font-size: 1.5rem; color: white;"></a>

                    <div
                        id="notificationDropdown"
                        class="card shadow-sm p-3"
                        style="display: none; position: absolute; right: 10px; top: 60px; width: 300px; z-index: 1000;">
                        <h6 class="fw-bold">Notifikasi</h6>
                        <ul class="list-unstyled mb-0">
                            <li class="border-bottom py-2">
                                <a href="#" class="text-decoration-none text-dark">Cek tanaman yg butuh perhatian</a>
                            </li>
                            <li class="border-bottom py-2">
                                <a href="#" class="text-decoration-none text-dark">Lihat jadwal perawatan terbaru</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="icon-pengaturan">
                    <a
                        id="settingsIcon"
                        class="fas fa-cog text-decoration-none"
                        href="#"
                        aria-expanded="false"
                        aria-controls="settingsDropdown"
                        style="font-size: 1.5rem; color: #888;"></a>

                    <div
                        id="settingsDropdown"
                        class="card shadow-sm p-3"
                        style="display: none; position: absolute; right: 10px; top: 60px; width: 300px; z-index: 1000;">
                        <h6 class="fw-bold">Pengaturan</h6>
                        <ul class="list-unstyled mb-0">
                            <li class="border-bottom py-2">
                                <a href="#" class="text-decoration-none text-dark">Profil</a>
                            </li>
                            <li class="border-bottom py-2">
                                <a href="#" class="text-decoration-none text-dark">Pengaturan Akun</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!---sidebar--->
    <div class="d-flex min-vh-100">
        <div class="sidebar p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-black active" href="dashboard.php"><i
                            class="fas fa-home me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="tanaman.php"><i class="fas fa-leaf me-2"></i>Tanaman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="perawatan.php"><i class="fas fa-calendar-alt me-2"></i>Perawatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="riwayat.php"><i class="fas fa-chart-bar me-2"></i>Riwayat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="laporan.php"><i class="fas fa-cog me-2"></i>Laporan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="#" onclick="bukaModalLogout(event)"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                </li>
            </ul>
        </div>
        <!---content--->
        <div class="content p-4 d-flex flex-column" style="flex: 1;">
            <div class="container pt-3">
                <h1 style="font-size: 35px;"><b>Dashboard</b></h1>
                <p style="line-height: 1px;">Beranda > Dashboard</p>
            </div>

            <!---card--->
            <div class="container">
                <div class=" row g-4 mt-1">
                    <a class="col-md-5 text-decoration-none" href="#">
                        <div class="card p-4 shadow-sm border-0 rounded-4"
                            style="border-left: 8px solid #28a745 !important;">
                            <h5 class="text-secondary fs-6">Total Tanaman</h5>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <h1 class="fw-bold text-success display-5 mb-0"><?php echo $total_tanaman; ?></h1>
                                <span class="text-muted small">+<?= $total_Minggu_Ini; ?> minggu ini</span>
                            </div>
                        </div>
                    </a>
                    <a class="col-md-5 text-decoration-none" href="#">
                        <div class="card p-4 shadow-sm border-0 rounded-4"
                            style="border-left: 8px solid #28a745 !important;">
                            <h5 class="text-secondary fs-6">Tanaman Butuh Perhatian</h5>
                            <div class="d-flex justify-content-between align-items-end mt-2">
                                <h1 class="fw-bold text-success display-5 mb-0"><?php echo $total_tanaman_butuh_perhatian; ?></h1>
                                <span class="text-muted small">+<?php echo $total_tanaman_butuh_perhatian_baru; ?> baru</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <!---grafik--->
            <div class="container-fluid">
                <div class="card p-4 shadow-sm rounded-4"
                    style="border: 2px solid #c8e6c9 !important; background-color: #ffffff;">
                    <h5 class="fw-bold">Grafik Aktivitas Tanaman</h5>
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="grafikAktivitas"></canvas>
                    </div>
                    <!---table--->
                    <div class="table">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold mb-0">Aktivitas Terbaru</h5>
                            <a href="riwayat.php"
                                class="btn btn-success btn-sm text-dark"
                                style="background-color: #70bd73; border: none;">
                                Lihat Semua
                            </a>
                        </div>
                        <div class="table-responsive mt-3">
                            <table id="tabelAktivitas" class="table table-striped table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Jenis Tanaman</th>
                                        <th scope="col">Nama Tanaman</th>
                                        <th scope="col">Jenis Perawatan</th>
                                        <th scope="col">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['tanggal_mulai']); ?></td>
                                            <td><?php echo htmlspecialchars($row['jenis_tanaman']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_tanaman']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_perawatan'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/dashboard.js"></script>
    <?php include 'modal_logout.php'; ?>
</body>

</html>