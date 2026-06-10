<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-12">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold text-blue">Apotek & Praktik Bersama Adhitia</h3>
                                <p class="text-muted small">Portal Informasi dan Reservasi Pasien</p>
                            </div>

                            <ul class="nav nav-pills nav-fill mb-4" id="authTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active fw-bold" id="login-tab" data-bs-toggle="pill" data-bs-target="#login-pane" type="button" role="tab" style="background-color: var(--primary-blue);">Masuk</button>
                                </li>
                                <li class="nav-item ms-2" role="presentation">
                                    <button class="nav-link fw-bold bg-light text-secondary" id="register-tab" data-bs-toggle="pill" data-bs-target="#register-pane" type="button" role="tab">Daftar Akun</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="authTabsContent">
                                <div class="tab-pane fade show active" id="login-pane" role="tabpanel">
                                    <form action="<?= base_url('auth/loginProcess') ?>" method="POST">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-secondary small">Alamat Email</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                                <input type="email" class="form-control border-start-0 bg-light" name="email" placeholder="contoh@email.com" required autofocus>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-secondary small">Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                                <input type="password" class="form-control border-start-0 bg-light" name="password" placeholder="Masukkan password" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-orange w-100 fw-bold py-2 shadow-sm">Masuk ke Sistem</button>
                                    </form>
                                </div>

                                <div class="tab-pane fade" id="register-pane" role="tabpanel">
                                    <form action="<?= base_url('auth/registerProcess') ?>" method="POST">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-secondary small">Nama Lengkap</label>
                                            <input type="text" class="form-control bg-light" name="nama" placeholder="Sesuai identitas asli" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold text-secondary small">No. Handphone (WA)</label>
                                                <input type="tel" class="form-control bg-light" name="no_hp" placeholder="0812xxxxxx" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold text-secondary small">Email</label>
                                                <input type="email" class="form-control bg-light" name="email" placeholder="Email aktif" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-secondary small">Alamat Lengkap</label>
                                            <textarea class="form-control bg-light" name="alamat" rows="2" placeholder="Masukkan alamat domisili" required></textarea>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-secondary small">Buat Password</label>
                                            <input type="password" class="form-control bg-light" name="password" placeholder="Minimal 6 karakter" required minlength="6">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-secondary small">Konfirmasi Password</label>
                                            <input type="password" class="form-control bg-light" name="konfirmasi_password" placeholder="Ulangi password Anda" required>
                                        </div>
                                        <button type="submit" class="btn btn-orange w-100 fw-bold py-2 shadow-sm">Daftar Sekarang</button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#authTabs .nav-link').on('click', function() {
        $('#authTabs .nav-link').removeClass('text-white').addClass('bg-light text-secondary').css('background-color', '');
        $(this).removeClass('bg-light text-secondary').addClass('text-white').css('background-color', 'var(--primary-blue)');
    });
});
</script>

<?= $this->endSection() ?>