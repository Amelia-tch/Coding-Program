<?php

namespace App\Controllers;

use App\Models\LayananModel;

Class Pasien extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

//halaman utama (beranda)
    public function index()
    {
        $model = new \App\Models\ProfilModel();
        $bannerModel = new \App\Models\BannerModel();
        
        $data = [
            'profil' => $model->first(),
            'banners' => $bannerModel->findAll()
        ];

        return view('pasien/beranda', $data);
    }

//halaman login
    public function login()
    {
        if ($this->session->get('pasien_logged_in')) {
            return redirect()->to(base_url('reservasi'));
        }

        $data = ['title' => 'Login / Daftar - Klinik Adhitia'];
        return view('pasien/login', $data);
    }

//menu tentang
     public function tentang()
    {
        $model = new \App\Models\ProfilModel();

        $data['profil'] = $model->first();
        $data['title']  = 'Tentang Kami - Klinik Adhitia';

        return view('pasien/tentang', $data);
    }

//menu layanan
     public function layanan()
    {
        $model = new LayananModel();

        $data = [
            'title'   => 'Layanan & Fasilitas - Klinik Adhitia',
            'layanan' => $model->findAll() 
        ];

        return view('pasien/layanan', $data);
    }
    
//menu jadwal dokter
    public function jadwal()
    {
        $jadwalModel = new \App\Models\JadwalModel();
        
        $rawJadwal = $jadwalModel->select('jadwal_dokter.*, dokter.nama_dokter, dokter.spesialisasi')
            ->join('dokter', 'dokter.id_dokter = jadwal_dokter.id_dokter')
            ->where('status_publish', 'publish')
            ->orderBy('FIELD(jadwal_dokter.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu")', '', false)
            ->findAll();

        $groupedJadwal = [];
        foreach ($rawJadwal as $row) {
            $hari = $row['hari'];
            $cabang = strtolower($row['cabang']);
            
            if (!isset($groupedJadwal[$cabang][$hari])) {
                $groupedJadwal[$cabang][$hari] = [];
            }

            $groupedJadwal[$cabang][$hari][] = [
                'spesialisasi' => $row['spesialisasi'],
                'nama_dokter'  => $row['nama_dokter'],
                'jam'          => substr($row['jam_mulai'], 0, 5) . ' - ' . substr($row['jam_selesai'], 0, 5)
            ];
        }

        $data = [
            'title'  => 'Jadwal Praktik Dokter - Klinik Adhitia',
            'jadwal' => $groupedJadwal
        ];

        return view('pasien/jadwal', $data);
    }

//menu reservasi
    public function reservasi()
    {
        $id_pasien = session()->get('id_pasien');
        $reservasiModel = new \App\Models\ReservasiModel();
        $pasienModel = new \App\Models\PasienModel();

        $data['profil_pasien'] = $pasienModel->find($id_pasien);

        $data['riwayat'] = $reservasiModel->select('reservasi.*, dokter.nama_dokter')
            ->join('dokter', 'dokter.id_dokter = reservasi.id_dokter')
            ->where('id_pasien', $id_pasien)
            ->orderBy('id_reservasi', 'DESC')
            ->findAll();

        return view('pasien/reservasi', $data);
    }

//menu ulasan
    public function ulasan()
    {
        $ulasanModel = new \App\Models\UlasanModel();
        $id_pasien = session()->get('id_pasien');
        $data = [
            'title'  => 'Ulasan Pasien - Klinik Adhitia',
            'ulasan' => $ulasanModel->where('status', 'publikasi')
                                ->orderBy('tanggal', 'DESC')
                                ->findAll(),
            'sudah_ulas' => $ulasanModel->where('id_pasien', $id_pasien)->countAllResults()
        ];
        return view ('pasien/ulasan', $data);
    }

//MEMPROSES FORM (POST)
    public function registerProcess()
    {
        $pasienModel = new \App\Models\PasienModel();

        $password = $this->request->getPost('password');
        $konfirmasiPassword = $this->request->getPost('konfirmasi_password');
        $email = $this->request->getPost('email');

        if ($password !== $konfirmasiPassword) {
            $this->session->setFlashdata('error', 'Konfirmasi password tidak sama!');
            $this->session->setFlashdata('form_aktif', 'daftar'); 
            return redirect()->back()->withInput();
        }

        $token = bin2hex(random_bytes(32));

        $data = [
            'nama_lengkap'             => $this->request->getPost('nama'),
            'no_hp'                    => $this->request->getPost('no_hp'),
            'email'                    => $email,
            'password'                 => password_hash($password, PASSWORD_DEFAULT),
            'alamat'                   => $this->request->getPost('alamat'),
            'email_verification_token' => $token,
            'is_verified'              => 0 
        ];

        $pasienModel->insert($data);
        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setSubject('Verifikasi Akun Klinik Adhitia');
        $verificationLink = base_url("pasien/verify?token=" . $token); 
        
        $message = "Halo " . $this->request->getPost('nama') . ",<br><br>Terima kasih telah mendaftar. Silakan klik link berikut untuk mengaktifkan akun Anda:<br><br><a href='" . $verificationLink . "'>Verifikasi Akun Saya</a>";
        
        $emailService->setMessage($message);
        $emailService->send();

        $this->session->setFlashdata('success', 'Pendaftaran berhasil! Silakan cek kotak masuk/spam Email Anda untuk verifikasi.');
        $this->session->setFlashdata('form_aktif', 'daftar');
    
        return redirect()->back();
    }

    public function verify()
    {
        $pasienModel = new \App\Models\PasienModel();
        $token = $this->request->getGet('token'); 

        $dataPasien = $pasienModel->where('email_verification_token', $token)->first();

        if ($dataPasien) {
            $pasienModel->update($dataPasien['id_pasien'], [
                'is_verified' => 1,
                'email_verification_token' => null
            ]);
            
            $this->session->setFlashdata('success', 'Email berhasil diverifikasi! Sekarang Anda sudah bisa login.');
            $this->session->setFlashdata('form_aktif', 'login');
        } else {
            $this->session->setFlashdata('error', 'Link verifikasi tidak valid atau sudah kadaluwarsa!');
            $this->session->setFlashdata('form_aktif', 'login');
        }

        return redirect()->to(base_url('login'));
    }

    public function loginProcess()
    {
        $pasienModel = new \App\Models\PasienModel();

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $dataPasien = $pasienModel->where('email', $email)->first();
        
        if ($dataPasien) {
            if (password_verify($password, $dataPasien['password'])) {
                if ($dataPasien['is_verified'] == 0) {
                    $this->session->setFlashdata('error', 'Akun belum aktif! Silakan cek email Anda untuk melakukan verifikasi.');
                    $this->session->setFlashdata('form_aktif', 'login');
                    return redirect()->back()->withInput();
                }

                $this->session->set([
                    'pasien_logged_in' => true,
                    'id_pasien'        => $dataPasien['id_pasien'],
                    'nama_pasien'      => $dataPasien['nama_lengkap'],
                    'alamat_pasien'    => $dataPasien['alamat']
                ]);
                $this->session->setFlashdata('success_login', 'Berhasil masuk! Selamat datang di sistem reservasi Adhitia.');
                return redirect()->to(base_url('reservasi'));
                
            } else {
                $this->session->setFlashdata('error', 'Password salah!');
                $this->session->setFlashdata('form_aktif', 'login');
                return redirect()->back()->withInput();
            }
        } else {
            $this->session->setFlashdata('error', 'Email tidak terdaftar!');
            $this->session->setFlashdata('form_aktif', 'login');
            return redirect()->back()->withInput();
        }
    }

    public function logout()
    {
        $this->session->remove(['pasien_logged_in', 'id_pasien', 'nama_pasien', 'alamat_pasien']);
        return redirect()->to(base_url('/'));
    }

    public function simpanReservasi()
    {
        if (!$this->session->get('pasien_logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $reservasiModel = new \App\Models\ReservasiModel();

        $id_dokter = $this->request->getPost('id_dokter');
        $cabang    = $this->request->getPost('cabang');
        $tanggal   = $this->request->getPost('tanggal');
        $jam       = $this->request->getPost('jam');
        $nama      = $this->request->getPost('nama_pasien');
        $umur      = $this->request->getPost('umur');
        $keluhan   = $this->request->getPost('keluhan');
        $no_hp     = $this->request->getPost('no_hp');
        $alamat    = $this->request->getPost('alamat');

        $db = \Config\Database::connect();
        $jumlah = $db->table('reservasi')->where('tanggal_reservasi', $tanggal)->countAllResults();
        $no_reservasi = 'RES-' . date('Ymd', strtotime($tanggal)) . '-' . str_pad($jumlah + 1, 3, '0', STR_PAD_LEFT);

        $dataReservasi = [
            'no_reservasi'      => $no_reservasi,
            'id_pasien'         => $this->session->get('id_pasien'),
            'id_dokter'         => $id_dokter,
            'cabang'            => $cabang,
            'tanggal_reservasi' => $tanggal,
            'jam_reservasi'     => $jam,
            'nama_pasien_daftar'=> $nama,
            'umur'              => $umur,
            'keluhan'           => $keluhan,
            'no_hp'             => $no_hp,
            'alamat'            => $alamat,
            'status'            => 'pending'
        ];

        if ($reservasiModel->insert($dataReservasi)) {
            session()->setFlashdata('success', 'Reservasi berhasil dibuat!');
            return redirect()->to(base_url('pasien/reservasi'));
        } else {
            session()->setFlashdata('error', 'Gagal membuat reservasi.');
            return redirect()->back()->withInput();
        }
    }

    public function batalkanReservasi($id)
    {
        $reservasiModel = new \App\Models\ReservasiModel();
        $id_pasien = session()->get('id_pasien');

        $data = $reservasiModel->where(['id_reservasi' => $id, 'id_pasien' => $id_pasien])->first();

        if ($data) {
            if ($data['status'] == 'pending') {
                $reservasiModel->update($id, ['status' => 'batal']);
                session()->setFlashdata('success', 'Reservasi Anda telah dibatalkan.');
            } else {
                session()->setFlashdata('error', 'Reservasi yang sudah dikonfirmasi tidak bisa dibatalkan sendiri. Silakan hubungi klinik.');
            }
        }

        return redirect()->to(base_url('pasien/reservasi'));
    }

    public function bukti($id)
    {
        $id_pasien = session()->get('id_pasien');
        $reservasiModel = new \App\Models\ReservasiModel();

        $data['reservasi'] = $reservasiModel->select('reservasi.*, dokter.nama_dokter')
            ->join('dokter', 'dokter.id_dokter = reservasi.id_dokter')
            ->where(['id_reservasi' => $id, 'id_pasien' => $id_pasien])
            ->first();

        if (!$data['reservasi']) {
            return redirect()->to(base_url('pasien/reservasi'))->with('error', 'Data tidak ditemukan.');
        }

        return view('pasien/bukti_reservasi', $data);
    }

    
    public function getDokterByCabang($cabang)
    {
        $db = \Config\Database::connect();
        $data = $db->table('jadwal_dokter')
            ->select('dokter.id_dokter, dokter.nama_dokter')
            ->join('dokter', 'dokter.id_dokter = jadwal_dokter.id_dokter')
            ->where('jadwal_dokter.cabang', $cabang)
            ->where('status_publish', 'publish')
            ->groupBy('dokter.id_dokter')
            ->get()->getResultArray();

        return $this->response->setJSON($data);
    }

    public function getSlots()
    {
        $id_dokter = $this->request->getPost('id_dokter');
        $cabang    = $this->request->getPost('cabang');
        $tanggal   = $this->request->getPost('tanggal'); 

        if (!$id_dokter || !$tanggal) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak lengkap']);
        }

        
        $namaHariInggris = date('l', strtotime($tanggal));
        $daftarHari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $hariCari = $daftarHari[$namaHariInggris];

        $jadwalModel = new \App\Models\JadwalModel();
        $reservasiModel = new \App\Models\ReservasiModel();

        
        $jadwal = $jadwalModel->where([
            'id_dokter' => $id_dokter,
            'cabang'    => $cabang,
            'hari'      => $hariCari,
            'status_publish' => 'publish'
        ])->first();

        if (!$jadwal) {
            return $this->response->setJSON(['status' => 'empty', 'message' => 'Dokter tidak praktik pada hari tersebut']);
        }

        
        $booked = $reservasiModel->where([
            'id_dokter' => $id_dokter,
            'tanggal_reservasi' => $tanggal, 
            'status !=' => 'batal'
        ])->findColumn('jam_reservasi') ?? [];

        
        $slots = [];
        $start = strtotime($jadwal['jam_mulai']);
        $end   = strtotime($jadwal['jam_selesai']);

        while ($start < $end) {
            $timeSlot = date('H:i:s', $start);
            
            
            if (!in_array($timeSlot, $booked)) {
                $slots[] = [
                    'value' => $timeSlot,
                    'label' => date('H:i', $start) . ' WIB'
                ];
            }
            $start = strtotime('+30 minutes', $start);
        }

        return $this->response->setJSON(['status' => 'success', 'data' => $slots]);
    }

    public function simpanUlasan()
    {
        if (!session()->get('pasien_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $ulasanModel = new \App\Models\UlasanModel();

        
        $cekUlasan = $ulasanModel->where('id_pasien', session()->get('id_pasien'))->countAllResults();
        if ($cekUlasan >= 1) {
            return redirect()->to(base_url('ulasan'))->with('error', 'Anda sudah memberikan ulasan sebelumnya.');
        }

        if (!$this->validate([
            'rating'   => 'required',
            'komentar' => 'required|min_length[5]'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Mohon isi rating dan komentar dengan benar.');
        }

        $dataUlasan = [
            'id_pasien' => session()->get('id_pasien'),
            'rating'    => $this->request->getPost('rating'),
            'komentar'  => $this->request->getPost('komentar'),
            'status'    => 'pending',
            'tanggal'   => date('Y-m-d'),
        ];

        if ($ulasanModel->insert($dataUlasan)) {
            session()->setFlashdata('success', 'Terima kasih! Ulasan Anda menunggu validasi admin.');
        } else {
            session()->setFlashdata('error', 'Gagal mengirim ulasan.');
        }

        return redirect()->to(base_url('ulasan'));
    }
}