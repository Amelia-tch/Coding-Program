<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold text-secondary mb-1">Pengaturan Slider Beranda</h4>
        <p class="text-muted small">Di sini Anda bisa menambah banyak gambar agar tampilan beranda pasien bisa digeser-geser.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 border-top border-4 border-primary">
            <div class="card-header bg-white pt-3 border-bottom-0">
                <h6 class="fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Gambar</h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/simpan-banner') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih File</label>
                        <input type="file" name="file_banner" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Simpan ke Slider</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0 border-top border-4 border-warning">
            <div class="card-header bg-white pt-3 border-bottom-0">
                <h6 class="fw-bold"><i class="bi bi-images me-2 text-warning"></i>Koleksi Gambar Saat Ini</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($banner)) : ?>
                    <div class="row g-3">
                        <?php foreach ($banner as $b) : ?>
                            <div class="col-md-6">
                                <div class="card h-100 border shadow-none">
                                    <img src="<?= base_url('uploads/' . $b['file_banner']) ?>" class="card-img-top" style="height: 150px; object-fit: cover;">
                                    <div class="card-footer bg-white border-top-0 text-end">
                                        <a href="<?= base_url('admin/hapus-banner/' . $b['id_banner']) ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus gambar?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <p class="text-center text-muted py-5">Belum ada gambar slider. Silakan tambah di samping.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>