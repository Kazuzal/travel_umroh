<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
/*  NAVBAR  */
.navbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    background:#020617;
    padding:14px 24px;
    color:#e5e7eb;
    box-shadow:0 4px 15px rgba(0,0,0,.4);
}

/*  LEFT AREA  */
.nav-left{
    display:flex;
    align-items:center;
    gap:40px;
}

/*  LOGO  */
.logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo i{
    font-size:22px;
}

.logo span{
    font-size:12px;
    color:#94a3b8;
}

/*  MENU  */
.menu{
    display:flex;
    gap:18px;
}

.menu a{
    color:#e5e7eb;
    text-decoration:none;
    font-weight:600;
    font-size:14px;
    padding:6px 10px;
    border-radius:8px;
    transition:.2s;
}

.menu a:hover{
    background:#1e293b;
}

.menu a.active{
    background:#2563eb;
}

/*  USER  */
.user-box{
    display:flex;
    align-items:center;
    gap:12px;
}

.logout-btn{
    color:#f87171;
    text-decoration:none;
    font-weight:bold;
}

.logout-btn:hover{
    text-decoration:underline;
}
</style>

<!-- = NAVBAR  -->
<div class="navbar">

    <!-- LEFT -->
    <div class="nav-left">

        <!-- LOGO -->
        <div class="logo">
            <i>🗄️</i>
            <div>
                <strong>Travel</strong><br>
                <span>Travel umroh - admin</span>
            </div>
        </div>

        <!-- MENU -->
        <div class="menu">
            <a href="index.php" class="<?= ($current_page=='index.php')?'active':'' ?>">
                Dashboard
            </a>

            <a href="pelanggan.php" class="<?= ($current_page=='pelanggan.php')?'active':'' ?>">
                Data Pelanggan
            </a>

            <a href="paket.php" class="<?= ($current_page=='paket.php')?'active':'' ?>">
                Paket Umroh
            </a>

            <a href="transportasi.php" class="<?= ($current_page=='transportasi.php')?'active':'' ?>">
                Transportasi
            </a>

            <a href="pemesanan.php" class="<?= ($current_page=='pemesanan_admin.php')?'active':'' ?>">
                Pemesanan
            </a>
        </div>

    </div>

    <!-- RIGHT -->
    <div class="user-box">
        👤 <?= htmlspecialchars($_SESSION['username']); ?>
        <a href="logout.php" class="logout-btn"
           onclick="return confirm('Yakin ingin logout?')">
            Logout
        </a>
    </div>

</div>
