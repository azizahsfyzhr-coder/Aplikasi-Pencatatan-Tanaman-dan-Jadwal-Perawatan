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

    <title>Perawatan - PlantCare</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/perawatan.style.css">
</head>

<body>

    <!-- HEADER -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">

            <div class="logo">
                <img src="logo.png" alt="Logo">
            </div>

            <a class="navbar-brand text-black" href="#">
                <b>
                    Aplikasi Pencatatan Tanaman dan
                    <br>Jadwal Perawatan
                </b>
            </a>

            <div class="input-group search-header">
                <span class="input-group-text bg-white">
                    <i class="fas fa-search"></i>
                </span>

                <input type="text" class="form-control" placeholder="Cari tanaman, Perawatan, atau Lainnya...">
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="d-flex align-items-center">
                    <i class="fas fa-user-circle user-icon"></i>
                    <p class="user-name">Nama Pengguna</p>
                </div>

                <i class="fas fa-bell bell-icon"></i>

                <i class="fas fa-cog setting-icon"></i>

            </div>

        </div>
    </nav>


    <!-- SIDEBAR DAN KONTEN -->
    <div class="d-flex min-vh-100">

        <!-- SIDEBAR -->
        <div class="sidebar p-3">

            <ul class="nav flex-column">

                <li class="nav-item">
                    <a class="nav-link text-black" href="dashboard.php">
                        <i class="fas fa-home me-2"></i>
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-black" href="tanaman.php">
                        <i class="fas fa-leaf me-2"></i>
                        Tanaman
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-black active" href="perawatan.php"><i class="fas fa-calendar-alt me-2"></i>Perawatan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-black" href="riwayat.php">
                        <i class="fas fa-chart-bar me-2"></i>
                        Riwayat
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-black" href="laporan.php">
                        <i class="fas fa-cog me-2"></i>
                        Laporan
                    </a>
                </li>

                <li class="nav-item">
                     <a class="nav-link text-black" href="#" onclick="bukaModalLogout(event)"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                </li>

            </ul>

        </div>


        <!-- KONTEN UTAMA -->
        <div class="content p-4 d-flex flex-column">

            <div class="container pt-3">

                <h1 class="page-title">
                    <b>Perawatan</b>
                </h1>

                <p>Beranda &gt; Perawatan</p>

            </div>


            <!-- RINGKASAN -->
            <div class="container">

                <div class="row justify-content-center g-4 mt-1">

                    <div class="col-md-5">

                        <div class="summary-card">

                            <div class="summary-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>

                            <div class="summary-info">

                                <h5>Jadwal Hari Ini</h5>

                                <div class="summary-bottom">

                                    <h1>5</h1>

                                    <span>
                                        <i class="far fa-calendar-check"></i>
                                        Kegiatan
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-5">

                        <div class="summary-card">

                            <div class="summary-icon check-icon">
                                <i class="far fa-check-circle"></i>
                            </div>

                            <div class="summary-info">

                                <h5>Perawatan Selesai</h5>

                                <div class="summary-bottom">

                                    <h1 id="totalSelesai">2</h1>

                                    <span>
                                        <i class="far fa-check-circle"></i>
                                        dari total
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- CATATAN PERAWATAN -->
            <div class="container-fluid mt-3">

                <div class="care-section">

                    <h5 class="section-title">
                        Catatan Perawatan Tanaman
                    </h5>


                    <!-- PENCARIAN DAN FILTER -->
                    <div class="row g-2 mb-3">

                        <div class="col-md-3">

                            <input type="text" id="searchInput" class="form-control form-control-sm"
                                placeholder="⌕ Cari catatan perawatan...">

                        </div>


                        <div class="col-md-3">

                            <select id="filterJenis" class="form-select form-select-sm">

                                <option value="">Semua Jenis Perawatan</option>
                                <option value="Penyiraman">Penyiraman</option>
                                <option value="Pemupukan">Pemupukan</option>
                                <option value="Pemangkasan">Pemangkasan</option>

                            </select>

                        </div>


                        <div class="col-md-2">

                            <select id="filterStatus" class="form-select form-select-sm">

                                <option value="">Semua Status</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Terjadwal">Terjadwal</option>
                                <option value="Menunggu">Menunggu</option>

                            </select>

                        </div>


                        <div class="col-md-4">

                            <button class="btn add-button w-100" onclick="tambahData()">

                                <i class="fas fa-plus me-2"></i>
                                Tambah Perawatan

                            </button>

                        </div>

                    </div>


                    <!-- TABEL -->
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

                            <tbody id="careTable">

                                <tr>
                                    <td>25/09/2026</td>
                                    <td>Bunga</td>
                                    <td>Mawar</td>
                                    <td>Penyiraman</td>
                                    <td>Penyiraman 50 ml dilakukan</td>
                                    <td>
                                        <span class="status selesai">
                                            <i class="fas fa-check-circle"></i>
                                            Selesai
                                        </span>
                                    </td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <button class="action-btn delete" onclick="hapusData(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>


                                <tr>
                                    <td>24/09/2026</td>
                                    <td>Bunga</td>
                                    <td>Mawar</td>
                                    <td>Pemupukan</td>
                                    <td>Pupuk organik diberikan</td>
                                    <td>
                                        <span class="status selesai">
                                            <i class="fas fa-check-circle"></i>
                                            Selesai
                                        </span>
                                    </td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <button class="action-btn delete" onclick="hapusData(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>


                                <tr>
                                    <td>23/09/2026</td>
                                    <td>Sayuran</td>
                                    <td>Cabai</td>
                                    <td>Penyiraman</td>
                                    <td>Disiram 100 ml</td>
                                    <td>
                                        <span class="status terjadwal">
                                            <i class="far fa-clock"></i>
                                            Terjadwal
                                        </span>
                                    </td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <button class="action-btn delete" onclick="hapusData(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>


                                <tr>
                                    <td>22/09/2026</td>
                                    <td>Sayuran</td>
                                    <td>Cabai</td>
                                    <td>Pemupukan</td>
                                    <td>Pemupukan NPK telah diberikan</td>
                                    <td>
                                        <span class="status terjadwal">
                                            <i class="far fa-clock"></i>
                                            Terjadwal
                                        </span>
                                    </td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <button class="action-btn delete" onclick="hapusData(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>


                                <tr>
                                    <td>21/09/2026</td>
                                    <td>Buah-buahan</td>
                                    <td>Strawberry</td>
                                    <td>Pemangkasan</td>
                                    <td>Pangkas daun kering</td>
                                    <td>
                                        <span class="status menunggu">
                                            <i class="far fa-clock"></i>
                                            Menunggu
                                        </span>
                                    </td>
                                    <td>
                                        <button class="action-btn edit" onclick="editData(this)">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <button class="action-btn delete" onclick="hapusData(this)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- MODAL TAMBAH PERAWATAN -->
    <div class="modal fade" id="careModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header modal-title-custom">

                    <h5 class="modal-title" id="formTitle">
                        Tambah Perawatan
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>


                <form id="careForm">

                    <div class="modal-body">

                        <label>Nama Tanaman</label>

                        <select class="form-select mb-3" id="namaTanaman" required>

                            <option value="">Pilih tanaman...</option>
                            <option value="Mawar">Mawar</option>
                            <option value="Cabai">Cabai</option>
                            <option value="Strawberry">Strawberry</option>

                        </select>


                        <label>Jenis Tanaman</label>

                        <select class="form-select mb-3" id="jenisTanaman" required>

                            <option value="">Pilih jenis tanaman...</option>
                            <option value="Bunga">Bunga</option>
                            <option value="Sayuran">Sayuran</option>
                            <option value="Buah-buahan">Buah-buahan</option>

                        </select>


                        <label>Jenis Perawatan</label>

                        <select class="form-select mb-3" id="jenisPerawatan" required>

                            <option value="">Pilih jenis perawatan...</option>
                            <option value="Penyiraman">Penyiraman</option>
                            <option value="Pemupukan">Pemupukan</option>
                            <option value="Pemangkasan">Pemangkasan</option>

                        </select>


                        <label>Tanggal Perawatan</label>

                        <input type="date" class="form-control mb-3" id="tanggalPerawatan" required>


                        <label>Keterangan</label>

                        <textarea class="form-control mb-3" id="keterangan"
                            placeholder="Masukkan keterangan perawatan..." required></textarea>


                        <label>Status</label>

                        <select class="form-select" id="statusPerawatan" required>

                            <option value="Selesai">Selesai</option>
                            <option value="Terjadwal">Terjadwal</option>
                            <option value="Menunggu">Menunggu</option>

                        </select>

                    </div>


                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-success">
                            Simpan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="js/perawatan.js"></script>
    <?php include 'modal_logout.php'; ?>

</body>

</html>