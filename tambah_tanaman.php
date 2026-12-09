<?php
include "koneksi.php";
$nama_tanaman = $_POST['nama_tanaman'];
$id_jenis = $_POST['id_jenis'];
$lokasi = $_POST['lokasi'];
$tanggal_mulai = $_POST['tanggal_mulai'];
$kondisi = $_POST['kondisi'];
$input = mysqli_query($koneksi, "INSERT INTO tanaman (nama_tanaman, id_jenis, lokasi, tanggal_mulai, kondisi) VALUES ('$nama_tanaman', '$id_jenis', '$lokasi', '$tanggal_mulai', '$kondisi')") or die(mysqli_error($koneksi));

if ($input) {
    echo "<script>
    alert('Data berhasil disimpan.'); 
    window.location.href='tanaman.php';</script>";
} else {
    echo "<script>
    alert('Data gagal disimpan.'); 
    window.location.href='tanaman.php';</script>";
}
