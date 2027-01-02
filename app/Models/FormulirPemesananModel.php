<?php

namespace App\Models;

use CodeIgniter\Model;

class FormulirPemesananModel extends Model
{
    protected $table            = 'formulir_pemesanan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_lengkap',
        'alamat_lengkap',
        'nomor_telepon',
        'email',
        'tanggal',
        'pukul_pengambilan',
        'tujuan_destinasi',
        'jaminan',
        'durasi_sewa',
        'jumlah_unit',
        'syarat_disetujui',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
