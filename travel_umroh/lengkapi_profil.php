<?php
session_start();
include 'config.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'jamaah') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_lengkap'];
    $nik    = $_POST['nik'];
    $tgl    = $_POST['tgl_lahir'];
    $jk     = $_POST['jenis_kelamin'];
    $telp   = $_POST['no_telp'];
    $email  = $_POST['email'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "
        INSERT INTO jamaah
        (nama_lengkap, nik, tgl_lahir, jenis_kelamin, no_telp, email, alamat)
        VALUES
        ('$nama','$nik','$tgl','$jk','$telp','$email','$alamat')
    ");

    $jamaah_id = mysqli_insert_id($koneksi);

    mysqli_query($koneksi, "
        UPDATE users SET jamaah_id='$jamaah_id'
        WHERE id_user='{$_SESSION['id_user']}'
    ");

    $_SESSION['jamaah_id'] = $jamaah_id;

    header("Location: dashboard_jamaah.php");
}
?>
