<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once "koneksi.php";

function tampilkan_alert_kategori($pesan) {
    $pesan_json = json_encode(
        $pesan,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    );

    echo "<script>";
    echo "alert(" . $pesan_json . ");";
    echo "window.location.href='kategori_tanaman.php';";
    echo "</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["simpan_kategori"])) {
    header("Location: kategori_tanaman.php");
    exit();
}

$nama_kategori = trim($_POST["nama_kategori"] ?? "");

if ($nama_kategori === "") {
    tampilkan_alert_kategori("Nama kategori wajib diisi.");
}

if (strlen($nama_kategori) > 100) {
    tampilkan_alert_kategori("Nama kategori maksimal 100 karakter.");
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id_jenis FROM jenis_tanaman WHERE LOWER(nama_jenis) = LOWER(?) LIMIT 1"
);

if ($stmt === false) {
    error_log("Kategori duplicate check failed: " . mysqli_error($koneksi));
    tampilkan_alert_kategori("Kategori gagal diperiksa.");
}

mysqli_stmt_bind_param($stmt, "s", $nama_kategori);

if (!mysqli_stmt_execute($stmt)) {
    error_log("Kategori duplicate check execution failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    tampilkan_alert_kategori("Kategori gagal diperiksa.");
}

mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    tampilkan_alert_kategori("Nama kategori sudah digunakan. Silakan gunakan nama lain.");
}

mysqli_stmt_close($stmt);

$stmt = mysqli_prepare($koneksi, "INSERT INTO jenis_tanaman (nama_jenis) VALUES (?)");

if ($stmt === false) {
    error_log("Kategori insert failed: " . mysqli_error($koneksi));
    tampilkan_alert_kategori("Kategori gagal disimpan.");
}

mysqli_stmt_bind_param($stmt, "s", $nama_kategori);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: kategori_tanaman.php?status=sukses&pesan=" . rawurlencode("Kategori tanaman berhasil ditambahkan."));
    exit();
}

error_log("Kategori insert execution failed: " . mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);
tampilkan_alert_kategori("Kategori gagal disimpan.");
