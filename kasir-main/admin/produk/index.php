<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Produk - Kasir CHAERIN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
    --primary-color:#A87676;
    --secondary-color:#CA8787;
    --accent-color:#E1ACAC;
    --bg-color:#FFD0D0;
    --card-bg:#FFF2EB;
    --text-dark:#5A3E36;
    --text-muted:#7A5B4B;
    --shadow-color:rgba(0,0,0,.1);
}

/* ==== FIX AGAR TIDAK KEHIMPIT SIDEBAR ==== */
.main-content{
    margin-left:260px;
    padding:30px 35px;
    transition:.3s;
}
.sidebar-custom.collapsed ~ .main-content{
    margin-left:85px;
}

/* BODY */
body{
    background:var(--bg-color);
    font-family:'Plus Jakarta Sans',sans-serif;
    color:var(--text-dark);
}

/* CARD */
.glass-card{
    background:var(--card-bg);
    border-radius:15px;
    padding:1.5rem;
    box-shadow:0 6px 20px var(--shadow-color);
}

/* TABLE */
.table-glass-container{
    border-radius:15px;
    overflow:hidden;
    background:var(--card-bg);
}
.table thead{
    background:var(--accent-color);
}

/* SEARCH */
.search-box{position:relative;}
.search-box input{padding-left:2rem;border-radius:10px;}
.search-box i{
    position:absolute;left:.7rem;top:50%;
    transform:translateY(-50%);
    color:var(--text-muted);
}

/* BADGE STOK */
.badge-stok{padding:.4rem .7rem;font-size:.8rem;border-radius:6px;}
.bg-success-safe{background:#d4edda;color:#155724;}
.bg-danger-low{background:#f8d7da;color:#721c24;}
.bg-dark-zero{background:#6c757d;color:#fff;}
</style>
</head>

<body>

<?php include '../../template/sidebar.php'; ?>

<div class="main-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Manajemen Produk</h3>
            <small class="text-muted">Atur katalog barang dan pantau stok</small>
        </div>

        <div class="d-flex gap-3">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" class="form-control" placeholder="Cari produk...">
            </div>
            <a href="tambah.php" class="btn text-white"
               style="background:linear-gradient(135deg,var(--primary-color),var(--secondary-color));">
               <i class="fas fa-plus me-2"></i>Tambah
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <div class="glass-card">
        <div class="table-glass-container table-responsive">
            <table class="table table-hover align-middle mb-0" id="productTable">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $no=1;
                $query=mysqli_query($conn,"SELECT * FROM produk ORDER BY NamaProduk ASC");
                while($d=mysqli_fetch_assoc($query)):
                    if($d['Stok']==0) $stok='bg-dark-zero';
                    elseif($d['Stok']<10) $stok='bg-danger-low';
                    else $stok='bg-success-safe';
                ?>
                <tr class="product-row">
                    <td><?= $no++; ?></td>
                    <td>
                        <div class="fw-bold text-uppercase"><?= $d['NamaProduk']; ?></div>
                        <small class="text-muted">SKU: PRD-<?= $d['ProdukID']; ?></small>
                    </td>
                    <td class="fw-bold">Rp <?= number_format($d['Harga'],0,',','.'); ?></td>
                    <td class="text-center">
                        <span class="badge-stok <?= $stok; ?>"><?= $d['Stok']; ?></span>
                    </td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $d['ProdukID']; ?>" class="btn btn-sm btn-light border">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="hapus.php?id=<?= $d['ProdukID']; ?>" 
                           onclick="return confirm('Yakin hapus?')" 
                           class="btn btn-sm btn-light border">
                            <i class="fas fa-trash text-danger"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>

                <tr id="noResults" style="display:none">
                    <td colspan="5" class="text-center py-4 text-muted">Produk tidak ditemukan</td>
                </tr>

                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#searchInput").on("keyup",function(){
    var v=$(this).val().toLowerCase(),c=0;
    $(".product-row").each(function(){
        var m=$(this).text().toLowerCase().indexOf(v)>-1;
        $(this).toggle(m);
        if(m)c++;
    });
    $("#noResults").toggle(c===0 && v!=="");
});
</script>
</body>
</html>
