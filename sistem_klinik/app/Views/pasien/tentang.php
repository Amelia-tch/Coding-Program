<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="fw-bold mb-3">Tentang Kami</h1>
        <p class="lead mb-0 text-white-50">Mengenal lebih dekat Apotek dan Praktik Bersama Adhitia</p>
    </div>
</div>

<div class="container py-5 my-4">
    <div class="row align-items-center">
        <div class="col-md-5">
            <?php if (!empty($profil['foto_profil']) && file_exists(FCPATH . 'uploads/' . $profil['foto_profil'])) : ?>
                <img src="<?= base_url('uploads/' . $profil['foto_profil']) ?>" class="img-fluid rounded-4 shadow" alt="Foto Klinik Adhitia">
            <?php else : ?>
                <img src="<?= base_url('uploads/default_profil.jpg') ?>" class="img-fluid rounded-4 shadow" alt="Foto Klinik Adhitia">
            <?php endif; ?>
        </div>
        
        <div class="col-lg-7 ps-lg-5">
            <h3 class="fw-bold text-blue mb-4"><?= $profil['nama_klinik'] ?></h3>
            
            <div class="text-muted" style="line-height: 1.8; text-align: justify;">
                <?= nl2br($profil['profil_teks']) ?>
            </div>
            
            <div class="mt-4 pt-3 border-top">
                <p class="mb-2 fw-bold text-dark"><i class="bi bi-geo-alt-fill text-orange me-2"></i> Cabang Radial: Jl. Radial No. 73-74 Palembang</p>
                <p class="mb-0 fw-bold text-dark"><i class="bi bi-geo-alt-fill text-orange me-2"></i> Cabang Cipto: Jl. Cipto No. 18 Palembang</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>