<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");
$current_dir = 'transaksi'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Penjualan - Kasir Chaerin</title>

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

body{margin:0;background:var(--bg);font-family:'Segoe UI',sans-serif;color:var(--text);}

/* ==== ANTI KETIMPA SIDEBAR ==== */
.page-content{padding:35px;}
@media (min-width:768px){
    .page-content{margin-left:260px;}
    .sidebar-spacer.collapsed ~ .page-content{margin-left:85px;}
}

/* ==== CARD ==== */
.card-soft{
    background:var(--card);
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* ==== PRODUK ==== */
.produk-item{cursor:pointer;transition:.3s;}
.produk-item:hover{transform:translateY(-6px);}

/* ==== KERANJANG ==== */
.keranjang-box{position:sticky;top:25px;height:88vh;display:flex;flex-direction:column;}
.table-area{flex:1;overflow:auto;}

/* ==== INPUT ==== */
.form-control-custom{
    border-radius:12px;
    border:1.5px solid var(--accent);
}
.btn-primary{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    border:none;
}
.total-box{
    background:linear-gradient(135deg,var(--accent),white);
    border-radius:14px;
    padding:15px;
}
</style>
</head>

<body>
<?php include '../../template/sidebar.php'; ?>

<div class="page-content">

<div class="row g-4">

<!-- PRODUK -->
<div class="col-lg-7">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold">Pilih Produk</h4>
            <small>Klik produk untuk tambah ke keranjang</small>
        </div>
        <input type="text" id="searchInput" class="form-control form-control-custom w-50" placeholder="Cari produk..." onkeyup="cariProduk()">
    </div>

    <div class="row g-3" style="max-height:80vh;overflow:auto;">
    <?php 
    $sql = mysqli_query($conn, "SELECT * FROM produk WHERE Stok > 0 ORDER BY NamaProduk ASC");
    while($p = mysqli_fetch_array($sql)){
    ?>
        <div class="col-md-4">
            <div class="card card-soft produk-item h-100"
            onclick="tambahItem('<?= $p['ProdukID'] ?>','<?= $p['NamaProduk'] ?>','<?= $p['Harga'] ?>','<?= $p['Stok'] ?>')">
                <div class="card-body">
                    <span class="badge bg-light text-dark mb-2">#<?= $p['ProdukID'] ?></span>
                    <h6 class="fw-bold text-truncate"><?= $p['NamaProduk'] ?></h6>
                    <h5 class="fw-bold text-primary">Rp <?= number_format($p['Harga'],0,',','.') ?></h5>
                    <small>Stok: <?= $p['Stok'] ?></small>
                </div>
            </div>
        </div>
    <?php } ?>
    </div>
</div>

<!-- KERANJANG -->
<div class="col-lg-5">
    <div class="card-soft keranjang-box p-3">

        <h5 class="fw-bold mb-3">Keranjang Belanja</h5>

        <form action="proses_simpan.php" method="POST" id="formTransaksi">

            <input type="text" name="NamaPelanggan" class="form-control form-control-custom mb-2" placeholder="Nama Pelanggan" required>
            <div class="row g-2 mb-2">
                <div class="col">
                    <input type="text" name="NomorTelepon" class="form-control form-control-custom" placeholder="No Telp" required>
                </div>
                <div class="col">
                    <input type="text" name="Alamat" class="form-control form-control-custom" placeholder="Alamat" required>
                </div>
            </div>

            <div class="table-area">
                <table class="table table-borderless align-middle small" id="tabelPesanan">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th width="70">Qty</th>
                            <th class="text-end">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <div class="total-box mt-2">
                <div class="d-flex justify-content-between">
                    <b>Total</b>
                    <h5 id="totalHarga">Rp 0</h5>
                </div>

                <input type="number" id="uangBayar" name="Bayar" class="form-control form-control-custom mt-2" placeholder="Uang bayar..." oninput="hitungKembalian()">

                <div class="d-flex justify-content-between mt-2">
                    <small>Kembalian</small>
                    <b id="textKembalian">Rp 0</b>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3 py-2 fw-bold" id="btnBayar" disabled>
                PROSES TRANSAKSI
            </button>

        </form>
    </div>
</div>

</div>
</div>

<!-- JS TETAP -->
<script>
// JS kamu tidak diubah
let items = [];
function tambahItem(id,nama,harga,stokMax){
    let index=items.findIndex(i=>i.id===id);
    if(index!==-1){
        if(items[index].qty<stokMax)items[index].qty++;
        else Swal.fire({icon:'error',title:'Stok Terbatas'});
    } else items.push({id,nama,harga:parseInt(harga),qty:1});
    renderTabel();
}
function hapusItem(i){items.splice(i,1);renderTabel();}
function hitungKembalian(){
    let total=items.reduce((s,i)=>s+(i.qty*i.harga),0);
    let bayar=document.getElementById('uangBayar').value;
    let k=bayar-total;
    document.getElementById('textKembalian').innerText='Rp '+(k>=0?k.toLocaleString('id-ID'):0);
    document.getElementById('btnBayar').disabled=(items.length===0||k<0||bayar==="");
}
function renderTabel(){
    let html='',gt=0;
    items.forEach((it,i)=>{
        let sub=it.qty*it.harga;gt+=sub;
        html+=`<tr>
            <td>${it.nama}<input type="hidden" name="ProdukID[]" value="${it.id}"></td>
            <td><input type="number" name="Jumlah[]" value="${it.qty}" readonly class="form-control form-control-sm"></td>
            <td class="text-end">Rp ${sub.toLocaleString('id-ID')}</td>
            <td><button type="button" onclick="hapusItem(${i})" class="btn btn-sm text-danger">x</button></td>
        </tr>`;
    });
    if(items.length===0) html='<tr><td colspan="4" class="text-center">Keranjang kosong</td></tr>';
    document.querySelector('#tabelPesanan tbody').innerHTML=html;
    document.getElementById('totalHarga').innerText='Rp '+gt.toLocaleString('id-ID');
    hitungKembalian();
}
function cariProduk(){
    let val=document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.col-md-4').forEach(c=>{
        c.style.display=c.innerText.toLowerCase().includes(val)?'':'none';
    });
}
</script>
</body>
</html>
