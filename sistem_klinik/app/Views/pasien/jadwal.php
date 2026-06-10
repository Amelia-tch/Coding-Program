<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Jadwal Praktik Dokter</h2>
        <p class="text-muted">Informasi jadwal dokter Adhitia yang diperbarui secara berkala.</p>
    </div>

    <ul class="nav nav-tabs justify-content-center mb-4" id="jadwalTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold px-4" id="radial-tab" data-bs-toggle="tab" data-bs-target="#radial-pane" type="button" role="tab">Cabang Radial</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4" id="cipto-tab" data-bs-toggle="tab" data-bs-target="#cipto-pane" type="button" role="tab">Cabang Cipto</button>
        </li>
    </ul>

    <div class="tab-content" id="jadwalTabsContent">
        <div class="tab-pane fade show active" id="radial-pane" role="tabpanel">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="text-white text-center" style="background-color: #fd7e14;">
                        <tr>
                            <th style="width: 15%;">Hari</th>
                            <th style="width: 25%;">Spesialisasi</th>
                            <th style="width: 35%;">Nama Dokter</th>
                            <th style="width: 25%;">Jam Praktik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $hari_order = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                        $adaRadial = false;
                        $warnaCounter = 0; 

                        foreach ($hari_order as $h) :
                            if (isset($jadwal['radial'][$h])) :
                                $adaRadial = true;
                                $jumlahDokter = count($jadwal['radial'][$h]);
                                $bgColor = ($warnaCounter % 2 == 0) ? '#f2f2f2' : '#ffffff';
                                
                                foreach ($jadwal['radial'][$h] as $index => $d) :
                        ?>
                            <tr style="background-color: <?= $bgColor ?> !important;">
                                <?php if ($index === 0) : ?>
                                    <td rowspan="<?= $jumlahDokter ?>" class="text-center fw-bold" style="vertical-align: middle; border-right: 2px solid #dee2e6; background-color: <?= $bgColor ?> !important;">
                                        <?= $h ?>
                                    </td>
                                <?php endif; ?>

                                <td class="px-3" style="background-color: transparent !important;">
                                    <span class="badge bg-white text-primary border w-100 py-2"><?= $d['spesialisasi'] ?></span>
                                </td>
                                <td class="fw-bold px-3 text-dark" style="background-color: transparent !important;"><?= $d['nama_dokter'] ?></td>
                                <td class="text-center" style="background-color: transparent !important;">
                                    <span class="badge p-2" style="background-color: #fff3e0; color: #e65100; border: 1px solid #ffe0b2;">
                                        <i class="bi bi-clock me-1"></i> <?= $d['jam'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php 
                                endforeach; 
                                $warnaCounter++; 
                            endif;
                        endforeach; 

                        if (!$adaRadial) echo '<tr><td colspan="4" class="text-center py-5 text-muted">Belum ada jadwal untuk Cabang Radial.</td></tr>';
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="cipto-pane" role="tabpanel">
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="text-white text-center" style="background-color: #fd7e14;">
                        <tr>
                            <th style="width: 15%;">Hari</th>
                            <th style="width: 25%;">Spesialisasi</th>
                            <th style="width: 35%;">Nama Dokter</th>
                            <th style="width: 25%;">Jam Praktik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $adaCipto = false;
                        $warnaCounterCipto = 0; 

                        foreach ($hari_order as $h) :
                            if (isset($jadwal['cipto'][$h])) :
                                $adaCipto = true;
                                $jumlahDokter = count($jadwal['cipto'][$h]);
                                
                                $bgColorCipto = ($warnaCounterCipto % 2 == 0) ? '#f2f2f2' : '#ffffff';

                                foreach ($jadwal['cipto'][$h] as $index => $d) :
                        ?>
                            <tr style="background-color: <?= $bgColorCipto ?> !important;">
                                <?php if ($index === 0) : ?>
                                    <td rowspan="<?= $jumlahDokter ?>" class="text-center fw-bold" style="vertical-align: middle; border-right: 2px solid #dee2e6; background-color: <?= $bgColorCipto ?> !important;">
                                        <?= $h ?>
                                    </td>
                                <?php endif; ?>

                                <td class="px-3" style="background-color: transparent !important;">
                                    <span class="badge bg-white text-primary border w-100 py-2"><?= $d['spesialisasi'] ?></span>
                                </td>
                                <td class="fw-bold px-3 text-dark" style="background-color: transparent !important;"><?= $d['nama_dokter'] ?></td>
                                <td class="text-center" style="background-color: transparent !important;">
                                    <span class="badge p-2" style="background-color: #fff3e0; color: #e65100; border: 1px solid #ffe0b2;">
                                        <i class="bi bi-clock me-1"></i> <?= $d['jam'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php 
                                endforeach;
                                $warnaCounterCipto++;
                            endif;
                        endforeach; 

                        if (!$adaCipto) echo '<tr><td colspan="4" class="text-center py-5 text-muted">Belum ada jadwal untuk Cabang Cipto.</td></tr>';
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="<?= base_url('reservasi') ?>" class="btn btn-lg px-5 fw-bold text-white shadow-sm" style="background-color: #fd7e14; border-radius: 30px;">
            </i>Buat Reservasi Sekarang
        </a>
    </div>
</div>

<style>
    .nav-tabs .nav-link { color: #495057; border: none; border-bottom: 3px solid transparent; }
    .nav-tabs .nav-link.active { color: #fd7e14 !important; border: none; border-bottom: 3px solid #fd7e14 !important; background: transparent; }
    .table td {
        background-color: inherit !important;
    }
</style>

<?= $this->endSection() ?>