<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'jamaah') {
    header("Location: login.php");
    exit;
}

$id_user  = $_SESSION['id_user'];
$username = $_SESSION['username'];

$data   = null;
$status = "Belum Lengkap";
$warna  = "red";

// ambil data pelanggan berdasarkan id_user
$q = mysqli_query(
    $koneksi,
    "SELECT * FROM pelanggan WHERE id_user='$id_user' LIMIT 1"
);

if (!$q) {
    die("Query error: " . mysqli_error($koneksi));
}

if (mysqli_num_rows($q) > 0) {
    $data   = mysqli_fetch_assoc($q);
    $status = "Lengkap";
    $warna  = "green";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Jamaah</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "navbar_jamaah.php"; ?>

<div class="container">

  <div class="dashboard-title">
    <h1>Profil </h1>
    <p>Informasi akun & data pribadi</p>
  </div>

  <div class="dashboard-cards">

    <!-- akun -->
    <div class="card" style="grid-column: span 2">
      <h3>👤 Akun</h3>
      <p><strong>Username:</strong> <?= htmlspecialchars($username) ?></p>
      <p>
        <strong>Status Data:</strong>
        <span style="color:<?= $warna ?>; font-weight:bold">
          <?= $status ?>
        </span>
      </p>

      <?php if (!$data): ?>
        <p style="margin-top:10px;color:#f87171">
          Data pribadi belum diisi
        </p>
        <a href="form_jamaah.php" class="btn">Lengkapi Data Pribadi</a>
      <?php else: ?>
        <a href="form_jamaah.php" class="btn">Ubah Data Pribadi</a>
      <?php endif; ?>
    </div>


</div>

</body>
</html>
