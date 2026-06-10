<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold text-secondary mb-1">Kelola Jadwal Dokter</h4>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white pt-4 pb-0 border-bottom-0">
        <ul class="nav nav-tabs" id="jadwalTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold text-primary" id="input-tab" data-bs-toggle="tab" data-bs-target="#input-pane" type="button" role="tab">1. Tambah Jadwal</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold text-success" id="generate-tab" data-bs-toggle="tab" data-bs-target="#generate-pane" type="button" role="tab">2. Generate (CSP) & Publikasi</button>
            </li>
        </ul>
    </div>

    <div class="card-body p-4">
        <div class="tab-content" id="jadwalTabsContent">
            
            <!-- TAB 1: TAMBAH JADWAL -->
            <div class="tab-pane fade show active" id="input-pane" role="tabpanel">
                <div class="alert alert-primary bg-opacity-10 border-primary border-start border-4">
                    Atur preferensi jadwal dokter di cabang Anda. Sistem akan memvalidasi jadwal ini dengan cabang lain saat proses Generate.
                </div>
                
                <form action="<?= base_url('admin/jadwal/simpan_preferensi') ?>" method="POST" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Pilih Dokter</label>
                        <select class="form-select" name="id_dokter" required>
                            <option value="">-- Pilih Dokter --</option>
                            <?php foreach ($dokter as $d) : ?>
                                <option value="<?= $d['id_dokter'] ?>"><?= $d['nama_dokter'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Cabang</label>
                        
                        <input type="text" class="form-control bg-light" value="Cabang <?= ucfirst(session()->get('cabang_admin')) ?>" readonly>

                        
                        <input type="hidden" name="cabang" value="<?= session()->get('cabang_admin') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Pilih Hari <span class="text-danger">*</span>
                            <button type="button" class="btn btn-sm btn-link p-0 ms-2 text-decoration-none" onclick="pilihSeninJumat('jadwal')">
                                <i class="bi bi-check2-all"></i> (Pilih Senin-Jumat)
                            </button>
                        </label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']; ?>
                            <?php foreach ($daftarHari as $h) : ?>
                                
                                <input type="checkbox" class="btn-check cb-hari-jadwal <?= in_array($h, ['Sabtu', 'Minggu']) ? 'akhir-pekan' : 'hari-kerja' ?>" name="hari[]" id="j-<?= $h ?>" value="<?= $h ?>">
                                <label class="btn btn-outline-primary btn-sm px-3" for="j-<?= $h ?>"><?= $h ?></label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Jam Mulai</label>
                        <input type="time" class="form-control" name="jam_mulai" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Jam Selesai</label>
                        <input type="time" class="form-control" name="jam_selesai" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambahkan ke Draft</button>
                    </div>
                </form>

                <hr class="my-4">
                <a href="<?= base_url('admin/draftkanSemuaJadwal') ?>" 
                    class="btn btn-outline-danger shadow-sm mb-3" 
                    onclick="return confirm('Peringatan: Semua jadwal yang sedang tampil di halaman pasien akan ditarik kembali menjadi Draft. Lanjutkan?')">
                        <i class="bi bi-shield-lock me-2"></i> Mode Maintenance (Tarik ke Draft)
                </a>
                <h6 class="fw-bold mb-3">Draft Jadwal (Belum Terverifikasi Algoritma)</h6>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Dokter</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Aksi</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($draft_jadwal as $dj) : ?>
                            <tr>
                                <td><?= $dj['nama_dokter'] ?></td>
                                <td><?= $dj['hari'] ?></td>
                                <td><?= substr($dj['jam_mulai'], 0, 5) ?> - <?= substr($dj['jam_selesai'], 0, 5) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditJadwal<?= $dj['id_jadwal'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    
                                    <a href="<?= base_url('admin/hapusJadwal/' . $dj['id_jadwal']) ?>" 
                                    class="btn btn-sm btn-outline-danger" 
                                    onclick="return confirm('Hapus draft ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalEditJadwal<?= $dj['id_jadwal'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Draft Jadwal</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="<?= base_url('admin/updateJadwal/' . $dj['id_jadwal']) ?>" method="POST">
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Hari</label>
                                                    <select class="form-select" name="hari">
                                                        <?php $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']; ?>
                                                        <?php foreach($hari_list as $h): ?>
                                                            <option value="<?= $h ?>" <?= ($dj['hari'] == $h) ? 'selected' : '' ?>><?= $h ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <label class="form-label">Jam Mulai</label>
                                                        <input type="time" class="form-control" name="jam_mulai" value="<?= $dj['jam_mulai'] ?>">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">Jam Selesai</label>
                                                        <input type="time" class="form-control" name="jam_selesai" value="<?= $dj['jam_selesai'] ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TAB 3: GENERATE ALGORTIMA & PUBLIKASI -->
            <div class="tab-pane fade" id="generate-pane" role="tabpanel">
    <div class="text-center p-4 border rounded bg-light mb-4">
        <h5 class="fw-bold">Proses CSP Backtracking</h5>
        <p class="text-muted small">Sistem akan mengecek draft jadwal radial & cipto dan memastikan tidak ada dokter yang sama bertugas di waktu dan cabang yang berbeda.</p>
        
        
        <form action="<?= base_url('admin/jadwal/generate_csp') ?>" method="POST">
            <button type="submit" class="btn btn-success btn-lg fw-bold shadow">
                <i class="bi bi-cpu"></i> Generate Jadwal Sekarang
            </button>
        </form>
    </div>

    
    <?php if (session()->getFlashdata('csp_success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= session()->getFlashdata('csp_success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('csp_error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= session()->getFlashdata('csp_error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
    <?php if (session()->getFlashdata('hasil_csp')) : ?>
        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-clipboard-data"></i> Hasil Generate (Analisis Algoritma)</h6>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                <tr>
                    <th>Nama Dokter</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Cabang</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Aksi</th> </tr>
                </thead>
                
                <tbody>
                    <?php foreach (session()->getFlashdata('hasil_csp') as $hasil) : ?>
                        <tr class="<?= ($hasil['status_csp'] == 'Bentrok' || $hasil['status_csp'] == 'Cuti') ? 'table-danger' : 'table-success' ?>">
                            <td><?= $hasil['nama_dokter'] ?></td>
                            <td><?= $hasil['hari'] ?></td>
                            <td><?= $hasil['jam'] ?></td>
                            <td><?= ucfirst($hasil['cabang']) ?></td>
                            
                            <td>
                                <?php if ($hasil['status_csp'] == 'Aman') : ?>
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Aman</span>
                                <?php elseif ($hasil['status_csp'] == 'Solusi') : ?>
                                    <span class="badge bg-info text-dark"><i class="bi bi-lightbulb"></i> Solusi Ditemukan</span>
                                <?php else : ?>
                                    <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Bentrok</span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="<?= ($hasil['status_csp'] == 'Bentrok' || $hasil['status_csp'] == 'Cuti') ? 'text-danger' : 'text-primary' ?> fw-bold">
                                <small><?= $hasil['keterangan'] ?></small>
                            </td>

                            <td>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $hasil['id_jadwal'] ?>">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            
                            <a href="<?= base_url('admin/jadwal/hapus_generate/' . $hasil['id_jadwal']) ?>" 
                               class="btn btn-sm btn-outline-danger" 
                               onclick="return confirm('Yakin batal/hapus jadwal ini?');">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </div>

                        <div class="modal fade" id="editModal<?= $hasil['id_jadwal'] ?>" tabindex="-1" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <form action="<?= base_url('admin/jadwal/edit_generate') ?>" method="POST">
                                  <div class="modal-header bg-light">
                                    <h5 class="modal-title fs-6 fw-bold">Edit Jadwal: <?= $hasil['nama_dokter'] ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body text-start">
                                    <input type="hidden" name="id_jadwal" value="<?= $hasil['id_jadwal'] ?>">
                                    <p class="mb-2 text-muted small">Ubah jam jadwal secara manual untuk mengatasi bentrok.</p>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label fw-bold small">Jam Mulai</label>
                                            <input type="time" class="form-control form-control-sm" name="jam_mulai" value="<?= $hasil['jam_mulai_asli'] ?>" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-bold small">Jam Selesai</label>
                                            <input type="time" class="form-control form-control-sm" name="jam_selesai" value="<?= $hasil['jam_selesai_asli'] ?>" required>
                                        </div>
                                    </div>
                                  </div>
                                  <div class="modal-footer p-2">
                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-sm btn-primary">Simpan Perubahan</button>
                                  </div>
                              </form>
                            </div>
                          </div>
                        </div>
                        </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    
    <div class="mt-4 border-top pt-4">
        <div class="alert alert-info border-0 shadow-sm">
            <h6 class="fw-bold"><i class="bi bi-info-circle-fill me-2"></i> Konfirmasi Publikasi</h6>
            <p class="small mb-0">Pastikan semua jadwal di atas sudah sesuai (Status: <strong>Aman</strong> atau <strong>Solusi</strong>). Jadwal dengan status "Bentrok" tidak akan tampil di halaman pasien.</p>
        </div>
        
        <form action="<?= base_url('admin/jadwal/publikasi') ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mempublikasikan jadwal ini ke halaman pasien?')">
            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm py-3">
                <i class="bi bi-megaphone-fill me-2"></i> Publikasi ke Halaman Pasien
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>

<?php if (session()->getFlashdata('tab_aktif')) : ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var tabAktif = "<?= session()->getFlashdata('tab_aktif') ?>";
            var triggerEl = null;

            else if (tabAktif === 'generate') {
                triggerEl = document.querySelector('#generate-tab');
            }

            if (triggerEl) {
                var tabInstance = new bootstrap.Tab(triggerEl);
                tabInstance.show();
            }
        });
    </script>
<?php endif; ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        var tabAktif = "<?= session()->getFlashdata('tab_aktif') ?>";
        var triggerEl = null;

        if (tabAktif === 'generate') {
            
            triggerEl = document.querySelector('#generate-tab');
        } else if (tabAktif === 'tambah') {
            triggerEl = document.querySelector('#input-tab');
        }

        if (triggerEl) {
            var tabInstance = new bootstrap.Tab(triggerEl);
            tabInstance.show();
        }
    });
</script>
<?= $this->endSection() ?>