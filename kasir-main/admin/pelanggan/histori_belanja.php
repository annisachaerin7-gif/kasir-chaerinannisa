<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$query_p = mysqli_query($conn, "SELECT * FROM pelanggan WHERE PelangganID='$id'");
$pelanggan = mysqli_fetch_array($query_p);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Histori - <?= $pelanggan['NamaPelanggan']; ?></title>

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

body{
    background:var(--bg);
    font-family:'Segoe UI', sans-serif;
    color:var(--text);
}

/* WAJIB ikut sidebar */
.page-content{
    padding:40px;
}
@media (min-width:768px){
    .page-content{ margin-left:260px; }
    .sidebar-spacer.collapsed ~ .page-content{ margin-left:85px; }
}

/* Card utama */
.main-card{
    background:white;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    overflow:hidden;
}

.card-header-custom{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:white;
    padding:20px 30px;
}

.table thead{
    background:var(--accent);
}

.badge-produk{
    background:white;
    border:1px solid var(--accent);
    color:var(--text);
    border-radius:8px;
    padding:6px 10px;
    font-size:0.8rem;
    margin:3px;
    display:inline-block;
}

.btn-nota{
    border:1px solid var(--primary);
    color:var(--primary);
    border-radius:8px;
}
.btn-nota:hover{
    background:var(--primary);
    color:white;
}
</style>
</head>

<body>

<?php include '../../template/sidebar.php'; ?>

<div class="page-content">

    <div class="mb-4">
        <a href="index.php" class="btn btn-light shadow-sm border px-3">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="main-card">

        <div class="card-header-custom">
            <h5 class="fw-bold mb-0">
                <i class="fas fa-history me-2"></i>
                Histori Belanja: <?= $pelanggan['NamaPelanggan']; ?>
            </h5>
        </div>

        <div class="p-4">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Total Transaksi</th>
                            <th>Rincian Produk</th>
                            <th class="text-center">Nota</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $sql = "SELECT * FROM penjualan WHERE PelangganID='$id' ORDER BY TanggalPenjualan DESC";
                    $query = mysqli_query($conn, $sql);

                    if(mysqli_num_rows($query) > 0){
                        while($t = mysqli_fetch_array($query)){
                            $pID = $t['PenjualanID'];
                    ?>
                        <tr>
                            <td>
                                <div class="fw-bold">
                                    <?= date('d M Y', strtotime($t['TanggalPenjualan'])); ?>
                                </div>
                                <small class="text-muted">
                                    <?= date('H:i', strtotime($t['TanggalPenjualan'])); ?> WIB
                                </small>
                            </td>

                            <td class="fw-bold text-success">
                                Rp <?= number_format($t['TotalHarga'],0,',','.'); ?>
                            </td>

                            <td>
                                <?php 
                                $detail = mysqli_query($conn, "SELECT d.*, p.NamaProduk 
                                    FROM detailpenjualan d 
                                    JOIN produk p ON d.ProdukID = p.ProdukID 
                                    WHERE d.PenjualanID='$pID'");
                                while($d = mysqli_fetch_array($detail)){
                                    echo "<span class='badge-produk'>".$d['NamaProduk']." (".$d['JumlahProduk'].")</span>";
                                }
                                ?>
                            </td>

                            <td class="text-center">
                                <a href="../penjualan/detail.php?id=<?= $pID; ?>" class="btn btn-sm btn-nota">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr>
                                <td colspan='4' class='text-center py-5 text-muted'>
                                    Belum ada histori transaksi.
                                </td>
                              </tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>
