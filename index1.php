<?php
require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["simpan_perawatan"])) {
    $id_tanaman   = (int)($_POST["id_tanaman"] ?? 0);
    $id_perawatan = (int)($_POST["id_perawatan"] ?? 0);
    $tanggal      = $_POST["tanggal"] ?? date("Y-m-d");
    $keterangan   = trim($_POST["keterangan"] ?? "");

    if ($id_tanaman > 0 && $id_perawatan > 0) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO catatan_perawatan (id_tanaman, id_perawatan, tanggal, keterangan)
             VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "iiss", $id_tanaman, $id_perawatan, $tanggal, $keterangan);

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Catatan perawatan berhasil disimpan.";
        } else {
            $pesan = "Gagal menyimpan catatan perawatan.";
        }
    }
}

$tanaman_opts   = mysqli_query($conn, "SELECT id_tanaman, nama_tanaman FROM tanaman ORDER BY nama_tanaman ASC");
$perawatan_opts = mysqli_query($conn, "SELECT id_perawatan, nama_perawatan, interval_hari FROM jenis_perawatan ORDER BY nama_perawatan ASC");

$sql_jadwal = "
    SELECT
        t.id_tanaman,
        t.nama_tanaman,
        jt.nama_jenis,
        t.lokasi,
        t.kondisi,
        jp.nama_perawatan,
        jp.interval_hari,
        MAX(cp.tanggal) AS terakhir_dirawat,
        t.tanggal_mulai
    FROM tanaman t
    JOIN jenis_tanaman jt ON t.id_jenis = jt.id_jenis
    CROSS JOIN jenis_perawatan jp
    LEFT JOIN catatan_perawatan cp
        ON cp.id_tanaman = t.id_tanaman AND cp.id_perawatan = jp.id_perawatan
    GROUP BY
        t.id_tanaman, t.nama_tanaman, jt.nama_jenis, t.lokasi, t.kondisi,
        jp.id_perawatan, jp.nama_perawatan, jp.interval_hari, t.tanggal_mulai
    ORDER BY t.nama_tanaman ASC, jp.nama_perawatan ASC
";
$jadwal = mysqli_query($conn, $sql_jadwal);

$sql_riwayat = "
    SELECT
        cp.id_catatan,
        t.nama_tanaman,
        jp.nama_perawatan,
        cp.tanggal,
        cp.keterangan
    FROM catatan_perawatan cp
    JOIN tanaman t ON cp.id_tanaman = t.id_tanaman
    JOIN jenis_perawatan jp ON cp.id_perawatan = jp.id_perawatan
    ORDER BY cp.tanggal DESC, cp.id_catatan DESC
";
$riwayat = mysqli_query($conn, $sql_riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pencatatan Tanaman &amp; Jadwal Perawatan</title>
</head>
<body>
    <h2>Pencatatan Tanaman &amp; Jadwal Perawatan</h2>
    <a href="tambah_tanaman.php">+ Tambah Tanaman Baru</a>
    <br><br>

    <?php if ($pesan !== ""): ?>
        <p><strong><?= htmlspecialchars($pesan) ?></strong></p>
    <?php endif; ?>

    <h3>Catat Perawatan</h3>
    <form method="POST" action="">
        <label>Tanaman:</label>
        <select name="id_tanaman" required>
            <option value="">-- Pilih Tanaman --</option>
            <?php while ($to = mysqli_fetch_assoc($tanaman_opts)): ?>
                <option value="<?= (int)$to["id_tanaman"] ?>">
                    <?= htmlspecialchars($to["nama_tanaman"]) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Jenis Perawatan:</label>
        <select name="id_perawatan" required>
            <option value="">-- Pilih Perawatan --</option>
            <?php while ($po = mysqli_fetch_assoc($perawatan_opts)): ?>
                <option value="<?= (int)$po["id_perawatan"] ?>">
                    <?= htmlspecialchars($po["nama_perawatan"]) ?> (tiap <?= (int)$po["interval_hari"] ?> hari)
                </option>
            <?php endwhile; ?>
        </select>

        <label>Tanggal:</label>
        <input type="date" name="tanggal" value="<?= date("Y-m-d") ?>" required>

        <label>Keterangan:</label>
        <input type="text" name="keterangan" placeholder="Contoh: Siram pagi hari">

        <button type="submit" name="simpan_perawatan">Simpan Catatan</button>
    </form>

    <h3>Jadwal Perawatan Berikutnya</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanaman</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Perawatan</th>
                <th>Terakhir Dirawat</th>
                <th>Jadwal Berikutnya</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($jadwal)): ?>
                <?php
                $dasar_tanggal = $row["terakhir_dirawat"] ?? $row["tanggal_mulai"];
                $interval = (int)$row["interval_hari"];
                $jadwal_berikutnya = date("Y-m-d", strtotime($dasar_tanggal . " +{$interval} days"));
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row["nama_tanaman"]) ?></td>
                    <td><?= htmlspecialchars($row["nama_jenis"]) ?></td>
                    <td><?= htmlspecialchars($row["lokasi"]) ?></td>
                    <td><?= htmlspecialchars($row["kondisi"]) ?></td>
                    <td><?= htmlspecialchars($row["nama_perawatan"]) ?></td>
                    <td><?= htmlspecialchars($row["terakhir_dirawat"] ?? "Belum pernah") ?></td>
                    <td><?= htmlspecialchars($jadwal_berikutnya) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <h3>Riwayat Catatan Perawatan</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Tanaman</th>
                <th>Perawatan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $noR = 1; while ($r = mysqli_fetch_assoc($riwayat)): ?>
                <tr>
                    <td><?= $noR++ ?></td>
                    <td><?= htmlspecialchars($r["tanggal"]) ?></td>
                    <td><?= htmlspecialchars($r["nama_tanaman"]) ?></td>
                    <td><?= htmlspecialchars($r["nama_perawatan"]) ?></td>
                    <td><?= htmlspecialchars($r["keterangan"]) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>