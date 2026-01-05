<?php 
session_start();
require_once "config.php";

/*  CEK LOGIN  */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

/*  save pesawat & seat  */
if (isset($_POST['simpan_pesawat'])) {

    $maskapai        = mysqli_real_escape_string($koneksi, $_POST['maskapai']);
    $kelas_seat      = mysqli_real_escape_string($koneksi, $_POST['kelas_seat']);
    $jumlah_seat     = (int) $_POST['jumlah_seat'];
    $waktu_berangkat = $_POST['waktu_berangkat'];
    $waktu_pulang    = $_POST['waktu_pulang'];

    // incsert pesawat
    $sql = mysqli_query($koneksi, "
        INSERT INTO pesawat 
        (maskapai, waktu_berangkat, waktu_pulang)
        VALUES 
        ('$maskapai', '$waktu_berangkat', '$waktu_pulang')
    ");

    if ($sql) {
        $pesawat_id = mysqli_insert_id($koneksi);

        // insert  kursi pesawatt
        for ($i = 1; $i <= $jumlah_seat; $i++) {
            mysqli_query($koneksi, "
                INSERT INTO seat_pesawat
                (pesawat_id, nomor_seat, kelas_seat, status_seat)
                VALUES
                ('$pesawat_id', '$i', '$kelas_seat', 'Tersedia')
            ");
        }

        header("Location: transportasi.php");
        exit;
    } else {
        die("SQL Error: " . mysqli_error($koneksi));
    }
}

/*  DATA PESAWAT  */
$data = mysqli_query($koneksi, "
    SELECT p.*,
           (SELECT COUNT(*) FROM seat_pesawat s 
            WHERE s.pesawat_id = p.pesawat_id) AS jumlah_seat
    FROM pesawat p
    ORDER BY p.pesawat_id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transportasi Pesawat</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.3);
}
.modal-box {
    background-color:rgba(0,0,0,0.3);
    margin: 8% auto;
    padding: 20px;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
    position: relative;
}
.close {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 24px;
    cursor: pointer;
}
</style>
</head>
<body>

<?php include "navbar_cabang.php"; ?>

<!--  CONTENT  -->
<div class="container">

  <div class="page-header">
    <div>
      <h2>Transportasi Pesawat</h2>
      <p>Kelola data pesawat dan seat</p>
    </div>
    <button class="btn-primary" onclick="openModal()">+ Tambah Pesawat</button>
  </div>

<?php if (!$data || mysqli_num_rows($data) == 0) { ?>
    <div class="empty-state">Belum ada data pesawat</div>
<?php } else { ?>
<table width="100%" cellpadding="10">
<tr>
  <th>No</th>
  <th>Maskapai</th>
  <th>Waktu Berangkat</th>
  <th>Waktu Pulang</th>
  <th>Jumlah Seat</th>
</tr>
<?php 
$no = 1;
while ($d = mysqli_fetch_assoc($data)) { ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($d['maskapai']) ?></td>
  <td><?= date('d-m-Y H:i', strtotime($d['waktu_berangkat'])) ?></td>
  <td><?= date('d-m-Y H:i', strtotime($d['waktu_pulang'])) ?></td>
  <td><?= $d['jumlah_seat'] ?></td>
</tr>
<?php } ?>
</table>
<?php } ?>

</div>

<!-- add pesawat  -->
<div class="modal" id="modalPesawat">
  <div class="modal-box">
    <span class="close" onclick="closeModal()">×</span>
    <h3>Tambah Transportasi Pesawat</h3>

    <form method="POST">

      <label>Maskapai *</label>
      <input type="text" name="maskapai" required>

      <label>Waktu Keberangkatan *</label>
      <input type="datetime-local" name="waktu_berangkat" required>

      <label>Waktu Kepulangan *</label>
      <input type="datetime-local" name="waktu_pulang" required>

      <label>Kelas Seat *</label>
      <select name="kelas_seat" required>
        <option value="">-- Pilih --</option>
        <option value="Ekonomi">Ekonomi</option>
        <option value="Bisnis">Bisnis</option>
        <option value="First">First</option>
      </select>

      <label>Jumlah Seat *</label>
      <input type="number" name="jumlah_seat" min="1" required>

      <div class="modal-footer">
        <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
        <button type="submit" name="simpan_pesawat" class="btn-primary">Simpan</button>
      </div>

    </form>
  </div>
</div>

<script>
function openModal(){
    document.getElementById('modalPesawat').style.display='block';
}
function closeModal(){
    document.getElementById('modalPesawat').style.display='none';
}
</script>

</body>
</html>
