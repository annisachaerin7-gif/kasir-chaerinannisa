<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$current_dir = 'petugas';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen User - Kasir CHAERIN</title>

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

/* WAJIB untuk mengikuti sidebar */
.page-wrapper{
    margin-left:260px;
    padding:30px 35px;
    transition:.4s ease;
}
.sidebar-custom.collapsed ~ .page-wrapper{
    margin-left:85px;
}

body{
    background:var(--bg);
    font-family:'Segoe UI',sans-serif;
    color:var(--text);
}

/* CARD */
.card{
    border:none;
    border-radius:18px;
    background:var(--card);
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

/* TABLE */
.table thead{
    background:var(--accent);
    font-weight:600;
}
.table-hover tbody tr:hover{
    background:#fff3f3;
}

/* BUTTON */
.btn-add{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#fff;
    border:none;
    border-radius:10px;
    padding:8px 18px;
}
.btn-add:hover{ opacity:.9; }

/* BADGE */
.badge-admin{
    background:#fde2e2;
    color:#b91c1c;
    border:1px solid #fca5a5;
}
.badge-petugas{
    background:#f3e8ff;
    color:#7e22ce;
    border:1px solid #d8b4fe;
}
</style>
</head>

<body>

<?php include '../../template/sidebar.php'; ?>

<div class="page-wrapper">
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Registrasi & User</h3>
            <small class="text-muted">Kelola hak akses petugas dan administrator</small>
        </div>
        <a href="tambah_petugas.php" class="btn-add">
            <i class="fas fa-plus me-2"></i>Tambah User
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Username</th>
                            <th>Hak Akses</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM user ORDER BY Username ASC");
                    while($d = mysqli_fetch_array($query)){
                    ?>
                        <tr>
                            <td class="ps-4"><?= $no++; ?></td>
                            <td class="fw-bold"><?= $d['Username']; ?></td>
                            <td>
                                <?php if($d['Role']=='admin'): ?>
                                    <span class="badge rounded-pill badge-admin px-3 py-2">
                                        <i class="fas fa-unlock-alt me-1"></i>Admin
                                    </span>
                                <?php else: ?>
                                    <span class="badge rounded-pill badge-petugas px-3 py-2">
                                        <i class="fas fa-user-tag me-1"></i>Petugas
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="edit_petugas.php?id=<?= $d['UserID']; ?>" class="btn btn-sm btn-warning me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="confirmDelete(<?= $d['UserID']; ?>)" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</div>

<script>
function confirmDelete(id){
    Swal.fire({
        title: 'Hapus Akses?',
        text: "User ini akan kehilangan akses!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#b91c1c',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result)=>{
        if(result.isConfirmed){
            window.location.href="hapus.php?id="+id;
        }
    })
}
</script>

</body>
</html>
