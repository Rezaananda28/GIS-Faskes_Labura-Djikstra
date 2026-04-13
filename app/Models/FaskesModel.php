<?php

namespace App\Models;
use CodeIgniter\Model;

class FaskesModel extends Model
{
    protected $table = 'faskes';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_faskes',
        'jenis_faskes',
        'bpjs',
        'alamat',
        'latitude',
        'longitude',
        'created_at'
    ];
}