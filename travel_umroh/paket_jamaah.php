<?php
session_start();
require_once "config.php";

/*  CEK LOGIN  */
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'jamaah') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

/*  CEK DATA PELANGGAN  */
$qPelanggan = mysqli_query(
    $koneksi,
    "SELECT pelanggan_id FROM pelanggan WHERE id_user='$id_user' LIMIT 1"
);

if (!$qPelanggan || mysqli_num_rows($qPelanggan) === 0) {
    header("Location: profil_jamaah.php");
    exit;
}

$pelanggan = mysqli_fetch_assoc($qPelanggan);
$pelanggan_id = $pelanggan['pelanggan_id'];

/*  SIMPAN PEMESANAN  */
if (isset($_POST['pesan'])) {

    $paket_id = (int) $_POST['paket_id'];

    // cek apakah jamaah sudah punya paket aktif
    $cekAktif = mysqli_query($koneksi, "
        SELECT pemesanan_id 
        FROM pemesanan 
        WHERE pelanggan_id='$pelanggan_id'
        AND status IN ('Menunggu','Pending','Valid')
        LIMIT 1
    ");

    if (mysqli_num_rows($cekAktif) > 0) {
        // sudah punya paket
        $_SESSION['notif'] = [
            'type' => 'error',
            'msg'  => 'Anda sudah memiliki paket umroh aktif. Satu jamaah hanya boleh memilih satu paket.'
        ];
    } else {

        // simpan pemesanan baru
        mysqli_query($koneksi, "
            INSERT INTO pemesanan (pelanggan_id, paket_id, status)
            VALUES ('$pelanggan_id', '$paket_id', 'Menunggu')
        ") or die(mysqli_error($koneksi));

        $_SESSION['notif'] = [
            'type' => 'success',
            'msg'  => 'Paket umroh berhasil ditambahkan.'
        ];
    }

    header("Location: paket_jamaah.php");
    exit;
}

/*  DATA PAKET + PESAWAT */
$paket = mysqli_query($koneksi, "
    SELECT 
        p.*,
        ps.maskapai,
        ps.waktu_berangkat,
        ps.waktu_pulang
    FROM paket_umroh p
    LEFT JOIN pesawat ps ON p.pesawat_id = ps.pesawat_id
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Paket Umroh</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
body {
    background: radial-gradient(circle at top, #0f172a, #020617);
    color: #e5e7eb;
    font-family: Arial, sans-serif;
}
.container { max-width:1200px; margin:auto; padding:30px 20px; }
.dashboard-title { text-align:center; margin-bottom:30px; }

.notif-success {
    background:#16a34a;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
    font-weight:bold;
}
.notif-error {
    background:#dc2626;
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
    font-weight:bold;
}

.dashboard-cards {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:20px;
}
.card {
    background:#fff;
    color:#111827;
    padding:20px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,.35);
    display:flex;
    flex-direction:column;
}
.text-scroll {
    max-height:100px;
    overflow-y:auto;
    background:#f3f4f6;
    padding:8px;
    border-radius:6px;
    font-size:14px;
    margin-bottom:10px;
}
.btn {
    margin-top:auto;
    width:100%;
    padding:12px;
    border-radius:10px;
    border:none;
    background:#2563eb;
    color:white;
    font-weight:bold;
}
</style>
</head>

<body>
<?php include "navbar_jamaah.php"; ?>

<div class="container">

<div class="dashboard-title">
    <h1>Paket Umroh</h1>
    <p>Silakan pilih paket umroh</p>
</div>

<!-- NOTIFIKASI -->
<?php if (isset($_SESSION['notif'])): ?>
    <div class="<?= $_SESSION['notif']['type'] === 'success' ? 'notif-success' : 'notif-error' ?>">
        <?= $_SESSION['notif']['msg'] ?>
    </div>
<?php unset($_SESSION['notif']); endif; ?>

<div class="dashboard-cards">
<?php while ($p = mysqli_fetch_assoc($paket)): ?>
<div class="card">
    <h3><?= htmlspecialchars($p['nama_paket']) ?></h3>
    <p><strong>Harga:</strong> Rp <?= number_format($p['harga'],0,',','.') ?></p>
    <p><strong>Durasi:</strong> <?= $p['durasi'] ?> Hari</p>
    <p><strong>Maskapai:</strong> <?= htmlspecialchars($p['maskapai'] ?? '-') ?></p>

    <p><strong>Berangkat:</strong><br>
        <?= $p['waktu_berangkat'] ? date('d M Y H:i',strtotime($p['waktu_berangkat'])) : '-' ?>
    </p>

    <p><strong>Pulang:</strong><br>
        <?= $p['waktu_pulang'] ? date('d M Y H:i',strtotime($p['waktu_pulang'])) : '-' ?>
    </p>

    <strong>Deskripsi:</strong>
    <div class="text-scroll"><?= nl2br(htmlspecialchars($p['deskripsi'])) ?></div>

    <strong>Fasilitas:</strong>
    <div class="text-scroll"><?= nl2br(htmlspecialchars($p['fasilitas'])) ?></div>

    <form method="post">
        <input type="hidden" name="paket_id" value="<?= $p['id'] ?>">
        <button type="submit" name="pesan" class="btn">Pilih Paket</button>
    </form>
</div>
<?php endwhile; ?>
</div>

</div>
</body>
</html>
