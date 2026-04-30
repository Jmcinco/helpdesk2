<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetCustomFieldModel extends Model
{
    protected $table      = 'tblasset_custom_fields';
    protected $primaryKey = 'field_id';
    protected $returnType = 'array';

protected $allowedFields = [
    'field_name',
    'field_label',
    'category_id',
    'lookup_ui_type',
    'field_type',
    'field_options',
    'lookup_table',
    'lookup_value_column',
    'lookup_label_column',
    'hardware_type_filter',
    'is_required',
    'is_immutable',
    'is_active',
    'sort_order',
];

    public function getActiveFields(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('field_label', 'ASC')
            ->findAll();
    }
}