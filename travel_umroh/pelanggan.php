<?php
session_start();
require_once "config.php";

/* CEK LOGIN  */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'cabang') {
    header("Location: login.php");
    exit;
}

/*  UPDATE STATUS  */
if (isset($_POST['update_status'])) {
    $id     = (int)$_POST['pemesanan_id'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "
        UPDATE pemesanan 
        SET status='$status'
        WHERE pemesanan_id='$id'
    ");

    if ($status === 'Batal') {
        mysqli_query($koneksi, "
            UPDATE pembayaran 
            SET status='Ditolak'
            WHERE pemesanan_id='$id'
        ");
    }

    if ($status === 'Menunggu') {
        mysqli_query($koneksi, "
            UPDATE pembayaran 
            SET status='Pending'
            WHERE pemesanan_id='$id'
        ");
    }

    header("Location: pelanggan.php");
    exit;
}

/*  DATA  */
$data = mysqli_query($koneksi, "
    SELECT 
        pm.pemesanan_id,
        pm.status AS status_pemesanan,
        pm.tanggal_pesan,

        pl.nama_lengkap,
        pl.nik,

        pk.nama_paket,

        pb.status AS status_bayar
    FROM pemesanan pm
    JOIN pelanggan pl ON pm.pelanggan_id = pl.pelanggan_id
    JOIN paket_umroh pk ON pm.paket_id = pk.id
    LEFT JOIN pembayaran pb ON pm.pemesanan_id = pb.pemesanan_id
    ORDER BY pm.tanggal_pesan DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Status Jamaah</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.scroll-area {
    max-height: 70vh;
    overflow-y: auto;
}

.badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.menunggu { background: #facc15; }
.dibayar  { background: #22c55e; color:white; }
.batal    { background: #ef4444; color:white; }

.edit-form {
    display: none;
}
</style>
</head>

<body>

<?php include "navbar_cabang.php"; ?>

<div class="container">

  <div class="page-header">
    <div>
      <h2>Status Paket Jamaah</h2>
      <p>Kelola status pemesanan jamaah</p>
    </div>
  </div>

<?php if (mysqli_num_rows($data) === 0): ?>
  <div class="empty-state">Belum ada pemesanan</div>
<?php else: ?>

<div class="scroll-area">
<table width="100%" cellpadding="10">
<tr>
  <th>Nama</th>
  <th>NIK</th>
  <th>Paket</th>
  <th>Status</th>
  <th>Bayar</th>
  <th>Aksi</th>
</tr>

<?php while ($d = mysqli_fetch_assoc($data)): ?>
<tr>
  <td><?= htmlspecialchars($d['nama_lengkap']) ?></td>
  <td><?= htmlspecialchars($d['nik']) ?></td>
  <td><?= htmlspecialchars($d['nama_paket']) ?></td>

  <td>
    <span class="badge <?= strtolower($d['status_pemesanan']) ?>">
      <?= $d['status_pemesanan'] ?>
    </span>
  </td>

  <td><?= $d['status_bayar'] ?? 'Belum Bayar' ?></td>

  <td>
    <!-- tombol edit -->
    <button class="btn-secondary"
      onclick="openEdit(<?= $d['pemesanan_id'] ?>)">
      Edit
    </button>

    <!-- form edit (hidden) -->
    <form method="post" id="form<?= $d['pemesanan_id'] ?>" class="edit-form">
      <input type="hidden" name="pemesanan_id" value="<?= $d['pemesanan_id'] ?>">

      <select name="status" required>
        <option value="">-- Pilih --</option>
        <option value="Menunggu">Pending</option>
        <option value="Batal">Batalkan</option>
      </select>

      <button type="submit" name="update_status" class="btn-primary">
        Simpan
      </button>

      <button type="button" class="btn-secondary"
        onclick="closeEdit(<?= $d['pemesanan_id'] ?>)">
        Batal
      </button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<?php endif; ?>

</div>

<script>
function openEdit(id) {
    document.getElementById('form' + id).style.display = 'block';
}

function closeEdit(id) {
    document.getElementById('form' + id).style.display = 'none';
}
</script>

</body>
</html>
