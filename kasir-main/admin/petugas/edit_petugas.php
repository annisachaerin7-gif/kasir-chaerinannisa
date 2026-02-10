<?php 
session_start();
include '../../main/connect.php';
if($_SESSION['status'] != "login") header("location:../../auth/login.php");

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM user WHERE UserID='$id'");
$d = mysqli_fetch_array($data);
if(!$d) header("location:index.php");

if(isset($_POST['update'])){
    $username = mysqli_real_escape_string($conn,$_POST['username']);
    $role = $_POST['role'];
    $password = $_POST['password'];

    if($password==""){
        mysqli_query($conn,"UPDATE user SET Username='$username', Role='$role' WHERE UserID='$id'");
    }else{
        mysqli_query($conn,"UPDATE user SET Username='$username', Role='$role', Password='$password' WHERE UserID='$id'");
    }
    header("location:index.php?pesan=sukses");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User - Kasir CHAERIN</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
    --primary:#A87676;
    --secondary:#CA8787;
    --accent:#E1ACAC;
    --bg:#FFD0D0;
    --card:#FFF2EB;
    --text:#5A3E36;
}

/* LAYOUT IKUT SIDEBAR */
.page-wrapper{
    margin-left:260px;
    padding:35px;
    transition:.4s;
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
    background:var(--card);
    border:none;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* FORM */
.form-label{
    font-size:.75rem;
    font-weight:700;
    letter-spacing:1px;
    color:#7A5B4B;
}
.form-control, .form-select{
    border-radius:12px;
    border:1px solid var(--accent);
    padding:.65rem .9rem;
}
.form-control:focus, .form-select:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 .15rem rgba(168,118,118,.25);
}

/* BUTTON */
.btn-save{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    border:none;
    border-radius:12px;
    color:#fff;
    padding:.7rem;
}
.btn-save:hover{ opacity:.9; }

.btn-cancel{
    color:#7A5B4B;
    text-decoration:none;
}
.btn-cancel:hover{ color:var(--primary); }
</style>
</head>

<body>

<?php include '../../template/sidebar.php'; ?>

<div class="page-wrapper">
<div class="container-fluid">

    <a href="index.php" class="btn-cancel small fw-bold mb-3 d-inline-block">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>

    <div class="row justify-content-center">
        <div class="col-lg-5">

            <div class="card">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-1">Edit User</h4>
                        <small class="text-muted">Perbarui akun & hak akses</small>
                    </div>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">USERNAME</label>
                            <input type="text" name="username" class="form-control"
                                   value="<?= $d['Username']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">HAK AKSES</label>
                            <select name="role" class="form-select">
                                <option value="admin" <?= $d['Role']=='admin'?'selected':''; ?>>Admin</option>
                                <option value="petugas" <?= $d['Role']=='petugas'?'selected':''; ?>>Petugas</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">PASSWORD BARU</label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Kosongkan jika tidak diubah">
                            <small class="text-danger">* opsional</small>
                        </div>

                        <div class="d-grid">
                            <button name="update" class="btn btn-save fw-bold">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="index.php" class="btn-cancel text-center mt-3 small">
                                Batal
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
</div>

</body>
</html>
