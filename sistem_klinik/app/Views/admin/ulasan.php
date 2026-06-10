<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>


<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold text-secondary mb-1">Kelola Ulasan Pasien</h4>
        <p class="text-muted small">Monitor dan validasi testimoni pelayanan dari pasien</p>
    </div>
    <div class="col-md-6 text-md-end">
        <div class="d-inline-block text-center px-3 py-2 bg-white border rounded shadow-sm me-2">
            <span class="d-block text-muted small">Menunggu Validasi</span>
            <span class="fw-bold fs-5 text-warning">
                <?= $total_pending; ?>
            </span>
        </div>
        
        <div class="d-inline-block text-center px-3 py-2 bg-white border rounded shadow-sm">
            <span class="d-block text-muted small">Total Dipublikasi</span>
            <span class="fw-bold fs-5 text-success">
                <?= $total_publish; ?>
            </span>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 border-top border-4 border-primary">
    <div class="card-header bg-white pt-3 pb-2 border-bottom-0 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold text-dark m-0">Daftar Ulasan Masuk</h6>
        
        <form action="<?= base_url('admin/ulasan') ?>" method="GET" class="d-flex">
            <select class="form-select form-select-sm me-2" name="status">
                <option value="">Semua Status</option>
                <option value="pending" <?= (($filter_sekarang ?? '') == 'pending') ? 'selected' : '' ?>>Menunggu</option>
                <option value="publikasi" <?= (($filter_sekarang ?? '') == 'publikasi') ? 'selected' : '' ?>>Dipublikasi</option>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
        </form>
    </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4 py-3">Tanggal Ulasan</th>
                            <th>Identitas Pasien</th>
                            <th>Rating Pasien</th>
                            <th>Isi Komentar</th>
                            <th class="text-center pe-4">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php if (!empty($ulasan)) : ?>
                            <?php foreach ($ulasan as $u) : ?>
                                <?php 
                                    $huruf = chr(64 + ($u['id_pasien'] % 26 ?: 26)); 
                                    $nama_admin_view = "Pasien " . $huruf; 
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= date('d/m/Y', strtotime($u['tanggal'])); ?></div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold" style="width: 35px; height: 35px; font-size: 12px;">
                                                <?= $huruf; ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= $nama_admin_view; ?></div>
                                                <div class="text-muted extra-small">ID Pasien Terverifikasi</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-warning">
                                            <?php for ($i = 1; $i <= 5; $i++) : ?>
                                                <i class="bi bi-star-fill <?= $i <= $u['rating'] ? '' : 'text-muted opacity-25'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="extra-small text-muted mt-1">Skor: <?= $u['rating']; ?> / 5</div>
                                    </td>
                                    <td>
                                        <p class="mb-0 text-dark" style="max-width: 400px; white-space: normal;">
                                            <i class="bi bi-quote text-warning opacity-50 small"></i>
                                            <?= $u['komentar']; ?>
                                        </p>
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            <?php if ($u['status'] == 'pending') : ?>
                                                <a href="<?= base_url('admin/ulasan/setujui/' . $u['id_ulasan']); ?>" class="btn btn-sm btn-success shadow-sm">
                                                    <i class="bi bi-check-lg"></i> Setujui
                                                </a>
                                            <?php else : ?>
                                                <span class="badge bg-light text-success border border-success small">
                                                    <i class="bi bi-check-circle-fill"></i> Publik
                                                </span>
                                            <?php endif; ?>

                                            <a href="<?= base_url('admin/ulasan/hapus/' . $u['id_ulasan']); ?>" class="btn btn-sm btn-light text-danger shadow-sm border" onclick="return confirm('Hapus ulasan ini secara permanen?')">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-chat-left-dots display-4 text-muted d-block mb-3"></i>
                                    <span class="text-muted">Belum ada data ulasan pasien yang masuk.</span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .extra-small { font-size: 11px; }
        .bg-light { background-color: #f8f9fa !important; }
    </style>

<?= $this->endSection() ?>