<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Panel Admin - Apotek & Praktik Bersama Adhitia' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Sidebar */
        .sidebar {
            height: 100vh;
            background-color: #212529;
            color: white;
            position: fixed;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s;
        }
        .sidebar-header { padding: 20px; background-color: #1a1e21; border-bottom: 1px solid #343a40; }
        .sidebar a {
            padding: 12px 20px;
            display: block;
            color: #adb5bd;
            text-decoration: none;
            transition: 0.2s;
            font-size: 0.95rem;
        }
        .sidebar a:hover, .sidebar a.active {
            color: white;
            background-color: #0d6efd;
            border-left: 4px solid #fd7e14;
        }
        
        /* Konten Utama */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Top Navbar */
        .top-navbar {
            background-color: white;
            padding: 15px 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        
        .content-body { padding: 25px; flex: 1; }
    </style>
</head>
<body>
    <div class="sidebar d-none d-md-block">
        <div class="sidebar-header text-center">
            <h5 class="fw-bold mb-0 text-white"><i class="bi bi-shield-lock-fill text-warning me-2"></i>Panel Admin</h5>
            <small class="text-white-50">Apotek & Praktik Bersama Adhitia</small>
        </div>
        
        <div class="mt-3">
            <small class="text-white-50 px-3 fw-bold text-uppercase" style="font-size: 0.75rem;">Operasional</small>
            <a href="<?= base_url('admin/reservasi') ?>" class="<?= (uri_string() == 'admin/reservasi' || uri_string() == 'admin/utama') ? 'active' : '' ?>">
                <i class="bi bi-journal-medical me-2"></i> Kelola Reservasi
            </a>
            <a href="<?= base_url('admin/jadwal') ?>" class="<?= (uri_string() == 'admin/jadwal') ? 'active' : '' ?>">
                <i class="bi bi-calendar-week me-2"></i> Kelola Jadwal (CSP)
            </a>
            <a href="<?= base_url('admin/ulasan') ?>" class="<?= (uri_string() == 'admin/ulasan') ? 'active' : '' ?>">
                <i class="bi bi-star-half me-2"></i> Validasi Ulasan
            </a>

            <small class="text-white-50 px-3 fw-bold text-uppercase mt-4 d-block" style="font-size: 0.75rem;">Konten Website</small>
            <a href="<?= base_url('admin/beranda') ?>" class="<?= (uri_string() == 'admin/beranda') ? 'active' : '' ?>">
                <i class="bi bi-house-door me-2"></i> Kelola Beranda
            </a>
            <a href="<?= base_url('admin/banner') ?>" class="<?= (uri_string() == 'admin/banner') ? 'active' : '' ?>">
                <i class="bi bi-images"></i> Kelola Banner
            </a>
            <a href="<?= base_url('admin/tentang') ?>" class="<?= (uri_string() == 'admin/tentang') ? 'active' : '' ?>">
                <i class="bi bi-info-square me-2"></i> Tentang Kami
            </a>
            <a href="<?= base_url('admin/layanan') ?>" class="<?= (uri_string() == 'admin/layanan') ? 'active' : '' ?>">
                <i class="bi bi-box2-heart me-2"></i> Layanan & Fasilitas
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-navbar">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle fw-bold" data-bs-toggle="dropdown">
                    <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 35px; height: 35px;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <?= session()->get('nama_admin') ?> 
                    <span class="badge bg-warning text-dark ms-2 text-uppercase">
                        <?= session()->get('cabang_admin') ?>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                    <li><a class="dropdown-item text-danger fw-bold" href="<?= base_url('authadmin/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout Sistem</a></li>
                </ul>
            </div>
        </div>

        <div class="content-body">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>