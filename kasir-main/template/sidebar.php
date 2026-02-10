<style>
.sidebar{
    position: fixed;
    top:0;
    left:0;
    width:260px;
    height:100vh;
    background:#A87676;
    z-index:1000;
}

.main-content{
    margin-left:260px;
    padding:40px;
    min-height:100vh;
    background:#FFD0D0;
}

@media(max-width:992px){
    .sidebar{position:relative;width:100%;height:auto;}
    .main-content{margin-left:0;}
}
</style>

<?php
// Mengambil nama folder aktif
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.sidebar-custom {
    background: linear-gradient(180deg, #A87676 0%, #CA8787 100%);
    min-height: 100vh;
    width: 260px;
    position: fixed;
    z-index: 1000;
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: all .4s ease;
    color: #FFD0D0;
    display: flex;
    flex-direction: column;
}

.sidebar-custom.collapsed { width: 85px; }

/* HEADER */
.sidebar-header {
    padding: 30px 25px 20px;
}
.sidebar-header h4 {
    font-weight: 700;
    font-size: 1.3rem;
    color: #FFD0D0;
}
.sidebar-custom.collapsed .sidebar-header h4 span {
    display: none;
}

/* MENU AREA */
.sidebar-menu {
    flex: 1;
    padding: 10px 15px;
}

.nav-pills .nav-link {
    color: #FFD0D0 !important;
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 8px;
    font-weight: 500;
    transition: .3s;
}

.nav-pills .nav-link i {
    width: 25px;
}

.nav-pills .nav-link:hover {
    background: rgba(225,172,172,0.25);
    transform: translateX(6px);
}

.nav-pills .nav-link.active {
    background: linear-gradient(135deg,#CA8787,#E1ACAC);
    color: #5A3E36 !important;
    font-weight: 600;
}

/* FOOTER AREA (mirip gambar bawahnya) */
.sidebar-footer {
    padding: 20px;
    font-size: 0.8rem;
    opacity: .85;
    border-top: 1px solid rgba(255,255,255,.2);
}

.sidebar-footer small {
    display: block;
    margin-bottom: 10px;
}

/* LOGOUT */
.btn-logout-custom {
    margin-top: 10px;
    display: block;
    padding: 10px;
    border-radius: 8px;
    background: rgba(255,77,77,.2);
    color: #FFD0D0;
    text-align: center;
    text-decoration: none;
}
.btn-logout-custom:hover {
    background: #ff4d4d;
    color: #fff;
}

/* SPACER */
.sidebar-spacer { width:260px; transition:.4s; }
.sidebar-spacer.collapsed { width:85px; }
</style>

<div class="sidebar-custom" id="mainSidebar">

    <div class="sidebar-header">
        <h4><i class="fa-regular fa-address-card"></i><span> KASIR CHAERIN</span></h4>
    </div>

    <div class="sidebar-menu">
        <ul class="nav nav-pills flex-column">
            <li><a href="../dashboard/index.php" class="nav-link <?= ($current_dir=='dashboard')?'active':'';?>"><i class="fa-solid fa-house"></i> Dashboard</a></li>
            <li><a href="../penjualan/index.php" class="nav-link <?= ($current_dir=='penjualan')?'active':'';?>"><i class="fa-solid fa-tags"></i> Penjualan</a></li>
            <li><a href="../produk/index.php" class="nav-link <?= ($current_dir=='produk')?'active':'';?>"><i class="fa-solid fa-dolly"></i> Data Produk</a></li>
            <li><a href="../pelanggan/index.php" class="nav-link <?= ($current_dir=='pelanggan')?'active':'';?>"><i class="fa-solid fa-user-tag"></i></i> Data Pelanggan</a></li>

            <?php if($_SESSION['role']=='admin'): ?>
            <li><a href="../petugas/index.php" class="nav-link <?= ($current_dir=='petugas')?'active':'';?>"><i class="fa-solid fa-user-check"></i></i> Register Petugas</a></li>
            <?php endif; ?>

            <li><a href="../laporan/index.php" class="nav-link <?= ($current_dir=='laporan')?'active':'';?>"><i class="fa-solid fa-receipt"></i> Laporan</a></li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <small>Kasir CHAERIN System</small>
        <small>Simple • Cepat • Modern</small>

        <a href="../../auth/logout.php" class="btn-logout-custom">
            <i class="fas fa-power-off me-2"></i> Keluar
        </a>
    </div>
</div>

<div class="sidebar-spacer d-none d-md-block" id="mainSpacer"></div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    const sidebar = $("#mainSidebar");
    const spacer = $("#mainSpacer");
    const btn = $("#toggleSidebar");

    if(localStorage.getItem("sidebar_collapsed")==="true"){
        sidebar.addClass("collapsed");
        spacer.addClass("collapsed");
    }

    setTimeout(()=>{ sidebar.removeClass("no-transition"); spacer.removeClass("no-transition"); },50);

    btn.click(function(){
        sidebar.toggleClass("collapsed");
        spacer.toggleClass("collapsed");
        localStorage.setItem("sidebar_collapsed", sidebar.hasClass("collapsed"));
    });
});
</script>
