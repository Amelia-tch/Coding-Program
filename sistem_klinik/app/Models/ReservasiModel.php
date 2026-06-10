<?php
namespace App\Models;
use CodeIgniter\Model;

class ReservasiModel extends Model
{
    protected $table            = 'reservasi';
    protected $primaryKey       = 'id_reservasi';
    protected $allowedFields    = ['no_reservasi', 'id_pasien', 'id_dokter', 'cabang', 'tanggal_reservasi', 'jam_reservasi', 'nama_pasien_daftar', 'umur', 'no_hp', 'alamat', 'keluhan', 'status', 'komentar_batal'];
}