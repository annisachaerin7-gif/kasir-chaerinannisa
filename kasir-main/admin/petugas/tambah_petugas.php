<?php 
session_start();
include '../../main/connect.php';
// Proteksi halaman
if($_SESSION['status'] != "login") header("location:../../auth/login.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User - Kasir CHAERIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-dark: #A87676;   /* tombol & header dark */
            --primary: #CA8787;        /* tombol hover / gradient */
            --accent: #E1ACAC;         /* border / highlight */
            --bg-light: #FFD0D0;       /* background cerah */
            --text-dark: #5A3E36;      /* teks utama */
        }

        body { 
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--accent) 70%);
            min-height: 100vh;
            color: var(--text-dark); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: radial-gradient(var(--accent) 0.5px, transparent 0.5px);
            background-size: 20px 20px;
            opacity: 0.05;
            z-index: -1;
        }

        .glass-card {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--accent);
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(168,118,118,0.15);
        }

        .form-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-dark);
            font-weight: 700;
        }

        .form-control-custom, .form-select-custom {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid var(--accent);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            transition: all 0.3s;
            color: var(--text-dark);
            font-weight: 600;
        }

        .form-control-custom:focus, .form-select-custom:focus {
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(202,135,135,0.2);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border: none;
            border-radius: 12px;
            padding: 0.8rem;
            font-weight: 700;
            transition: all 0.3s;
            color: white;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(168,118,118,0.3);
            filter: brightness(1.1);
        }

        .btn-cancel-custom {
            color: var(--text-dark);
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-cancel-custom:hover {
            color: var(--primary-dark) !important;
            transform: translateX(-3px);
        }

        .btn-cancel-custom i {
            transition: all 0.3s;
        }

        .btn-cancel-custom:hover i {
            color: #CA8787;
        }

        .input-group-text {
            background: white;
            border: 1px solid var(--accent);
        }

        .bg-primary-light {
            background-color: rgba(168,118,118,0.1) !important;
        }

        .text-primary-custom {
            color: var(--primary-dark) !important;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include '../../template/sidebar.php'; ?>
        
        <div class="container-fluid p-4">
            <div class="col-md-5 mx-auto mt-4">
                
                <a href="index.php" class="text-muted text-decoration-none small fw-bold mb-3 d-inline-block btn-cancel-custom">
                    <i class="fas fa-chevron-left me-1"></i> KEMBALI KE MANAJEMEN USER
                </a>

                <div class="glass-card overflow-hidden">
                    <div style="height: 6px; background: linear-gradient(135deg, var(--primary-dark), var(--primary));"></div>
                    
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-4 text-center">
                            <div class="bg-primary-light d-inline-block p-3 rounded-circle mb-3">
                                <i class="fas fa-user-plus fa-2x text-primary-custom"></i>
                            </div>
                            <h4 class="fw-extrabold mb-1" style="color: var(--text-dark);">Registrasi User</h4>
                            <p class="text-muted small">Buat akun baru untuk akses sistem Kasir Chaerin</p>
                        </div>

                        <form action="proses_tambah.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fas fa-user text-muted"></i></span>
                                    <input type="text" name="Username" class="form-control form-control-custom border-start-0" 
                                           placeholder="Masukkan username..." required style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="Password" class="form-control form-control-custom border-start-0" 
                                           placeholder="Buat password aman..." required style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Role / Level Akses</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0" style="border-radius: 12px 0 0 12px;"><i class="fas fa-id-badge text-muted"></i></span>
                                    <select name="Role" class="form-select form-control-custom border-start-0" required style="border-radius: 0 12px 12px 0;">
                                        <option value="" disabled selected>Pilih hak akses...</option>
                                        <option value="admin">Administrator</option>
                                        <option value="petugas">Petugas Kasir</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-register">
                                    <i class="fas fa-check-circle me-2"></i>Daftarkan Akun
                                </button>
                                
                                <a href="index.php" class="btn btn-link text-decoration-none small fw-bold btn-cancel-custom mt-2">
                                    <i class="fas fa-times me-1"></i> Batal & Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small">
                        <i class="fas fa-shield-alt me-1"></i> Data login disimpan secara terenkripsi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
