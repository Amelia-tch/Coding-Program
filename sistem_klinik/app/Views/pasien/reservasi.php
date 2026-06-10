<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container py-5 my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="text-center mb-5">
                <h2 class="fw-bold text-blue">Reservasi Jadwal Dokter</h2>
                <p class="text-muted">Daftar sekarang untuk mengamankan slot jadwal konsultasi hari esok.</p>
            </div>

            
            <?php $is_logged_in = session()->get('pasien_logged_in'); ?>

            <?php if (!$is_logged_in) : ?>
                
                <div class="card shadow-sm border-0 border-top border-4 border-warning bg-light text-center">
                    <div class="card-body p-5">
                        <div class="mb-4">
                            <i class="bi bi-shield-lock-fill text-muted" style="font-size: 4rem;"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-3">Akses Dibatasi</h4>
                        <p class="text-muted mb-4">Anda harus login terlebih dahulu untuk dapat mengakses halaman dan melakukan reservasi.</p>
                        
                        <a href="<?= base_url('login') ?>" class="btn btn-orange btn-lg px-5 fw-bold shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Menuju Halaman Login
                        </a>
                    </div>
                </div>

            <?php else : ?>
                
                <?php if (session()->getFlashdata('success_login')) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= session()->getFlashdata('success_login') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="alert alert-info border-0 border-start border-4 border-info shadow-sm mb-4" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> Reservasi hanya tersedia untuk jadwal <strong>besok hari</strong>. Satu slot waktu hanya berlaku untuk satu pasien.
                </div>

                <div class="card shadow-sm border-0 border-top border-4 border-primary">
                    <div class="card-body p-4 p-md-5">
                        <form action="<?= base_url('reservasi/simpan') ?>" method="POST">
                            
                            <h5 class="fw-bold text-blue border-bottom pb-2 mb-3">1. Pilih Jadwal & Layanan</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-secondary">Cabang Klinik</label>
                                    <select class="form-select bg-light" name="cabang" id="pilihCabang" required>
                                        <option value="" selected disabled>-- Pilih Cabang --</option>
                                        <option value="radial">Cabang Radial</option>
                                        <option value="cipto">Cabang Cipto</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-secondary">Dokter Spesialis</label>
                                    <select class="form-select bg-light" name="id_dokter" id="pilihDokter" disabled required>
                                        <option value="" selected disabled>-- Pilih Cabang Dulu --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary">Pilih Tanggal</label>
                                <?php 
                                    $besok = date('Y-m-d', strtotime('+1 day'));
                                ?>
                                <input type="date" class="form-control bg-light" name="tanggal" id="pilihTanggal" 
                                    value="<?= $besok ?>" 
                                    min="<?= $besok ?>" 
                                    max="<?= $besok ?>" 
                                    required>
                                <small class="text-muted italic">Pendaftaran hanya dibuka untuk jadwal besok.</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-secondary">Pilih Slot Jam</label>
                                <select class="form-select bg-light" name="jam" id="pilihJam" disabled required>
                                    <option value="" selected disabled>-- Pilih Dokter Dulu --</option>
                                </select>
                            </div>
                        </div>

                            <h5 class="fw-bold text-blue border-bottom pb-2 mb-3 mt-4">2. Data Pasien</h5>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold text-secondary">Nama Pasien</label>
                                    <input type="text" 
                                        class="form-control bg-light" 
                                        name="nama_pasien" 
                                        value="<?= session()->get('nama_pasien') ?>" 
                                        required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold text-secondary">Umur (Tahun)</label>
                                    <input type="number" class="form-control bg-light" name="umur" placeholder="Contoh: 25" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>Nomor HP (WhatsApp)</label>
                                <input type="text" name="no_hp" class="form-control" value="<?= $profil_pasien['no_hp'] ?? '' ?>">
                            </div>
                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control"><?= $profil_pasien['alamat'] ?? '' ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-bold text-secondary">Keluhan Pasien</label>
                                    <textarea class="form-control bg-light" name="keluhan" rows="3" placeholder="Ceritakan keluhan yang dirasakan..." required></textarea>
                                    <small class="text-muted">Keluhan ini akan membantu dokter mempersiapkan pemeriksaan.</small>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-orange btn-lg fw-bold shadow-sm">
                                    <i class="bi bi-calendar-check me-2"></i> Konfirmasi Reservasi
                                </button>
                            </div>
                        </form>
                        
                        </div> </div> <div class="card shadow-sm border-0 mt-5">
                        <div class="card-header bg-blue text-white">
                            <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Reservasi Anda</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No. Reservasi</th>
                                            <th>Dokter</th>
                                            <th>Tanggal & Jam</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($riwayat)) : ?>
                                            <?php foreach ($riwayat as $row) : ?>
                                            <tr>
                                                <td><strong><?= $row['no_reservasi'] ?></strong></td>
                                                <td><?= $row['nama_dokter'] ?></td>
                                                <td><?= date('d M Y', strtotime($row['tanggal_reservasi'])) ?> - <?= $row['jam_reservasi'] ?></td>
                                                <td class="text-center">
                                                <?php 
                                                    if ($row['status'] == 'pending') {
                                                        $bg = 'warning';
                                                        $text = 'text-dark';
                                                    } elseif ($row['status'] == 'konfirmasi') {
                                                        $bg = 'info';
                                                        $text = 'text-white';
                                                    } elseif ($row['status'] == 'selesai') {
                                                        $bg = 'success';
                                                        $text = 'text-white';
                                                    } elseif ($row['status'] == 'batal') {
                                                        $bg = 'danger';
                                                        $text = 'text-white';
                                                    } else {
                                                        $bg = 'secondary';
                                                        $text = 'text-white';
                                                    }
                                                ?>
                                                <span class="badge bg-<?= $bg ?> <?= $text ?> px-3 py-2 rounded-pill">
                                                    <?= ucfirst($row['status']) ?>
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <?php if ($row['status'] == 'pending') : ?>
                                                        <a href="<?= base_url('pasien/reservasi/batal/' . $row['id_reservasi']) ?>" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Yakin ingin membatalkan reservasi ini?')">
                                                            <i class="bi bi-x-circle"></i> Batal
                                                        </a>

                                                    <?php elseif ($row['status'] == 'konfirmasi') : ?>
                                                        <a href="<?= base_url('pasien/reservasi/bukti/' . $row['id_reservasi']) ?>" 
                                                        class="btn btn-sm btn-primary" target="_blank">
                                                            <i class="bi bi-printer"></i> Bukti Reservasi
                                                        </a>

                                                    <?php elseif ($row['status'] == 'selesai') : ?>
                                                        <span class="badge bg-light text-success border">Kunjungan Selesai</span>
                                                        
                                                    <?php elseif ($row['status'] == 'batal') : ?>
                                                        <span class="text-muted small">Dibatalkan</span>

                                                        <?php if ($row['status'] == 'batal' && !empty($row['komentar_batal'])) : ?>
                                                            <div class="mt-1">
                                                                <button type="button" 
                                                                        class="btn btn-link p-0 text-danger fw-bold text-decoration-none small" 
                                                                        style="font-size: 0.75rem; cursor: pointer;"
                                                                        data-bs-toggle="popover" 
                                                                        data-bs-placement="bottom" 
                                                                        title="Alasan Pembatalan" 
                                                                        data-bs-content="<?= htmlspecialchars($row['komentar_batal']) ?>">
                                                                        <i class="bi bi-chat-left-text-fill me-1"></i>Lihat Alasan
                                                                </button>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else : ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada riwayat reservasi.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#pilihCabang').on('change', function() {
        var cabang = $(this).val();
        
        
        $('#pilihDokter').prop('disabled', false).html('<option value="" selected disabled>-- Memuat Dokter... --</option>');
        $('#pilihJam').prop('disabled', true).html('<option value="" selected disabled>-- Pilih Dokter Dulu --</option>');

        
        $.ajax({
            url: "<?= base_url('pasien/getDokterByCabang') ?>/" + cabang,
            type: "GET",
            dataType: "JSON",
            success: function(data) {
                var html = '<option value="" selected disabled>-- Pilih Dokter --</option>';
                if (data.length > 0) {
                    $.each(data, function(key, item) {
                        html += '<option value="' + item.id_dokter + '">' + item.nama_dokter + '</option>';
                    });
                } else {
                    html = '<option value="" disabled>Tidak ada dokter di cabang ini</option>';
                }
                $('#pilihDokter').html(html);
            }
        });
    });

    $('#pilihDokter, #pilihTanggal').on('change', function() {
        var id_dokter = $('#pilihDokter').val();
        var cabang    = $('#pilihCabang').val();
        var tanggal   = $('#pilihTanggal').val();

        if (id_dokter && cabang && tanggal) {
            $('#pilihJam').prop('disabled', false).html('<option value="" selected disabled>-- Memuat Jam... --</option>');

            $.ajax({
                url: "<?= base_url('reservasi/getSlots') ?>", 
                type: "POST",
                data: { 
                    id_dokter: id_dokter, 
                    cabang: cabang, 
                    tanggal: tanggal 
                },
                dataType: "JSON",
                success: function(response) {
                    $('#pilihJam').empty();
                    if(response.status === 'success' && response.data.length > 0) {
                        $('#pilihJam').append('<option value="" selected disabled>-- Pilih Jam --</option>');
                        $.each(response.data, function(key, slot) {
                            $('#pilihJam').append('<option value="'+slot.value+'">'+slot.label+'</option>');
                        });
                    } else {
                        $('#pilihJam').append('<option value="" selected disabled>Dokter tidak praktik di hari tersebut</option>');
                    }
                }
            });
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl, {
            trigger: 'click' 
        })
    })
});
</script>
<?= $this->endSection() ?>