<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$tgl_mulai   = $_GET['tgl_mulai']   ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Penjualan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
    --primary:#A87676;
    --secondary:#CA8787;
    --accent:#E1ACAC;
    --bg:#FFD0D0;
    --card:#ffffff;
    --text:#5A3E36;
    --gradient:linear-gradient(135deg,var(--primary),var(--secondary));
}

/* ===== SIDEBAR SPACE ===== */
.page{
    margin-left:260px;
    padding:40px;
}
@media(max-width:992px){
    .page{margin-left:0;padding:20px;}
}

body{
    background:var(--bg);
    font-family:'Plus Jakarta Sans',sans-serif;
    color:var(--text);
}

/* HEADER */
.page-header{
    background:var(--gradient);
    color:white;
    padding:25px 30px;
    border-radius:18px;
    margin-bottom:25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* CARD */
.card-box{
    background:var(--card);
    border-radius:18px;
    padding:22px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* SUMMARY */
.summary-card{
    background:var(--card);
    border-radius:18px;
    padding:25px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.07);
}

/* BUTTON */
.btn-theme{
    background:var(--gradient);
    border:none;
    border-radius:10px;
    color:#fff;
    padding:8px 18px;
}

/* TRANSACTION ITEM */
.trans-item{
    background:#fff;
    border-radius:16px;
    padding:18px 22px;
    box-shadow:0 6px 15px rgba(0,0,0,0.06);
    margin-bottom:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

/* PRINT */
@media print{
    .no-print{display:none!important;}
    .page{margin:0;padding:0;}
}
</style>
</head>
<body>

<div class="no-print">
<?php include '../../template/sidebar.php'; ?>
</div>

<div class="page">

<!-- HEADER -->
<div class="page-header">
    <div>
        <h4 class="mb-1"><i class="fas fa-chart-line me-2"></i>Laporan Penjualan</h4>
        <small>Pantau performa penjualan toko</small>
    </div>
    <button onclick="window.print()" class="btn-theme no-print">
        <i class="fas fa-print me-2"></i>Cetak
    </button>
</div>

<!-- FILTER -->
<div class="card-box mb-4 no-print">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label>Dari Tanggal</label>
            <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>">
        </div>
        <div class="col-md-3">
            <label>Sampai Tanggal</label>
            <input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai ?>">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn-theme w-100">Filter</button>
            <a href="index.php" class="btn-theme px-3"><i class="fas fa-sync"></i></a>
        </div>
    </form>
</div>

<?php
$where="";
if($tgl_mulai && $tgl_selesai){
    $where=" WHERE TanggalPenjualan BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'";
}
$s = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(TotalHarga) total, COUNT(*) jml FROM penjualan $where"));
?>

<!-- SUMMARY -->
<div class="row mb-4 g-4">
    <div class="col-md-6">
        <div class="summary-card">
            <small>Omset Periode Ini</small>
            <h2 class="fw-bold mt-2">Rp <?= number_format($s['total']??0,0,',','.'); ?></h2>
        </div>
    </div>
    <div class="col-md-6">
        <div class="summary-card">
            <small>Total Transaksi</small>
            <h2 class="fw-bold mt-2"><?= $s['jml']??0; ?> Transaksi</h2>
        </div>
    </div>
</div>

<!-- LIST TRANSAKSI -->
<?php 
$q = mysqli_query($conn,"SELECT * FROM penjualan 
JOIN pelanggan ON pelanggan.PelangganID=penjualan.PelangganID 
$where ORDER BY TanggalPenjualan DESC");

if(mysqli_num_rows($q)>0){
while($d=mysqli_fetch_array($q)){
?>
<div class="trans-item">
    <div>
        <strong><?= $d['NamaPelanggan']; ?></strong><br>
        <small><?= date('d M Y H:i',strtotime($d['TanggalPenjualan'])); ?> WIB</small>
    </div>

    <div class="fw-bold fs-5">
        Rp <?= number_format($d['TotalHarga'],0,',','.'); ?>
    </div>

    <div class="no-print">
        <a href="detail.php?id=<?= $d['PenjualanID']; ?>" class="btn-theme">
            <i class="fas fa-eye"></i> Detail
        </a>
    </div>
</div>
<?php } } else { ?>
<div class="text-center text-muted py-5">
    Tidak ada transaksi pada periode ini.
</div>
<?php } ?>

</div>
</body>
</html>
