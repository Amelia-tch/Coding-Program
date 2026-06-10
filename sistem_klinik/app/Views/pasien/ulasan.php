<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="bg-primary text-white py-5">
    <div class="container text-center py-4">
        <h1 class="fw-bold mb-3">Ulasan Pasien</h1>
        <p class="lead mb-0 text-white-50">Pengalaman dan testimoni dari pasien yang telah menggunakan layanan kami</p>
    </div>
</div>

<div class="container py-5 my-4">
    <div class="row g-5">
        
        <div class="col-lg-4">
            <div class="position-sticky" style="top: 100px;">
                <h4 class="fw-bold text-blue mb-4">Tulis Ulasan Anda</h4>
                
                <?php if (session()->get('pasien_logged_in')) : ?>
                    <?php if ($sudah_ulas >= 1) : ?>
                        <div class="card shadow-sm border-0 bg-light rounded-4 text-center p-4">
                            <div class="card-body">
                                <i class="bi bi-check-circle-fill text-success mb-3" style="font-size: 3rem;"></i>
                                <h5 class="fw-bold text-dark">Ulasan Terkirim!</h5>
                                <p class="text-muted small">Terima kasih telah memberikan ulasan. Anda sudah mengirimkan testimoni untuk pelayanan kami.</p>
                                <div class="badge bg-white text-success border border-success px-3 py-2 rounded-pill">
                                    <i class="bi bi-info-circle me-1"></i> Batas: 1 Ulasan / Pasien
                                </div>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="card shadow-sm border-0 bg-light rounded-4">
                            <div class="card-body p-4">
                                <form action="<?= base_url('ulasan/simpan') ?>" method="POST">
                                    <?= csrf_field(); ?>
                                    
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-secondary">Nama Anda</label>
                                        <input type="text" class="form-control bg-white border-0 shadow-sm py-2" 
                                            value="<?= session()->get('nama_pasien'); ?>" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small fw-bold text-secondary">Berikan Rating</label>
                                        <select class="form-select border-0 shadow-sm py-2" name="rating" required>
                                            <option value="5" selected>⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                                            <option value="4">⭐⭐⭐⭐ (Puas)</option>
                                            <option value="3">⭐⭐⭐ (Cukup)</option>
                                            <option value="2">⭐⭐ (Kurang)</option>
                                            <option value="1">⭐ (Sangat Kurang)</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label small fw-bold text-secondary">Pengalaman Anda</label>
                                        <textarea class="form-control border-0 shadow-sm py-2" 
                                                name="komentar" rows="5" 
                                                placeholder="Ceritakan pelayanan yang Anda terima..." required></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-orange text-white fw-bold w-100 py-2 shadow-sm rounded-3">
                                        <i class="bi bi-send-fill me-2"></i> Kirim Ulasan
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else : ?>
                    <div class="card shadow-sm border-0 bg-light rounded-4 text-center p-4">
                        <i class="bi bi-lock-fill text-muted mb-3" style="font-size: 2rem;"></i>
                        <p class="text-muted small">Silakan login terlebih dahulu untuk memberikan ulasan.</p>
                        <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm rounded-pill px-4">Login Sekarang</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="col-lg-8">
            <h4 class="fw-bold text-blue mb-4">Apa Kata Mereka?</h4>

            <div class="row g-4">
                <?php if (!empty($ulasan)) : ?>
                    <?php foreach ($ulasan as $u) : ?>
                        <?php 
                            $huruf = chr(64 + ($u['id_pasien'] % 26 ?: 26));
                            $nama_samaran = "Pasien " . $huruf; 
                            
                            $daftar_warna = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-danger', 'bg-secondary'];
                            $warna_pilihan = $daftar_warna[$u['id_pasien'] % count($daftar_warna)];
                        ?>
                        
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm border-0 bg-white">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="<?= $warna_pilihan; ?> text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 45px; height: 45px;">
                                            <?= $huruf; ?>
                                        </div>
                                        
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark"><?= $nama_samaran; ?></h6>
                                            <div class="d-flex align-items-center gap-2 mt-1">
                                                <span class="badge bg-light text-success border border-success extra-small" style="font-size: 10px;">
                                                    <i class="bi bi-patch-check-fill"></i> Pasien Terverifikasi
                                                </span>
                                                <small class="text-muted" style="font-size: 11px;"><?= date('d M Y', strtotime($u['tanggal'])); ?></small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-warning mb-2 fs-6">
                                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                                            <i class="bi bi-star<?= ($i <= $u['rating']) ? '-fill' : ''; ?>"></i>
                                        <?php endfor; ?>
                                    </div>

                                    <p class="card-text text-muted small" style="line-height: 1.6;">
                                        "<?= $u['komentar']; ?>"
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-chat-square-dots text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">Belum ada ulasan yang dipublikasikan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
            
        </div>

    </div>
</div>

<?= $this->endSection() ?>