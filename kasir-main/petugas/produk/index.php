<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$keyword = $_GET['cari'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Stok Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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

/* 🔥 INI KUNCINYA AGAR TIDAK KEHIMPIT SIDEBAR */
.page-wrap{
    margin-left:260px;
    padding:40px;
}

/* responsive kalau layar kecil */
@media(max-width:992px){
    .page-wrap{
        margin-left:0;
        padding:20px;
    }
}

/* CARD */
.card{
    background:var(--card);
    border-radius:16px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

/* SEARCH */
.search-box input{
    border-radius:10px 0 0 10px;
}
.search-box button{
    border-radius:0 10px 10px 0;
    background:var(--primary);
    color:white;
    border:none;
}

/* BADGE */
.badge-status{
    padding:6px 10px;
    border-radius:8px;
    font-size:12px;
}
</style>
</head>

<body>

<?php include '../../template/sidebar.php'; ?>

<!-- ✅ PEMBUNGKUS HALAMAN -->
<div class="page-wrap">

<h4 class="fw-bold mb-4">Manajemen Stok Produk</h4>

<!-- SEARCH -->
<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center search-box">
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama produk..." value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit">Cari</button>
            </div>
        </div>
        <?php if($keyword): ?>
        <div class="col-md-2">
            <a href="index.php" class="btn btn-secondary btn-sm">Reset</a>
        </div>
        <?php endif; ?>
    </form>
</div>

<!-- TABLE -->
<div class="card p-3">
<table class="table table-hover align-middle">
<thead>
<tr>
<th>No</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Stok</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php
$no=1;

$where = "";
if($keyword){
    $k = mysqli_real_escape_string($conn,$keyword);
    $where = "WHERE NamaProduk LIKE '%$k%'";
}

$sql=mysqli_query($conn,"SELECT * FROM produk $where ORDER BY NamaProduk ASC");

if(mysqli_num_rows($sql)>0):
while($d=mysqli_fetch_array($sql)){
    if($d['Stok']<=0){
        $status = "<span class='badge bg-danger badge-status'>Habis</span>";
    }elseif($d['Stok']<=5){
        $status = "<span class='badge bg-warning text-dark badge-status'>Hampir Habis</span>";
    }else{
        $status = "<span class='badge bg-success badge-status'>Tersedia</span>";
    }
?>
<tr>
<td><?= $no++?></td>
<td><?= $d['NamaProduk']?></td>
<td>Rp <?= number_format($d['Harga'],0,',','.')?></td>
<td><?= $d['Stok']?></td>
<td><?= $status?></td>
</tr>
<?php } else: ?>
<tr>
<td colspan="5" class="text-center text-muted py-4">
    Produk tidak ditemukan.
</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

</div>
</body>
</html>
