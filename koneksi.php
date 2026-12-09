<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tanaman";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    echo "Koneksi gagal: " . die(mysqli_connect_error());
}