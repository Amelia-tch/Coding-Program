<!DOCTYPE html>
<html lang="id">
<head>
    <title>Bukti Reservasi - <?= $reservasi['no_reservasi'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none; } }
        .card-ticket { border: 2px dashed #000; border-radius: 15px; }
    </style>
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-ticket shadow-sm bg-white p-4">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-0">APOTEK & PRAKTIK BERSAMA ADHITIA</h4>
                        <p class="text-muted small">Bukti Reservasi Online</p>
                        <hr>
                    </div>

                    <div class="row mb-3">
                        <div class="col-5 text-muted">No. Reservasi</div>
                        <div class="col-7 fw-bold">: <?= $reservasi['no_reservasi'] ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5 text-muted">Nama Pasien</div>
                        <div class="col-7">: <?= $reservasi['nama_pasien_daftar'] ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5 text-muted">Dokter</div>
                        <div class="col-7">: <?= $reservasi['nama_dokter'] ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5 text-muted">Jadwal</div>
                        <div class="col-7">: <?= date('d F Y', strtotime($reservasi['tanggal_reservasi'])) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5 text-muted">Jam</div>
                        <div class="col-7">: <?= $reservasi['jam_reservasi'] ?> WIB</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-5 text-muted">Keluhan</div>
                        <div class="col-7">: <?= $reservasi['keluhan'] ?: '-' ?></div>
                    </div>

                    <div class="alert alert-success text-center mt-4">
                        <small>Silakan tunjukkan bukti ini kepada petugas pendaftaran saat tiba di klinik.</small>
                    </div>

                    <div class="text-center no-print mt-3">
                        <button onclick="window.print()" class="btn btn-dark btn-sm">
                            <i class="bi bi-printer"></i> Cetak / Simpan PDF
                        </button>
                        <a href="<?= base_url('pasien/reservasi') ?>" class="btn btn-link btn-sm text-muted">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>