<?php
// Start the session
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once "koneksi.php";

$pesan = "";
$tipe_pesan = "success";
$pesan_alert = "";

if (isset($_GET['status'])) {
    $pesan_alert = trim($_GET['pesan'] ?? "");

    if ($pesan_alert === "") {
        $pesan_alert = $_GET['status'] === "sukses"
            ? "Kategori tanaman berhasil disimpan."
            : "Kategori tanaman gagal diproses.";
    }
}

$daftar_kategori = [];
$query_kategori = mysqli_query(
    $koneksi,
    "SELECT
        jt.id_jenis,
        jt.nama_jenis,
        COUNT(t.id_tanaman) AS jumlah_tanaman
     FROM jenis_tanaman jt
     LEFT JOIN tanaman t ON t.id_jenis = jt.id_jenis
     GROUP BY jt.id_jenis, jt.nama_jenis
     ORDER BY jt.nama_jenis ASC"
);

if ($query_kategori === false) {
    error_log("Kategori tanaman query failed: " . mysqli_error($koneksi));
    $pesan = "Daftar kategori gagal dimuat.";
    $tipe_pesan = "danger";
} else {
    while ($kategori = mysqli_fetch_assoc($query_kategori)) {
        $daftar_kategori[] = $kategori;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Tanaman - Plantify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/global_search.css">
</head>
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
        width: 190px;
        background-color: #C8E6C9;
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        overflow-x: hidden;
        flex-shrink: 0;
    }

    .sidebar .nav-link.active {
        background-color: #c5e1a5 !important;
        color: #000 !important;
        font-weight: bold;
        width: 100%;
        box-sizing: border-box;
        border-radius: 20px;
        margin: 0;
    }

    .sidebar .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        width: 100%;
        border-top-left-radius: 20px;
        border-bottom-left-radius: 20px;
        margin-bottom: 4px;
    }

    .sidebar .nav-link i {
        width: 24px;
        text-align: center;
        flex-shrink: 0;
    }

    .sidebar .nav-link-kategori {
        font-size: 16px;
        white-space: nowrap;
    }

    .card {
        margin-top: 10px;
    }

    .input-tanaman {
        margin-top: 0;
        flex-shrink: 0;
    }

    .aksi-kategori {
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    .btn-aksi-kategori {
        width: 32px;
        height: 32px;
        padding: 0;
        border: none;
        border-radius: 6px;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-aksi-kategori i {
        font-size: 13px;
    }

    .btn-aksi-kategori:hover {
        color: #fff;
        filter: brightness(0.95);
    }

    .btn-aksi-kategori.btn-success {
        background-color: #198754;
    }

    .btn-aksi-kategori.btn-danger {
        background-color: #dc3545;
    }
</style>

<body>
    <!---header--->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <div class="logo">
                <img src="logo.png" alt="Logo">
            </div>
            <a class="navbar-brand text-black" href="#">
                <b style="max-width: 250px; display: inline-block; line-height: 1.2; font-size: 16px;">Plantify</b></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="input-group mx-auto" style="width: 480px; margin-left: auto;">
                <span class="input-group-text bg-white border-none">
                    <i class="fas fa-search text-secondary" style=" color: #888;"></i>
                </span>
                <input id="searchTanaman" type="text" class="form-control" placeholder="Cari tanaman, Perawatan, atau Lainnya...">
            </div>

            <!-- user icon and name -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <a class="fas fa-user-circle me-1 text-decoration-none" href="#"
                        style="font-size: 1.5rem; color: #888;"></a>
                    <p class="ms-1 me-2" style="margin: 0; font-size: 14px; color: black;"><?= htmlspecialchars($_SESSION['username']); ?></p>
                </div>
            </div>
        </div>
    </nav>
    <!---sidebar--->
    <div class="d-flex min-vh-100">
        <div class="sidebar p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-black" href="dashboard.php"><i class="fas fa-home me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-link-kategori text-black active" href="kategori_tanaman.php"><i
                            class="fas fa-tags me-2"></i>Kategori Tanaman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="tanaman.php"><i
                            class="fas fa-leaf me-2"></i>Tanaman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="jenis_perawatan.php"><i class="fas fa-sliders-h me-2"></i>Jenis Perawatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="perawatan.php"><i class="fas fa-calendar-alt me-2"></i>
                        Perawatan</a>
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
                <h1 style="font-size: 35px;"><b>Kategori Tanaman</b></h1>
                <p style="line-height: 1px;">Beranda > Kategori Tanaman</p>
            </div>

            <div class="container-fluid">
                <div class="card p-4 shadow-sm rounded-4"
                    style="border: 2px solid #c8e6c9 !important; background-color: #ffffff;">
                    <?php if ($pesan_alert !== ""): ?>
                        <script>
                            alert(<?= json_encode(
                                        $pesan_alert,
                                        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
                                    ); ?>);
                            history.replaceState(null, "", "kategori_tanaman.php");
                        </script>
                    <?php elseif ($pesan !== ""): ?>
                        <div class="alert alert-<?= htmlspecialchars($tipe_pesan, ENT_QUOTES, 'UTF-8'); ?>" role="alert">
                            <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0">Daftar Kategori Tanaman</h5>
                        <button type="button" class="btn btn-success text-black"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambahKategori"
                            style="background-color: #70bd73; border: none; border-radius: 10px; height: 40px;">
                            <i class="fas fa-plus me-2 text-black"></i>Tambah Kategori
                        </button>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
                        <div class="input-group" style="width: 260px; height: 40px;">
                            <span class="input-group-text bg-white border-none">
                                <i class="fas fa-search text-secondary" style=" color: #888;"></i>
                            </span>
                            <input id="filterKategoriTanaman" type="text" class="form-control"
                                placeholder="Cari Kategori Tanaman">
                        </div>

                        <!-- Tabel Daftar Kategori Tanaman -->
                        <div class="table mt-3">
                            <div class="table-responsive mt-3">
                                <table id="tabelKategoriTanaman" class="table table-striped table-bordered align-middle">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th scope="col">NO</th>
                                            <th scope="col">Nama Kategori</th>
                                            <th scope="col">Jumlah Tanaman</th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <?php if (count($daftar_kategori) === 0): ?>
                                            <tr>
                                                <td colspan="4">Belum ada kategori tanaman.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($daftar_kategori as $nomor => $kategori): ?>
                                                <tr>
                                                    <td><?= $nomor + 1; ?></td>
                                                    <td><?= htmlspecialchars($kategori['nama_jenis'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?= (int) $kategori['jumlah_tanaman']; ?></td>
                                                    <td class="aksi-kategori">
                                                        <button type="button"
                                                            class="btn btn-success btn-aksi-kategori tombol-edit-kategori"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditKategori"
                                                            data-id="<?= (int) $kategori['id_jenis']; ?>"
                                                            data-nama="<?= htmlspecialchars($kategori['nama_jenis'], ENT_QUOTES, 'UTF-8'); ?>"
                                                            title="Edit kategori"
                                                            aria-label="Edit kategori">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <a href="hapus_kategori.php?id_jenis=<?= (int) $kategori['id_jenis']; ?>"
                                                            class="btn btn-danger btn-aksi-kategori"
                                                            title="Hapus kategori"
                                                            aria-label="Hapus kategori"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Form Tambah Kategori -->
        <div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: 1px solid #000;">

                    <!-- Header Modal -->
                    <div class="modal-header" style="background-color: #C8E6C9;">
                        <h5 class="modal-title fw-bold text-dark">Tambah Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <!-- Isi Form Modal -->
                    <div class="modal-body p-4">
                        <form id="formTambahKategori" action="tambah_kategori.php" method="POST">
                            <div class="mb-3">
                                <label for="nama_kategori" class="form-label fw-bold">Nama Kategori Tanaman *</label>
                                <input id="nama_kategori" type="text" name="nama_kategori"
                                    class="form-control" placeholder="Masukkan Kategori Tanaman..."
                                    maxlength="100" required>
                            </div>

                            <!-- Tombol Aksi Batal & Simpan -->
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary w-50 py-2 px-4" name="batal"
                                    data-bs-dismiss="modal"
                                    style="background-color: #f8c2c2; color: #000; border: none; border-radius: 8px;">Batal</button>
                                <button type="submit" class="btn btn-primary w-50 py-2 px-4" name="simpan_kategori"
                                    style="background-color: #cbe0ff; color: #000; border: none; border-radius: 8px;">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Form Edit Kategori -->
        <div class="modal fade" id="modalEditKategori" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: 1px solid #000;">
                    <div class="modal-header" style="background-color: #C8E6C9;">
                        <h5 class="modal-title fw-bold text-dark">Edit Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">
                        <form id="formEditKategori" action="edit_kategori.php" method="POST">
                            <input type="hidden" name="id_jenis" id="edit_id_jenis">

                            <div class="mb-3">
                                <label for="edit_nama_kategori" class="form-label fw-bold">Nama Kategori Tanaman *</label>
                                <input id="edit_nama_kategori" type="text" name="nama_kategori"
                                    class="form-control" placeholder="Contoh: Tanaman Hias"
                                    maxlength="100" required>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary w-50 py-2 px-4"
                                    data-bs-dismiss="modal"
                                    style="background-color: #f8c2c2; color: #000; border: none; border-radius: 8px;">Batal</button>
                                <button type="submit" class="btn btn-primary w-50 py-2 px-4" name="simpan_edit_kategori"
                                    style="background-color: #cbe0ff; color: #000; border: none; border-radius: 8px;">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/kategori_tanaman.js"></script>
        <script src="js/global_search.js"></script>
        <?php include 'modal_logout.php'; ?>

</html>