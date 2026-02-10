<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM penjualan 
         JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
         WHERE PenjualanID = '$id'");
$data = mysqli_fetch_array($query);

if (!$data) {
    header("location:index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Transaksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
    --primary:#A87676;
    --secondary:#CA8787;
    --accent:#E1ACAC;
    --bg:#FFD0D0;
    --text:#5A3E36;
}

/* WAJIB agar ikut sidebar */
.page-content{
    padding:40px;
}
@media (min-width:768px){
    .page-content{ margin-left:260px; }
    .sidebar-spacer.collapsed ~ .page-content{ margin-left:85px; }
}

body{
    background:var(--bg);
    font-family:'Segoe UI', sans-serif;
    color:var(--text);
}

/* Card utama */
.invoice-card{
    max-width:900px;
    margin:auto;
    background:white;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    overflow:hidden;
}

.invoice-header{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:white;
    padding:25px 30px;
}

.table thead{
    background:var(--accent);
}

.total-box{
    background:#fff6f6;
    border-radius:15px;
}
</style>
</head>

<body>

<?php include '../../template/sidebar.php'; ?>

<div class="page-content">

    <div class="invoice-card">

        <div class="invoice-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">Detail Transaksi</h5>
                <small>TRX-#<?= str_pad($id,5,"0",STR_PAD_LEFT); ?></small>
            </div>
            <a href="index.php" class="btn btn-light btn-sm rounded-pill px-3">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="p-4">

            <!-- Info pelanggan & tanggal -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <small class="text-muted">Pelanggan</small>
                    <h6 class="fw-bold"><?= $data['NamaPelanggan']; ?></h6>
                    <small>ID: PLG-<?= $data['PelangganID']; ?></small>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <small class="text-muted">Tanggal Transaksi</small>
                    <h6 class="fw-bold">
                        <?= date('d F Y H:i', strtotime($data['TanggalPenjualan'])); ?>
                    </h6>
                </div>
            </div>

            <!-- Tabel produk -->
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $detail = mysqli_query($conn, "SELECT * FROM detailpenjualan 
                              JOIN produk ON detailpenjualan.ProdukID = produk.ProdukID 
                              WHERE PenjualanID = '$id'");
                    while($d = mysqli_fetch_array($detail)){
                    ?>
                        <tr>
                            <td><?= $d['NamaProduk']; ?></td>
                            <td class="text-center">Rp <?= number_format($d['Harga'],0,',','.'); ?></td>
                            <td class="text-center"><?= $d['JumlahProduk']; ?></td>
                            <td class="text-end fw-bold">Rp <?= number_format($d['Subtotal'],0,',','.'); ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Total -->
            <div class="row justify-content-end mt-4">
                <div class="col-md-5">
                    <div class="total-box p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Harga</span>
                            <span class="fw-bold">Rp <?= number_format($data['TotalHarga'],0,',','.'); ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold">Total Akhir</h6>
                            <h5 class="fw-bold text-danger">Rp <?= number_format($data['TotalHarga'],0,',','.'); ?></h5>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
