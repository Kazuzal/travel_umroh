<?php
session_start();
require_once __DIR__ . '/config.php';

$message = "";
$isError = false;

/*  LOGIN  */
if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = mysqli_query(
        $koneksi,
        "SELECT * FROM users WHERE username='$username' LIMIT 1"
    );

    if ($query && mysqli_num_rows($query) === 1) {

        $user = mysqli_fetch_assoc($query);
        $valid = false;

        // CABANG  password 
        if ($user['role'] === 'cabang' && $password === $user['password']) {
            $valid = true;
        }

        // JAMAAH  password 
        if ($user['role'] === 'jamaah' && password_verify($password, $user['password'])) {
            $valid = true;
        }

        if ($valid) {

            //  SESSION 
            $_SESSION['id_user']   = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];   
            $_SESSION['role']     = $user['role'];

            // REDIRECT 
            if ($user['role'] === 'cabang') {
                header("Location: index.php");
            } else {
                header("Location: dashboard_jamaah.php");
            }
            exit;

        } else {
            $message = "Username atau password salah!";
            $isError = true;
        }

    } else {
        $message = "Username atau password salah!";
        $isError = true;
    }
}

/*  REGISTER JAMAAH */
if (isset($_POST['daftar'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username'] ?? '');
    $email    = mysqli_real_escape_string($koneksi, $_POST['email'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (strlen($pass) < 6) {
        $message = "Password minimal 6 karakter";
        $isError = true;
    } elseif ($pass !== $confirm) {
        $message = "Konfirmasi password tidak sama";
        $isError = true;
    } else {

        $cek = mysqli_query(
            $koneksi,
            "SELECT id_user FROM users WHERE username='$username'"
        );

        if (mysqli_num_rows($cek) > 0) {
            $message = "Username sudah digunakan";
            $isError = true;
        } else {

            $hash = password_hash($pass, PASSWORD_DEFAULT);

            mysqli_query(
                $koneksi,
                "INSERT INTO users (username, email, password, role)
                 VALUES ('$username', '$email', '$hash', 'jamaah')"
            );

            $message = "Akun berhasil dibuat, silakan login";
            $isError = false;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Umroh</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{
  height:100vh;
  background:radial-gradient(circle at top,#0f172a,#020617);
  display:flex;justify-content:center;align-items:center
}
.container{width:100%;max-width:420px}
.card{
  background:#0f172a;padding:30px;border-radius:16px;
  color:white;box-shadow:0 20px 50px rgba(0,0,0,.6)
}
.icon{text-align:center;font-size:42px;margin-bottom:10px}
.subtitle{text-align:center;font-size:14px;color:#94a3b8;margin-bottom:20px}
.tab{display:flex;background:#020617;border-radius:10px;margin-bottom:20px}
.tab button{flex:1;padding:10px;border:none;background:transparent;color:#94a3b8;cursor:pointer}
.tab .active{color:white;box-shadow:inset 0 0 0 1px #1e293b;border-radius:10px}
label{font-size:14px;margin-bottom:5px;display:block}
.input-group{position:relative}
input{
  width:100%;padding:12px 40px 12px 12px;margin-bottom:15px;
  border-radius:10px;border:none;background:#020617;color:white;
  box-shadow:inset 0 0 0 1px #1e293b
}
.eye-btn{
  position:absolute;right:12px;top:50%;
  transform:translateY(-50%);
  background:none;border:none;cursor:pointer;color:#94a3b8
}
.btn{
  width:100%;padding:12px;background:#0ea5e9;border:none;
  border-radius:12px;color:white;font-size:16px;cursor:pointer
}
.msg{text-align:center;margin-bottom:15px;color:<?= $isError ? '#f87171' : '#38bdf8' ?>}
</style>
</head>
<body>

<div class="container">
<div class="card">
<div class="icon">✈️</div>
<h2 style="text-align:center">Sistem Umroh</h2>
<p class="subtitle">Silakan masukkan username dan password</p>

<div class="tab">
  <button type="button" id="btnLogin" class="active">Login</button>
  <button type="button" id="btnDaftar">Daftar</button>
</div>

<?php if ($message): ?>
  <div class="msg"><?= $message ?></div>
<?php endif; ?>

<form id="loginForm" method="post">
  <label>Username</label>
  <input type="text" name="username" required>

  <label>Password</label>
  <div class="input-group">
    <input type="password" name="password" id="loginPass" required>
    <button type="button" class="eye-btn" onclick="togglePassword('loginPass')">👁</button>
  </div>

  <button class="btn" name="login">Login</button>
</form>

<form id="daftarForm" method="post" style="display:none;">
  <label>Username</label>
  <input type="text" name="username" required>

  <label>Email</label>
  <input type="email" name="email" required>

  <label>Password</label>
  <input type="password" name="password" required>

  <label>Konfirmasi Password</label>
  <input type="password" name="confirm_password" required>

  <button class="btn" name="daftar">Daftar</button>
</form>
</div>
</div>

<script>
const btnLogin=document.getElementById("btnLogin");
const btnDaftar=document.getElementById("btnDaftar");
const loginForm=document.getElementById("loginForm");
const daftarForm=document.getElementById("daftarForm");

btnLogin.onclick=()=>{
  loginForm.style.display="block";
  daftarForm.style.display="none";
  btnLogin.classList.add("active");
  btnDaftar.classList.remove("active");
}

btnDaftar.onclick=()=>{
  loginForm.style.display="none";
  daftarForm.style.display="block";
  btnDaftar.classList.add("active");
  btnLogin.classList.remove("active");
}

function togglePassword(id){
  const i=document.getElementById(id);
  i.type=i.type==="password"?"text":"password";
}
</script>

</body>
</html>
