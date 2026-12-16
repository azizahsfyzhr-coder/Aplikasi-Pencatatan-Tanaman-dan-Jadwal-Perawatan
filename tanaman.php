<?php
// Start the session
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once "koneksi.php";

$pesan = "";
// Proses penyimpanan data tanaman baru
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["simpan_tanaman"])) {
    $id_jenis      = (int)($_POST["id_jenis"] ?? 0);
    $nama_tanaman  = trim($_POST["nama_tanaman"] ?? "");
    $lokasi        = trim($_POST["lokasi"] ?? "");
    $tanggal_mulai = $_POST["tanggal_mulai"] ?? "";
    $kondisi       = "Baik"; // default sesuai struktur tabel tanaman

    // Validasi input sebelum menyimpan ke database
    if ($id_jenis > 0 && $nama_tanaman !== "" && $lokasi !== "" && $tanggal_mulai !== "") {
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO tanaman (id_jenis, nama_tanaman, tanggal_mulai, lokasi, kondisi)
             VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "issss", $id_jenis, $nama_tanaman, $tanggal_mulai, $lokasi, $kondisi);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: tanaman.php?status=sukses");
            exit;
        } else {
            $pesan = "Gagal menyimpan: " . mysqli_error($koneksi);
        }
    } else {
        $pesan = "Pastikan Nama Tanaman, Jenis Tanaman, Lokasi, dan Tanggal Tanam sudah terisi.";
    }
}

// Ambil daftar jenis tanaman dari tabel jenis_tanaman
$daftar_jenis = [];
$q_jenis = mysqli_query($koneksi, "SELECT id_jenis, nama_jenis FROM jenis_tanaman ORDER BY id_jenis ASC");
while ($row_jenis = mysqli_fetch_assoc($q_jenis)) {
    $daftar_jenis[] = $row_jenis;
}

// Bangun kondisi WHERE berdasarkan filter
$where = [];

$sql_where = count($where) > 0 ? ' WHERE ' . implode(' AND ', $where) : '';

// Ambil daftar jenis tanaman dari tabel jenis_tanaman
$sql = "SELECT
            t.id_tanaman,
    t.id_jenis,
            t.nama_tanaman,
            t.tanggal_mulai,
            t.lokasi,
            t.kondisi,
            jt.nama_jenis AS 'jenis_tanaman'
        FROM tanaman t
        JOIN jenis_tanaman jt ON t.id_jenis = jt.id_jenis
        $sql_where
        ORDER BY t.id_tanaman ASC";
$hasil = mysqli_query($koneksi, $sql);

// Ambil daftar lokasi unik dari tabel tanaman

$daftar_lokasi = [];
$q_lokasi = mysqli_query($koneksi, "SELECT DISTINCT lokasi FROM tanaman WHERE lokasi IS NOT NULL AND lokasi != '' ORDER BY lokasi ASC");
while ($row_lokasi = mysqli_fetch_assoc($q_lokasi)) {
    $daftar_lokasi[] = $row_lokasi['lokasi'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanaman</title>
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

        .input-tanaman {
            margin-top: 0;
            flex-shrink: 0;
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
                <input id="searchTanaman" type="text" class="form-control" placeholder="Cari tanaman, Perawatan, atau Lainnya...">
            </div>

            <!-- user icon and name -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <a class="fas fa-user-circle me-1 text-decoration-none" href="#"
                        style="font-size: 1.5rem; color: #888;"></a>
                    <p class="ms-1 me-2" style="margin: 0; font-size: 14px; color: black;"><?= htmlspecialchars($_SESSION['username']); ?>
</p>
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
                    <a class="nav-link text-black" href="dashboard.php"><i class="fas fa-home me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black active" href="tanaman.php"><i
                            class="fas fa-leaf me-2"></i>Tanaman</a>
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
                </li>
            </ul>
        </div>
        <!---content--->
        <div class="content p-4 d-flex flex-column" style="flex: 1;">
            <div class="container pt-3">
                <h1 style="font-size: 35px;"><b>Tanaman</b></h1>
                <p style="line-height: 1px;">Beranda > Tanaman</p>
            </div>

            <div class="container-fluid">
                <div class="card p-4 shadow-sm rounded-4"
                    style="border: 2px solid #c8e6c9 !important; background-color: #ffffff;">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0">Daftar Tanaman</h5>
                        <button type="button" class="btn btn-success text-black"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambah"
                            style="background-color: #70bd73; border: none; border-radius: 10px; height: 40px;">
                            <i class="fas fa-plus me-2 text-black"></i>Tambah Tanaman
                        </button>
                    </div>

                    <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
                        <div class="input-group" style="width: 260px; height: 40px;">
                            <span class="input-group-text bg-white border-none">
                                <i class="fas fa-search text-secondary" style=" color: #888;"></i>
                            </span>
                            <input id="filterNamaTanaman" type="text" class="form-control"
                                placeholder="Cari Nama Tanaman">
                        </div>
                        <!-- Filter Jenis Tanaman dan Lokasi -->
                        <div class="d-flex align-items-center gap-2">
                            <label class="mb-0 text-nowrap">Jenis Tanaman</label>
                            <select id="filterJenisTanaman" name="jenis" class="form-select" style="width: 110px;">
                                <option value="semua" selected>Semua</option>
                                <?php foreach ($daftar_jenis as $j): ?>
                                    <option value="<?php echo htmlspecialchars($j['id_jenis']); ?>">
                                        <?php echo htmlspecialchars($j['nama_jenis']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <label for="filterLokasi" class="form-label mb-0"> Lokasi</label>
                            <input id="filterLokasi" class="form-control"
                                style="width: 130px; height: 40px; border-radius: 10px;"
                                type="text"
                                name="lokasi"
                                list="opsiLokasi"
                                class="form-control"
                                placeholder="Cari lokasi...">

                            <datalist id="opsiLokasi">
                                <?php foreach ($daftar_lokasi as $lok): ?>
                                    <option value="<?php echo htmlspecialchars($lok); ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <label for="filterKondisi" class="mb-0 text-nowrap">Kondisi</label>
                            <select id="filterKondisi" class="form-select" style="width: 130px;">
                                <option value="semua" selected>Semua</option>
                                <option value="Baru ditanam">Baru ditanam</option>
                                <option value="Sehat">Sehat</option>
                                <option value="Sakit/hama">Sakit/hama</option>
                                <option value="Layu">Layu</option>
                            </select>
                        </div>
                    </div>
                    <!-- Tabel Daftar Tanaman -->
                    <div class="table mt-3">
                        <div class="table-responsive mt-3">
                            <table id="tabelTanaman" class="table table-striped table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th scope="col">NO</th>
                                        <th scope="col">Jenis Tanaman</th>
                                        <th scope="col">Nama Tanaman</th>
                                        <th scope="col">Tanggal Mulai</th>
                                        <th scope="col">Lokasi</th>
                                        <th scope="col">Kondisi</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <?php
                                    $no = 1;
                                    $labelKondisi = [
                                        '2' => 'Sehat',
                                        '3' => 'Sakit/hama',
                                        '4' => 'Layu'
                                    ];
                                    while ($row = mysqli_fetch_assoc($hasil)): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo htmlspecialchars($row['jenis_tanaman']); ?></td>
                                            <td><?php echo $row['nama_tanaman']; ?></td>
                                            <td><?php echo $row['tanggal_mulai']; ?></td>
                                            <td><?php echo $row['lokasi']; ?></td>
                                            <td><?php echo htmlspecialchars($labelKondisi[(string)$row['kondisi']] ?? $row['kondisi']); ?></td>
                                            <td>
                                                <button type="button" class="btn btn-success btn-sm me-1 edit-button"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editDataModal"
                                                    data-id="<?php echo $row['id_tanaman']; ?>"
                                                    data-jenis="<?php echo $row['id_jenis']; ?>"
                                                    data-nama="<?php echo $row['nama_tanaman']; ?>"
                                                    data-tanggal="<?php echo $row['tanggal_mulai']; ?>"
                                                    data-lokasi="<?php echo $row['lokasi']; ?>"
                                                    data-kondisi="<?php echo $row['kondisi']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="hapus_tanaman.php?id_tanaman=<?php echo $row['id_tanaman']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus tanaman ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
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
    <!-- Modal Form Tambah Tanaman -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: 1px solid #000;">

                <!-- Header Modal -->
                <div class="modal-header" style="background-color: #C8E6C9;">
                    <h5 class="modal-title fw-bold text-dark">Tambah Tanaman</h5>
                    <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#modalTambah" aria-label="Close"></button>
                </div>

                <!-- Isi Form Modal -->
                <div class="modal-body p-4">
                    <form action="tambah_tanaman.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Tanaman *</label>
                            <input type="text" name="nama_tanaman" class="form-control" placeholder="Masukkan Nama Tanaman...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Tanaman *</label>
                            <select class="form-select" name="id_jenis" required>
                                <option value="" selected disabled>-- Pilih Jenis Tanaman --</option>
                                <?php foreach ($daftar_jenis as $jenis): ?>
                                    <option value="<?php echo htmlspecialchars((string)$jenis['id_jenis'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($jenis['nama_jenis']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Lokasi *</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Masukkan Lokasi Tanaman...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai *</label>
                            <input type="date" name="tanggal_mulai" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kondisi *</label>
                            <select class="form-select" name="kondisi">
                                <option selected>Baru ditanam</option>
                                <option value="2">Sehat</option>
                                <option value="3">Sakit/hama</option>
                                <option value="4">Layu</option>
                            </select>
                        </div>

                        <!-- Tombol Aksi Batal & Simpan -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-secondary w-50 py-2 px-4" name="batal"
                                style="background-color: #f8c2c2; color: #000; border: none; border-radius: 8px;">Batal</button>
                            <button type="submit" class="btn btn-primary w-50 py-2 px-4" name="simpan_tanaman"
                                style="background-color: #cbe0ff; color: #000; border: none; border-radius: 8px;">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit Data -->
    <div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style=" background-color: #C8E6C9;">
                    <h5 class="modal-title" id="editDataLabel">Edit Data Tanaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="ubah_tanaman.php" method="POST">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="mb-3">
                            <label for="edit-nama" class="form-label">Nama Tanaman</label>
                            <input type="text" class="form-control" id="edit-nama" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Tanaman</label>
                            <select class="form-select" id="edit-id_jenis" name="id_jenis" required>
                                <option value="" selected disabled>-- Pilih Jenis Tanaman --</option>
                                <?php foreach ($daftar_jenis as $jenis): ?>
                                    <option value="<?php echo htmlspecialchars((string)$jenis['id_jenis'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <?php echo htmlspecialchars($jenis['nama_jenis']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" id="edit-tanggal_mulai" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-lokasi" class="form-label">Lokasi</label>
                            <input type="text" class="form-control" id="edit-lokasi" name="lokasi" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kondisi *</label>
                            <select class="form-select" id="edit-kondisi" name="kondisi">
                                <option selected>Baru ditanam</option>
                                <option value="2">Sehat</option>
                                <option value="3">Sakit/hama</option>
                                <option value="4">Layu</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Script untuk menampilkan modal edit dengan data yang sesuai -->
    <script src="js/tanaman.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.edit-button');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const jenis = this.getAttribute('data-jenis');
                    const nama = this.getAttribute('data-nama');
                    const tanggal = this.getAttribute('data-tanggal');
                    const lokasi = this.getAttribute('data-lokasi');
                    const kondisi = this.getAttribute('data-kondisi');

                    document.getElementById('edit-id').value = id;
                    document.getElementById('edit-id_jenis').value = jenis;
                    document.getElementById('edit-nama').value = nama;
                    document.getElementById('edit-tanggal_mulai').value = tanggal;
                    document.getElementById('edit-lokasi').value = lokasi;
                    document.getElementById('edit-kondisi').value = kondisi;
                });
            });
        });
    </script>
    <?php include 'modal_logout.php'; ?>

</body>

</html>