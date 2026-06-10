<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Apotek & Praktik Bersama Adhitia Palembang' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
   
    <style>
        :root {
            --primary-blue: #0d6efd;
            --accent-orange: #fd7e14;
        }
        .text-blue { color: var(--primary-blue); }
        .text-orange { color: var(--accent-orange); }
        .bg-primary { background-color: var(--primary-blue) !important; }
        .btn-orange { background-color: var(--accent-orange); color: white; border: none; }
        .btn-orange:hover { background-color: #e86e04; color: white; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-blue" href="<?= base_url('/') ?>">
                <i class="bi bi-hospital-fill text-orange me-2"></i> Apotek & Praktik Bersama Adhitia
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= base_url('/') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= base_url('tentang') ?>">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= base_url('layanan') ?>">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= base_url('jadwal') ?>">Jadwal Dokter</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="<?= base_url('ulasan') ?>">Ulasan</a></li>
                    
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <?php if(session()->get('pasien_logged_in')): ?>
                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle fw-bold rounded-pill px-4" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-1"></i> Hai, <?= strtok(session()->get('nama_pasien'), " ") ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                    <li><a class="dropdown-item" href="<?= base_url('reservasi') ?>">Buat Reservasi</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a class="btn btn-orange fw-bold rounded-pill px-4 shadow-sm" href="<?= base_url('login') ?>">Login / Daftar</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container text-center text-md-start">
        <div class="row">
            <div class="col-md-4 col-lg-5 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-hospital text-orange me-2"></i><?= $profil['footer_text'] ?></h5>
                <p class="small text-white-50 pe-md-4">Penyedia layanan informasi dan reservasi kesehatan terpadu dengan fasilitas lengkap dan dokter spesialis berpengalaman di Kota Palembang.</p>
            </div>
            <div class="col-md-4 col-lg-3 mb-4">
                <h5 class="fw-bold mb-3">Cabang Kami</h5>
                <p class="small text-white-50 mb-1"><i class="bi bi-geo-alt-fill text-orange me-2"></i>Jl. Radial No. 73-74 Palembang</p>
                <p class="small text-white-50"><i class="bi bi-geo-alt-fill text-orange me-2"></i>Jl. Cipto No. 18 Palembang</p>
            </div>
            <div class="col-md-4 col-lg-4 mb-4">
                <h5 class="fw-bold mb-3">Pintasan</h5>
                <div class="d-flex flex-column">
                    <a href="<?= base_url('jadwal') ?>" class="text-white-50 text-decoration-none small mb-2">Cek Jadwal Dokter</a>
                    <a href="<?= base_url('reservasi') ?>" class="text-white-50 text-decoration-none small mb-3">Buat Reservasi Online</a>
                    
                    <a href="https://instagram.com/<?= $profil['instagram'] ?>" target="_blank" class="text-white-50 text-decoration-none small">
                        <i class="bi bi-instagram text-orange me-1"></i> @<?= $profil['instagram'] ?>
                    </a>
                </div>
                </div>
            </div>
            <hr class="border-secondary my-3">
            <div class="text-center small text-white-50">
                &copy; <?= date('Y') ?> <?= $profil['footer_text'] ?>. 
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>