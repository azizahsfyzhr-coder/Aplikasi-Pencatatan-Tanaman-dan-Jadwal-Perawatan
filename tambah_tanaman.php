<?php
include "koneksi.php";
$nama_tanaman = trim($_POST['nama_tanaman'] ?? '');
$id_jenis = (int)($_POST['id_jenis'] ?? 0);
$lokasi = trim($_POST['lokasi'] ?? '');
$tanggal_mulai = trim($_POST['tanggal_mulai'] ?? '');
$kondisi = trim($_POST['kondisi'] ?? '');

if ($nama_tanaman === '' || $id_jenis <= 0 || $lokasi === '' || $tanggal_mulai === '' || $kondisi === '') {
    echo "<script>
    alert('Semua formulir wajib diisi.');
    window.location.href='tanaman.php';</script>";
    exit;
}

$stmt_cek = mysqli_prepare(
    $koneksi,
    "SELECT 1 FROM tanaman
     WHERE LOWER(TRIM(nama_tanaman)) = LOWER(TRIM(?))
     LIMIT 1"
);

if (!$stmt_cek) {
    exit('Gagal memeriksa nama tanaman: ' . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt_cek, 's', $nama_tanaman);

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

$stmt_tambah = mysqli_prepare(
    $koneksi,
    "INSERT INTO tanaman (nama_tanaman, id_jenis, lokasi, tanggal_mulai, kondisi)
     VALUES (?, ?, ?, ?, ?)"
);

if (!$stmt_tambah) {
    exit('Gagal menyiapkan data tanaman: ' . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt_tambah,
    'sisss',
    $nama_tanaman,
    $id_jenis,
    $lokasi,
    $tanggal_mulai,
    $kondisi
);

if (mysqli_stmt_execute($stmt_tambah)) {
    echo "<script>
    alert('Data berhasil disimpan.'); 
    window.location.href='tanaman.php';</script>";
} else {
    echo "<script>
    alert('Data gagal disimpan.');
    window.location.href='tanaman.php';</script>";
}
