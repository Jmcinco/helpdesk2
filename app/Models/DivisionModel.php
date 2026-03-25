<?php

namespace App\Models;

use CodeIgniter\Model;

class DivisionModel extends Model
{
    protected $table      = 'tbldivision';
    protected $primaryKey = 'div_id';

    protected $allowedFields = [
        'division',
        'div_code',
        'description'
    ];

    protected $returnType = 'array';
}

