<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilModel extends Model
{
    protected $table            = 'profil_klinik'; 
    protected $primaryKey       = 'id_profil';   
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'nama_klinik', 
        'profil_teks', 
        'foto_profil', 
        'hero_title', 
        'hero_subtitle',
        'instagram', 
        'footer_text'
    ]; 
}