<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananModel extends Model
{
    protected $table            = 'layanan_fasilitas';
    protected $primaryKey       = 'id_layanan';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['nama', 'kategori', 'deskripsi', 'gambar'];
}