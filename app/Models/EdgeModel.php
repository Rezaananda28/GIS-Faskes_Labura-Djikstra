<?php

namespace App\Models;
use CodeIgniter\Model;

class EdgeModel extends Model
{
    protected $table = 'edges';
    protected $allowedFields = [
        'id_node',
        'target_node',
        'jarak_m'
    ];
}