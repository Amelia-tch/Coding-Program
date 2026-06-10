<?php

namespace App\Controllers;

use App\Models\AdminModel;

Class Admin extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

//login & logout
    public function index()
    {
        if ($this->session->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/reservasi'));
        }
        return view('admin/login');
    }

    public function loginProcess()
    {
        $adminModel = new \App\Models\AdminModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $dataAdmin = $adminModel->where('username', $username)->first();

        if ($dataAdmin) {
            if ($password == $dataAdmin['password']) {

                $ses_data = [
                    'id_admin'        => $dataAdmin['id_admin'],
                    'nama_admin'      => $dataAdmin['nama_lengkap'],
                    'cabang_admin'    => $dataAdmin['cabang'],
                    'admin_logged_in' => TRUE
                ];
                $this->session->set($ses_data);

                return redirect()->to(base_url('admin/reservasi')); 
            } else {
                $this->session->setFlashdata('error', 'Password Salah');
                return redirect()->to(base_url('admin'));
            }
        } else {
            $this->session->setFlashdata('error', 'Username tidak ditemukan');
            return redirect()->to(base_url('admin'));
        }
    }

    public function logout()
    {
        $this->session->remove(['admin_logged_in', 'id_admin', 'nama_admin', 'cabang_admin']);
        $this->session->setFlashdata('success', 'Anda telah berhasil keluar dari sistem.');
        
        return redirect()->to(base_url('admin'));
    }


    public function utama()
    {
        if (!$this->session->get('admin_logged_in')) {
            return redirect()->to(base_url('admin'));
        }

        $cabangAdmin = $this->session->get('cabang_admin');
        $reservasiModel = new \App\Models\ReservasiModel();

        $keyword = $this->request->getGet('keyword');
        $tanggal = $this->request->getGet('tanggal');
        $status  = $this->request->getGet('status');

        $query = $reservasiModel->select('reservasi.*, dokter.nama_dokter')
            ->join('dokter', 'dokter.id_dokter = reservasi.id_dokter')
            ->where('reservasi.cabang', $cabangAdmin);

        if (!empty($keyword)) {
            $query->groupStart()
                ->like('reservasi.nama_pasien_daftar', $keyword)
                ->orLike('reservasi.no_reservasi', $keyword)
                ->groupEnd();
        }
        
        if (!empty($tanggal)) {
            $query->where('reservasi.tanggal_reservasi', $tanggal);
        }

        if (!empty($status)) {
            $query->where('reservasi.status', $status);
        }


        $dataReservasi = $query->orderBy('reservasi.id_reservasi', 'DESC')->findAll();

        $data = [
            'title'           => 'Kelola Reservasi - Cabang ' . strtoupper($cabangAdmin),
            'reservasi'       => $dataReservasi,
            'filter_keyword'  => $keyword,
            'filter_tanggal'  => $tanggal,
            'filter_status'   => $status
        ];

        return view('admin/reservasi', $data);
    }

//halaman beranda
    public function beranda()
    {
        if (!$this->session->get('admin_logged_in')) return redirect()->to(base_url('admin'));
        $model = new \App\Models\ProfilModel();
        
        $data['profil'] = $model->first(); 

        return view('admin/beranda', $data);
    }

//halaman banner beranda
    public function banner()
    {
        $bannerModel = new \App\Models\BannerModel();
        $data = [
            'title'  => 'Kelola Banner Slider',
            'banner' => $bannerModel->findAll()
        ];
        return view('admin/banner', $data);
    }

    public function simpanBanner()
    {
        $file = $this->request->getFile('file_banner');
        if ($file->isValid() && !$file->hasMoved()) {
            $namaBaru = $file->getRandomName();
            $file->move('uploads/', $namaBaru);

            $bannerModel = new \App\Models\BannerModel();
            $bannerModel->insert(['file_banner' => $namaBaru]);

            return redirect()->to(base_url('admin/banner'))->with('success', 'Banner berhasil ditambahkan.');
        }
        return redirect()->back()->with('error', 'Gagal upload gambar.');
    }

    public function hapusBanner($id)
    {
        $bannerModel = new \App\Models\BannerModel();
        $data = $bannerModel->find($id);

        if ($data) {
            if (file_exists('uploads/' . $data['file_banner'])) {
                unlink('uploads/' . $data['file_banner']);
            }
            $bannerModel->delete($id);
            return redirect()->to(base_url('admin/banner'))->with('success', 'Banner dihapus.');
        }
        return redirect()->to(base_url('admin/banner'));
    }

//halaman layanan
    public function layanan()
    {
        if (!$this->session->get('admin_logged_in')) return redirect()->to(base_url('admin'));
        $model = new \App\Models\LayananModel();
        $data['layanan'] = $model->findAll(); 
        return view('admin/layanan', $data);
    }

//halaman tentang
    public function tentang()
    {
        if (!$this->session->get('admin_logged_in')) return redirect()->to(base_url('admin'));
        $model = new \App\Models\ProfilModel();
        $data['profil'] = $model->first();

        return view('admin/tentang', $data);
    }
   
//halaman jadwal dokter
    public function jadwal()
    {
        if (!$this->session->get('admin_logged_in')) return redirect()->to(base_url('admin'));

        $cabangAdmin = $this->session->get('cabang_admin');
        
        $dokterModel = new \App\Models\DokterModel();
        $jadwalModel = new \App\Models\JadwalModel();

        $draft_jadwal = $jadwalModel->select('jadwal_dokter.*, dokter.nama_dokter')
                                    ->join('dokter', 'dokter.id_dokter = jadwal_dokter.id_dokter')
                                    ->where('jadwal_dokter.cabang', $cabangAdmin)
                                    ->where('jadwal_dokter.status_publish', 'draft')
                                    ->findAll();

        $data = [
            'title'        => 'Kelola Jadwal - Cabang ' . strtoupper($cabangAdmin),
            'dokter'       => $dokterModel->findAll(), 
            'draft_jadwal' => $draft_jadwal
        ];

        return view('admin/jadwal', $data);
    }

//halaman ulasan
    public function ulasan()
    {
        if (!$this->session->get('admin_logged_in')) return redirect()->to(base_url('admin'));
        $ulasanModel = new \App\Models\UlasanModel();
        
        $statusFilter = $this->request->getGet('status');

        $query = $ulasanModel->orderBy('tanggal', 'DESC');

        if (!empty($statusFilter)) {
            $query->where('status', $statusFilter);
        }

        $data = [
            'title'  => 'Kelola Ulasan Pasien',
            'ulasan' => $ulasanModel->orderBy('tanggal', 'DESC')->findAll(), 
            'total_pending' => $ulasanModel->where('status', 'pending')->countAllResults(), 
            'total_publish' => $ulasanModel->where('status', 'publikasi')->countAllResults(),
            'filter_sekarang' => $statusFilter
        ];
        return view('admin/ulasan', $data);
    }

//PROSES FORM & ALGORITMA
//edit beranda
    public function updateBeranda()
    {
        $model = new \App\Models\ProfilModel(); 
        $id = $this->request->getPost('id_profil');
        $dataLama = $model->find($id);

        $model->update($id, [
            'hero_title'    => $this->request->getPost('hero_title'),
            'hero_subtitle' => $this->request->getPost('hero_subtitle'),
            'instagram'     => $this->request->getPost('instagram'),
            'footer_text'   => $this->request->getPost('footer_text'),
        ]);
        
        $this->session->setFlashdata('pesan', 'Beranda berhasil diperbarui!');
        return redirect()->to(base_url('admin/beranda'));
    }

//edit tentang
    public function updateTentang()
    {
        $model = new \App\Models\ProfilModel();

        $id = $this->request->getPost('id_profil');
        
        $dataLama = $model->find($id);

        $fileFoto = $this->request->getFile('foto_profil');
        $namaFotoFinal = $dataLama['foto_profil'];

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFotoFinal = $fileFoto->getRandomName();
            
            if ($fileFoto->move(FCPATH . 'uploads/', $namaFotoFinal)) {
                
                $pathLama = FCPATH . 'uploads/' . $dataLama['foto_profil'];
                if ($dataLama['foto_profil'] != 'default_profil.jpg' && !empty($dataLama['foto_profil']) && file_exists($pathLama)) {
                    unlink($pathLama);
                }
            }
        }

        $simpan = [
            'id_profil'   => $id,
            'nama_klinik' => $this->request->getPost('nama_klinik'),
            'profil_teks' => $this->request->getPost('profil_teks'),
            'foto_profil' => $namaFotoFinal
        ];

        if ($model->save($simpan)) {
            session()->setFlashdata('pesan', 'Profil klinik berhasil diperbarui!');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui data.');
        }

        return redirect()->to(base_url('admin/tentang'));
    }

//simpan, edit, hapus layanan
    public function simpanLayanan()
    {
        $model = new \App\Models\LayananModel();

        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = 'default_layanan.jpg';

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads/', $namaGambar);
        }

        $model->save([
            'nama'      => $this->request->getPost('nama'),
            'kategori'  => $this->request->getPost('kategori'),
            'deskripsi' => $this->request->getPost('deskripsi') ?: '-',
            'gambar'    => $namaGambar
        ]);

        return redirect()->to(base_url('admin/layanan'))->with('pesan', 'Data layanan berhasil ditambahkan!');
    }

    public function updateLayanan()
    {
        $model = new \App\Models\LayananModel();
        $id = $this->request->getPost('id_layanan');
        $dataLama = $model->find($id);

        $fileGambar = $this->request->getFile('gambar');
        $namaGambarFinal = $dataLama['gambar'];

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambarFinal = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'uploads/', $namaGambarFinal);
            
            if ($dataLama['gambar'] != 'default_layanan.jpg' && !empty($dataLama['gambar']) && file_exists(FCPATH . 'uploads/' . $dataLama['gambar'])) {
                unlink(FCPATH . 'uploads/' . $dataLama['gambar']);
            }
        }

        
        $db = \Config\Database::connect();
        $db->table('layanan_fasilitas')->where('id_layanan', $id)->update([
            'nama'      => $this->request->getPost('nama'),
            'kategori'  => $this->request->getPost('kategori'),
            'deskripsi' => $this->request->getPost('deskripsi') ?: '-',
            'gambar'    => $namaGambarFinal
        ]);

        session()->setFlashdata('pesan', 'Data layanan berhasil diperbarui!');
        return redirect()->to(base_url('admin/layanan'));
    }

    public function hapusLayanan($id)
    {
        $model = new \App\Models\LayananModel();
        
        $data = $model->find($id);

        if ($data) {
            $namaFile = $data['gambar'];
            $pathFile = FCPATH . 'uploads/' . $namaFile;

            if ($namaFile != 'default_layanan.jpg' && !empty($namaFile) && file_exists($pathFile)) {
                unlink($pathFile);
            }

            $model->delete($id);

            session()->setFlashdata('pesan', 'Layanan berhasil dihapus!');
        }

        return redirect()->to(base_url('admin/layanan'));
    }

//setujui dan hapus ulasan
    public function setujuiUlasan($id_ulasan)
    {
        $ulasanModel = new \App\Models\UlasanModel();
        
        $dataUpdate = [
            'status' => 'publikasi'
        ];

        if ($ulasanModel->update($id_ulasan, $dataUpdate)) {
            session()->setFlashdata('success', 'Ulasan berhasil dipublikasikan!');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui status ulasan.');
        }
        
        return redirect()->to(base_url('admin/ulasan'));
    }

    public function hapusUlasan($id)
    {
        $ulasanModel = new \App\Models\UlasanModel();
        $ulasanModel->delete($id);
        
        session()->setFlashdata('pesan', 'Ulasan berhasil dihapus.');
        return redirect()->to(base_url('admin/ulasan'));
    }

//AREA ALGORITMA CSP BACKTRACKING
   public function simpanPreferensiJadwal()
    {
        $jadwalModel = new \App\Models\JadwalModel();

        $id_dokter   = $this->request->getPost('id_dokter');
        $cabang      = $this->request->getPost('cabang');
        $jam_mulai   = $this->request->getPost('jam_mulai');
        $jam_selesai = $this->request->getPost('jam_selesai');

        $hariArray = $this->request->getPost('hari');

        if (is_array($hariArray)) {
            foreach ($hariArray as $hari) {
                $data = [
                    'id_dokter'      => $id_dokter,
                    'cabang'         => $cabang,
                    'hari'           => $hari,
                    'jam_mulai'      => $jam_mulai,
                    'jam_selesai'    => $jam_selesai,
                    'status_publish' => 'draft'
                ];
                $jadwalModel->insert($data);
            }
        }

        $this->session->setFlashdata('success', 'Jadwal berhasil ditambahkan ke Draft.'); 
        $this->session->setFlashdata('tab_aktif', 'tambah'); 

        return redirect()->to(base_url('admin/jadwal'));
    }

    public function hapus_jadwal($id_jadwal)
    {
        $jadwalModel = new \App\Models\JadwalModel();
        
        $jadwalModel->delete($id_jadwal);
        
        $this->session->setFlashdata('success', 'Jadwal berhasil dihapus dari draft.');
        
        return redirect()->to(base_url('admin/jadwal')); 
    }

    
    public function generateCSP()
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $cabangAdmin = $this->session->get('cabang_admin');
        
        
        $draftSchedules = $jadwalModel->select('jadwal_dokter.*, dokter.nama_dokter')
                                      ->join('dokter', 'dokter.id_dokter = jadwal_dokter.id_dokter')
                                      ->orderBy('id_jadwal', 'ASC')
                                      ->findAll();
        
        $hasilEvaluasi = [];
        $acceptedSchedules = []; 

        $currentBranchDrafts = array_filter($draftSchedules, function($s) use ($cabangAdmin) {
            return $s['cabang'] == $cabangAdmin;
        });

        $otherBranchSchedules = array_filter($draftSchedules, function($s) use ($cabangAdmin) {
            return $s['cabang'] != $cabangAdmin;
        });

        foreach ($currentBranchDrafts as $currentSchedule) {
            $isSafe = false;
            $pesanError = "-";
            $solusiDitemukan = false;
            $alasanGeser = ""; 

            $jamAsliMulai = substr($currentSchedule['jam_mulai'], 0, 5);
            $jamAsliSelesai = substr($currentSchedule['jam_selesai'], 0, 5);
            $durasiDetik = strtotime($currentSchedule['jam_selesai']) - strtotime($currentSchedule['jam_mulai']);

            $batasPagi  = '08:00:00';
            $batasMalam = in_array($currentSchedule['hari'], ['Sabtu', 'Minggu']) ? '18:00:00' : '20:00:00';

            $ujiJamMulai = $currentSchedule['jam_mulai'];
            $ujiJamSelesai = $currentSchedule['jam_selesai'];

            while (strtotime($ujiJamSelesai) <= strtotime($batasMalam)) {
                $isSafe = true;
                $alasanGeser = "";


                
                if ($isSafe) {
                    foreach ($otherBranchSchedules as $other) {
                        if ($other['id_dokter'] == $currentSchedule['id_dokter'] && $other['hari'] == $currentSchedule['hari']) {
                            
                            
                            $pembandingMulai = $other['jam_mulai'];
                            $pembandingSelesai = $other['jam_selesai'];

                            
                            if ($ujiJamMulai < $pembandingSelesai && $ujiJamSelesai > $pembandingMulai) {
                                $alasanGeser = "Cabang " . ucfirst($other['cabang']);
                                
                                if ($durasiDetik > (strtotime($other['jam_selesai']) - strtotime($other['jam_mulai']))) {
                                    $isSafe = true; 
                                } else {
                                    $isSafe = false;
                                    break;
                                }
                            }
                        }
                    }
                }

                if ($isSafe) {
                    if ($ujiJamMulai != $currentSchedule['jam_mulai']) {
                        $solusiDitemukan = true;
                        $alasan = !empty($alasanGeser) ? $alasanGeser : "Jadwal Lain";
                        $pesanError = " ⚠️ Digeser ke (" . substr($ujiJamMulai, 0, 5) . ") karena bentrok dengan {$alasan}.";
                    }
                    $jadwalModel->update($currentSchedule['id_jadwal'], [
                        'jam_mulai'   => $ujiJamMulai,
                        'jam_selesai' => $ujiJamSelesai
                    ]);
                    break; 
                } else {
                    
                    $ujiJamMulai = date('H:i:s', strtotime($ujiJamMulai) + (30 * 60));
                    $ujiJamSelesai = date('H:i:s', strtotime($ujiJamMulai) + $durasiDetik);
                }
            }

            
            $statusFinal = 'Bentrok';

            if ($isSafe && $solusiDitemukan) {
                $statusFinal = 'Solusi';
            } else if ($isSafe) {
                $statusFinal = 'Aman';
            }

            
            if (!$isSafe) {
                $pesanError = " ❌ Slot " . ($durasiDetik/3600) . " jam tidak tersedia karena bentrok dengan {$alasanGeser}.";
            }

            $hasilEvaluasi[] = [
                'id_jadwal' => $currentSchedule['id_jadwal'],
                'nama_dokter' => $currentSchedule['nama_dokter'],
                'hari' => $currentSchedule['hari'],
                'jam_mulai_asli'   => $jamAsliMulai,    
                'jam_selesai_asli' => $jamAsliSelesai,
                'jam' => $isSafe ? substr($ujiJamMulai, 0, 5) . ' - ' . substr($ujiJamSelesai, 0, 5) : '-',
                'cabang' => $currentSchedule['cabang'],
                'status_csp' => $statusFinal,
                'keterangan' => $pesanError
            ];
        }

        $this->session->setFlashdata('hasil_csp', $hasilEvaluasi);
        $this->session->setFlashdata('tab_aktif', 'generate');
        return redirect()->to(base_url('admin/jadwal'));
    }

    public function updateJadwal($id_jadwal)
    {
        $jadwalModel = new \App\Models\JadwalModel();

        $data = [
            'hari'        => $this->request->getPost('hari'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai')
        ];

        if ($jadwalModel->update($id_jadwal, $data)) {
            session()->setFlashdata('success', 'Draft jadwal berhasil diperbarui.');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui jadwal.');
        }

        session()->setFlashdata('tab_aktif', 'tambah');
        return redirect()->to(base_url('admin/jadwal'));
    }

    public function editJadwalDariGenerate()
    {
        $jadwalModel = new \App\Models\JadwalModel();
        
        $id_jadwal = $this->request->getPost('id_jadwal');
        $data = [
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai')
        ];

        $jadwalModel->update($id_jadwal, $data);
        
        $this->session->setFlashdata('success', 'Jadwal berhasil di-Edit! Silakan Generate ulang.');
        $this->session->setFlashdata('tab_aktif', 'generate');
        
        return redirect()->to(base_url('admin/jadwal'));
    }

    public function hapusJadwalDariGenerate($id_jadwal)
    {
        $jadwalModel = new \App\Models\JadwalModel();
        
        $jadwalModel->delete($id_jadwal);
        
        $this->session->setFlashdata('success', 'Jadwal yang double berhasil dihapus. Silakan klik Generate ulang untuk melihat hasilnya.');
        
        $this->session->setFlashdata('tab_aktif', 'generate');
        
        return redirect()->to(base_url('admin/jadwal'));
    }

    public function publikasiJadwal()
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $cabangAdmin = $this->session->get('cabang_admin');

        $update = $jadwalModel->where('cabang', $cabangAdmin)
                            ->where('status_publish', 'draft')
                            ->set(['status_publish' => 'publish'])
                            ->update();

        if ($update) {
            session()->setFlashdata('success', 'Jadwal berhasil dipublikasikan ke halaman pasien!');
        } else {
            session()->setFlashdata('error', 'Gagal publikasi atau tidak ada draft.');
        }

        session()->setFlashdata('tab_aktif', 'generate');
        return redirect()->to(base_url('admin/jadwal'));
    }

    public function draftkanSemuaJadwal()
    {
        $jadwalModel = new \App\Models\JadwalModel();
        $cabangAdmin = $this->session->get('cabang_admin');

        $update = $jadwalModel->where('cabang', $cabangAdmin)
                            ->where('status_publish', 'publish')
                            ->set(['status_publish' => 'draft'])
                            ->update();

        if ($update) {
            session()->setFlashdata('success', 'Semua jadwal berhasil ditarik ke Draft. Pasien tidak dapat melihat jadwal untuk sementara.');
        } else {
            session()->setFlashdata('error', 'Gagal menarik jadwal atau memang tidak ada jadwal yang ter-publish.');
        }

        session()->setFlashdata('tab_aktif', 'kelola');
        return redirect()->to(base_url('admin/jadwal'));
    }

//edit status reservasi
    public function updateStatusReservasi($id_reservasi, $status)
    {
        $reservasiModel = new \App\Models\ReservasiModel();

        $statusValid = ['pending', 'konfirmasi', 'selesai', 'batal'];
        if (!in_array($status, $statusValid)) {
            $this->session->setFlashdata('error', 'Status tidak valid!');
            return redirect()->back();
        }

        $dataUpdate = [
            'status' => $status
        ];

        if ($status === 'batal') {
            $dataUpdate['komentar_batal'] = $this->request->getPost('komentar_batal');
        }

        $reservasiModel->update($id_reservasi, $dataUpdate);

        $this->session->setFlashdata('success', 'Status berhasil diubah menjadi ' . ucfirst($status));
        
        return redirect()->to(base_url('admin/reservasi'));
    }

}