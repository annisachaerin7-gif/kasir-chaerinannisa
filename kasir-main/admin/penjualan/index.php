<?php 
session_start();
include '../../main/connect.php';

if($_SESSION['status'] != "login") header("location:../../auth/login.php");
if($_SESSION['role'] != 'admin') header("location:../../petugas/dashboard/index.php");

$tgl_mulai = $_GET['tgl_mulai'] ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
    --primary:#A87676;
    --bg:#FFD0D0;
    --card:#FFF2EB;
    --text:#5A3E36;
}

body{
    background:var(--bg);
    font-family:'Plus Jakarta Sans',sans-serif;
    color:var(--text);
}

/* Jarak dari sidebar */
.wrapper{
    margin-left:260px;
    padding:40px;
}

/* Header */
.page-header{
    background:var(--card);
    border-radius:20px;
    padding:28px 32px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    margin-bottom:30px;
}

/* Filter */
.filter-box{
    background:var(--card);
    border-radius:16px;
    padding:22px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    margin-bottom:30px;
}

/* Table card */
.table-box{
    background:var(--card);
    border-radius:16px;
    padding:25px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

/* Table style */
.table thead{
    background:var(--primary);
    color:white;
}
.table tbody tr:hover{
    background:#FFE8D8;
    transition:.2s;
}

.badge-nota{
    background:#FFE8D8;
    padding:7px 14px;
    border-radius:10px;
    font-weight:600;
}

/* Button */
.btn-modern{
    background:var(--primary);
    color:white;
    border:none;
    border-radius:10px;
}
.btn-modern:hover{
    opacity:.9;
}
</style>
</head>

<body>
<?php include '../../template/sidebar.php'; ?>

<div class="wrapper">

    <!-- HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Penjualan</h4>
            <small>Monitoring seluruh transaksi toko</small>
        </div>
        <?php if($tgl_mulai): ?>
        <button onclick="window.print()" class="btn btn-dark">
            <i class="fas fa-print me-2"></i>Cetak Laporan
        </button>
        <?php endif; ?>
    </div>

    <!-- FILTER -->
    <div class="filter-box">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="small fw-bold mb-1">Mulai Tanggal</label>
                <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai; ?>" required>
            </div>
            <div class="col-md-4">
                <label class="small fw-bold mb-1">Sampai Tanggal</label>
                <input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai; ?>" required>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn-modern w-100">Terapkan</button>
                <a href="index.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No Nota</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($tgl_mulai && $tgl_selesai) {
                $query = "SELECT * FROM penjualan 
                          JOIN pelanggan ON penjualan.PelangganID=pelanggan.PelangganID
                          WHERE TanggalPenjualan BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'
                          ORDER BY PenjualanID DESC";
            } else {
                $query = "SELECT * FROM penjualan 
                          JOIN pelanggan ON penjualan.PelangganID=pelanggan.PelangganID
                          ORDER BY PenjualanID DESC";
            }

            $sql = mysqli_query($conn,$query);

            if(mysqli_num_rows($sql)==0){
                echo "<tr><td colspan='5' class='text-center py-5'>Data tidak ditemukan</td></tr>";
            }

            while($d=mysqli_fetch_array($sql)):
            ?>
                <tr>
                    <td><span class="badge-nota">#<?= $d['PenjualanID']; ?></span></td>
                    <td><?= date('d M Y H:i', strtotime($d['TanggalPenjualan'])); ?></td>
                    <td><?= $d['NamaPelanggan']; ?></td>
                    <td class="text-end fw-bold">Rp <?= number_format($d['TotalHarga'],0,',','.'); ?></td>
                    <td class="text-center">
                        <a href="detail.php?id=<?= $d['PenjualanID']; ?>" class="btn btn-sm btn-light border">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="hapus.php?id=<?= $d['PenjualanID']; ?>" class="btn btn-sm btn-light border"
                           onclick="return confirm('Yakin hapus data?')">
                            <i class="fas fa-trash text-danger"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
