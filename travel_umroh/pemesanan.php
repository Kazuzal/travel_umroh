<?php
session_start();
require_once "config.php";

/* klassifikasi login */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'cabang') {
    header("Location: login.php");
    exit;
}

/* ACC PEMBAYARAN */
if (isset($_POST['acc'])) {
    $id = (int)$_POST['pemesanan_id'];

    mysqli_query($koneksi, "
        UPDATE pembayaran 
        SET status='Valid'
        WHERE pemesanan_id='$id'
    ");

    mysqli_query($koneksi, "
        UPDATE pemesanan 
        SET status='Dibayar'
        WHERE pemesanan_id='$id'
    ");

    $_SESSION['notif'] = "Pembayaran berhasil di-ACC. Jamaah resmi terdaftar.";
    header("Location: pemesanan.php");
    exit;
}

/* TOLAK PEMBAYARAN */
if (isset($_POST['tolak'])) {
    $id = (int)$_POST['pemesanan_id'];

    mysqli_query($koneksi, "
        UPDATE pembayaran 
        SET status='Ditolak'
        WHERE pemesanan_id='$id'
    ");

    mysqli_query($koneksi, "
        UPDATE pemesanan 
        SET status='Batal'
        WHERE pemesanan_id='$id'
    ");

    $_SESSION['notif'] = "Pembayaran ditolak dan pemesanan dibatalkan.";
    header("Location: pemesanan.php");
    exit;
}

/* DATA PEMESANAN */
$data = mysqli_query($koneksi, "
    SELECT 
        pm.pemesanan_id,
        pm.tanggal_pesan,
        pm.status AS status_pemesanan,

        pl.nama_lengkap,

        pk.nama_paket,
        pk.harga,
        pk.durasi,

        ps.maskapai,
        ps.waktu_berangkat,
        ps.waktu_pulang,

        pb.status AS status_bayar
    FROM pemesanan pm
    JOIN pelanggan pl ON pm.pelanggan_id = pl.pelanggan_id
    JOIN paket_umroh pk ON pm.paket_id = pk.id
    LEFT JOIN pesawat ps ON pk.pesawat_id = ps.pesawat_id
    LEFT JOIN pembayaran pb ON pm.pemesanan_id = pb.pemesanan_id
    WHERE pm.status = 'Menunggu'
      AND pb.status = 'Pending'
    ORDER BY pm.tanggal_pesan DESC
");

if (!$data) {
    die(mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pemesanan</title>

<style>
body {
    background: radial-gradient(circle at top, #0f172a, #020617);
    color: #e5e7eb;
    font-family: Arial, sans-serif;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 30px 20px;
}

.dashboard-title {
    text-align: center;
    margin-bottom: 30px;
}

.notif-success {
    background: #dcfce7;
    color: #166534;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: bold;
}

.scroll-area {
    max-height: 75vh;
    overflow-y: auto;
}

.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 20px;
}

.card {
    background: #ffffff;
    color: #111827;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,.35);
}

.card p {
    font-size: 14px;
    margin-bottom: 6px;
}

.btn {
    padding: 10px;
    border-radius: 10px;
    border: none;
    color: white;
    font-weight: bold;
    cursor: pointer;
    width: 100%;
}

.btn-acc {
    background: #16a34a;
}

.btn-acc:hover {
    background: #15803d;
}

.btn-tolak {
    background: #dc2626;
    margin-top: 8px;
}

.btn-tolak:hover {
    background: #991b1b;
}
</style>
</head>

<body>

<?php include "navbar_cabang.php"; ?>

<div class="container">

    <div class="dashboard-title">
        <h1>Data Pemesanan Jamaah</h1>
        <p>Menunggu konfirmasi pembayaran</p>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (isset($_SESSION['notif'])): ?>
        <div class="notif-success">
            <?= $_SESSION['notif']; ?>
        </div>
        <?php unset($_SESSION['notif']); ?>
    <?php endif; ?>

    <div class="scroll-area">
        <div class="dashboard-cards">

        <?php if (mysqli_num_rows($data) === 0): ?>
            <p style="text-align:center;width:100%">
                Tidak ada pemesanan yang perlu diproses
            </p>
        <?php endif; ?>

        <?php while ($d = mysqli_fetch_assoc($data)): ?>
            <div class="card">

                <p><strong>Nama Jamaah:</strong> <?= htmlspecialchars($d['nama_lengkap']) ?></p>
                <p><strong>Paket:</strong> <?= $d['nama_paket'] ?></p>
                <p><strong>Harga:</strong> Rp <?= number_format($d['harga'],0,',','.') ?></p>
                <p><strong>Durasi:</strong> <?= $d['durasi'] ?> Hari</p>

                <hr>

                <p><strong>Maskapai:</strong> <?= $d['maskapai'] ?? '-' ?></p>
                <p><strong>Keberangkatan:</strong>
                    <?= $d['waktu_berangkat']
                        ? date('d M Y H:i', strtotime($d['waktu_berangkat']))
                        : '-' ?>
                </p>
                <p><strong>Kepulangan:</strong>
                    <?= $d['waktu_pulang']
                        ? date('d M Y H:i', strtotime($d['waktu_pulang']))
                        : '-' ?>
                </p>

                <hr>

                <p><strong>Status Pemesanan:</strong> <?= $d['status_pemesanan'] ?></p>
                <p><strong>Status Pembayaran:</strong> <?= $d['status_bayar'] ?></p>

                <form method="post">
                    <input type="hidden" name="pemesanan_id" value="<?= $d['pemesanan_id'] ?>">
                    <button name="acc" class="btn btn-acc">ACC Pembayaran</button>
                    <button name="tolak" class="btn btn-tolak">Tolak / Batalkan</button>
                </form>

            </div>
        <?php endwhile; ?>

        </div>
    </div>

</div>

</body>
</html>
