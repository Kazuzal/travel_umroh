<?php
session_start();
require_once "config.php";

/*  CEK LOGIN  */
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'cabang') {
    header("Location: login.php");
    exit;
}

/*  SIMPAN PAKET */
if (isset($_POST['simpan_paket'])) {

    $nama_paket   = mysqli_real_escape_string($koneksi, $_POST['nama_paket']);
    $harga        = (int) $_POST['harga'];
    $durasi       = (int) $_POST['durasi'];
    $deskripsi    = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $fasilitas    = mysqli_real_escape_string($koneksi, $_POST['fasilitas']);
    $kelas_seat   = mysqli_real_escape_string($koneksi, $_POST['kelas_seat']);
    $pesawat_id   = (int) $_POST['pesawat_id'];
    $jumlah_kursi = (int) $_POST['jumlah_kursi'];

    $sql = mysqli_query($koneksi, "
        INSERT INTO paket_umroh
        (nama_paket, harga, durasi, deskripsi, fasilitas, pesawat_id, kelas_seat, jumlah_kursi)
        VALUES
        ('$nama_paket', '$harga', '$durasi', '$deskripsi', '$fasilitas',
         '$pesawat_id', '$kelas_seat', '$jumlah_kursi')
    ");

    if ($sql) {
        header("Location: paket.php");
        exit;
    } else {
        die("SQL Error: " . mysqli_error($koneksi));
    }
}

/*  DATA PAKET */
$data = mysqli_query($koneksi, "
    SELECT p.*, ps.maskapai
    FROM paket_umroh p
    LEFT JOIN pesawat ps ON p.pesawat_id = ps.pesawat_id
    ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Paket Umroh</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.modal {
    display:none;
    position:fixed;
    z-index:1000;
    left:0; top:0;
    width:100%; height:100%;
    background-color:rgba(0,0,0,0.3);
}
.modal-box {
    background-color:rgba(0,0,0,0.3);
    margin:10% auto;
    padding:20px;
    border-radius:10px;
    width:90%;
    max-width:500px;
    position:relative;
}
.close {
    position:absolute;
    top:10px;
    right:15px;
    font-size:24px;
    cursor:pointer;

    
}
.form-scroll {
  max-height: 65vh;       
  overflow-y: auto;      
  padding-right: 10px;    
}

</style>
</head>
<body>

<?php include "navbar_cabang.php"; ?>

<!--  CONTENT -->
<div class="container">

  <div class="page-header">
    <div>
      <h2>Paket Umroh</h2>
      <p>Kelola paket perjalanan umroh</p>
    </div>
    <button class="btn-primary" onclick="openModal()">+ Tambah Paket</button>
  </div>

<?php if (!$data || mysqli_num_rows($data) == 0) { ?>
  <div class="empty-state">Belum ada data paket</div>
<?php } else { ?>
<table width="100%" cellpadding="10">
<tr>
  <th>Nama Paket</th>
  <th>Harga</th>
  <th>Durasi</th>
  <th>Pesawat</th>
  <th>Kelas Seat</th>
  <th>Jumlah Kursi</th>
</tr>
<?php while ($d = mysqli_fetch_assoc($data)) { ?>
<tr>
  <td><?= htmlspecialchars($d['nama_paket']) ?></td>
  <td>Rp <?= number_format($d['harga'],0,',','.') ?></td>
  <td><?= $d['durasi'] ?> Hari</td>
  <td><?= htmlspecialchars($d['maskapai'] ?? '-') ?></td>
  <td><?= htmlspecialchars($d['kelas_seat']) ?></td>
  <td><?= $d['jumlah_kursi'] ?></td>
</tr>
<?php } ?>
</table>
<?php } ?>

</div>

<!--  MODAL TAMBAH  -->
<div class="modal" id="modalPaket">
  <div class="modal-box">
      <div class="form-scroll">
    <span class="close" onclick="closeModal()">×</span>
    <h3>Tambah Paket Umroh</h3>

    <form method="POST">

      <label>Nama Paket *</label>
      <input type="text" name="nama_paket" required>

      <label>Harga *</label>
      <input type="number" name="harga" required>

      <label>Durasi (Hari) *</label>
      <input type="number" name="durasi" required>

      <label>Deskripsi</label>
      <textarea name="deskripsi"></textarea>

      <label>Fasilitas</label>
      <textarea name="fasilitas"></textarea>

      <!-- PILIH KELAS DULU -->
      <label>Kelas Seat *</label>
      <select name="kelas_seat" id="kelas_seat" required onchange="loadPesawat()">
        <option value="">-- Pilih Kelas --</option>
        <option value="Ekonomi">Ekonomi</option>
        <option value="Bisnis">Bisnis</option>
        <option value="First">First</option>
      </select>

      <!-- PESAWAT MUNCUL SETELAH KELAS -->
      <label>Pilih Pesawat *</label>
      <select name="pesawat_id" id="pesawat_id" required>
        <option value="">-- Pilih Kelas Seat Dulu --</option>
      </select>

      <label>Jumlah Kursi *</label>
  <input type="number" name="jumlah_kursi" id="jumlah_kursi" readonly>

<label>Jadwal Keberangkatan *</label>
<input type="datetime-local" id="waktu_berangkat" readonly>

<label>Jadwal Kepulangan *</label>
<input type="datetime-local" id="waktu_pulang" readonly>

  
      <div class="modal-footer">
        <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
        <button type="submit" name="simpan_paket" class="btn-primary">Simpan</button>
      </div>

    </form>
    </div>
  </div>
</div>

<script>
function openModal(){
    document.getElementById('modalPaket').style.display='block';
}
function closeModal(){
    document.getElementById('modalPaket').style.display='none';
}

function loadPesawat(){
    const kelas = document.getElementById('kelas_seat').value;
    const pesawat = document.getElementById('pesawat_id');

    pesawat.innerHTML = '<option value="">Loading...</option>';

    fetch('get_pesawat_by_kelas.php?kelas_seat=' + kelas)
        .then(res => res.text())
        .then(data => pesawat.innerHTML = data);
}

/* AUTO ISI KURSI + JADWAL */
document.getElementById('pesawat_id').addEventListener('change', function(){
    const opt = this.options[this.selectedIndex];

    document.getElementById('jumlah_kursi').value =
        opt.getAttribute('data-kursi') || '';

    document.getElementById('waktu_berangkat').value =
        opt.getAttribute('data-berangkat')?.replace(' ', 'T') || '';

    document.getElementById('waktu_pulang').value =
        opt.getAttribute('data-pulang')?.replace(' ', 'T') || '';
});
</script>



</body>
</html>
