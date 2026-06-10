<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h4 class="fw-bold text-secondary mb-1">Kelola Reservasi Pasien</h4>
        <p class="text-muted small">Memantau pendaftaran cabang <span class="fw-bold text-primary"><?= session()->get('cabang_admin') ?></span></p>
    </div>
    <div class="col-md-4 text-md-end">
        <?php $besok = date('d M Y', strtotime('+1 day')); ?>
        <div class="p-3 bg-white border border-warning border-2 rounded shadow-sm d-inline-block">
            <span class="text-muted small d-block">Reservasi untuk besok:</span>
            <span class="fw-bold text-dark fs-5"><i class="bi bi-calendar-event text-orange"></i> <?= $besok ?></span>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form action="<?= base_url('admin/reservasi') ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="keyword" value="<?= $filter_keyword ?? '' ?>" placeholder="Cari nama pasien...">
                </div>
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control text-muted" name="tanggal" value="<?= $filter_tanggal ?? date('Y-m-d', strtotime('+1 day')) ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select text-muted" name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" <?= ($filter_status == 'pending') ? 'selected' : '' ?>>Menunggu Konfirmasi</option>
                    <option value="konfirmasi" <?= ($filter_status == 'konfirmasi') ? 'selected' : '' ?>>Terkonfirmasi</option>
                    <option value="selesai" <?= ($filter_status == 'selesai') ? 'selected' : '' ?>>Selesai</option>
                    <option value="batal" <?= ($filter_status == 'batal') ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 fw-bold">Filter Data</button>
            </div>
        </form>
    </div>
</div>


<div class="card shadow-sm border-0 border-top border-4 border-primary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-dark text-white">
                    <tr>
                        <th class="py-3 px-4 text-center">No / Tgl</th>
                        <th class="py-3">Pasien & Kontak</th> <th class="py-3">Dokter & Jam</th>
                        <th class="py-3">Keluhan</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reservasi)) : ?>
                        <?php foreach ($reservasi as $row) : ?>
                        <tr>
                            <td>
                                <span class="fw-bold text-dark"><?= $row['no_reservasi'] ?></span>
                                <small class="d-block text-muted"><?= date('d/m/Y', strtotime($row['tanggal_reservasi'])) ?></small>
                            </td>

                            <td>
                                <div class="fw-bold text-primary"><?= $row['nama_pasien_daftar'] ?></div>
                                <div class="small mt-1">
                                    <i class="bi bi-whatsapp text-success"></i> <?= $row['no_hp'] ?? '-' ?>
                                </div>
                                <div class="small text-muted text-truncate" style="max-width: 150px;" title="<?= $row['alamat'] ?>">
                                    <i class="bi bi-geo-alt-fill text-danger"></i> <?= $row['alamat'] ?? '-' ?>
                                </div>
                            </td>

                            <td>
                                <div class="text-dark fw-medium"><?= $row['nama_dokter'] ?></div>
                                <span class="badge bg-light text-primary border"><?= $row['jam_reservasi'] ?></span>
                            </td>

                            <td>
                                <p class="small mb-0" style="max-width: 150px; white-space: normal;"><?= $row['keluhan'] ?></p>
                            </td>

                            <td>
                                <?php 
                                    $badgeClass = 'bg-warning text-dark';
                                    if($row['status'] == 'konfirmasi') $badgeClass = 'bg-info text-white';
                                    if($row['status'] == 'selesai') $badgeClass = 'bg-success text-white';
                                    if($row['status'] == 'batal') $badgeClass = 'bg-danger text-white';
                                ?>
                                <span class="badge <?= $badgeClass ?> px-3 py-2 rounded-pill">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="btn-group">
                                    <?php if ($row['status'] == 'pending') : ?>
                                        <a href="<?= base_url('admin/reservasi/update_status/'.$row['id_reservasi'].'/konfirmasi') ?>" class="btn btn-sm btn-outline-info" title="Konfirmasi">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalBatal<?= $row['id_reservasi'] ?>" title="Batalkan">
                                            <i class="bi bi-x-lg"></i>
                                        </button>

                                    <?php elseif ($row['status'] == 'konfirmasi') : ?>
                                        <a href="<?= base_url('admin/reservasi/update_status/'.$row['id_reservasi'].'/selesai') ?>" class="btn btn-sm btn-success text-white" title="Selesaikan">
                                            <i class="bi bi-check-circle"></i> Selesai
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalBatal<?= $row['id_reservasi'] ?>" title="Batalkan">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    <?php else : ?>
                                        <small class="text-muted italic">Selesai</small>
                                    <?php endif; ?>
                                </div>

                                <div class="modal fade" id="modalBatal<?= $row['id_reservasi'] ?>" tabindex="-1" aria-labelledby="modalBatalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="modalBatalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i>Batalkan Reservasi</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="<?= base_url('admin/reservasi/update_status/'.$row['id_reservasi'].'/batal') ?>" method="POST">
                                                <div class="modal-body text-start">
                                                    <p>Apakah Anda yakin ingin membatalkan reservasi <strong><?= $row['no_reservasi'] ?></strong> atas nama <strong><?= $row['nama_pasien_daftar'] ?></strong>?</p>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold text-secondary small">Alasan Pembatalan (Wajib diisi):</label>
                                                        <textarea class="form-control" name="komentar_batal" rows="3" placeholder="Contoh: Dokter berhalangan hadir ..." required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    <button type="submit" class="btn btn-sm btn-danger fw-bold">Ya, Batalkan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data reservasi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    document.getElementById('filterInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tabelReservasi tbody tr');

        rows.forEach(row => {
            
            let namaPasien = row.cells[1] ? row.cells[1].innerText.toLowerCase() : "";
            let noReservasi = row.cells[0] ? row.cells[0].innerText.toLowerCase() : "";
            
            if (namaPasien.includes(filter) || noReservasi.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
<?= $this->endSection() ?>