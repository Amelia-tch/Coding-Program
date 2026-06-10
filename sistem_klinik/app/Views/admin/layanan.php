<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="fw-bold text-secondary mb-1">Kelola Layanan & Fasilitas</h4>
        <p class="text-muted small">Informasi ini akan ditampilkan pada halaman pasien bagian "Layanan & Fasilitas".</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button type="button" class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah Data Baru
        </button>
    </div>
</div>

<div class="card shadow-sm border-0 border-top border-4 border-primary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary small text-uppercase fw-bold">
                    <tr>
                        <th class="ps-4 py-3">No</th>
                        <th>Foto</th>
                        <th>Nama Layanan/Fasilitas</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php if (empty($layanan)) : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted italic">Belum ada data layanan atau fasilitas.</td>
                        </tr>
                    <?php else : ?>
                        <?php $no = 1; foreach ($layanan as $l) : ?>
                            <tr>
                                <td class="ps-4 fw-bold text-secondary"><?= $no++; ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/' . $l['gambar']) ?>" class="rounded shadow-sm" style="width: 70px; height: 50px; object-fit: cover;">
                                </td>
                                <td class="fw-bold"><?= $l['nama'] ?></td>
                                <td>
                                    <span class="badge rounded-pill bg-info text-dark bg-opacity-10 border border-info px-3">
                                        <?= $l['kategori'] ?>
                                    </span>
                                </td>
                                <td class="text-muted" style="max-width: 250px;">
                                    <span class="d-inline-block text-truncate w-100"><?= $l['deskripsi'] ?></span>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group shadow-sm">
                                        <button type="button" class="btn btn-sm btn-outline-warning btn-edit" 
                                                data-id="<?= $l['id_layanan'] ?>" 
                                                data-nama="<?= $l['nama'] ?>" 
                                                data-kategori="<?= $l['kategori'] ?>" 
                                                data-deskripsi="<?= $l['deskripsi'] ?>" 
                                                data-gambar="<?= $l['gambar'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="<?= base_url('admin/layanan/hapus/' . $l['id_layanan']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Layanan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/layanan/simpan') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Layanan / Fasilitas</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select class="form-select" name="kategori" required>
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    <option value="Layanan Medis">Layanan Medis</option>
                                    <option value="Fasilitas Klinik">Fasilitas Klinik</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi (Opsional)</label>
                                <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Upload Foto</label>
                            <input type="file" class="form-control mb-2" name="gambar" id="previewGambar" accept="image/*">
                            <div id="imagePreviewContainer" class="d-none">
                                <img id="imgPreview" src="" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditLayanan" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Edit Layanan / Fasilitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/layanan/update') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_layanan" id="edit_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Layanan / Fasilitas</label>
                                <input type="text" class="form-control" name="nama" id="edit_nama" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select class="form-select" name="kategori" id="edit_kategori" required>
                                    <option value="Layanan Medis">Layanan Medis</option>
                                    <option value="Fasilitas Klinik">Fasilitas Klinik</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi (Opsional)</label>
                                <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="4"></textarea>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <label class="form-label fw-bold d-block">Foto Saat Ini</label>
                            <img src="" id="edit_preview_gambar" class="img-thumbnail mb-2" style="max-height: 150px;">
                            <input type="file" class="form-control form-control-sm" name="gambar" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= base_url('js/jquery-4.0.0.min.js') ?>"></script>
<script>
$(document).ready(function() {
    $('#previewGambar').change(function() {
        const file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#imgPreview').attr('src', e.target.result);
                $('#imagePreviewContainer').removeClass('d-none');
            }
            reader.readAsDataURL(file);
        }
    });

    $('.btn-edit').on('click', function() {
        const id = $(this).data('id');
        const nama = $(this).data('nama');
        const kategori = $(this).data('kategori');
        const deskripsi = $(this).data('deskripsi');
        const gambar = $(this).data('gambar');

        $('#edit_id').val(id);
        $('#edit_nama').val(nama);
        $('#edit_kategori').val(kategori).trigger('change');
        $('#edit_deskripsi').val(deskripsi);
        $('#edit_preview_gambar').attr('src', '<?= base_url('uploads/') ?>/' + gambar);

        $('#modalEditLayanan').modal('show');
    });
});
</script>

<?= $this->endSection() ?>