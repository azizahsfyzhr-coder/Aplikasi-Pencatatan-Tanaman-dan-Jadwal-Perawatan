<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once "koneksi.php";

// 1. PROSES TAMBAH DATA
if (isset($_POST['simpan_perawatan'])) {
    $id_tanaman   = mysqli_real_escape_string($koneksi, $_POST['id_tanaman']);
    $id_perawatan = mysqli_real_escape_string($koneksi, $_POST['id_perawatan']);
    $tanggal      = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan   = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $status       = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "INSERT INTO catatan_perawatan (id_tanaman, id_perawatan, tanggal, keterangan, status) 
              VALUES ('$id_tanaman', '$id_perawatan', '$tanggal', '$keterangan', '$status')";
    mysqli_query($koneksi, $query);

    header("Location: perawatan.php");
    exit();
}

// 2. PROSES EDIT DATA
if (isset($_POST['update_perawatan'])) {
    $id_catatan   = mysqli_real_escape_string($koneksi, $_POST['id_catatan']);
    $id_tanaman   = mysqli_real_escape_string($koneksi, $_POST['id_tanaman']);
    $id_perawatan = mysqli_real_escape_string($koneksi, $_POST['id_perawatan']);
    $tanggal      = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan   = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $status       = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "UPDATE catatan_perawatan SET 
              id_tanaman = '$id_tanaman',
              id_perawatan = '$id_perawatan',
              tanggal = '$tanggal',
              keterangan = '$keterangan',
              status = '$status'
              WHERE id_catatan = '$id_catatan'";
    mysqli_query($koneksi, $query);

    header("Location: perawatan.php");
    exit();
}

// 3. PROSES HAPUS DATA
if (isset($_GET['hapus'])) {
    $id_catatan = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM catatan_perawatan WHERE id_catatan = '$id_catatan'");

    header("Location: perawatan.php");
    exit();
}

// 4. HITUNG RINGKASAN KARTU ATAS
$hari_ini = date('Y-m-d');
$q_hari_ini = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM catatan_perawatan WHERE tanggal = '$hari_ini'");
$jadwal_hari_ini = mysqli_fetch_assoc($q_hari_ini)['total'] ?? 0;

$q_selesai = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM catatan_perawatan WHERE status = 'Selesai'");
$perawatan_selesai = mysqli_fetch_assoc($q_selesai)['total'] ?? 0;

// 5. AMBIL DATA TABEL & DROPDOWN
$query_tabel = "SELECT cp.*, t.nama_tanaman, jt.nama_jenis, jp.nama_perawatan 
                FROM catatan_perawatan cp
                LEFT JOIN tanaman t ON cp.id_tanaman = t.id_tanaman
                LEFT JOIN jenis_tanaman jt ON t.id_jenis = jt.id_jenis
                LEFT JOIN jenis_perawatan jp ON cp.id_perawatan = jp.id_perawatan
                ORDER BY cp.tanggal DESC, cp.id_catatan DESC";
$result_tabel = mysqli_query($koneksi, $query_tabel);

$result_tanaman = mysqli_query($koneksi, "SELECT t.id_tanaman, t.nama_tanaman, jt.nama_jenis 
                                          FROM tanaman t 
                                          LEFT JOIN jenis_tanaman jt ON t.id_jenis = jt.id_jenis 
                                          ORDER BY t.nama_tanaman ASC");

$result_jenis_perawatan = mysqli_query($koneksi, "SELECT * FROM jenis_perawatan ORDER BY id_perawatan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perawatan - Plantify</title>
     <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/perawatan.style.css">
    <link rel="stylesheet" href="css/global_search.css">
    <link rel="stylesheet" href="css/responsive.css?v=3">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <div class="logo">
                <img src="logo.png" alt="Logo">
            </div>
            <a class="navbar-brand text-black" href="#">
                <b>Plantify</b>
            </a>
            <div class="input-group search-header">
                <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                <input type="text" id="searchHeader" class="form-control" placeholder="Cari tanaman, Perawatan, atau Lainnya...">
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-user-circle user-icon"></i>
                    <p class="user-name"><?= htmlspecialchars($_SESSION['username']); ?></p>
                </div>
            </div>
        </div>
    </nav>

    <div class="d-flex min-vh-100">
        <div class="sidebar p-3">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link text-black" href="dashboard.php"><i class="fas fa-home me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link nav-link-kategori text-black" href="kategori_tanaman.php"><i class="fas fa-tags me-2"></i>Kategori Tanaman</a></li>
                <li class="nav-item"><a class="nav-link text-black" href="tanaman.php"><i class="fas fa-leaf me-2"></i>Tanaman</a></li>
                <li class="nav-item"><a class="nav-link text-black" href="jenis_perawatan.php"><i class="fas fa-sliders-h me-2"></i>Jenis Perawatan</a></li>
                <li class="nav-item"><a class="nav-link text-black active" href="perawatan.php"><i class="fas fa-calendar-alt me-2"></i>Perawatan</a></li>
                <li class="nav-item"><a class="nav-link text-black" href="riwayat.php"><i class="fas fa-chart-bar me-2"></i>Riwayat</a></li>
                <li class="nav-item"><a class="nav-link text-black" href="laporan.php"><i class="fas fa-cog me-2"></i>Laporan</a></li>
                <li class="nav-item"><a class="nav-link text-black" href="#" onclick="bukaModalLogout(event)"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>

        <div class="content p-4 d-flex flex-column">
            <div class="container pt-3">
                <h1 class="page-title"><b>Perawatan</b></h1>
                <p>Beranda &gt; Perawatan</p>
            </div>

            <div class="container-fluid mt-3">
                <div class="row justify-content-center g-4 mt-1">
                    <div class="col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div class="summary-info">
                                <h5>Jadwal Hari Ini</h5>
                                <div class="summary-bottom">
                                    <h1><?= $jadwal_hari_ini; ?></h1>
                                    <span><i class="far fa-calendar-check"></i> Kegiatan</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="summary-card">
                            <div class="summary-icon check-icon"><i class="far fa-check-circle"></i></div>
                            <div class="summary-info">
                                <h5>Perawatan Selesai</h5>
                                <div class="summary-bottom">
                                    <h1 id="totalSelesai"><?= $perawatan_selesai; ?></h1>
                                    <span><i class="far fa-check-circle"></i> dari total</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid mt-3">
                <div class="care-section">
                    <h5 class="section-title">Catatan Perawatan Tanaman</h5>

                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="⌕ Cari catatan perawatan...">
                        </div>
                        <div class="col-md-3">
                           <select id="filterJenis" class="form-select form-select-sm">
                             <option value="">Semua Jenis Perawatan</option>
                                 <?php while ($jp_filter = mysqli_fetch_assoc($result_jenis_perawatan)) : ?>
                             <option value="<?= htmlspecialchars($jp_filter['nama_perawatan']); ?>">
                                <?= htmlspecialchars($jp_filter['nama_perawatan']); ?>
                            </option>
                                 <?php endwhile; ?>
                                   <?php mysqli_data_seek($result_jenis_perawatan, 0); ?>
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
                            <button type="button" class="btn add-button w-100" onclick="tambahData()">
                                <i class="fas fa-plus me-2"></i> Tambah Perawatan
                            </button>
                        </div>
                    </div>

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

                            <tbody id="careTable">
                                <?php if (mysqli_num_rows($result_tabel) > 0) : ?>
                                    <?php while ($row = mysqli_fetch_assoc($result_tabel)) : ?>
                                        <?php
                                        $status = $row['status'];
                                        $statusClass = 'menunggu';
                                        $statusIcon  = 'far fa-clock';
                                        if ($status === 'Selesai') {
                                            $statusClass = 'selesai';
                                            $statusIcon  = 'fas fa-check-circle';
                                        } elseif ($status === 'Terjadwal') {
                                            $statusClass = 'terjadwal';
                                            $statusIcon  = 'far fa-clock';
                                        }
                                        ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                            <td><?= htmlspecialchars($row['nama_jenis'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($row['nama_tanaman'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($row['nama_perawatan'] ?? '-'); ?></td>
                                            <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                            <td>
                                                <span class="status <?= $statusClass; ?>">
                                                    <i class="<?= $statusIcon; ?>"></i>
                                                    <?= htmlspecialchars($status); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button type="button" class="action-btn edit"
                                                    title="Edit perawatan"
                                                    aria-label="Edit perawatan"
                                                    data-id="<?= $row['id_catatan']; ?>"
                                                    data-tanaman="<?= $row['id_tanaman']; ?>"
                                                    data-jenis="<?= htmlspecialchars($row['nama_jenis'] ?? ''); ?>"
                                                    data-perawatan="<?= $row['id_perawatan']; ?>"
                                                    data-tanggal="<?= $row['tanggal']; ?>"
                                                    data-keterangan="<?= htmlspecialchars($row['keterangan']); ?>"
                                                    data-status="<?= htmlspecialchars($status); ?>"
                                                    onclick="editData(this)">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <a href="perawatan.php?hapus=<?= $row['id_catatan']; ?>"
                                                    class="action-btn delete"
                                                    title="Hapus perawatan"
                                                    aria-label="Hapus perawatan"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else : ?>
                                    <tr id="emptyRow">
                                        <td colspan="7" class="text-muted">Belum ada catatan perawatan tanaman.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="careModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header modal-title-custom">
                    <h5 class="modal-title" id="formTitle">Tambah Perawatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="careForm" method="POST" action="perawatan.php">
                    <div class="modal-body">
                        <input type="hidden" name="id_catatan" id="idCatatan">

                        <label>Nama Tanaman</label>
                        <select class="form-select mb-3" name="id_tanaman" id="namaTanaman" required>
                            <option value="">Pilih tanaman...</option>
                            <?php while ($t = mysqli_fetch_assoc($result_tanaman)) : ?>
                                <option value="<?= $t['id_tanaman']; ?>" data-jenis="<?= htmlspecialchars($t['nama_jenis'] ?? ''); ?>">
                                    <?= htmlspecialchars($t['nama_tanaman']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>

                        <label>Kategori Tanaman</label>
                        <input type="text" class="form-control mb-3" id="jenisTanaman" readonly placeholder="Otomatis terisi saat pilih tanaman...">

                        <label>Jenis Perawatan</label>
                        <select class="form-select mb-3" name="id_perawatan" id="jenisPerawatan" required>
                            <option value="">Pilih jenis perawatan...</option>
                            <?php while ($jp = mysqli_fetch_assoc($result_jenis_perawatan)) : ?>
                                <option value="<?= $jp['id_perawatan']; ?>">
                                    <?= htmlspecialchars($jp['nama_perawatan']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>

                        <label>Tanggal Perawatan</label>
                        <input type="date" class="form-control mb-3" name="tanggal" id="tanggalPerawatan" value="<?= date('Y-m-d'); ?>" required>

                        <label>Keterangan</label>
                        <textarea class="form-control mb-3" name="keterangan" id="keterangan" placeholder="Masukkan keterangan perawatan..." required></textarea>

                        <label>Status</label>
                        <select class="form-select" name="status" id="statusPerawatan" required>
                            <option value="Selesai">Selesai</option>
                            <option value="Terjadwal">Terjadwal</option>
                            <option value="Menunggu">Menunggu</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_perawatan" id="submitBtn" class="btn btn-success">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/perawatan.js"></script>
    <script src="js/global_search.js"></script>
    <?php include 'modal_logout.php'; ?>

</body>
</html>
