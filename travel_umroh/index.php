<?php
session_start();
require_once "config.php";

/*  CEK LOGIN  */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

/* ================= HITUNG DATA ================= */

//  PELANGGAN
$total_pelanggan = 0;
$qPelanggan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelanggan");
if ($qPelanggan) {
    $row = mysqli_fetch_assoc($qPelanggan);
    $total_pelanggan = $row['total'];
}

//  PAKET UMROH
$total_paket = 0;
$qPaket = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM paket_umroh");
if ($qPaket) {
    $row = mysqli_fetch_assoc($qPaket);
    $total_paket = $row['total'];
}

//  HOTEL
$total_hotel = 0;
$cek_hotel = mysqli_query($koneksi, "SHOW TABLES LIKE 'hotel'");
if ($cek_hotel && mysqli_num_rows($cek_hotel) > 0) {
    $qHotel = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM hotel");
    if ($qHotel) {
        $row = mysqli_fetch_assoc($qHotel);
        $total_hotel = $row['total'];
    }
}

//  PESAWAT (FIX DI SINI)
$total_pesawat = 0;
$qPesawat = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total 
     FROM transportasi 
     WHERE jenis LIKE '%pesawat%'"
);

if ($qPesawat) {
    $row = mysqli_fetch_assoc($qPesawat);
    $total_pesawat = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Travel Umroh</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "navbar_cabang.php"; ?>

<!--  CONTENT  -->
<div class="container">

  <div class="dashboard-title">
    <h1><span class="highlight">Samira</span> Travel Umroh</h1>
    <p>Sistem Manajemen Travel Umroh</p>
  </div>

  <div class="dashboard-cards">

    <div class="card">
      <div>
        <span>Total Pelanggan</span>
        <h2><?= $total_pelanggan ?></h2>
      </div>
      <div class="card-icon blue">👥</div>
    </div>

    <div class="card">
      <div>
        <span>Total Pemesanan</span>
        <h2><?= $total_paket ?></h2>
      </div>
      <div class="card-icon green">📝</div>
    </div>

    <div class="card">
      <div>
        <span>Total Paket</span>
        <h2><?= $total_paket ?></h2>
      </div>
      <div class="card-icon orange">📦</div>
    </div>


  </div>
</div>

</body>
</html>
