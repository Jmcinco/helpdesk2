<?php

namespace App\Models;

use CodeIgniter\Model;

class PositionModel extends Model
{
    protected $table      = 'tblposition';
    protected $primaryKey = 'pos_id';

    protected $allowedFields = [
        'position'
    ];

    protected $returnType = 'array';
}

