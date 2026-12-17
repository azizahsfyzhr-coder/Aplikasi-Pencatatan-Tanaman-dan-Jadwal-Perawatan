<?php
require_once 'koneksi.php';

$id_tanaman = (int)($_POST['id'] ?? 0);
$id_jenis = (int)($_POST['id_jenis'] ?? 0);
$nama_tanaman = trim($_POST['nama'] ?? '');
$tanggal_mulai = $_POST['tanggal_mulai'] ?? '';
$lokasi = trim($_POST['lokasi'] ?? '');
$kondisi = $_POST['kondisi'] ?? '';

if ($id_tanaman <= 0 || $id_jenis <= 0 || $nama_tanaman === '' || $tanggal_mulai === '' || $lokasi === '' || $kondisi === '') {
    exit('Data form tidak lengkap atau tidak valid.');
}

$stmt_cek = mysqli_prepare(
    $koneksi,
    "SELECT 1 FROM tanaman
     WHERE LOWER(TRIM(nama_tanaman)) = LOWER(TRIM(?))
       AND id_tanaman <> ?
     LIMIT 1"
);

if (!$stmt_cek) {
    exit('Gagal memeriksa nama tanaman: ' . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt_cek, 'si', $nama_tanaman, $id_tanaman);

if (!mysqli_stmt_execute($stmt_cek)) {
    exit('Gagal memeriksa nama tanaman: ' . mysqli_stmt_error($stmt_cek));
}

mysqli_stmt_store_result($stmt_cek);

if (mysqli_stmt_num_rows($stmt_cek) > 0) {
    echo "<script>
    alert('Nama tanaman sudah digunakan. Silakan gunakan nama lain.');
    window.location.href='tanaman.php';</script>";
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    'UPDATE tanaman
     SET id_jenis = ?, nama_tanaman = ?, tanggal_mulai = ?, lokasi = ?, kondisi = ?
     WHERE id_tanaman = ?'
);

if (!$stmt) {
    exit('Gagal menyiapkan query: ' . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, 'issssi', $id_jenis, $nama_tanaman, $tanggal_mulai, $lokasi, $kondisi, $id_tanaman);

if (!mysqli_stmt_execute($stmt)) {
    exit('Gagal mengubah data: ' . mysqli_stmt_error($stmt));
}

header('Location: tanaman.php');
exit;
