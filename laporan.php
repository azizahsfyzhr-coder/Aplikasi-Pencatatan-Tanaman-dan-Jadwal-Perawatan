<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once "koneksi.php";

// ==========================================
// 1. PROSES EDIT KETERANGAN / STATUS DARI LAPORAN
// ==========================================
if (isset($_POST['update_laporan'])) {
    $id_catatan = mysqli_real_escape_string($koneksi, $_POST['id_catatan']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $status     = mysqli_real_escape_string($koneksi, $_POST['status']);

    mysqli_query($koneksi, "UPDATE catatan_perawatan SET keterangan = '$keterangan', status = '$status' WHERE id_catatan = '$id_catatan'");
    header("Location: laporan.php");
    exit();
}

// ==========================================
// 2. PROSES HAPUS DATA DARI LAPORAN
// ==========================================
if (isset($_GET['hapus'])) {
    $id_catatan = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM catatan_perawatan WHERE id_catatan = '$id_catatan'");
    header("Location: laporan.php");
    exit();
}

// ==========================================
// 3. HITUNG RINGKASAN KARTU ATAS
// ==========================================
$q_tanaman = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM tanaman");
$total_tanaman = mysqli_fetch_assoc($q_tanaman)['total'] ?? 0;

$q_perawatan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM catatan_perawatan");
$total_perawatan = mysqli_fetch_assoc($q_perawatan)['total'] ?? 0;

$q_selesai = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM catatan_perawatan WHERE status = 'Selesai'");
$total_selesai = mysqli_fetch_assoc($q_selesai)['total'] ?? 0;

$q_belum = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM catatan_perawatan WHERE status != 'Selesai'");
$total_belum = mysqli_fetch_assoc($q_belum)['total'] ?? 0;

// ==========================================
// 4. AMBIL DATA DROPDOWN FILTER & TABEL UTAMA
// ==========================================
$q_jenis_tanaman = mysqli_query($koneksi, "SELECT * FROM jenis_tanaman ORDER BY nama_jenis ASC");
$q_lokasi        = mysqli_query($koneksi, "SELECT DISTINCT lokasi FROM tanaman WHERE lokasi IS NOT NULL AND lokasi != '' ORDER BY lokasi ASC");
$q_jenis_rawat   = mysqli_query($koneksi, "SELECT * FROM jenis_perawatan ORDER BY nama_perawatan ASC");

$query_laporan = "SELECT cp.*, t.nama_tanaman, t.lokasi, jt.nama_jenis, jp.nama_perawatan 
                  FROM catatan_perawatan cp
                  LEFT JOIN tanaman t ON cp.id_tanaman = t.id_tanaman
                  LEFT JOIN jenis_tanaman jt ON t.id_jenis = jt.id_jenis
                  LEFT JOIN jenis_perawatan jp ON cp.id_perawatan = jp.id_perawatan
                  ORDER BY cp.tanggal ASC, cp.id_catatan ASC";
$result_laporan = mysqli_query($koneksi, $query_laporan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Plantify</title>

     <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/laporan.css">
    <link rel="stylesheet" href="css/global_search.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <div class="logo">
                <img src="logo.png" alt="Logo Plantify">
            </div>
            <a class="navbar-brand text-black" href="#">
                <b style="max-width: 250px; display: inline-block; line-height: 1.2; font-size: 16px;">Plantify</b>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="input-group mx-auto" style="width: 480px; margin-left: auto;">
                <span class="input-group-text bg-white border-none">
                    <i class="fas fa-search text-secondary" style="color: #888;"></i>
                </span>
                <input type="text" id="searchLaporan" class="form-control" placeholder="Cari tanaman, Perawatan, atau Lainnya...">
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <a class="fas fa-user-circle me-1 text-decoration-none" href="#"
                        style="font-size: 1.5rem; color: #888;"></a>
                    <p class="ms-1 me-2" style="margin: 0; font-size: 14px; color: black;"><?= htmlspecialchars($_SESSION['username']); ?></p>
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
                    <a class="nav-link nav-link-kategori text-black" href="kategori_tanaman.php">
                        <i class="fas fa-tags me-2"></i>Kategori Tanaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="tanaman.php">
                        <i class="fas fa-leaf me-2"></i>Tanaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="jenis_perawatan.php">
                        <i class="fas fa-sliders-h me-2"></i>Jenis Perawatan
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
                    <a class="nav-link text-black" href="#" onclick="bukaModalLogout(event)">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>

        <main class="content p-4 d-flex flex-column" style="flex: 1; min-width: 0;">

            <div class="container-fluid pt-3">
                <h1 style="font-size: 35px;"><b>Laporan</b></h1>
                <p style="line-height: 1px;">Beranda &gt; Laporan</p>
            </div>

            <div class="container-fluid mt-3">
                <section class="filter-box">
                    <div class="filter-item">
                        <label>Periode</label>
                        <div class="date-input">
                            <input type="date" id="tanggalMulai">
                            <span>-</span>
                            <input type="date" id="tanggalAkhir">
                        </div>
                    </div>

                    <div class="filter-item">
                        <label>Kategori Tanaman</label>
                        <select id="filterTanaman" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <?php while ($jt = mysqli_fetch_assoc($q_jenis_tanaman)) : ?>
                                <option value="<?= htmlspecialchars($jt['nama_jenis']); ?>">
                                    <?= htmlspecialchars($jt['nama_jenis']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="filter-item">
                        <label>Lokasi</label>
                        <select id="filterLokasi" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <?php while ($lok = mysqli_fetch_assoc($q_lokasi)) : ?>
                                <option value="<?= htmlspecialchars($lok['lokasi']); ?>">
                                    <?= htmlspecialchars($lok['lokasi']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="filter-item">
                        <label>Jenis Perawatan</label>
                        <select id="filterPerawatan" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <?php while ($jp = mysqli_fetch_assoc($q_jenis_rawat)) : ?>
                                <option value="<?= htmlspecialchars($jp['nama_perawatan']); ?>">
                                    <?= htmlspecialchars($jp['nama_perawatan']); ?>
                                </option>
                            <?php endwhile; ?>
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
                            <h1><?= $total_tanaman; ?></h1>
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
                                <h1 id="totalPerawatan"><?= $total_perawatan; ?></h1>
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
                                <h1 id="totalSelesai"><?= $total_selesai; ?></h1>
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
                                <h1 id="totalBelum"><?= $total_belum; ?></h1>
                                <span>kegiatan</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="report-section">
                    <h5 class="fw-bold mb-3" style="font-size: 16px;">Rekap Aktivitas Perawatan</h5>
                    <div style="position: relative; height: 240px; width: 100%;">
                        <canvas id="grafikLaporan"></canvas>
                    </div>
                </section>

                <section class="report-section">
                    <h5 class="fw-bold mb-3" style="font-size: 16px;">Detail Laporan Perawatan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kategori<br>Tanaman</th>
                                    <th>Nama<br>Tanaman</th>
                                    <th>Jenis Perawatan</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="reportTable">
                                <?php if (mysqli_num_rows($result_laporan) > 0) : ?>
                                    <?php while ($row = mysqli_fetch_assoc($result_laporan)) : ?>
                                        <?php
                                        $status = $row['status'];
                                        $statusClass = 'menunggu';
                                        $statusSimbol = '◷';
                                        if ($status === 'Selesai') {
                                            $statusClass = 'selesai';
                                            $statusSimbol = '✓';
                                        } elseif ($status === 'Terjadwal') {
                                            $statusClass = 'terjadwal';
                                            $statusSimbol = '◷';
                                        }
                                        ?>
                                        <tr data-lokasi="<?= htmlspecialchars($row['lokasi'] ?? ''); ?>">
                                            <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                            <td><?= htmlspecialchars($row['nama_jenis'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($row['nama_tanaman'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($row['nama_perawatan'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                            <td>
                                                <span class="status <?= $statusClass; ?>">
                                                    <?= $statusSimbol; ?> <?= htmlspecialchars($status); ?>
                                                </span>
                                            </td>
                                            <td class="aksi-column">
                                                <button type="button" class="action-btn edit"
                                                    title="Edit laporan"
                                                    aria-label="Edit laporan"
                                                    data-id="<?= $row['id_catatan']; ?>"
                                                    data-keterangan="<?= htmlspecialchars($row['keterangan']); ?>"
                                                    data-status="<?= htmlspecialchars($status); ?>"
                                                    onclick="editData(this)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="laporan.php?hapus=<?= $row['id_catatan']; ?>"
                                                    class="action-btn delete text-decoration-none"
                                                    title="Hapus laporan"
                                                    aria-label="Hapus laporan"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data laporan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else : ?>
                                    <tr id="emptyReportRow">
                                        <td colspan="7" class="text-muted py-3">Belum ada data laporan perawatan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <div class="modal fade" id="editLaporanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Laporan Perawatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="laporan.php">
                    <div class="modal-body">
                        <input type="hidden" name="id_catatan" id="editIdCatatan">

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" id="editKeterangan" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="editStatus" required>
                                <option value="Selesai">Selesai</option>
                                <option value="Terjadwal">Terjadwal</option>
                                <option value="Menunggu">Menunggu</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update_laporan" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/laporan.js"></script>
    <script src="js/global_search.js"></script>
    <?php include 'modal_logout.php'; ?>
</body>

</html>

