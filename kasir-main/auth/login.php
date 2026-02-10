<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Kasir CHAERIN</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">

<style>
:root {
    --primary-color: #A87676;    /* tombol utama, icon */
    --secondary-color: #CA8787;  /* hover tombol */
    --accent-color: #E1ACAC;     /* highlight / badge */
    --dark-color: #5A3E36;       /* teks utama */
    --bg-color: #FFD0D0;         /* latar utama */
    --input-bg: #FFF2EB;          /* background input */
    --input-border: #E1ACAC;
    --shadow-color: rgba(90,62,54,0.15);
}

/* Body */
body {
    background-color: var(--bg-color);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Plus Jakarta Sans', sans-serif;
    margin: 0;
    overflow: hidden;
}

/* Background circles */
.bg-decoration {
    position: absolute;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, var(--primary-color) 0%, var(--secondary-color) 100%);
    filter: blur(120px);
    border-radius: 50%;
    z-index: -1;
    opacity: 0.15;
    animation: float 20s infinite alternate;
}

@keyframes float {
    from { transform: translate(-15%, -15%); }
    to { transform: translate(15%, 15%); }
}

/* Login Card */
.login-card {
    background: var(--input-bg);
    border-radius: 24px;
    box-shadow: 0 25px 60px var(--shadow-color);
    width: 100%;
    max-width: 420px;
    padding: 3rem 2.5rem;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.login-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 35px 70px var(--shadow-color);
}

/* Brand Logo */
.brand-logo {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.brand-logo:hover {
    transform: rotate(-5deg) scale(1.05);
}

/* Brand Text */
.brand-title {
    font-weight: 800;
    color: var(--dark-color);
    letter-spacing: -1px;
    margin-bottom: 0.25rem;
    text-align: center;
}
.brand-subtitle {
    color: var(--secondary-color);
    font-size: 0.9rem;
    text-align: center;
}

/* Labels */
.form-label {
    font-weight: 700;
    font-size: 0.85rem;
    color: var(--primary-color);
    margin-left: 5px;
}

/* Input Group */
.input-group {
    background: var(--input-bg);
    border-radius: 12px;
    overflow: hidden;
    border: 1.5px solid var(--input-border);
    transition: border 0.3s, box-shadow 0.3s;
}

.input-group:focus-within {
    border-color: var(--primary-color);
    box-shadow: 0 0 15px rgba(168,118,118,0.2);
}

.input-group-text {
    background: transparent;
    border: none;
    color: var(--secondary-color);
    padding-left: 1rem;
    font-size: 1.1rem;
}

.form-control {
    border: none;
    padding: 14px 15px;
    font-weight: 500;
    background: transparent;
    color: var(--dark-color);
}

.form-control:focus {
    box-shadow: none;
}

.form-control::placeholder {
    color: #bfa5a5;
}

/* Button */
.btn-login {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
    border-radius: 12px;
    padding: 14px;
    font-weight: 800;
    color: white;
    letter-spacing: 1px;
    margin-top: 1rem;
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(168,118,118,0.3);
    background: linear-gradient(135deg, var(--dark-color), var(--primary-color));
}

/* Alert */
.alert-gagal {
    background: #ffe4e6;
    color: #b91c1c;
    border: 1px solid #fbcfe8;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 600;
    text-align: center;
}

/* Toggle password */
.toggle-password {
    cursor: pointer;
    padding-right: 1rem;
    color: var(--secondary-color);
    display: flex;
    align-items: center;
}

.toggle-password:hover {
    color: var(--primary-color);
}

/* Footer */
.footer-text {
    font-size: 10px;
    font-weight: 700;
    color: var(--secondary-color);
    letter-spacing: 2px;
    text-transform: uppercase;
    opacity: 0.6;
    text-align: center;
    margin-top: 2rem;
}
</style>
</head>
<body>

<div class="bg-decoration"></div>

<div class="container d-flex justify-content-center p-3">
    <div class="login-card">
        <div class="brand-logo">
           <i class="fa-solid fa-calculator"></i>
        </div>

        <div class="mb-4">
            <h2 class="brand-title">KASIR CHAERIN</h2>
        </div>

        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
        <div class="alert alert-gagal text-center py-2 mb-4">
            <i class="fas fa-circle-exclamation me-2"></i> Username / Password Salah!
        </div>
        <?php endif; ?>

        <form action="auth.php" method="POST">
            <div class="mb-3">
                <label class="form-label text-uppercase">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label text-uppercase">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                    <span class="toggle-password" onclick="togglePass()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100 shadow">
                LOGIN
            </button>
        </form>
    </div>
</div>

<script>
function togglePass() {
    const input = document.getElementById("passwordInput");
    const icon = document.getElementById("eyeIcon");
    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>

</body>
</html>
