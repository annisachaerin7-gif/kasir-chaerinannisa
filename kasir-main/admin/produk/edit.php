<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM produk WHERE ProdukID='$id'");
$d = mysqli_fetch_array($data);

// Jika ID tidak ditemukan
if (!$d) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Kasir CHAERIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
:root {
    --primary-dark: #A87676;    /* tombol utama / dark */
    --primary: #CA8787;         /* gradient utama */
    --accent: #E1ACAC;          /* border / highlight */
    --bg-light: #FFD0D0;        /* background cerah */
    --text-dark: #5A3E36;       /* teks utama */
    --glass-bg: rgba(255,255,255,0.85);
    --glass-border: rgba(202,135,135,0.5);
}

/* BODY & BACKGROUND */
body {
    background: linear-gradient(135deg, var(--bg-light) 0%, var(--accent) 70%);
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    color: var(--text-dark);
    position: relative;
}

/* Dot Pattern Background */
body::before {
    content: "";
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background-image: radial-gradient(var(--accent) 0.5px, transparent 0.5px);
    background-size: 20px 20px;
    opacity: 0.05;
    z-index: -1;
}

/* GLASS CARD */
.glass-card {
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 24px;
    border: 1px solid var(--glass-border);
    box-shadow: 0 20px 40px rgba(168,118,118,0.15);
}

/* FORM LABELS */
.form-label {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    font-weight: 600;
}

/* INPUT FIELDS */
.form-control-custom {
    background: rgba(255, 255, 255, 0.6);
    border: 1px solid var(--accent);
    border-radius: 12px;
    padding: 0.75rem 1rem;
    font-weight: 600;
    transition: all 0.3s;
    color: var(--text-dark);
}
.form-control-custom:focus {
    background: #fff;
    box-shadow: 0 0 0 4px rgba(202,135,135,0.2);
    border-color: var(--primary);
}

/* INPUT GROUP TEXT */
.input-group-text-custom {
    background: rgba(255,255,255,0.5);
    border: 1px solid var(--accent);
    border-radius: 12px 0 0 12px;
    color: var(--primary);
    font-weight: bold;
}

/* BUTTONS */
.btn-update {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    border: none;
    border-radius: 12px;
    padding: 0.8rem;
    color: white;
    font-weight: 700;
    transition: all 0.3s;
}
.btn-update:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(168,118,118,0.3);
    filter: brightness(1.1);
}

/* BADGES & HIGHLIGHT */
.badge {
    background-color: var(--bg-light);
    color: var(--text-dark);
    font-weight: bold;
}

/* ICONS IN INPUT */
.input-group-text {
    background: var(--glass-bg);
    border: 1px solid var(--accent);
    color: var(--primary);
}

/* TEXT COLORS */
.text-dark-custom {
    color: var(--text-dark) !important;
}
</style>

</head>
<body>

<div class="d-flex">
    <?php include '../../template/sidebar.php'; ?>

    <div class="container-fluid p-4">
        <div class="col-md-6 mx-auto mt-4">
            
            <a href="index.php" class="text-decoration-none text-muted small fw-bold mb-3 d-inline-block">
                <i class="fas fa-chevron-left me-1"></i> KEMBALI KE DAFTAR PRODUK
            </a>

            <div class="glass-card overflow-hidden">
                <div style="height: 6px; background: linear-gradient(to right, var(--primary-color), var(--secondary-color));"></div>
                
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h4 class="fw-extrabold text-dark-custom mb-1">Edit Produk</h4>
                        <p class="text-muted small">ID Produk: <span class="badge bg-light" style="color: var(--dark-color);">PRD-<?= $d['ProdukID']; ?></span></p>
                    </div>

                    <form id="formEdit" action="proses_edit.php" method="POST">
                        <input type="hidden" name="ProdukID" value="<?= $d['ProdukID']; ?>">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fas fa-tag text-muted"></i></span>
                                <input type="text" name="NamaProduk" class="form-control form-control-custom border-start-0 rounded-end-custom" 
                                       placeholder="Contoh: Kopi Susu Gula Aren" value="<?= $d['NamaProduk']; ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-7 mb-4">
                                <label class="form-label fw-bold">Harga Jual</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-custom">Rp</span>
                                    <input type="number" name="Harga" class="form-control form-control-custom rounded-end-custom" 
                                           value="<?= $d['Harga']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-5 mb-4">
                                <label class="form-label fw-bold">Stok Barang</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fas fa-cubes text-muted"></i></span>
                                    <input type="number" name="Stok" class="form-control form-control-custom border-start-0 rounded-end-custom" 
                                           value="<?= $d['Stok']; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-2">
                            <button type="button" onclick="confirmEdit()" class="btn text-white fw-bold btn-update py-3">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="index.php" class="btn btn-link text-muted text-decoration-none small fw-bold mt-2">Batalkan Perubahan</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="text-muted" style="font-size: 0.75rem;">
                    Pastikan data harga dan stok sudah sesuai sebelum menekan tombol update.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function confirmEdit() {
    Swal.fire({
        title: 'Konfirmasi Update',
        text: "Perubahan data produk akan langsung diterapkan di sistem",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1C4D8D',
        cancelButtonColor: '#cbd5e1',
        confirmButtonText: 'Ya, Simpan!',
        cancelButtonText: 'Batal',
        borderRadius: '15px'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formEdit').submit();
        }
    })
}
</script>
</body>
</html>