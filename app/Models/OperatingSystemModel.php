<?php

namespace App\Models;

use CodeIgniter\Model;

class OperatingSystemModel extends Model
{
    protected $table      = 'tbloperating_system';
    protected $primaryKey = 'os_id';

    protected $allowedFields = [
        'os_name'
    ];

    protected $returnType = 'array';
}
