<?php
namespace App\Models;
use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal_dokter';
    protected $primaryKey       = 'id_jadwal';
    protected $allowedFields    = ['id_dokter', 'cabang', 'hari', 'jam_mulai', 'jam_selesai', 'status_publish'];

    
    public function getJadwalWithDokter($cabang = null)
    {
        $builder = $this->select('jadwal_dokter.*, dokter.nama_dokter, dokter.spesialisasi')
                        ->join('dokter', 'dokter.id_dokter = jadwal_dokter.id_dokter');
        
        if ($cabang != null) {
            $builder->where('jadwal_dokter.cabang', $cabang);
        }
        
        return $builder->findAll();
    }
}