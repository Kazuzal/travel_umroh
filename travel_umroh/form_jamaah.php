<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'jamaah') {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

/*  AMBIL DATA JIKA ADA  */
$data = null;

$q = mysqli_query(
    $koneksi,
    "SELECT * FROM pelanggan WHERE id_user='$id_user' LIMIT 1"
);

if ($q && mysqli_num_rows($q) === 1) {
    $data = mysqli_fetch_assoc($q);
}

/* =SIMPAN DATA  */
if (isset($_POST['simpan'])) {

    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $nik    = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $tgl    = $_POST['tgl_lahir'];
    $jk     = $_POST['jenis_kelamin'];
    $telp   = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $email  = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if ($data) {
        // UPDATE
        $sql = "
            UPDATE pelanggan SET
                nama_lengkap='$nama',
                nik='$nik',
                tgl_lahir='$tgl',
                jenis_kelamin='$jk',
                no_telepon='$telp',
                email='$email',
                alamat='$alamat'
            WHERE id_user='$id_user'
        ";
    } else {
        // INSERT
        $sql = "
            INSERT INTO pelanggan
            (id_user, nama_lengkap, nik, tgl_lahir, jenis_kelamin, no_telepon, email, alamat)
            VALUES
            ('$id_user','$nama','$nik','$tgl','$jk','$telp','$email','$alamat')
        ";
    }

    if (mysqli_query($koneksi, $sql)) {
        header("Location: profil_jamaah.php");
        exit;
    } else {
        die("Gagal menyimpan data: " . mysqli_error($koneksi));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Data Jamaah</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.form-box{
  max-width:600px;
  margin:40px auto;
  background:#020617;
  padding:30px;
  border-radius:16px;
  box-shadow:0 20px 40px rgba(0,0,0,.5);
}
.form-box h2{
  margin-bottom:20px;
}
.form-box label{
  display:block;
  margin-bottom:6px;
  font-size:14px;
}
.form-box input,
.form-box select,
.form-box textarea{
  width:100%;
  padding:12px;
  margin-bottom:15px;
  border-radius:10px;
  border:none;
  background:#020617;
  color:white;
  box-shadow:inset 0 0 0 1px #1e293b;
}
.form-box button{
  width:100%;
  padding:12px;
  background:#0ea5e9;
  border:none;
  border-radius:12px;
  color:white;
  font-size:16px;
  cursor:pointer;
}
.form-box button:hover{
  background:#0284c7;
}
</style>
</head>
<body>

<div class="form-box">
  <h2>📄 Data Pribadi Jamaah</h2>

  <form method="post">

    <label>Nama Lengkap</label>
    <input type="text" name="nama_lengkap" required
      value="<?= $data['nama_lengkap'] ?? '' ?>">

    <label>NIK</label>
    <input type="text" name="nik" required
      value="<?= $data['nik'] ?? '' ?>">

    <label>Tanggal Lahir</label>
    <input type="date" name="tgl_lahir" required
      value="<?= $data['tgl_lahir'] ?? '' ?>">

    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin" required>
      <option value="">-- Pilih --</option>
      <option value="L" <?= ($data['jenis_kelamin'] ?? '')=='L'?'selected':'' ?>>Laki-laki</option>
      <option value="P" <?= ($data['jenis_kelamin'] ?? '')=='P'?'selected':'' ?>>Perempuan</option>
    </select>

    <label>No Telepon</label>
    <input type="text" name="no_telepon"
      value="<?= $data['no_telepon'] ?? '' ?>">

    <label>Email</label>
    <input type="email" name="email"
      value="<?= $data['email'] ?? '' ?>">

    <label>Alamat</label>
    <textarea name="alamat"><?= $data['alamat'] ?? '' ?></textarea>

    <button type="submit" name="simpan">
      💾 Simpan Data
    </button>

  </form>
</div>

</body>
</html>
