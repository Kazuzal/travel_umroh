<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'jamaah') {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Jamaah</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>

.welcome-box{
  background:linear-gradient(135deg,#0ea5e9,#0284c7);
  padding:30px;
  border-radius:16px;
  color:white;
  margin-bottom:30px;
}
.welcome-box h1{
  margin-bottom:8px;
}
.welcome-box p{
  opacity:.9;
}

.step-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:20px;
}
.step-card{
  background:#020617;
  border-radius:16px;
  padding:24px;
  box-shadow:0 10px 30px rgba(0,0,0,.4);
}
.step-card h3{
  margin-bottom:10px;
}
.step-card p{
  font-size:14px;
  color:#94a3b8;
  margin-bottom:15px;
}
.step-card a{
  display:inline-block;
  padding:10px 16px;
  background:#0ea5e9;
  color:white;
  border-radius:10px;
  text-decoration:none;
  font-size:14px;
}
.step-card a:hover{
  background:#0284c7;
}
.icon-step{
  font-size:28px;
  margin-bottom:10px;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<?php include "navbar_jamaah.php"; ?>
<!-- CONTENT -->
<div class="container">

  <!-- WELCOME -->
  <div class="welcome-box">
    <h1>Selamat Datang, <?= htmlspecialchars($username) ?></h1>
    <p>
      Silahkan isi data pribadi terlebih dahulu sebelum memesan paket umroh
    </p>
  </div>

  <!-- STEP FLOW -->
  <div class="step-grid">

    <div class="step-card">
      <div class="icon-step">👤</div>
      <h3>Lengkapi Profil</h3>
      <p>
        Isi data pribadi seperti NIK, alamat, dan kontak jamaah.
        Data ini wajib sebelum pemesanan.
      </p>
      <a href="profil_jamaah.php">Isi Profil</a>
    </div>

    <div class="step-card">
      <div class="icon-step">🕋</div>
      <h3>Pilih Paket Umroh</h3>
      <p>
        Lihat daftar paket umroh yang tersedia dan pilih sesuai kebutuhan.
      </p>
      <a href="paket_jamaah.php">Lihat Paket</a>
    </div>

    <div class="step-card">
      <div class="icon-step">📅</div>
      <h3>Status Keberangkatan</h3>
      <p>
        Pantau jadwal keberangkatan dan kepulangan umroh Anda.
      </p>
      <a href="jadwal.php">Lihat Status</a>
    </div>

  </div>

</div>

</body>
</html>
