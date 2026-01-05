<?php
require_once "config.php";

$id = (int)$_GET['id'];

$q = mysqli_query($koneksi,"
    SELECT pm.pemesanan_id, pu.nama_paket, pu.harga
    FROM pemesanan pm
    JOIN paket_umroh pu ON pm.paket_id = pu.id
    WHERE pm.pemesanan_id='$id'
");

$d = mysqli_fetch_assoc($q);


$qr_text = "QRIS-DEMO|PESANAN-$id|{$d['harga']}";


$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($qr_text);
?>
<!DOCTYPE html>
<html>
<head>
<title>QRIS Pembayaran </title>
<style>
body{text-align:center;font-family:Arial;background:#020617;color:#fff}
.card{background:#fff;color:#111;padding:20px;border-radius:12px;display:inline-block}
.btn{margin-top:15px;padding:10px 20px;background:#16a34a;color:#fff;border:none}
</style>
</head>
<body>

<h2>QRIS PEMBAYARAN </h2>

<div class="card">
<p><strong>Paket:</strong> <?= $d['nama_paket'] ?></p>
<p><strong>Total:</strong> Rp <?= number_format($d['harga'],0,',','.') ?></p>

<img src="<?= $qr_url ?>" alt="QRIS">

<p style="font-size:13px;color:#555">

</p>

<form method="post" action="qris_selesai.php">
    <input type="hidden" name="id" value="<?= $id ?>">
    <button class="btn">Saya Sudah Bayar</button>
</form>
</div>

</body>
</html>
