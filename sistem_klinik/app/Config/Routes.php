<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//PASIEN
$routes->get('/', 'Pasien::index');
$routes->get('pasien/verify', 'Pasien::verify');
$routes->get('tentang', 'Pasien::tentang');
$routes->get('layanan', 'Pasien::layanan');
$routes->get('jadwal', 'Pasien::jadwal');
$routes->get('reservasi', 'Pasien::reservasi');
$routes->get('ulasan', 'Pasien::ulasan');
$routes->get('login', 'Pasien::login');
$routes->get('pasien/getDokterByCabang/(:any)', 'Pasien::getDokterByCabang/$1');
$routes->get('pasien/riwayat', 'Pasien::riwayat');
$routes->get('pasien/reservasi', 'Pasien::reservasi');

// Memproses Form & Autentikasi Pasien (POST/Aksi)
$routes->post('auth/loginProcess', 'Pasien::loginProcess');
$routes->post('auth/registerProcess', 'Pasien::registerProcess');
$routes->get('auth/logout', 'Pasien::logout');
$routes->post('reservasi/simpan', 'Pasien::simpanReservasi');
$routes->post('ulasan/simpan', 'Pasien::simpanUlasan');
$routes->post('reservasi/getSlots', 'Pasien::getSlots');


//ADMIN
$routes->get('admin', 'Admin::index');
$routes->get('admin/beranda', 'Admin::beranda');
$routes->get('admin/layanan', 'Admin::layanan');
$routes->get('admin/tentang', 'Admin::tentang');
$routes->get('admin/jadwal', 'Admin::jadwal');
$routes->get('admin/reservasi', 'Admin::utama');
$routes->get('admin/ulasan', 'Admin::ulasan');
$routes->get('admin/logout', 'Admin::logout');
$routes->get('admin/layanan/hapus/(:num)', 'Admin::hapusLayanan/$1');
$routes->get('admin/jadwal/hapus_generate/(:num)', 'Admin::hapusJadwalDariGenerate/$1');
$routes->get('admin/hapus_jadwal/(:num)', 'Admin::hapus_jadwal/$1');
$routes->get('admin/hapus_pengecualian/(:num)', 'Admin::hapus_pengecualian/$1');
$routes->get('admin/ulasan/hapus/(:num)', 'Admin::hapusUlasan/$1');
$routes->get('admin/draftkanSemuaJadwal', 'Admin::draftkanSemuaJadwal');

// Halaman Autentikasi Admin (POST/Aksi)
$routes->post('authadmin/process', 'Admin::loginProcess');
$routes->get('authadmin/logout', 'Admin::logout');

// Memproses Form Kelola Konten Admin (POST)
$routes->post('admin/beranda/update', 'Admin::updateBeranda');
$routes->post('admin/tentang/update', 'Admin::updateTentang');
$routes->post('admin/layanan/simpan', 'Admin::simpanLayanan');
$routes->post('admin/layanan/update', 'Admin::updateLayanan');

// Memproses Form Algoritma Penjadwalan & CSP (POST)
$routes->post('admin/jadwal/simpan_preferensi', 'Admin::simpanPreferensiJadwal');
$routes->post('admin/updateJadwal/(:num)', 'Admin::updateJadwal/$1');
$routes->post('admin/jadwal/generate_csp', 'Admin::generateCSP');
$routes->post('admin/jadwal/edit_generate', 'Admin::editJadwalDariGenerate');
$routes->post('admin/jadwal/publikasi', 'Admin::publikasiJadwal');

// Mengubah Status Reservasi & Ulasan (Menggunakan parameter ID)
$routes->get('admin/reservasi/update_status/(:num)/(:any)', 'Admin::updateStatusReservasi/$1/$2');
$routes->post('admin/reservasi/update_status/(:num)/(:any)', 'Admin::updateStatusReservasi/$1/$2');
$routes->get('pasien/reservasi/batal/(:num)', 'Pasien::batalkanReservasi/$1');
$routes->get('pasien/reservasi/bukti/(:num)', 'Pasien::bukti/$1');
$routes->get('admin/ulasan/setujui/(:num)', 'Admin::setujuiUlasan/$1');

// Route untuk Kelola Banner (Admin)
$routes->get('admin/banner', 'Admin::banner');
$routes->post('admin/simpan-banner', 'Admin::simpanBanner');
$routes->get('admin/hapus-banner/(:num)', 'Admin::hapusBanner/$1');

?>