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
<title>Tambah Produk - Kasir CHAERIN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root{
    --primary:#A87676;
    --secondary:#CA8787;
    --accent:#E1ACAC;
    --bg:#FFD0D0;
    --dark:#5c3b3b;
    --gradient:linear-gradient(135deg,var(--primary),var(--secondary));
}

body{
    background:var(--bg);
    font-family:'Plus Jakarta Sans',sans-serif;
}

.page-wrapper{
    margin-left:260px;
    padding:40px;
}

.form-card{
    background:#fff;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    overflow:hidden;
}

.form-header{
    background:var(--gradient);
    color:#fff;
    padding:30px;
}

.form-header h3{
    margin:0;
    font-weight:700;
}

.form-body{
    padding:35px;
}

.form-label{
    font-weight:600;
    color:var(--primary);
    font-size:0.85rem;
    margin-bottom:6px;
}

.form-control{
    border-radius:12px;
    padding:12px;
    border:1px solid #f1c5c5;
}

.form-control:focus{
    border-color:var(--secondary);
    box-shadow:0 0 0 3px rgba(202,135,135,0.2);
}

.btn-simpan{
    background:var(--gradient);
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:bold;
    color:#fff;
    transition:.3s;
}

.btn-simpan:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(168,118,118,0.4);
}

.btn-kembali{
    background:var(--accent);
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:bold;
    color:var(--dark);
}
</style>
</head>

<body>
<?php include '../../template/sidebar.php'; ?>

<div class="page-wrapper">
    <div class="container-fluid">

        <div class="form-card">
            <div class="form-header">
                <h3><i class="fas fa-box-open me-2"></i>Tambah Produk Baru</h3>
                <small>Lengkapi detail produk untuk inventaris toko</small>
            </div>

            <div class="form-body">
                <form id="formTambah" action="proses_tambah.php" method="POST">
                    
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="NamaProduk" class="form-control" placeholder="Masukkan nama produk..." required>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Harga Jual</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="Harga" class="form-control" min="0" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Stok Awal</label>
                            <input type="number" name="Stok" class="form-control" min="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 d-grid">
                            <button type="button" onclick="confirmAdd()" class="btn-simpan">
                                <i class="fas fa-check-circle me-2"></i>Simpan Produk
                            </button>
                        </div>
                        <div class="col-md-6 d-grid">
                            <a href="index.php" class="btn-kembali text-center text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<script>
function confirmAdd() {
    const form = document.getElementById('formTambah');
    const nama = form.NamaProduk.value;
    const harga = form.Harga.value;
    const stok = form.Stok.value;

    if(!nama || !harga || !stok){
        Swal.fire('Ups!','Semua kolom wajib diisi.','warning');
        return;
    }

    Swal.fire({
        title: 'Tambah Produk?',
        text: "Produk akan disimpan ke database",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#A87676',
        cancelButtonColor: '#E1ACAC',
        confirmButtonText: 'Ya, Simpan!'
    }).then((result)=>{
        if(result.isConfirmed){
            form.submit();
        }
    });
}
</script>

</body>
</html>
