<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["simpan_edit_kategori"])) {
    header("Location: kategori_tanaman.php");
    exit();
}

$id_jenis = (int) ($_POST["id_jenis"] ?? 0);
$nama_kategori = trim($_POST["nama_kategori"] ?? "");

if ($id_jenis <= 0) {
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori tidak valid."));
    exit();
}

if ($nama_kategori === "") {
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Nama kategori wajib diisi."));
    exit();
}

if (strlen($nama_kategori) > 100) {
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Nama kategori maksimal 100 karakter."));
    exit();
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id_jenis FROM jenis_tanaman
     WHERE LOWER(nama_jenis) = LOWER(?) AND id_jenis != ?
     LIMIT 1"
);

if ($stmt === false) {
    error_log("Kategori edit duplicate check failed: " . mysqli_error($koneksi));
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori gagal diperiksa."));
    exit();
}

mysqli_stmt_bind_param($stmt, "si", $nama_kategori, $id_jenis);

if (!mysqli_stmt_execute($stmt)) {
    error_log("Kategori edit duplicate check execution failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori gagal diperiksa."));
    exit();
}

mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Nama kategori sudah tersedia."));
    exit();
}

mysqli_stmt_close($stmt);

$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE jenis_tanaman SET nama_jenis = ? WHERE id_jenis = ?"
);

if ($stmt === false) {
    error_log("Kategori update failed: " . mysqli_error($koneksi));
    header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori gagal diperbarui."));
    exit();
}

mysqli_stmt_bind_param($stmt, "si", $nama_kategori, $id_jenis);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: kategori_tanaman.php?status=sukses&pesan=" . rawurlencode("Kategori tanaman berhasil diperbarui."));
    exit();
}

error_log("Kategori update execution failed: " . mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);
header("Location: kategori_tanaman.php?status=gagal&pesan=" . rawurlencode("Kategori gagal diperbarui."));
exit();
