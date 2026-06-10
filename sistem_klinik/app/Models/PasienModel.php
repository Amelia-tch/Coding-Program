<?php
namespace App\Models;
use CodeIgniter\Model;

class PasienModel extends Model
{
    protected $table            = 'pasien';
    protected $primaryKey       = 'id_pasien';
    protected $allowedFields    = ['nama_lengkap', 'no_hp', 'email', 'password', 'email_verification_token', 'is_verified', 'alamat'];
}