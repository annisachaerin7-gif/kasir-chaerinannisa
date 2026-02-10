<?php 
session_start();
include '../../main/connect.php';

if($_SESSION['status'] != "login") header("location:../../auth/login.php");
$current_dir = 'pelanggan'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pelanggan</title>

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

/* ===== FIX SIDEBAR ===== */
.main-content{
    margin-left:260px;
    padding:30px 40px;
    width:calc(100% - 260px);
    min-height:100vh;
}
@media(max-width:992px){
    .main-content{
        margin-left:0;
        width:100%;
        padding:20px;
    }
}

body{
    background:var(--bg);
    font-family:'Plus Jakarta Sans',sans-serif;
    color:var(--text);
}

/* GRID */
.pelanggan-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:25px;
}

/* CARD */
.pelanggan-card{
    background:var(--card);
    border-radius:18px;
    padding:20px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:.3s;
}
.pelanggan-card:hover{
    transform:translateY(-6px);
}

/* BUTTON */
.btn-aksi{
    border:none;
    border-radius:10px;
    padding:6px 12px;
    font-size:13px;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    text-decoration:none;
}
.btn-aksi:hover{opacity:.9}
</style>
</head>
<body>

<?php include '../../template/sidebar.php'; ?>

<div class="main-content">

<div class="mb-4">
    <h3 class="fw-bold"><i class="fas fa-user-tag me-2"></i>Data Pelanggan</h3>
    <p class="text-muted">Kelola pelanggan tetap dan histori belanja.</p>
</div>

<div class="pelanggan-grid">
<?php 
$query = mysqli_query($conn,"SELECT * FROM pelanggan ORDER BY NamaPelanggan ASC");

if(mysqli_num_rows($query)>0){
while($row=mysqli_fetch_array($query)){
?>
<div class="pelanggan-card">
    <h5 class="fw-bold mb-1"><?= $row['NamaPelanggan']; ?></h5>
    <small class="text-muted">ID: #PLG-<?= $row['PelangganID']; ?></small>

    <div class="mt-3 small">
        <div><i class="fas fa-phone me-2"></i><?= $row['NomorTelepon']; ?></div>
        <div><i class="fas fa-map-marker-alt me-2"></i><?= $row['Alamat']; ?></div>
    </div>

    <div class="mt-4 d-flex gap-2 flex-wrap">
        <a href="histori_belanja.php?id=<?= $row['PelangganID']; ?>" class="btn-aksi">
            <i class="fas fa-search-dollar"></i> Histori
        </a>
        <a href="edit.php?id=<?= $row['PelangganID']; ?>" class="btn-aksi">
            <i class="fas fa-edit"></i> Edit
        </a>
        <?php if($_SESSION['role']=='admin'): ?>
        <button onclick="hapus(<?= $row['PelangganID']; ?>)" class="btn-aksi" style="background:#b94a48">
            <i class="fas fa-trash"></i> Hapus
        </button>
        <?php endif; ?>
    </div>
</div>
<?php } } else { ?>
<div class="text-center text-muted py-5">
    <i class="fas fa-inbox fa-3x mb-3"></i><br>
    Belum ada data pelanggan.
</div>
<?php } ?>
</div>

</div>

<script>
function hapus(id){
Swal.fire({
title:'Hapus pelanggan?',
text:'Data tidak bisa dikembalikan',
icon:'warning',
showCancelButton:true,
confirmButtonText:'Hapus'
}).then((r)=>{
if(r.isConfirmed){
window.location='hapus.php?id='+id;
}
});
}
</script>

</body>
</html>
