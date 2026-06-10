<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="fw-bold mb-3">Layanan & Fasilitas</h1>
        <p class="lead mb-0 text-white-50">Dukungan medis dan fasilitas lengkap untuk kenyamanan Anda</p>
    </div>
</div>

<div class="container py-5 my-4">
    
    <div class="mb-5 pb-4 border-bottom">
        <h3 class="fw-bold text-blue mb-4 text-center">
            <i class="bi bi-heart-pulse-fill text-orange me-2"></i> Layanan Medis (Poliklinik)
        </h3>
        <div class="row g-4 justify-content-center mt-2">
            
            <?php 
            $adaLayanan = false;
            foreach ($layanan as $row) : 
                if ($row['kategori'] == 'Layanan Medis') : 
                    $adaLayanan = true;
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 hover-lift">
                        <img src="<?= base_url('uploads/' . ($row['gambar'] ?: 'default_layanan.jpg')) ?>" 
                             class="card-img-top" 
                             style="height: 230px; object-fit: cover;" 
                             alt="<?= $row['nama']; ?>">
                        
                        <div class="card-body p-4 text-center">
                            <h5 class="card-title fw-bold text-dark mb-3"><?= $row['nama']; ?></h5>
                            <p class="card-text text-muted small">
                                <?php if (!empty($row['deskripsi']) && $row['deskripsi'] != '-') : ?>
                                    <?= $row['deskripsi']; ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php 
                endif; 
            endforeach; 
            ?>

            <?php if (!$adaLayanan) : ?>
                <div class="col-12 text-center text-muted">Belum ada data layanan medis.</div>
            <?php endif; ?>
            
        </div>
    </div>

    <div>
        <h3 class="fw-bold text-blue mb-4 text-center">
            <i class="bi bi-building text-orange me-2"></i> Fasilitas Kami
        </h3>
        <div class="row g-4 justify-content-center mt-2">
            
            <?php 
            $adaFasilitas = false;
            foreach ($layanan as $row) : 
                if ($row['kategori'] == 'Fasilitas Klinik') : 
                    $adaFasilitas = true;
            ?>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="row g-0 align-items-center h-100">
                            <div class="col-4 h-100">
                                <img src="<?= base_url('uploads/' . ($row['gambar'] ?: 'default_layanan.jpg')) ?>" 
                                     class="img-fluid rounded-start h-100 object-fit-cover" 
                                     style="min-height: 150px;"
                                     alt="<?= $row['nama']; ?>">
                            </div>
                            <div class="col-8">
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-bold text-dark"><?= $row['nama']; ?></h5>
                                    <p class="card-text text-muted small">
                                        <?php if (!empty($row['deskripsi']) && $row['deskripsi'] != '-') : ?>
                                            <?= $row['deskripsi']; ?>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                endif; 
            endforeach; 
            ?>

            <?php if (!$adaFasilitas) : ?>
                <div class="col-12 text-center text-muted">Belum ada data fasilitas.</div>
            <?php endif; ?>

        </div>
    </div>

</div>

<style>
    .card-text {
        min-height: 3rem;
    }
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .object-fit-cover {
        object-fit: cover;
    }
    .text-blue { color: #003366; }
    .text-orange { color: #FF6600; }
</style>

<?= $this->endSection() ?>