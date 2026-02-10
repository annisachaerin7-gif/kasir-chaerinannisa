<?php 
session_start();
include '../../main/connect.php';

if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM pelanggan WHERE PelangganID='$id'"));

$update_success = false;

if(isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['NamaPelanggan']);
    $alamat = mysqli_real_escape_string($conn, $_POST['Alamat']);
    $telp = mysqli_real_escape_string($conn, $_POST['NomorTelepon']);

    $query = mysqli_query($conn, "UPDATE pelanggan SET 
                NamaPelanggan='$nama', 
                Alamat='$alamat', 
                NomorTelepon='$telp' 
                WHERE PelangganID='$id'");
    
    if($query) $update_success = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan - Kasir Chaerin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        /* === SUPAYA TIDAK TERHIMPIT SIDEBAR === */
        .main-content{
            margin-left:260px;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px 20px;
        }

        .form-card{
            width:100%;
            max-width:550px;
            border:none;
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,0.15);
        }

        .form-header{
            background:linear-gradient(135deg,var(--c1),var(--c2));
            color:white;
            padding:20px 25px;
            font-weight:600;
            font-size:18px;
        }

        .form-control{
            border-radius:10px;
            border:1px solid var(--c2);
        }

        .form-control:focus{
            border-color:var(--c1);
            box-shadow:0 0 0 0.2rem rgba(168,118,118,0.25);
        }

        .btn-save{
            background:var(--c1);
            color:white;
            border:none;
            border-radius:25px;
            padding:8px 25px;
        }

        .btn-cancel{
            border:2px solid var(--c2);
            border-radius:25px;
            padding:8px 25px;
            color:var(--c1);
            background:white;
        }
    </style>
</head>
<body>

<?php include '../../template/sidebar.php'; ?>

<div class="main-content">
    <div class="card form-card">

        <div class="form-header">
            Edit Data Pelanggan
        </div>

        <div class="card-body bg-white p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="fw-bold small">Nama Pelanggan</label>
                    <input type="text" name="NamaPelanggan" class="form-control"
                           value="<?= $data['NamaPelanggan']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold small">Nomor Telepon</label>
                    <input type="text" name="NomorTelepon" class="form-control"
                           value="<?= $data['NomorTelepon']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="fw-bold small">Alamat</label>
                    <textarea name="Alamat" class="form-control" rows="3" required><?= $data['Alamat']; ?></textarea>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php" class="btn btn-cancel">Batal</a>
                    <button type="submit" name="update" class="btn btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if($update_success): ?>
<script>
Swal.fire({
    icon:'success',
    title:'Berhasil',
    text:'Data pelanggan berhasil diperbarui',
    showConfirmButton:false,
    timer:1800
}).then(()=>{
    window.location='index.php';
});
</script>
<?php endif; ?>

</body>
</html>
