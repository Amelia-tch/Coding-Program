<?php
namespace App\Models;
use CodeIgniter\Model;

class UlasanModel extends Model
{
    protected $table            = 'ulasan';
    protected $primaryKey       = 'id_ulasan';
    protected $allowedFields    = ['id_pasien', 'rating', 'komentar', 'status', 'tanggal'];
}