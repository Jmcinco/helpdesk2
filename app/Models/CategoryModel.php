<?php

namespace App\Models;

use CodeIgniter\Model;


class CategoryModel extends Model
{
    protected $table      = 'tblcategory';
    protected $primaryKey = 'cat_id';

    protected $allowedFields = [
        'category_name'
    ];

    protected $returnType = 'array';
}
