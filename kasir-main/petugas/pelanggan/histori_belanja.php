<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$pelanggan = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM pelanggan WHERE PelangganID='$id'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Histori Belanja - <?= $pelanggan['NamaPelanggan']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --c1:#A87676;
            --c2:#CA8787;
            --c3:#E1ACAC;
            --c4:#FFD0D0;
        }

        body{
            background:linear-gradient(135deg,var(--c4),var(--c3));
            font-family:'Segoe UI',sans-serif;
        }

        /* === AGAR TIDAK NEMPEL SIDEBAR === */
        .main-content{
            margin-left:260px;
            padding:40px;
            min-height:100vh;
        }

        .page-title{
            font-weight:600;
            color:var(--c1);
        }

        .card{
            border:none;
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,0.12);
        }

        .card-header{
            background:linear-gradient(135deg,var(--c1),var(--c2));
            color:white;
            padding:18px 25px;
            font-weight:600;
        }

        .table thead{
            background:var(--c3);
            color:#5A3E36;
        }

        .btn-back{
            background:var(--c1);
            color:white;
            border:none;
            border-radius:25px;
            padding:6px 18px;
        }

        .btn-invoice{
            border:2px solid var(--c2);
            color:var(--c1);
            border-radius:20px;
            padding:4px 12px;
            background:white;
        }

        .btn-invoice:hover{
            background:var(--c3);
        }

        ul{
            margin:0;
        }
    </style>
</head>
<body>

<?php include '../../template/sidebar.php'; ?>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title">Histori Transaksi: <?= $pelanggan['NamaPelanggan']; ?></h4>
        <a href="index.php" class="btn btn-back">← Kembali</a>
    </div>

    <div class="card">
        <div class="card-header">
            Riwayat Belanja Pelanggan
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Tanggal</th>
                        <th>Total Belanja</th>
                        <th>Produk Dibeli</th>
                        <th class="text-center">Invoice</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $query = mysqli_query($conn, "SELECT * FROM penjualan WHERE PelangganID='$id' ORDER BY TanggalPenjualan DESC");
                    if(mysqli_num_rows($query) > 0) {
                        while($t = mysqli_fetch_array($query)){
                            $pID = $t['PenjualanID'];
                    ?>
                    <tr>
                        <td class="ps-4"><?= date('d M Y, H:i', strtotime($t['TanggalPenjualan'])); ?></td>
                        <td class="fw-bold" style="color:var(--c1)">
                            Rp <?= number_format($t['TotalHarga'],0,',','.'); ?>
                        </td>
                        <td>
                            <ul class="small ps-3">
                                <?php 
                                $detail = mysqli_query($conn, "SELECT detailpenjualan.*, produk.NamaProduk 
                                        FROM detailpenjualan 
                                        JOIN produk ON detailpenjualan.ProdukID = produk.ProdukID 
                                        WHERE PenjualanID='$pID'");
                                while($d = mysqli_fetch_array($detail)){
                                    echo "<li>".$d['NamaProduk']." <span style='color:#7a5b4b'>(x".$d['JumlahProduk'].")</span></li>";
                                }
                                ?>
                            </ul>
                        </td>
                        <td class="text-center">
                            <a href="../penjualan/detail.php?id=<?= $pID; ?>" class="btn btn-invoice">
                                Lihat
                            </a>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='4' class='text-center py-5' style='color:#7a5b4b'>
                                Pelanggan ini belum pernah melakukan transaksi.
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
