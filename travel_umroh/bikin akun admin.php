<?php

$username = 'cabang3';
$email    = 'cabang3@mail.com';
$password = '123456';   
$role     = 'cabang';


$cek = mysqli_query($koneksi, "SELECT id_user FROM users WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
    die("GAGAL: Username '$username' sudah ada");
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = mysqli_query($koneksi, "
    INSERT INTO users (username, email, password, role, jamaah_id)
    VALUES ('$username', '$email', '$hash', '$role', NULL)
");

if ($query) {
    echo "BERHASIL\n";
    echo "Username : $username\n";
    echo "Password : $password\n";
    echo "Role     : $role\n";
} else {
    echo "GAGAL SIMPAN DATA";
}
