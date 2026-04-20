<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login MAJEPE</title>

<!-- Bootstrap -->
<link href="<?= base_url('assets/sbadmin2/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

<!-- Font Awesome -->
<link href="<?= base_url('assets/sbadmin2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">

<!-- SB Admin 2 -->
<link href="<?= base_url('assets/sbadmin2/css/sb-admin-2.min.css') ?>" rel="stylesheet">

<!-- Font -->
<link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', sans-serif;
}

.login-wrapper {
    width: 100%;
    max-width: 420px;
}

.login-card {
    border-radius: 20px;
    overflow: hidden;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.95);
}

.login-header {
    text-align: center;
    padding: 20px;
}

.login-header h4 {
    font-weight: bold;
    color: #4e73df;
}

.form-control {
    border-radius: 10px;
    height: 45px;
}

.input-group-text {
    border-radius: 0 10px 10px 0;
    cursor: pointer;
}

.btn-primary {
    border-radius: 10px;
    height: 45px;
    font-weight: bold;
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    border: none;
}

.btn-primary:hover {
    opacity: 0.9;
}

.footer-text {
    font-size: 13px;
}

@media (max-width: 576px) {
    .login-card {
        margin: 15px;
    }
}
</style>
</head>

<body>

<div class="login-wrapper">
    <div class="card shadow login-card">
        
        <div class="login-header">
            <h4>MAJEPE LOGIN</h4>
        </div>

        <div class="card-body">

            <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger text-center">
                <?= $this->session->flashdata('error') ?>
            </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('auth/proses_login') ?>">

                <div class="form-group mb-3">
                    <label>Email / NISN</label>
                    <input type="text" name="login" class="form-control" 
                        placeholder="Masukkan Email atau NISN" required>
                </div>

                <div class="form-group mb-3">
                    <label>Password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" 
                            class="form-control" placeholder="Masukkan Password" required>

                        <div class="input-group-append">
                            <span class="input-group-text" onclick="togglePassword()">
                                <i class="fas fa-eye" id="icon-eye"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary btn-block w-100">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

            </form>

            <hr>

            <div class="text-center footer-text text-muted">
                Guru & Admin gunakan Email <br>
                Siswa gunakan NISN
            </div>

        </div>
    </div>
</div>

<script>
function togglePassword() {
    var input = document.getElementById("password");
    var icon = document.getElementById("icon-eye");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

</body>
</html>