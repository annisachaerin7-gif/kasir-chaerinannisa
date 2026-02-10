<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

// Logika Filter Tanggal
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - Kasir CHAERIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
:root {
    --primary-color: #A87676;   /* Utama — sidebar, tombol */
    --secondary-color: #CA8787; /* Hover / elemen sekunder */
    --accent-color: #E1ACAC;    /* Badge / highlight */
    --bg-color: #FFD0D0;        /* Latar belakang utama */
    --card-bg: #FFF2EB;         /* Card / container */
    --text-dark: #5A3E36;       /* Warna teks utama */
    --text-muted: #7A5B4B;      /* Teks sekunder */
    --shadow-color: rgba(0, 0, 0, 0.1);
}

/* BODY */
body {
    background-color: var(--bg-color);
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: var(--text-dark);
    min-height: 100vh;
    margin: 0;
}

/* SIDEBAR */
.sidebar {
    background-color: var(--primary-color);
    min-height: 100vh;
    color: var(--text-dark);
}
.sidebar a {
    color: var(--text-dark);
    text-decoration: none;
    display: block;
    padding: 10px 15px;
    margin: 5px 0;
    transition: 0.3s;
}
.sidebar a:hover {
    background-color: var(--secondary-color);
    border-radius: 8px;
}

/* CARDS */
.glass-card {
    background: var(--card-bg);
    border-radius: 16px;
    padding: 20px;
    transition: 0.3s;
    box-shadow: 0 8px 20px var(--shadow-color);
}
.glass-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px var(--shadow-color);
}

/* ICON BOX */
.icon-box {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: var(--text-dark);
}
.gradient-blue { background: linear-gradient(135deg, #E1ACAC, #A87676); }
.gradient-green { background: linear-gradient(135deg, #FFD0D0, #E1ACAC); }
.gradient-orange { background: linear-gradient(135deg, #FFF2EB, #FFD0D0); }

/* HEADER PROFILE */
header .glass-card {
    padding: 10px 15px;
}

/* TABLES */
.table-glass-container {
    background: var(--card-bg);
    border-radius: 16px;
    box-shadow: 0 8px 20px var(--shadow-color);
    overflow: hidden;
}
table.table-hover tbody tr:hover {
    background-color: var(--secondary-color);
}

/* QUICK ACCESS */
.btn-quick {
    background: var(--card-bg);
    border-radius: 12px;
    padding: 18px;
    text-align: center;
    transition: 0.3s;
    color: var(--text-dark);
}
.btn-quick:hover {
    background: var(--primary-color);
    color: var(--text-dark) !important;
    transform: translateY(-3px);
}

/* BADGE */
.badge-primary-custom {
    background-color: var(--accent-color);
    color: var(--primary-color);
}

/* TYPOGRAPHY */
h3, h5 {
    color: var(--text-dark);
}
.text-muted {
    color: var(--text-muted) !important;
}

/* BUTTONS */
.btn, .btn-primary {
    border-radius: 12px;
    transition: 0.3s;
}
.btn:hover, .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px var(--shadow-color);
}

/* LOGIN & FORM */
.login-card {
    background: var(--card-bg);
    border-radius: 24px;
    box-shadow: 0 20px 50px var(--shadow-color);
    width: 100%;
    max-width: 420px;
    padding: 3rem 2.5rem;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.login-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px var(--shadow-color);
}

.brand-logo {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #E1ACAC, #A87676);
    color: var(--text-dark);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    transform: rotate(-10deg);
    box-shadow: 0 8px 25px var(--shadow-color);
}
.brand-title {
    font-weight: 800;
    color: var(--text-dark);
    letter-spacing: -1px;
    margin-bottom: 0.5rem;
}
.brand-subtitle {
    color: var(--text-muted);
    font-size: 0.9rem;
}

/* INPUT FIELDS */
.input-group {
    background: var(--card-bg);
    border-radius: 12px;
    border: 1.5px solid var(--accent-color);
    transition: border 0.3s, box-shadow 0.3s;
}
.input-group:focus-within {
    border-color: var(--primary-color);
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
.input-group-text {
    background: transparent;
    border: none;
    color: var(--text-dark);
    padding-left: 1rem;
}
.form-control {
    border: none;
    padding: 14px 15px;
    font-weight: 500;
    background: transparent;
    color: var(--text-dark);
}
.form-control::placeholder {
    color: var(--text-muted);
}

/* LOGIN BUTTON */
.btn-login {
    background: linear-gradient(135deg, #A87676, #CA8787);
    border: none;
    border-radius: 12px;
    padding: 14px;
    font-weight: 800;
    color: var(--text-dark);
    margin-top: 1rem;
    transition: 0.3s;
}
.btn-login:hover {
    background: linear-gradient(135deg, #E1ACAC, #FFD0D0);
    transform: translateY(-2px);
    box-shadow: 0 12px 25px var(--shadow-color);
}

/* ALERT */
.alert-gagal {
    background: #FFD0D0;
    color: var(--text-dark);
    border: 1px solid #E1ACAC;
    border-radius: 12px;
    text-align: center;
}
</style>

</head>
<body>
    <div class="d-flex">
        <div class="no-print sidebar-wrapper">
            <?php include '../../template/sidebar.php'; ?>
        </div>
        
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                <div>
                    <h3 class="fw-bold mb-0 text-dark-custom">Laporan Penjualan</h3>
                    <p class="text-muted small mb-0">Pantau performa bisnis dan cetak arsip</p>
                </div>
                <button
  type="button"
  class="btn fw-bold px-4 py-2 shadow-sm"
  style="
    border-radius: 12px;
    background-color: #F5AFAF;
    color: #F9DFDF;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  "
  onclick="window.print()"
>
  <i class="fas fa-print text-warning"></i>
  Cetak Laporan
</button>

            </div>

            <div class="glass-card mb-4 no-print">
                <div class="card-body p-4">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted uppercase">Dari Tanggal</label>
                            <input type="date" name="tgl_mulai" class="form-control form-control-custom" value="<?= $tgl_mulai ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted uppercase">Sampai Tanggal</label>
                            <input type="date" name="tgl_selesai" class="form-control form-control-custom" value="<?= $tgl_selesai ?>">
                        </div>
                        <div class="col-md-6 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1 fw-bold btn-filter-custom" style="border-radius: 12px;">
                                <i class="fas fa-filter me-2"></i>Terapkan Filter
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary px-4 fw-bold transition-all" style="border-radius: 12px; border-color: var(--secondary-color); color: var(--secondary-color);">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mb-4">
                <?php 
                $where = "";
                if($tgl_mulai != '' && $tgl_selesai != '') {
                    $where = " WHERE TanggalPenjualan BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'";
                }
                $summary = mysqli_query($conn, "SELECT SUM(TotalHarga) as total, COUNT(*) as jml FROM penjualan $where");
                $ds = mysqli_fetch_assoc($summary);
                ?>
                <div class="col-md-6 mb-3">
                    <div class="stat-card glass-card p-4 border-start border-success-custom border-5">
                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted fw-bold d-block mb-1">TOTAL OMSET</small>
                                <h2 class="fw-bold text-success m-0">Rp <?= number_format($ds['total'] ?? 0, 0, ',', '.'); ?></h2>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-wallet fa-lg text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="stat-card glass-card p-4 border-start border-primary-custom border-5">
                        <div class="d-flex justify-content-between">
                            <div>
                                <small class="text-muted fw-bold d-block mb-1">VOLUME TRANSAKSI</small>
                                <h2 class="fw-bold text-primary-custom m-0"><?= $ds['jml']; ?> <span class="small fw-normal">Selesai</span></h2>
                            </div>
                            <div class="bg-primary-light p-3 rounded-circle">
                                <i class="fas fa-shopping-cart fa-lg text-primary-custom"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card report-main">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="text-center mb-5 d-none d-print-block">
                        <h1 class="fw-bold m-0 text-dark-custom">LAPORAN PENJUALAN</h1>
                        <h4 class="fw-light text-primary-custom">KASIR CHAERIN SYSTEM</h4>
                        <div class="mt-3 mx-auto" style="width: 100px; height: 3px; background: var(--primary-gradient);"></div>
                        <?php if($tgl_mulai != ''): ?>
                            <p class="mt-3 mb-0 fw-bold">Periode: <?= date('d M Y', strtotime($tgl_mulai)) ?> — <?= date('d M Y', strtotime($tgl_selesai)) ?></p>
                        <?php else: ?>
                            <p class="mt-3 mb-0 fw-bold">Periode: Semua Waktu</p>
                        <?php endif; ?>
                        <small class="text-muted">Generate Date: <?= date('d/m/Y H:i'); ?></small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-white">
                                <tr class="text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">
                                    <th class="py-3">NO</th>
                                    <th class="py-3">TANGGAL</th>
                                    <th class="py-3">NAMA PELANGGAN</th>
                                    <th class="py-3 text-end">TOTAL BAYAR</th>
                                    <th class="no-print text-center py-3">DETAIL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM penjualan 
                                         JOIN pelanggan ON penjualan.PelangganID = pelanggan.PelangganID 
                                         $where ORDER BY TanggalPenjualan DESC");
                                
                                if(mysqli_num_rows($query) == 0) {
                                    echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Tidak ada data transaksi ditemukan.</td></tr>";
                                }

                                while($d = mysqli_fetch_array($query)){
                                ?>
                                <tr class="border-bottom border-light">
                                    <td class="fw-bold text-muted small"><?= str_pad($no++, 2, "0", STR_PAD_LEFT); ?></td>
                                    <td>
                                        <div class="fw-bold text-dark-custom" style="font-size: 0.9rem;"><?= date('d M Y', strtotime($d['TanggalPenjualan'])); ?></div>
                                        <small class="text-muted" style="font-size: 0.7rem;"><?= date('H:i', strtotime($d['TanggalPenjualan'])); ?> WIB</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                <i class="fas fa-user-circle text-muted"></i>
                                            </div>
                                            <span class="fw-600"><?= $d['NamaPelanggan']; ?></span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-bold text-dark-custom">Rp <?= number_format($d['TotalHarga'], 0, ',', '.'); ?></span>
                                    </td>
                                    <td class="no-print text-center">
                                        <a href="detail.php?id=<?= $d['PenjualanID']; ?>" class="btn btn-sm btn-light border shadow-sm px-3 transition-all" style="border-radius: 8px; border-color: var(--accent-color) !important;">
                                            <i class="fas fa-search-dollar me-1"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-none d-print-block mt-5">
                        <div class="row">
                            <div class="col-8"></div>
                            <div class="col-4 text-center">
                                <p class="mb-5">Dicetak Oleh,</p>
                                <br><br>
                                <h6 class="fw-bold border-top border-dark d-inline-block pt-2 px-4"><?= $_SESSION['Username'] ?? 'Administrator'; ?></h6>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>