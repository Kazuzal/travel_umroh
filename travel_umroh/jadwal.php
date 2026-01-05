<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'jamaah') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$sql = "
    SELECT 
        pm.status AS status_pemesanan,
        pk.nama_paket,
        pk.durasi,
        ps.maskapai,
        ps.waktu_berangkat,
        ps.waktu_pulang
    FROM pemesanan pm
    JOIN pelanggan pl ON pm.pelanggan_id = pl.pelanggan_id
    JOIN paket_umroh pk ON pm.paket_id = pk.id
    LEFT JOIN pesawat ps ON pk.pesawat_id = ps.pesawat_id
    WHERE pl.id_user = '$id_user'
    ORDER BY pm.tanggal_pesan DESC
    LIMIT 1
";

$q = mysqli_query($koneksi, $sql);

if (!$q) {
    die("SQL Error: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jadwal Keberangkatan</title>

<style>
body{
    background:#020617;
    color:#e5e7eb;
    font-family:Arial, sans-serif;
}
.container{
    max-width:800px;
    margin:50px auto;
    padding:20px;
}
.card{
    background:#ffffff;
    color:#111827;
    padding:25px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,.35);
}
.info{
    margin-bottom:10px;
}
.label{
    font-weight:bold;
}
.alert{
    background:#fef3c7;
    color:#92400e;
    padding:15px;
    border-radius:10px;
    font-size:14px;
}
</style>
</head>

<body>

<?php include "navbar_jamaah.php"; ?>

<div class="container">
<div class="card">

<h2> Jadwal Keberangkatan Umroh</h2>

<?php if (!$data): ?>

    <div class="alert">
        Anda belum memiliki jadwal keberangkatan.<br>
        Silakan melakukan pemesanan dan pembayaran terlebih dahulu.
    </div>

<?php elseif ($data['status_pemesanan'] === 'Menunggu'): ?>

    <div class="alert">
        Pembayaran Anda telah diterima.<br>
        Saat ini masih <b>menunggu konfirmasi admin</b>.
        Jadwal akan ditampilkan setelah disetujui.
    </div>

<?php elseif ($data['status_pemesanan'] === 'Dibayar'): ?>

    <div class="info">
        <span class="label">Paket:</span> <?= htmlspecialchars($data['nama_paket']) ?>
    </div>

    <div class="info">
        <span class="label">Durasi:</span> <?= $data['durasi'] ?> Hari
    </div>

    <hr>

    <div class="info">
        <span class="label">Maskapai:</span>
        <?= $data['maskapai'] ?? 'Belum ditentukan' ?>
    </div>

    <div class="info">
        <span class="label">Keberangkatan:</span>
        <?= $data['waktu_berangkat']
            ? date('d M Y H:i', strtotime($data['waktu_berangkat']))
            : 'Belum ditentukan' ?>
    </div>

    <div class="info">
        <span class="label">Kepulangan:</span>
        <?= $data['waktu_pulang']
            ? date('d M Y H:i', strtotime($data['waktu_pulang']))
            : 'Belum ditentukan' ?>
    </div>

<?php endif; ?>

</div>
</div>

</body>
</html>
