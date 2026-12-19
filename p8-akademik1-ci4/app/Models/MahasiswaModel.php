<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'nim';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nim',
        'nama',
        'tanggal_lahir',
        'email',
        'prodi',
        'angkatan',
        'ipk',
        'status_aktif',
    ];
}