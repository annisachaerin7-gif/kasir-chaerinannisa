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
<title>Data Pelanggan - Kasir CHAERIN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root{
    --primary:#A87676;
    --secondary:#CA8787;
    --accent:#E1ACAC;
    --bg:#FFD0D0;
    --card:#ffffff;
    --text:#5A3E36;
}

/* WAJIB AGAR TIDAK TERHIMPIT */
.page-wrapper{
    margin-left:260px;
    padding:30px 35px;
    transition:.4s ease;
}
.sidebar-custom.collapsed ~ .page-wrapper{
    margin-left:85px;
}

/* BODY */
body{
    background: var(--bg);
    font-family: 'Segoe UI', sans-serif;
    color: var(--text);
}

/* CARD */
.card{
    border:none;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

/* TABLE */
.table thead{
    background: var(--accent);
}
.table-hover tbody tr:hover{
    background:#fff3f3;
}

/* BUTTON */
.btn-edit{
    background: var(--secondary);
    color:white;
    border-radius:8px;
}
.btn-edit:hover{ background: var(--primary); }

.btn-delete{
    background: var(--primary);
    color:white;
    border-radius:8px;
}

.btn-histori{
    border:2px solid var(--primary);
    color:var(--primary);
    border-radius:20px;
    padding:4px 14px;
}
.btn-histori:hover{
    background:var(--primary);
    color:white;
}

/* TITLE */
.page-title{
    font-weight:700;
    color:var(--primary);
}
</style>
</head>

<body>

<?php include '../../template/sidebar.php'; ?>

<div class="page-wrapper">
<div class="container-fluid">

    <h3 class="page-title mb-4">
        <i class="fas fa-users me-2"></i>Data Pelanggan
    </h3>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th class="text-center">Histori</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY NamaPelanggan ASC");

                    if(mysqli_num_rows($query) > 0){
                        while($row = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td class="ps-4"><?= $no++; ?></td>
                        <td>
                            <b><?= $row['NamaPelanggan']; ?></b><br>
                            <small>ID: PLG-<?= $row['PelangganID']; ?></small>
                        </td>
                        <td><?= $row['NomorTelepon']; ?></td>
                        <td><?= $row['Alamat']; ?></td>
                        <td class="text-center">
                            <a href="histori_belanja.php?id=<?= $row['PelangganID']; ?>" class="btn-histori">
                                Histori
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['PelangganID']; ?>" class="btn btn-edit btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="hapus(<?= $row['PelangganID']; ?>)" class="btn btn-delete btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php } } else { ?>
                    <tr>
                        <td colspan="6" class="text-center p-5">
                            Belum ada data pelanggan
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
function hapus(id){
    Swal.fire({
        title: 'Hapus pelanggan?',
        text: 'Data tidak bisa dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#A87676',
        cancelButtonColor: '#CA8787',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result)=>{
        if(result.isConfirmed){
            window.location.href = "hapus.php?id="+id;
        }
    })
}
</script>

</body>
</html>
