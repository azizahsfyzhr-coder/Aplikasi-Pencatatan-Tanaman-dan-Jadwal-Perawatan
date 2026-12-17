<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Sesi pengguna tidak valid.']);
    exit;
}

require_once 'koneksi.php';

$keyword = trim($_GET['q'] ?? '');

if ($keyword === '') {
    echo json_encode(['results' => []]);
    exit;
}

$keyword = substr($keyword, 0, 100);
$pattern = '%' . $keyword . '%';
$results = [];

function cariTanaman($koneksi, $pattern)
{
    $sql = "SELECT t.nama_tanaman, jt.nama_jenis, t.lokasi,
                   CASE t.kondisi
                       WHEN '2' THEN 'Sehat'
                       WHEN '3' THEN 'Sakit/hama'
                       WHEN '4' THEN 'Layu'
                       ELSE t.kondisi
                   END AS kondisi_label
            FROM tanaman t
            JOIN jenis_tanaman jt ON jt.id_jenis = t.id_jenis
            WHERE LOWER(CONCAT_WS(' ', t.nama_tanaman, jt.nama_jenis, t.lokasi,
                                  CASE t.kondisi
                                      WHEN '2' THEN 'Sehat'
                                      WHEN '3' THEN 'Sakit/hama'
                                      WHEN '4' THEN 'Layu'
                                      ELSE t.kondisi
                                  END))
                  LIKE LOWER(?)
            ORDER BY t.nama_tanaman ASC
            LIMIT 5";

    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) {
        return ['error' => mysqli_error($koneksi)];
    }

    mysqli_stmt_bind_param($stmt, 's', $pattern);
    if (!mysqli_stmt_execute($stmt)) {
        return ['error' => mysqli_stmt_error($stmt)];
    }

    $rows = mysqli_stmt_get_result($stmt);
    $items = [];

    while ($row = mysqli_fetch_assoc($rows)) {
        $items[] = [
            'title' => $row['nama_tanaman'],
            'subtitle' => implode(' · ', array_filter([
                $row['nama_jenis'],
                $row['lokasi'],
                $row['kondisi_label'],
            ])),
            'category' => 'Tanaman',
            'url' => 'tanaman.php',
        ];
    }

    mysqli_stmt_close($stmt);
    return ['items' => $items];
}

function cariCatatan($koneksi, $pattern, $category, $url)
{
    $sql = "SELECT t.nama_tanaman, jp.nama_perawatan, cp.keterangan, cp.status, cp.tanggal
            FROM catatan_perawatan cp
            JOIN tanaman t ON t.id_tanaman = cp.id_tanaman
            JOIN jenis_perawatan jp ON jp.id_perawatan = cp.id_perawatan
            WHERE LOWER(CONCAT_WS(' ', t.nama_tanaman, jp.nama_perawatan, cp.keterangan,
                                  cp.status, cp.tanggal))
                  LIKE LOWER(?)
            ORDER BY cp.tanggal DESC
            LIMIT 5";

    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) {
        return ['error' => mysqli_error($koneksi)];
    }

    mysqli_stmt_bind_param($stmt, 's', $pattern);
    if (!mysqli_stmt_execute($stmt)) {
        return ['error' => mysqli_stmt_error($stmt)];
    }

    $rows = mysqli_stmt_get_result($stmt);
    $items = [];

    while ($row = mysqli_fetch_assoc($rows)) {
        $items[] = [
            'title' => $row['nama_tanaman'],
            'subtitle' => implode(' · ', array_filter([
                $row['nama_perawatan'],
                $row['keterangan'],
                $row['status'],
                $row['tanggal'],
            ])),
            'category' => $category,
            'url' => $url,
        ];
    }

    mysqli_stmt_close($stmt);
    return ['items' => $items];
}

$tanaman = cariTanaman($koneksi, $pattern);
$perawatan = cariCatatan($koneksi, $pattern, 'Perawatan', 'perawatan.php');
$riwayat = cariCatatan($koneksi, $pattern, 'Riwayat', 'riwayat.php');
$laporan = cariCatatan($koneksi, $pattern, 'Laporan', 'laporan.php');

foreach ([$tanaman, $perawatan, $riwayat, $laporan] as $group) {
    if (isset($group['error'])) {
        http_response_code(500);
        echo json_encode(['error' => $group['error']]);
        exit;
    }

    $results = array_merge($results, $group['items']);
}

echo json_encode(['results' => $results], JSON_UNESCAPED_UNICODE);
