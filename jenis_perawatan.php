<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once "koneksi.php";

$pesan_error = "";

// --- PROSES TAMBAH JENIS PERAWATAN (CREATE) ---
if (isset($_POST['simpan_jenis'])) {
    $nama_perawatan = trim($_POST['nama_perawatan']);
    $interval_hari = (int) $_POST['interval_hari'];

    if (!empty($nama_perawatan)) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO jenis_perawatan (nama_perawatan, interval_hari) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "si", $nama_perawatan, $interval_hari);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: jenis_perawatan.php?status=tambah_sukses");
            exit();
        } else {
            $pesan_error = "Gagal menambahkan jenis perawatan: " . mysqli_error($koneksi);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_error = "Nama jenis perawatan tidak boleh kosong.";
    }
}

// --- PROSES EDIT JENIS PERAWATAN (UPDATE) ---
if (isset($_POST['update_jenis'])) {
    $id_perawatan = (int) $_POST['id_perawatan'];
    $nama_perawatan = trim($_POST['nama_perawatan']);
    $interval_hari = (int) $_POST['interval_hari'];

    if (!empty($nama_perawatan) && $id_perawatan > 0) {
        $stmt = mysqli_prepare($koneksi, "UPDATE jenis_perawatan SET nama_perawatan = ?, interval_hari = ? WHERE id_perawatan = ?");
        mysqli_stmt_bind_param($stmt, "sii", $nama_perawatan, $interval_hari, $id_perawatan);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: jenis_perawatan.php?status=edit_sukses");
            exit();
        } else {
            $pesan_error = "Gagal memperbarui jenis perawatan: " . mysqli_error($koneksi);
        }
        mysqli_stmt_close($stmt);
    }
}

// --- PROSES HAPUS JENIS PERAWATAN (DELETE) ---
if (isset($_POST['hapus_jenis'])) {
    $id_perawatan = (int) $_POST['id_perawatan'];

    if ($id_perawatan > 0) {
        $stmt = mysqli_prepare($koneksi, "DELETE FROM jenis_perawatan WHERE id_perawatan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_perawatan);
        try {
            if (mysqli_stmt_execute($stmt)) {
                header("Location: jenis_perawatan.php?status=hapus_sukses");
                exit();
            } else {
                $pesan_error = "Gagal menghapus data karena sedang digunakan pada catatan perawatan.";
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1451) {
                $pesan_error = "Gagal menghapus data karena sedang digunakan pada catatan perawatan.";
            } else {
                error_log("Gagal menghapus jenis perawatan: " . $e->getMessage());
                $pesan_error = "Gagal menghapus jenis perawatan.";
            }
        }
        mysqli_stmt_close($stmt);
    }
}

// --- AMBIL DATA JENIS PERAWATAN (READ) ---
$sql = "SELECT id_perawatan, nama_perawatan, interval_hari FROM jenis_perawatan ORDER BY id_perawatan ASC";
$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantify - Jenis Perawatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/global_search.css">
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

        .sidebar .nav-item.sidebar-gap {
            margin-bottom: 0;
        }

        .modal-header-hijau {
            background-color: #d4e8cf;
            color: #1b3b1b;
            border-bottom: none;
        }

        @media (max-width: 992px) {
            .navbar .container-fluid {
                flex-wrap: wrap;
            }

            .navbar .input-group,
            .navbar .global-search-container {
                order: 4;
                flex: 0 0 100% !important;
                width: 100% !important;
                margin: 0 !important;
            }

            .d-flex.min-vh-100 {
                flex-direction: column;
            }

            .sidebar {
                width: 100% !important;
                min-width: 100% !important;
                height: auto !important;
                position: relative !important;
                top: auto !important;
                overflow: visible !important;
            }

            .sidebar .nav.flex-column {
                flex-direction: row !important;
                flex-wrap: nowrap;
                gap: 4px;
                overflow-x: auto;
            }

            .sidebar .nav-item,
            .sidebar .nav-item.sidebar-gap {
                flex: 0 0 auto;
                margin: 0 !important;
            }

            .sidebar .nav-link,
            .sidebar .nav-link.active {
                width: auto !important;
                margin: 0 !important;
                padding: 8px 10px !important;
                border-radius: 8px !important;
                white-space: nowrap;
            }
        }
    </style>
    <link rel="stylesheet" href="css/responsive.css?v=3">
</head>

<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <div class="logo">
                <img src="logo.png" alt="Logo">
            </div>
            <a class="navbar-brand text-black" href="#">
                <b style="max-width: 250px; display: inline-block; line-height: 1.2; font-size: 16px;">Plantify
                </b>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="input-group mx-auto" style="width: 480px; margin-left: auto;">
                <span class="input-group-text bg-white border-none">
                    <i class="fas fa-search text-secondary" style="color: #888;"></i>
                </span>
                <input id="searchGlobal" type="text" class="form-control" placeholder="Cari tanaman, Perawatan, atau Lainnya...">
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

    <!-- Layout Utama -->
    <div class="d-flex min-vh-100">
        <div class="sidebar p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-black" href="dashboard.php"><i class="fas fa-home me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-kategori text-black" href="kategori_tanaman.php"><i class="fas fa-tags me-2"></i>Kategori Tanaman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="tanaman.php"><i class="fas fa-leaf me-2"></i>Tanaman</a>
                </li>
                <li class="nav-item sidebar-gap">
                    <a class="nav-link text-black active" href="jenis_perawatan.php"><i class="fas fa-sliders-h me-2"></i>Jenis Perawatan</a>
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

        <!-- Konten -->
        <div class="content p-4 d-flex flex-column" style="flex: 1;">
            <div class="container pt-3">
                <h1 style="font-size: 35px;"><b>Jenis Perawatan</b></h1>
                <p style="line-height: 1px;">Dashboard > Jenis Perawatan</p>
            </div>

            <div class="container mt-3">
                <?php if (isset($_GET['status'])): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                        <?php
                        if ($_GET['status'] == 'tambah_sukses') echo "Data jenis perawatan berhasil ditambahkan.";
                        elseif ($_GET['status'] == 'edit_sukses') echo "Data jenis perawatan berhasil diperbarui.";
                        elseif ($_GET['status'] == 'hapus_sukses') echo "Data jenis perawatan berhasil dihapus.";
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pesan_error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                        <?= htmlspecialchars($pesan_error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card p-4 shadow-sm rounded-4" style="border: 2px solid #c8e6c9 !important; background-color: #ffffff;">
                    <h5 class="fw-bold mb-3">Jenis Perawatan</h5>

                    <!-- Search Bar & Tombol Tambah -->
                    <div class="row g-2 mb-3 align-items-center justify-content-between">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-search text-secondary"></i>
                                </span>
                                <input type="text" id="searchJenis" class="form-control" placeholder="Cari jenis perawatan...">
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end">
                          <button type="button" class="btn add-button px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahJenis">
                              <i class="fas fa-plus me-2"></i> Tambah Jenis Perawatan
                          </button>
                        </div>
                    </div>

                    <!-- Tabel Data -->
                    <div class="table-responsive mt-2">
                        <table id="tabelJenisPerawatan" class="table table-striped table-bordered align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 70px;">No</th>
                                    <th>Jenis Perawatan</th>
                                    <th>Interval (Hari)</th>
                                    <th style="width: 140px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($hasil && mysqli_num_rows($hasil) > 0): ?>
                                    <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($row['nama_perawatan']); ?></td>
                                            <td>Setiap <?= htmlspecialchars($row['interval_hari']); ?> hari</td>
                                            <td>
                                                <button type="button" class="action-btn edit"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditJenis<?= $row['id_perawatan']; ?>"
                                                    title="Edit jenis perawatan"
                                                    aria-label="Edit jenis perawatan">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="action-btn delete"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalHapusJenis<?= $row['id_perawatan']; ?>"
                                                    title="Hapus jenis perawatan"
                                                    aria-label="Hapus jenis perawatan">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="modalEditJenis<?= $row['id_perawatan']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content rounded-4 border-0 shadow">
                                                    <div class="modal-header modal-header-hijau rounded-top-4">
                                                        <h5 class="modal-title fw-bold">Edit Jenis Perawatan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form method="POST" action="">
                                                        <div class="modal-body p-4 text-start">
                                                            <input type="hidden" name="id_perawatan" value="<?= $row['id_perawatan']; ?>">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-semibold">Nama Jenis Perawatan</label>
                                                                <input type="text" name="nama_perawatan" class="form-control"
                                                                    value="<?= htmlspecialchars($row['nama_perawatan']); ?>" required>
                                                            </div>
                                                            <div class="mb-2">
                                                                <label class="form-label fw-semibold">Interval Perawatan (Hari)</label>
                                                                <input type="number" name="interval_hari" class="form-control" min="1"
                                                                    value="<?= htmlspecialchars($row['interval_hari']); ?>" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0 px-4 pb-4">
                                                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" name="update_jenis" class="btn btn-success px-4">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Hapus -->
                                        <div class="modal fade" id="modalHapusJenis<?= $row['id_perawatan']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content rounded-4 border-0 shadow">
                                                    <div class="modal-header bg-danger-subtle text-danger-emphasis border-0 rounded-top-4">
                                                        <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form method="POST" action="">
                                                        <div class="modal-body p-4 text-start">
                                                            <input type="hidden" name="id_perawatan" value="<?= $row['id_perawatan']; ?>">
                                                            <p class="mb-0">Apakah Anda yakin ingin menghapus jenis perawatan <b><?= htmlspecialchars($row['nama_perawatan']); ?></b>?</p>
                                                        </div>
                                                        <div class="modal-footer border-0 px-4 pb-4">
                                                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" name="hapus_jenis" class="btn btn-danger px-4">Hapus</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-muted py-4">Belum ada data jenis perawatan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Jenis Perawatan -->
    <div class="modal fade" id="modalTambahJenis" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header modal-header-hijau rounded-top-4">
                    <h5 class="modal-title fw-bold">Tambah Jenis Perawatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Jenis Perawatan</label>
                            <input type="text" name="nama_perawatan" class="form-control" placeholder="Masukan Nama Jenis Perawatan..." required>
                        </div>
                       <div class="mb-2">
                            <label class="form-label fw-semibold">Interval Perawatan (Hari)</label>
                            <input type="number" name="interval_hari" class="form-control" min="1" placeholder="Masukkan jumlah hari..." required>
                         <div class="form-text">Isi dengan angka untuk menentukan berapa hari sekali perawatan ini dilakukan.</div>
                       </div>

                    </div>
                    <div class="modal-footer border-0 px-4 pb-4">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_jenis" class="btn btn-success px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
     </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('searchJenis').addEventListener('keyup', function () {
            const filter = this.value.toLowerCase().trim();
            const tbody = document.querySelector('#tabelJenisPerawatan tbody');
            const rows = Array.from(tbody.querySelectorAll('tr:not(.empty-search-row)'));
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const isVisible = text.includes(filter);
                row.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });

            let emptySearchRow = tbody.querySelector('tr.empty-search-row');
            if (!emptySearchRow) {
                emptySearchRow = document.createElement('tr');
                emptySearchRow.className = 'empty-search-row';
                emptySearchRow.innerHTML = '<td colspan="4" class="text-muted py-3">Data tidak ditemukan</td>';
                tbody.appendChild(emptySearchRow);
            }

            emptySearchRow.style.display = visibleCount === 0 && rows.length > 0 ? '' : 'none';
        });
    </script>
    <script src="js/global_search.js"></script>
    <link rel="stylesheet" href="css/perawatan.style.css">
    <?php include 'modal_logout.php'; ?>
</body>

</html>


                            
