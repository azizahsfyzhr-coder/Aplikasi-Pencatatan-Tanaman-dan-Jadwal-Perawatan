<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - PlantCare</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/laporan.css">
</head>


<body>

    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <div class="logo">
                <img src="logo.png" alt="Logo PlantCare">
            </div>
            <a class="navbar-brand text-black" href="#">
                <b style="max-width: 250px; display: inline-block; line-height: 1.2; font-size: 12px;">Aplikasi
                    Pencatatan Tanaman dan
                    <br> Jadwal Perawatan</b>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="input-group mx-auto" style="width: 480px; margin-left: auto;">
                <span class="input-group-text bg-white border-none">
                    <i class="fas fa-search text-secondary" style="color: #888;"></i>
                </span>
                <input type="text" class="form-control" placeholder="Cari tanaman, Perawatan, atau Lainnya...">
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <a class="fas fa-user-circle me-1 text-decoration-none" href="#"
                        style="font-size: 1.5rem; color: #888;"></a>
                    <p class="ms-1 me-2" style="margin: 0; font-size: 14px; color: black;">Nama Pengguna</p>
                </div>
                <div class="icon-bell">
                    <a class="fas fa-bell text-decoration-none" href="#" style="font-size: 1.5rem; color: white;"></a>
                </div>
                <div class="icon-pengaturan">
                    <a class="fas fa-cog text-decoration-none" href="#" style="font-size: 1.5rem; color: #888;"></a>
                </div>
            </div>
        </div>
    </nav>

    <div class="d-flex min-vh-100">

        <div class="sidebar p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-black" href="dashboard.php">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="tanaman.php">
                        <i class="fas fa-leaf me-2"></i>Tanaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="perawatan.php">
                        <i class="fas fa-calendar-alt me-2"></i>Perawatan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="riwayat.php">
                        <i class="fas fa-chart-bar me-2"></i>Riwayat
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black active" href="laporan.php">
                        <i class="fas fa-cog me-2"></i>Laporan
                    </a>
                </li>
                <li class="nav-item">
                     <a class="nav-link text-black" href="#" onclick="bukaModalLogout(event)"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
               </li>
            </ul>
        </div>

        <main class="content p-4 d-flex flex-column" style="flex: 1; min-width: 0;">

            <div class="container pt-3">
                <h1 style="font-size: 35px;"><b>Laporan</b></h1>
                <p style="line-height: 1px;">Beranda &gt; Laporan</p>
            </div>

            <div class="container-fluid mt-3">
                <section class="filter-box">
                    <div class="filter-item">
                        <label>Periode</label>
                        <div class="date-input">
                            <input type="date" id="tanggalMulai" value="2026-09-21">
                            <span>-</span>
                            <input type="date" id="tanggalAkhir" value="2026-09-25">
                        </div>
                    </div>

                    <div class="filter-item">
                        <label>Jenis Tanaman</label>
                        <select id="filterTanaman" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option>Bunga</option>
                            <option>Sayuran</option>
                            <option>Buah-buahan</option>
                        </select>
                    </div>

                    <div class="filter-item">
                        <label>Lokasi</label>
                        <select id="filterLokasi" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option>Taman Depan</option>
                            <option>Halaman Belakang</option>
                            <option>Pot Teras</option>
                        </select>
                    </div>

                    <div class="filter-item">
                        <label>Jenis Perawatan</label>
                        <select id="filterPerawatan" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option>Penyiraman</option>
                            <option>Pemupukan</option>
                            <option>Pemangkasan</option>
                        </select>
                    </div>
                </section>

                <section class="summary">
                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="summary-info">
                            <h5>Total Tanaman</h5>
                            <div class="summary-bottom">
                                <h1>17</h1>
                                <span>tanaman</span>
                            </div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="far fa-calendar-alt"></i>
                        </div>
                        <div class="summary-info">
                            <h5>Total Perawatan</h5>
                            <div class="summary-bottom">
                                <h1 id="totalPerawatan">5</h1>
                                <span>kegiatan</span>
                            </div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="far fa-check-circle"></i>
                        </div>
                        <div class="summary-info">
                            <h5>Perawatan Selesai</h5>
                            <div class="summary-bottom">
                                <h1 id="totalSelesai">2</h1>
                                <span>kegiatan</span>
                            </div>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="summary-info">
                            <h5>Belum Selesai</h5>
                            <div class="summary-bottom">
                                <h1 id="totalBelum">3</h1>
                                <span>kegiatan</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="report-section">
                    <h5 class="fw-bold mb-3" style="font-size: 16px;">Rekap Aktivitas Perawatan</h5>
                    <div class="text-center">
                        <img src="grafik.jpg" alt="Grafik Aktivitas Perawatan" class="img-fluid"
                            style="max-height: 220px; width: 100%; object-fit: contain;">
                    </div>
                </section>

                <section class="report-section">
                    <h5 class="fw-bold mb-3" style="font-size: 16px;">Detail Laporan Perawatan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis<br>Tanaman</th>
                                    <th>Nama<br>Tanaman</th>
                                    <th>Jenis Perawatan</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="reportTable">
                                <tr data-lokasi="Taman Depan">
                                    <td>21/09/2026</td>
                                    <td>Bunga</td>
                                    <td>Mawar</td>
                                    <td>Penyiraman</td>
                                    <td>Penyiraman 50 ml dilakukan</td>
                                    <td><span class="status selesai">✓ Selesai</span></td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)"><i class="fas fa-pen"></i></button>
                                        <button class="action-btn delete" onclick="hapusData(this)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr data-lokasi="Taman Depan">
                                    <td>22/09/2026</td>
                                    <td>Bunga</td>
                                    <td>Mawar</td>
                                    <td>Pemupukan</td>
                                    <td>Pupuk organik diberikan</td>
                                    <td><span class="status selesai">✓ Selesai</span></td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)"><i class="fas fa-pen"></i></button>
                                        <button class="action-btn delete" onclick="hapusData(this)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr data-lokasi="Halaman Belakang">
                                    <td>23/09/2026</td>
                                    <td>Sayuran</td>
                                    <td>Cabai</td>
                                    <td>Penyiraman</td>
                                    <td>Disiram 100 ml</td>
                                    <td><span class="status terjadwal">◷ Terjadwal</span></td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)"><i class="fas fa-pen"></i></button>
                                        <button class="action-btn delete" onclick="hapusData(this)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr data-lokasi="Halaman Belakang">
                                    <td>24/09/2026</td>
                                    <td>Sayuran</td>
                                    <td>Cabai</td>
                                    <td>Pemupukan</td>
                                    <td>Pemupukan NPK telah diberikan</td>
                                    <td><span class="status terjadwal">◷ Terjadwal</span></td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)"><i class="fas fa-pen"></i></button>
                                        <button class="action-btn delete" onclick="hapusData(this)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr data-lokasi="Pot Teras">
                                    <td>25/09/2026</td>
                                    <td>Buah-buahan</td>
                                    <td>Strawberry</td>
                                    <td>Pemangkasan</td>
                                    <td>Pangkas daun kering</td>
                                    <td><span class="status menunggu">◷ Menunggu</span></td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)"><i class="fas fa-pen"></i></button>
                                        <button class="action-btn delete" onclick="hapusData(this)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>

   <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/laporan.js"></script>
    <?php include 'modal_logout.php'; ?>
</body>
</html>