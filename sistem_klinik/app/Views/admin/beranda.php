<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold text-secondary mb-1">Kelola Konten Beranda</h4>
        <p class="text-muted small">Atur tampilan teks sambutan utama dan tautan sosial media klinik.</p>
    </div>
</div>

<?php $berhasil = false; ?>
<?php if($berhasil): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> Konten beranda berhasil diperbarui!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form action="<?= base_url('admin/beranda/update') ?>" method="POST" enctype="multipart/form-data">
    <div class="row g-4">
        
        <!-- Bagian Kiri-->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 border-top border-4 border-primary h-100">
                <div class="card-header bg-white pt-3 pb-2 border-bottom-0">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-laptop me-2 text-primary"></i>Hero Section (Bagian Atas Web)</h6>
                </div>
                <div class="card-body p-4">
                    <input type="hidden" name="id_profil" value="<?= $profil['id_profil'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Judul Utama (Headline)</label>
                        <input type="text" class="form-control form-control-lg" name="hero_title" 
                            value="<?= $profil['hero_title'] ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Sub-judul / Deskripsi Singkat</label>
                        <textarea class="form-control" name="hero_subtitle" rows="3" required><?= $profil['hero_subtitle'] ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian Kanan-->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 border-top border-4 border-warning mb-4">
                <div class="card-header bg-white pt-3 pb-2 border-bottom-0">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-instagram me-2 text-warning"></i>Sosial Media & Kontak Global</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                    <label class="form-label fw-bold text-secondary">Username Instagram</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">@</span>
                        <input type="text" class="form-control" name="instagram" value="<?= $profil['instagram'] ?>" required>
                    </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">Teks Footer Hak Cipta</label>
                        <input type="text" class="form-control" name="footer_text" value="<?= $profil['footer_text'] ?>" required>
                    </div>
                </div>
            </div>

            
            <div class="card shadow-sm border-0 bg-primary text-white">
                <div class="card-body p-4 text-center">
                    <h6 class="fw-bold mb-3">Terapkan Perubahan</h6>
                    <p class="small text-white-50 mb-4">Pastikan semua teks sudah benar sebelum mempublikasikannya ke halaman utama pasien.</p>
                    <button type="submit" class="btn btn-warning text-dark btn-lg w-100 fw-bold shadow">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Simpan Konten Beranda
                    </button>
                </div>
            </div>
        </div>

    </div>
</form>

<?= $this->endSection() ?>