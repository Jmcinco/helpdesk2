<?php

namespace App\Models;

use CodeIgniter\Model;

class DefaultFieldConfigModel extends Model
{
    protected $table      = 'tbldefault_field_config';
    protected $primaryKey = 'config_id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'category_id',
        'hardware_type_id',
        'field_name',
        'field_label',
        'is_enabled',
        'is_immutable',
    ];

    /**
     * Get configurations for specific category and hardware type
     */
    public function getConfigsByScope(int $categoryId, ?int $hardwareTypeId = null): array
    {
        $builder = $this->builder();
        $builder->where('category_id', $categoryId);

        if ($hardwareTypeId === null) {
            $builder->where('hardware_type_id', null);
        } else {
            $builder->where('hardware_type_id', $hardwareTypeId);
        }

        $results = $builder->get()->getResultArray();

        // Return existing configs for this scope
        $defaultFields = ['property_number', 'serial_number', 'status', 'end_user'];
        $map = [];

        foreach ($results as $row) {
            $map[$row['field_name']] = $row;
        }

        // Fill in missing fields with defaults
        foreach ($defaultFields as $field) {
            if (!isset($map[$field])) {
                $map[$field] = [
                    'field_name' => $field,
                    'field_label' => $this->getFieldLabel($field),
                    'is_enabled' => 1,
                    'is_immutable' => 0
                ];
            }
        }

        return array_values($map);
    }

    /**
     * Update field configuration for specific category/hardware type (or insert if doesn't exist)
     */
    public function updateFieldConfig(int $categoryId, ?int $hardwareTypeId, string $fieldName, array $data): bool
    {
        try {
            // Find existing config
            $builder = $this->builder();
            $builder->where('category_id', $categoryId);
            $builder->where('field_name', $fieldName);

            if ($hardwareTypeId === null) {
                $builder->where('hardware_type_id', null);
            } else {
                $builder->where('hardware_type_id', $hardwareTypeId);
            }

            $config = $builder->get()->getRowArray();

            if ($config) {
                // Record exists - update it
                return $this->update($config['config_id'], $data);
            } else {
                // Record doesn't exist - insert it
                $insertData = array_merge([
                    'category_id' => $categoryId,
                    'hardware_type_id' => $hardwareTypeId,
                    'field_name' => $fieldName,
                    'field_label' => $this->getFieldLabel($fieldName),
                ], $data);

                $result = $this->insert($insertData);
                return $result !== false;
            }
        } catch (\Exception $e) {
            log_message('error', "Exception in updateFieldConfig: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get human-readable label for field name
     */
    private function getFieldLabel(string $fieldName): string
    {
        $labels = [
            'property_number' => 'Property Number',
            'serial_number' => 'Serial Number',
            'status' => 'Status',
            'end_user' => 'End User',
        ];

        return $labels[$fieldName] ?? ucwords(str_replace('_', ' ', $fieldName));
    }
}

