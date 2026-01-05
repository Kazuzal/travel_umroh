<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
/*  NAVBAR  */
.navbar{
    background:#020617;
    padding:16px 30px;
    display:flex;
    align-items:center;
    gap:30px;
    border-bottom:1px solid #1e293b;
}

/*  LOGO  */
.logo{
    display:flex;
    gap:12px;
    align-items:center;
    color:#e5e7eb;
}
.logo i{
    font-size:26px;
}
.logo strong{
    font-size:16px;
}
.logo span{
    font-size:12px;
    color:#94a3b8;
}

/*  MENU KIRI = */
.menu{
    display:flex;
    gap:18px;
}

.menu a{
    color:#e5e7eb;
    text-decoration:none;
    font-weight:bold;
}

.menu a:hover{
    color:#38bdf8;
}

.menu a.active{
    color:#e5e7eb;
    border-bottom:2px solid #38bdf8;
    padding-bottom:4px;
}
</style>

<div class="navbar">

  <!-- LOGO -->
  <div class="logo">
    <i>🗄️</i>
    <div>
      <strong>Travel</strong><br>
      <span> Travel Umroh - User</span>
    </div>
  </div>


  <div class="menu">
    <a href="profil_jamaah.php"
       class="<?= ($current_page=='profil_jamaah.php')?'active':'' ?>">
       Profil
    </a>

    <a href="paket_jamaah.php"
       class="<?= ($current_page=='paket_jamaah.php')?'active':'' ?>">
       Paket Umroh
    </a>

    <a href="pembayaran.php"
       class="<?= ($current_page=='pembayaran.php')?'active':'' ?>">
       Pembayaran
    </a>

    <a href="jadwal.php">
       status
    </a>

    <a href="logout.php"
       onclick="return confirm('Yakin ingin logout?')">
       Logout
    </a>
  </div>

</div>
