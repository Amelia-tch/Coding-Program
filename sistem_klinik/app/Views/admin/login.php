<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Apotek dan Praktik Bersama Adhitia</title>
    
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { 
            background-color: #e9ecef; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card { 
            width: 100%; 
            max-width: 400px; 
            border: none; 
            border-top: 5px solid #fd7e14; 
            border-radius: 10px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
        .btn-orange { background-color: #fd7e14; color: white; transition: 0.3s; }
        .btn-orange:hover { background-color: #e86e04; color: white; }
    </style>
</head>
<body>

    <div class="card login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="bg-primary text-white rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                <i class="bi bi-shield-lock-fill fs-2"></i>
            </div>
            <h4 class="fw-bold text-dark">Panel Admin</h4>
            <p class="text-muted small">Sistem Informasi Adhitia</p>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger text-center small py-2 fw-bold shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('authadmin/process') ?>" method="POST">
            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">Username Admin</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 bg-light" name="username" placeholder="Masukkan username" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label text-secondary small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                    <input type="password" class="form-control border-start-0 bg-light" name="password" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-orange w-100 fw-bold py-2 shadow-sm">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login Sistem
            </button>
        </form>
        
        <div class="text-center mt-4 pt-3 border-top">
            <a href="<?= base_url('/') ?>" class="text-decoration-none small text-muted hover-primary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Web Pasien
            </a>
        </div>
    </div>

</body>
</html>