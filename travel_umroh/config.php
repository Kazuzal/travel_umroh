<?php
$koneksi = mysqli_connect("localhost", "root", "", "travel_umroh");

if (!$koneksi) {
    die("Gagal koneksi database");
}
