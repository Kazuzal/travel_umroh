<?php
session_start();
require_once "config.php";

/* ================= CEK LOGIN ================= */
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'jamaah') {
    header("Location: login.php");
    exit;
}

/*  VALIDASI ID = */
if (!isset($_GET['id'])) {
    header("Location: jadwal.php");
    exit;
}

$pemesanan_id = (int)$_GET['id'];

/*  AMBIL DATA PEMESANAN */
$q = mysqli_query($koneksi, "
    SELECT pm.pemesanan_id, pm.status AS status_pemesanan,
           pu.nama_paket, pu.harga
    FROM pemesanan pm
    JOIN paket_umroh pu ON pm.paket_id = pu.id
    WHERE pm.pemesanan_id='$pemesanan_id'
");

if (mysqli_num_rows($q) == 0) {
    header("Location: jadwal.php");
    exit;
}

$data = mysqli_fetch_assoc($q);

/* - CEK STATUS PEMBAYARAN - */
$qBayar = mysqli_query($koneksi, "
    SELECT status FROM pembayaran
    WHERE pemesanan_id='$pemesanan_id'
");
$bayar = mysqli_fetch_assoc($qBayar);

/*  JIKA SUDAH LUNAS → STOP */
if ($bayar && $bayar['status'] === 'Lunas') {
    echo "<h3 style='text-align:center;color:green;margin-top:50px'>
            Pembayaran sudah lunas
          </h3>";
    exit;
}

/* - PROSES BAYAR- */
if (isset($_POST['bayar'])) {

    $jumlah = (int)$_POST['jumlah'];
    $metode = mysqli_real_escape_string($koneksi, $_POST['metode']);

    /* RESET PEMBAYARAN LAMA */
    mysqli_query($koneksi, "
        DELETE FROM pembayaran
        WHERE pemesanan_id='$pemesanan_id'
    ");

    /*  SIMPAN PEMBAYARAN BARU  */
    mysqli_query($koneksi, "
        INSERT INTO pembayaran (pemesanan_id, jumlah_bayar, metode, status)
        VALUES ('$pemesanan_id', '$jumlah', '$metode', 'Pending')
    ");

    /*  UPDATE STATUS PEMESANAN */
    mysqli_query($koneksi, "
        UPDATE pemesanan
        SET status='Menunggu'
        WHERE pemesanan_id='$pemesanan_id'
    ");

    /* REDIRECT BERDASARKAN METODE */
    if ($metode === 'QRIS') {
        header("Location: qris_demo.php?id=$pemesanan_id");
        exit;
    }

    header("Location: pembayaran.php?id=$pemesanan_id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembayaran Jamaah</title>

<style>
body{
    background:#020617;
    color:#e5e7eb;
    font-family:Arial, sans-serif;
}

.card{
    background:#ffffff;
    color:#111827;
    padding:25px;
    border-radius:14px;
    max-width:420px;
    margin:60px auto;
    box-shadow:0 10px 25px rgba(0,0,0,.4);
}

input,select,button{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}
</style>
</head>

<body>

<div class="card">
<h3>Pembayaran</h3>

<p><strong>Paket:</strong> <?= htmlspecialchars($data['nama_paket']) ?></p>
<p><strong>Total:</strong> Rp <?= number_format($data['harga'],0,',','.') ?></p>

<?php if ($bayar && $bayar['status'] === 'Ditolak'): ?>
    <p style="color:red;font-weight:bold">
        Pembayaran sebelumnya ditolak, silakan bayar ulang.
    </p>
<?php endif; ?>

<form method="post">
    <label>Jumlah Bayar</label>
    <input type="number" name="jumlah"
           value="<?= $data['harga'] ?>" required>

    <label>Metode Pembayaran</label>
    <select name="metode" required>
        <option value="">-- Pilih Metode --</option>
        <option value="QRIS">QRIS (Demo)</option>
        <option value="Transfer">Transfer / Tunai</option>
    </select>

    <button name="bayar">Lanjutkan Pembayaran</button>
</form>
</div>

</body>
</html>
