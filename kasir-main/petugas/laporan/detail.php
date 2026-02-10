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
    echo "Data tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice #<?= $id; ?> - Kasir Chaerin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root{
    --c1:#A87676;
    --c2:#CA8787;
    --c3:#E1ACAC;
    --c4:#FFD0D0;
}

/* === LAYOUT ADMIN === */
body{
    background:linear-gradient(135deg,var(--c4),var(--c3));
    font-family:'Segoe UI',sans-serif;
}

.main-content{
    margin-left:260px;
    padding:40px;
    min-height:100vh;
}

/* === CARD STYLE ADMIN === */
.invoice-card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
    background:white;
}

/* HEADER */
.invoice-header{
    background:linear-gradient(135deg,var(--c1),var(--c2));
    color:white;
    padding:25px 30px;
}

/* TITLE */
.section-title{
    font-size:13px;
    letter-spacing:1px;
    color:var(--c1);
    font-weight:600;
}

/* TABLE */
.table thead{
    background:var(--c4);
}

/* TOTAL BOX */
.total-box{
    background:var(--c4);
    border:2px solid var(--c2);
    border-radius:12px;
    padding:18px;
}

/* BUTTON */
.btn-custom{
    border-radius:25px;
    padding:6px 18px;
    font-weight:600;
}

.btn-print{
    border:2px solid var(--c2);
    color:var(--c1);
    background:white;
}

.btn-back{
    background:var(--c1);
    color:white;
    border:none;
}

/* PRINT */
@media print{
    .no-print,.sidebar{display:none!important;}
    .main-content{margin:0;padding:0;}
}
</style>
</head>
<body>

<?php include '../../template/sidebar.php'; ?>

<div class="main-content">

    <!-- Tombol atas seperti halaman admin lain -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h4 style="color:var(--c1);font-weight:600;">Detail Invoice</h4>
        <div>
            <button onclick="window.print()" class="btn btn-custom btn-print">Cetak</button>
            <a href="index.php" class="btn btn-custom btn-back">Kembali</a>
        </div>
    </div>

    <div class="invoice-card">

        <!-- Header Invoice -->
        <div class="invoice-header d-flex justify-content-between">
            <div>
                <h4 class="m-0">KASIR CHAERIN</h4>
                <small>Toko Terpercaya & Berkualitas</small>
            </div>
            <div class="text-end">
                <small>Invoice ID</small>
                <h5 class="m-0">#<?= str_pad($id,6,'0',STR_PAD_LEFT); ?></h5>
            </div>
        </div>

        <div class="p-4">

            <!-- Info pelanggan -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="section-title">PELANGGAN</div>
                    <h5 class="mb-0"><?= $data['NamaPelanggan']; ?></h5>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="section-title">TANGGAL TRANSAKSI</div>
                    <h5 class="mb-0"><?= date('d/m/Y H:i', strtotime($data['TanggalPenjualan'])); ?></h5>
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
                            <td class="text-end">Rp <?= number_format($d['Subtotal'],0,',','.'); ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Total -->
            <div class="d-flex justify-content-end mt-4">
                <div class="total-box col-md-4">
                    <div class="d-flex justify-content-between">
                        <span>Total Bayar</span>
                        <strong>Rp <?= number_format($data['TotalHarga'],0,',','.'); ?></strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
