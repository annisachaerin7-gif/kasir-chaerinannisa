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

    $query = mysqli_query($conn, "UPDATE pelanggan SET NamaPelanggan='$nama', Alamat='$alamat', NomorTelepon='$telp' WHERE PelangganID='$id'");
    
    if($query) {
        $update_success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan - Kasir CHAERIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-dark: #A87676;    /* tombol / header dark */
            --primary: #CA8787;         /* tombol hover / gradient */
            --accent: #E1ACAC;          /* border / highlight */
            --bg-light: #FFD0D0;        /* background cerah */
            --text-dark: #5A3E36;       /* teks utama */
        }

        body {
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--accent) 70%);
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            top:0; left:0; width:100%; height:100%;
            background-image: radial-gradient(var(--accent) 0.5px, transparent 0.5px);
            background-size: 20px 20px;
            opacity: 0.05;
            z-index: -1;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(168,118,118,0.15);
            border: 1px solid var(--accent);
            background: rgba(255,255,255,0.85);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 20px 20px 0 0;
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            border-radius: 12px;
            border: 1px solid var(--accent);
            background: rgba(255,255,255,0.6);
            color: var(--text-dark);
            font-weight: 600;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(202,135,135,0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border: none;
            font-weight: 700;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(168,118,118,0.3);
        }

        .btn-light {
            background: var(--bg-light);
            color: var(--text-dark);
            font-weight: 600;
            border: 1px solid var(--accent);
        }

        .btn-light:hover {
            background: var(--accent);
            color: var(--text-dark);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <i class="fas fa-user-edit me-2"></i>Edit Data Pelanggan
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">NAMA PELANGGAN</label>
                            <input type="text" name="NamaPelanggan" class="form-control" value="<?= $data['NamaPelanggan']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NOMOR TELEPON</label>
                            <input type="text" name="NomorTelepon" class="form-control" value="<?= $data['NomorTelepon']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ALAMAT</label>
                            <textarea name="Alamat" class="form-control" rows="3" required><?= $data['Alamat']; ?></textarea>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <a href="index.php" class="btn btn-light px-4">Batal</a>
                            <button type="submit" name="update" class="btn btn-primary px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="text-muted" style="font-size: 0.75rem;">
                    Pastikan data sudah benar sebelum menekan tombol update.
                </p>
            </div>
        </div>
    </div>
</div>

<?php if($update_success): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data pelanggan telah diperbarui.',
    showConfirmButton: false,
    timer: 2000
}).then(() => {
    window.location.href = 'index.php';
});
</script>
<?php endif; ?>

</body>
</html>
