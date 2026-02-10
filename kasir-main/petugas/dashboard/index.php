<?php 
session_start();
include '../../main/connect.php';

if($_SESSION['status'] != "login") header("location:../../auth/login.php");
if($_SESSION['role'] != 'petugas') {
    header("location:../../admin/dashboard/index.php");
}

$username = $_SESSION['username'];
date_default_timezone_set('Asia/Jakarta');
$tgl_hari_ini = date('Y-m-d');

$query_trx = mysqli_query($conn, "SELECT COUNT(*) as total FROM penjualan WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'");
$data_trx = mysqli_fetch_assoc($query_trx);

$query_harian = mysqli_query($conn, "SELECT SUM(TotalHarga) as total_hari FROM penjualan WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'");
$data_harian = mysqli_fetch_assoc($query_harian);
$total_hari = $data_harian['total_hari'] ?? 0;

$stok_low = mysqli_query($conn, "SELECT COUNT(*) as limit_stok FROM produk WHERE Stok < 10");
$d_stok = mysqli_fetch_assoc($stok_low);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Petugas - Kasir CHAERIN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root{
    --primary:#A87676;
    --secondary:#CA8787;
    --accent:#E1ACAC;
    --bg:#FFD0D0;
    --card:#FFF2EB;
    --text:#5A3E36;
}

body{
    margin:0;
    background:var(--bg);
    font-family:'Segoe UI', sans-serif;
    color:var(--text);
}

/* ===== PAGE CONTENT (ANTI KETIMPA SIDEBAR) ===== */
.page-content{
    padding:40px;
}
@media (min-width:768px){
    .page-content{ margin-left:260px; }
    .sidebar-spacer.collapsed ~ .page-content{ margin-left:85px; }
}

/* ===== CARD STYLE ===== */
.glass-card{
    background:var(--card);
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* ===== ICON ===== */
.icon-circle{
    width:55px;
    height:55px;
    border-radius:15px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.3rem;
    color:white;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
}

/* ===== TABLE ===== */
.table thead{
    background:var(--accent);
}

/* ===== QUICK CARD ===== */
.quick-action-card{
    background:var(--card);
    border-radius:14px;
    padding:18px;
    text-align:center;
    transition:.3s;
    color:var(--text);
}
.quick-action-card:hover{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    transform:translateY(-4px);
}

/* ===== BUTTON ===== */
.btn-hover-pink{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:white;
    border:none;
    border-radius:12px;
}
.btn-hover-pink:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
.badge-time{
    background:var(--accent);
    color:var(--primary);
    border-radius:10px;
}
</style>
</head>

<body>

<?php include '../../template/sidebar.php'; ?>

<div class="page-content">

    <!-- WELCOME -->
    <div class="glass-card p-5 mb-4">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h2 class="fw-bold">Selamat Bekerja, <?= strtoupper($username); ?> 👋</h2>
                <p class="mb-0">Siap melayani pelanggan hari ini?</p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0">
                <a href="../penjualan/index.php" class="btn btn-hover-pink px-4 py-3 fw-bold">
                    <i class="fas fa-cart-plus me-2"></i>Mulai Transaksi
                </a>
            </div>
        </div>
    </div>

    <!-- INFO CARD -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="glass-card p-4 d-flex align-items-center">
                <div class="icon-circle me-3">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <small class="fw-bold">TRANSAKSI HARI INI</small>
                    <h3 class="fw-bold mb-0"><?= $data_trx['total']; ?> Nota</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4 d-flex align-items-center">
                <div class="icon-circle me-3">
                    <i class="fas fa-cash-register"></i>
                </div>
                <div>
                    <small class="fw-bold">TOTAL PENJUALAN</small>
                    <h3 class="fw-bold mb-0">Rp <?= number_format($total_hari,0,',','.'); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4 d-flex align-items-center">
                <div class="icon-circle me-3">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <small class="fw-bold">PERLU RESTOCK</small>
                    <h3 class="fw-bold mb-0"><?= $d_stok['limit_stok']; ?> Produk</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- RIWAYAT -->
    <div class="glass-card p-4 mb-4">
        <div class="d-flex justify-content-between mb-3">
            <h5 class="fw-bold">Riwayat Shift Ini</h5>
            <small><?= date('d F Y'); ?></small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $log = mysqli_query($conn, "SELECT * FROM penjualan 
                    JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
                    WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'
                    ORDER BY PenjualanID DESC LIMIT 5");

                if(mysqli_num_rows($log)==0){
                    echo "<tr><td colspan='4' class='text-center py-4'>Belum ada penjualan hari ini</td></tr>";
                }

                while($l = mysqli_fetch_array($log)){
                ?>
                    <tr>
                        <td><span class="badge badge-time"><?= date('H:i', strtotime($l['TanggalPenjualan'])); ?></span></td>
                        <td class="fw-bold"><?= $l['NamaPelanggan']; ?></td>
                        <td class="fw-bold">Rp <?= number_format($l['TotalHarga']); ?></td>
                        <td class="text-center">
                            <a href="../penjualan/detail.php?id=<?= $l['PenjualanID']; ?>" class="btn btn-sm btn-hover-pink">
                                <i class="fas fa-print"></i> Struk
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
