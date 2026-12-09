<?php
require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["simpan_tanaman"])) {
    $id_jenis      = (int)($_POST["id_jenis"] ?? 0);
    $nama_tanaman  = trim($_POST["nama_tanaman"] ?? "");
    $lokasi        = trim($_POST["lokasi"] ?? "");
    $tanggal_mulai = $_POST["tanggal_mulai"] ?? "";
    $kondisi       = "Baik"; // default sesuai struktur tabel tanaman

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
$sql = "SELECT
            t.id_tanaman,
            t.nama_tanaman,
            t.tanggal_mulai,
            t.lokasi,
            t.kondisi,
            jt.nama_jenis AS 'jenis_tanaman'
        FROM tanaman t
        JOIN jenis_tanaman jt ON t.id_jenis = jt.id_jenis
        ORDER BY t.id_tanaman ASC";
$hasil = mysqli_query($koneksi, $sql);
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
            margin-top: -10px;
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
    <!---sidebar--->
    <div class="d-flex min-vh-100">
        <div class="sidebar p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-black" href="dashboard.html"><i class="fas fa-home me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black active" href="tanaman.html"><i
                            class="fas fa-leaf me-2"></i>Tanaman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="perawatan.html"><i class="fas fa-calendar-alt me-2"></i>
                        Perawatan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="riwayat.html"><i class="fas fa-chart-bar me-2"></i>Riwayat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="laporan.html"><i class="fas fa-cog me-2"></i>Laporan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black" href="#"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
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
                    <h5 class="fw-bold">Daftar Tanaman</h5>

                    <div class="d-flex align-items-center gap-3 mt-3">
                        <div class="input-group" style="width: 300px; height: 40px;">
                            <span class="input-group-text bg-white border-none">
                                <i class="fas fa-search text-secondary" style=" color: #888;"></i>
                            </span>
                            <input type="text" class="form-control" placeholder="Cari Nama Tanaman">
                        </div>
                        <!-- Filter Jenis Tanaman dan Lokasi -->
                        <div class="d-flex align-items-center gap-2">
                            <label class="mb-0 text-nowrap">Jenis Tanaman</label>
                            <select class="form-select mx-auto"
                                style="width: 150px; height: 40px; border-radius: 10px;">
                                <option value="">Semua</option>
                                <option value="1">Bunga</option>
                                <option value="2">Buah</option>
                                <option value="3">Sayuran</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <label class="mb-0 text-nowrap">Pilih Lokasi</label>
                            <select class="form-select mx-auto"
                                style="width: 150px; height: 40px; border-radius: 10px;">
                                <option value="">Semua</option>
                                <option value="1">Kebun Belakang</option>
                                <option value="2">Teras depan</option>
                                <option value="3">Balkon</option>
                            </select>
                        </div>
                        <!-- Tombol Filter tambah tanaman  -->
                        <div class="input-tanaman ms-auto" style="margin-top: -100px;">
                            <button type="button" class="btn btn-success ms-auto text-black" data-bs-toggle="modal"
                                data-bs-target="#modalTambah"
                                style="background-color: #70bd73; border: none; border-radius: 10px; height: 40px;">
                                <i class="fas fa-plus me-2 text-black"></i>Tambah Tanaman
                            </button>
                        </div>
                    </div>
                    <!-- Tabel Daftar Tanaman -->
                    <div class="table mt-3">
                        <div class="table-responsive mt-3">
                            <table class="table table-striped table-bordered align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th scope="col">NO</th>
                                        <th scope="col">Jenis Tanaman</th>
                                        <th scope="col">Nama Tanaman</th>
                                        <th scope="col">Tanggal Tanam</th>
                                        <th scope="col">Lokasi</th>
                                        <th scope="col">Kondisi</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <?php
                                    include "koneksi.php";
                                    $no = 1;
                                    while ($row = mysqli_fetch_assoc($hasil)): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo $row['jenis_tanaman']; ?></td>
                                            <td><?php echo $row['nama_tanaman']; ?></td>
                                            <td><?php echo $row['tanggal_mulai']; ?></td>
                                            <td><?php echo $row['lokasi']; ?></td>
                                            <td><?php echo $row['kondisi']; ?></td>
                                            <td class="text-center">
                                                <a href="edit_tanaman.php?id=<?= (int)$row["id_tanaman"] ?>" class="btn btn-sm btn-outline-secondary me-1" title="Edit">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </a>
                                                <a href="hapus_tanaman.php?id=<?= (int)$row["id_tanaman"] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                    <i class="fa-solid fa-trash"></i>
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
                            <select class="form-select" name="id_jenis">
                                <option value="" selected disabled>-- Pilih Jenis Tanaman --</option>
                                <option value="1">Bunga</option>
                                <option value="2">Buah</option>
                                <option value="3">Sayuran</option>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>