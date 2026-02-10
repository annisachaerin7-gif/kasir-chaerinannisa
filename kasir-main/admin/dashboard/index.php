<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:../../auth/login.php?pesan=belum_login");
}
include '../../main/connect.php';

$tgl_hari_ini = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - Kasir CHAERIN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
    --bg:#FFD0D0;
    --card:#FFF2EB;
    --primary:#A87676;
    --text:#5A3E36;
}

body{
    background:var(--bg);
    font-family:'Plus Jakarta Sans',sans-serif;
    color:var(--text);
}

/* JARAK DARI SIDEBAR */
.page{
    margin-left:260px;
    padding:35px;
}
@media(max-width:992px){
    .page{margin-left:0;}
}

/* HEADER */
.header-box{
    background:var(--card);
    border-radius:18px;
    padding:25px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

/* STAT CARD */
.stat-card{
    background:var(--card);
    border-radius:16px;
    padding:25px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    transition:.3s;
}
.stat-card:hover{transform:translateY(-5px);}

.stat-icon{
    font-size:22px;
    width:45px;height:45px;
    display:flex;align-items:center;justify-content:center;
    border-radius:10px;
    background:var(--primary);
    color:white;
    margin-bottom:12px;
}

/* SECTION */
.section-card{
    background:var(--card);
    border-radius:16px;
    padding:25px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

/* QUICK BTN */
.quick-btn{
    background:var(--card);
    padding:18px;
    border-radius:12px;
    text-align:center;
    display:block;
    color:var(--text);
    text-decoration:none;
    transition:.3s;
    box-shadow:0 4px 10px rgba(0,0,0,.05);
}
.quick-btn:hover{
    transform:translateY(-4px);
}
</style>
</head>

<body>
<?php include '../../template/sidebar.php'; ?>

<div class="page">

    <!-- HEADER -->
    <div class="header-box mb-4">
        <div>
            <h4 class="fw-bold mb-1">Halo, <?= $_SESSION['username']; ?> 👋</h4>
            <small><?= date('d F Y'); ?> • Sistem kasir aktif dan siap digunakan</small>
        </div>
        <div class="text-end">
            <div class="fw-bold text-uppercase"><?= $_SESSION['role']; ?></div>
        </div>
    </div>

    <!-- STAT -->
    <div class="row g-4 mb-4">
        <?php
        $omset=mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(TotalHarga) t FROM penjualan WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'"))['t']??0;
        $produk=mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(JumlahProduk) j FROM detailpenjualan 
            JOIN penjualan ON detailpenjualan.PenjualanID=penjualan.PenjualanID 
            WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'"))['j']??0;
        $pelanggan=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) p FROM pelanggan"))['p'];
        $stok=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) s FROM produk WHERE Stok<=5"))['s'];
        ?>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                <div class="text-muted small">Omzet Hari Ini</div>
                <h5 class="fw-bold">Rp <?= number_format($omset); ?></h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-box"></i></div>
                <div class="text-muted small">Produk</div>
                <h5 class="fw-bold"><?= $produk; ?> Unit</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="text-muted small">Total Pelanggan</div>
                <h5 class="fw-bold"><?= $pelanggan; ?> Pelanggan</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="text-muted small">Stok Hampir Habis</div>
                <h5 class="fw-bold"><?= $stok; ?> Produk</h5>
            </div>
        </div>
    </div>

    <!-- BAWAH -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="section-card">
                <h5 class="fw-bold mb-3">Produk Terlaris</h5>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Total</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $best=mysqli_query($conn,"SELECT NamaProduk,SUM(JumlahProduk) total,SUM(Subtotal) uang
                        FROM detailpenjualan 
                        JOIN produk ON detailpenjualan.ProdukID=produk.ProdukID
                        GROUP BY produk.ProdukID
                        ORDER BY total DESC LIMIT 5");
                    while($b=mysqli_fetch_assoc($best)):
                    ?>
                        <tr>
                            <td><?= $b['NamaProduk']; ?></td>
                            <td><?= $b['total']; ?> pcs</td>
                            <td class="text-end">Rp <?= number_format($b['uang']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="section-card">
                <h5 class="fw-bold mb-3">Akses Cepat</h5>
                <div class="row g-3">
                    <div class="col-6"><a href="../penjualan/index.php" class="quick-btn">Kasir</a></div>
                    <div class="col-6"><a href="../produk/index.php" class="quick-btn">Stok</a></div>
                    <div class="col-6"><a href="../laporan/index.php" class="quick-btn">Laporan</a></div>
                    <div class="col-6"><a href="../petugas/index.php" class="quick-btn">User</a></div>
                </div>
            </div>
        </div>
    </div>

</div>
</body>
</html>
