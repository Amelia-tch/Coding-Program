<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="bg-light py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-5 fw-bold text-blue mb-3"><?= $profil['hero_title'] ?></h1>
                
                <p class="lead text-muted mb-4"><?= $profil['hero_subtitle'] ?></p>
                
                <a href="<?= base_url('reservasi') ?>" class="btn btn-orange btn-lg px-4 me-md-2 fw-bold">Buat Reservasi Besok</a>
                <a href="<?= base_url('jadwal') ?>" class="btn btn-outline-primary btn-lg px-4">Lihat Jadwal Dokter</a>
            </div>
            <div class="col-lg-6 text-center">
                <div id="heroCarousel" class="carousel slide shadow-sm rounded-4 border border-warning overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-inner" style="height: 350px;">
                        <?php if (!empty($banners)) : ?>
                            <?php foreach ($banners as $index => $b) : ?>
                                <div class="carousel-item <?= ($index == 0) ? 'active' : '' ?> h-100">
                                    <img src="<?= base_url('uploads/' . $b['file_banner']) ?>" class="d-block w-100 h-100" style="object-fit: cover;">
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <div class="carousel-item active h-100">
                                <img src="<?= base_url('assets/img/default.jpg') ?>" class="d-block w-100 h-100" style="object-fit: cover;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-blue">Dua Cabang Untuk Melayani Anda</h2>
            <p class="text-muted">Pilih lokasi yang paling dekat dengan Anda</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="card h-100 shadow-sm border-0 border-top border-4 border-warning">
                    <div class="card-body p-4 text-center">
                        <h4 class="card-title fw-bold text-blue mb-3">Cabang Radial</h4>
                        <p class="card-text text-muted mb-4">Jl. Radial No. 73-74 Palembang</p>
                        <h5 class="text-orange mb-3"><i class="bi bi-telephone-fill"></i> 0711-312288</h5>
                        <ul class="list-unstyled text-start small mt-4 text-muted">
                            <li>✔️ Dokter Spesialis Jantung & Pembuluh Darah</li>
                            <li>✔️ Dokter Spesialis Kandungan</li>
                            <li>✔️ Dokter Spesialis THT</li>
                            <li>✔️ Dokter Umum / BPJS</li>
                            <li>✔️ Dokter Spesialis Kulit & Kelamin</li>
                            <li>✔️ Dokter Gigi</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5">
                <div class="card h-100 shadow-sm border-0 border-top border-4 border-warning">
                    <div class="card-body p-4 text-center">
                        <h4 class="card-title fw-bold text-blue mb-3">Cabang Cipto</h4>
                        <p class="card-text text-muted mb-4">Jl. Cipto No. 18 Palembang</p>
                        <h5 class="text-orange mb-3"><i class="bi bi-telephone-fill"></i> 0711-314610</h5>
                        <ul class="list-unstyled text-start small mt-4 text-muted">
                            <li>✔️ Dokter Spesialis Kulit & Kelamin (Lengkap)</li>
                            <li>✔️ Dokter Gigi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>