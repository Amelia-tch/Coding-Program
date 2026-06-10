<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold text-secondary mb-1">Kelola Profil "Tentang Kami"</h4>
        <p class="text-muted small">Perbarui informasi nama dan profil/sejarah yang akan dilihat oleh pasien.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 border-top border-4 border-primary mb-4">
            <div class="card-body p-4">
                
                <?php if(session()->getFlashdata('pesan')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('pesan') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/tentang/update') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field(); ?> <input type="hidden" name="id_profil" value="<?= $profil['id_profil'] ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Nama Klinik</label>
                        <input type="text" class="form-control" name="nama_klinik" value="<?= $profil['nama_klinik'] ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Sejarah Singkat / Profil</label>
                        <textarea class="form-control" name="profil_teks" rows="7" required><?= $profil['profil_teks'] ?></textarea>
                    </div>

                    <hr class="text-muted my-4">

                    <h6 class="fw-bold text-secondary mb-3"><i class="bi bi-image"></i> Foto Gedung / Profil Klinik</h6>
                    <div class="row align-items-center">
                        <div class="col-sm-4 text-center mb-3 mb-sm-0">
                            <img src="<?= base_url('uploads/' . ($profil['foto_profil'] ?: 'default_profil.jpg')) ?>" 
                                id="imgProfilPreview" 
                                class="img-thumbnail rounded shadow-sm" 
                                style="max-height: 200px; width: auto;" 
                                alt="Foto Klinik">
                        </div>
                        <div class="col-sm-8">
                            <label class="form-label fw-bold">Ganti Foto Profil</label>
                            <input class="form-control mb-2" type="file" name="foto_profil" id="inputFotoProfil" accept="image/png, image/jpeg, image/jpg">
                            <small class="text-muted d-block">Pilih foto baru jika ingin mengganti. Maksimal 2MB.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold px-5">
                            <i class="bi bi-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-body p-4">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle-fill me-2"></i>Panduan Pengisian</h6>
                <ul class="text-muted small ps-3 mb-0" style="line-height: 1.8;">
                    <li>Pastikan nama klinik ditulis dengan benar sesuai dengan dokumen resmi.</li>
                    <li>Gunakan bahasa yang baku, sopan, dan mudah dipahami pada bagian profil.</li>
                    <li>Ceritakan sejarah berdirinya klinik atau pelayanan unggulan yang dimiliki agar pasien lebih percaya.</li>
                    <li>Foto yang diunggah otomatis akan dibatasi ukurannya oleh sistem (maksimal 2MB) untuk menjaga kecepatan loading web.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#inputFotoProfil').change(function() {
        const file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(event) {
                $('#imgProfilPreview').attr('src', event.target.result);
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>
<?= $this->endSection() ?>