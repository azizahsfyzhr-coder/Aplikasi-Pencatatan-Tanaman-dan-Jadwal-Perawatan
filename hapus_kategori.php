<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once "koneksi.php";

$id_jenis = (int) ($_GET["id_jenis"] ?? 0);

if ($id_jenis <= 0) {
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori tidak valid."));
    exit();
}

$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) FROM tanaman WHERE id_jenis = ?");

if ($stmt === false) {
    error_log("Kategori usage check failed: " . mysqli_error($koneksi));
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori gagal diperiksa."));
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $id_jenis);

if (!mysqli_stmt_execute($stmt)) {
    error_log("Kategori usage check execution failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori gagal diperiksa."));
    exit();
}

mysqli_stmt_bind_result($stmt, $jumlah_tanaman);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($jumlah_tanaman > 0) {
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori masih digunakan oleh tanaman."));
    exit();
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM jenis_tanaman WHERE id_jenis = ?");

if ($stmt === false) {
    error_log("Kategori delete failed: " . mysqli_error($koneksi));
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori gagal dihapus."));
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $id_jenis);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: kategori_tanaman.php?status=sukses&pesan=" . rawurlencode("Kategori tanaman berhasil dihapus."));
    exit();
}

error_log("Kategori delete execution failed: " . mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);
header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori gagal dihapus."));
exit();
