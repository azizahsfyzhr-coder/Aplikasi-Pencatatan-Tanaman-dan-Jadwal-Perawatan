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
