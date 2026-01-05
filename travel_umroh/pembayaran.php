<?php
session_start();
require_once "config.php";

/*  CEK LOGIN  */
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'jamaah') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

/*  DATA STATUS JAMAAH  */
$q = mysqli_query($koneksi, "
    SELECT 
        pm.pemesanan_id,
        pm.status AS status_pemesanan,

        pu.nama_paket,
        pu.harga,

        pb.status AS status_pembayaran,
        pb.bukti_bayar
    FROM pemesanan pm
    JOIN paket_umroh pu ON pm.paket_id = pu.id
    JOIN pelanggan pl ON pm.pelanggan_id = pl.pelanggan_id
    LEFT JOIN pembayaran pb ON pm.pemesanan_id = pb.pemesanan_id
    WHERE pl.id_user = '$id_user'
    ORDER BY pm.pemesanan_id DESC
");

if (!$q) {
    die(mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Status Pemesanan & Pembayaran</title>

<style>
body{
    background: radial-gradient(circle at top, #0f172a, #020617);
    color:#e5e7eb;
    font-family:Arial, sans-serif;
}
.container{
    max-width:900px;
    margin:auto;
    padding:30px 20px;
}
h2{
    text-align:center;
    margin-bottom:30px;
}
.card{
    background:#ffffff;
    color:#111827;
    padding:20px;
    border-radius:14px;
    margin-bottom:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.35);
}
.card h3{
    margin-bottom:10px;
}
.badge{
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    display:inline-block;
}
.pending{ background:#facc15; color:#000; }
.valid{ background:#22c55e; color:#fff; }
.ditolak{ background:#ef4444; color:#fff; }

.btn-bayar{
    display:inline-block;
    margin-top:10px;
    padding:10px 20px;
    background:#2563eb;
    color:#fff;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
}
.btn-bayar:hover{
    background:#1e40af;
}
</style>
</head>

<body>

<?php include "navbar_jamaah.php"; ?>

<div class="container">
<h2>Status Pembayaran</h2>

<?php if (mysqli_num_rows($q) === 0): ?>
    <p style="text-align:center">Belum ada pemesanan.</p>
<?php endif; ?>

<?php while($d = mysqli_fetch_assoc($q)): ?>
<div class="card">

<h3><?= htmlspecialchars($d['nama_paket']) ?></h3>

<p>
    <strong>Harga:</strong>
    Rp <?= number_format($d['harga'],0,',','.') ?>
</p>

<p>
    <strong>Status Pemesanan:</strong>
    <span class="badge pending">
        <?= htmlspecialchars($d['status_pemesanan']) ?>
    </span>
</p>

<p>
    <strong>Status Pembayaran:</strong><br>

<?php if ($d['status_pembayaran'] === 'Valid'): ?>

    <span class="badge valid">Valid</span>

<?php elseif ($d['status_pembayaran'] === 'Pending'): ?>

    <span class="badge pending">Pending</span>

<?php elseif ($d['status_pembayaran'] === 'Ditolak'): ?>

    <span class="badge ditolak">Ditolak</span><br>
    <a href="pembayaran_jamaah.php?id=<?= (int)$d['pemesanan_id'] ?>" 
       class="btn-bayar">
       Bayar Ulang
    </a>

<?php else: ?>

    <span class="badge pending">Belum Bayar</span><br>
    <a href="pembayaran_jamaah.php?id=<?= (int)$d['pemesanan_id'] ?>" 
       class="btn-bayar">
       Bayar Sekarang
    </a>

<?php endif; ?>
</p>

<?php if (!empty($d['bukti_bayar'])): ?>
<p>
    <a href="uploads/<?= htmlspecialchars($d['bukti_bayar']) ?>" 
       target="_blank">
       Lihat Bukti Pembayaran
    </a>
</p>
<?php endif; ?>

</div>
<?php endwhile; ?>
</div>

</body>
</html>
