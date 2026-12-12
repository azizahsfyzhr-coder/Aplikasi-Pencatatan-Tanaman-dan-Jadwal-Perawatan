<?php
include 'koneksi.php';
$id_tanaman = $_GET['id_tanaman'];
$result = mysqli_query($koneksi, "DELETE FROM tanaman WHERE id_tanaman='$id_tanaman'");
header("Location: tanaman.php");
