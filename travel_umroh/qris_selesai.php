<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'jamaah') {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['pemesanan_id'])) {
    header("Location: pembayaran.php");
    exit;
}

$pemesanan_id = (int)$_POST['pemesanan_id'];

/* cek pembayaran  */
$cek = mysqli_query($koneksi, "
    SELECT * FROM pembayaran
    WHERE pemesanan_id='$pemesanan_id'
");

/* update pembabyaran */
if (mysqli_num_rows($cek) == 0) {

    mysqli_query($koneksi, "
        INSERT INTO pembayaran
        (pemesanan_id, metode, status)
        VALUES
        ('$pemesanan_id', 'QRIS', 'Pending')
    ");

} else {

    mysqli_query($koneksi, "
        UPDATE pembayaran
        SET status='Pending'
        WHERE pemesanan_id='$pemesanan_id'
    ");
}


mysqli_query($koneksi, "
    UPDATE pemesanan
    SET status='Menunggu'
    WHERE pemesanan_id='$pemesanan_id'
");


header("Location: pembayaran.php");
exit;
