<?php

namespace App\Models;

use CodeIgniter\Model;

class AntreanModel extends Model
{
    protected $DBGroup = 'default';

    protected $table = 'antrean';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'tanggal_antrean',
        'nomor_antrean',
        'jenis_antrean',
        'instansi_awal_id',
        'nama',
        'no_telp',
        'waktu_ambil',
    ];

    protected $useTimestamps = true;
}