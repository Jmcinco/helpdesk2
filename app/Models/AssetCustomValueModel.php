<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetCustomValueModel extends Model
{
    protected $table            = 'tblasset_custom_values';
    protected $primaryKey       = 'value_id';
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'asset_id',
        'field_id',
        'field_value',
    ];

    public function getValuesByAsset(int $assetId): array
    {
        $rows = $this->where('asset_id', $assetId)->findAll();

        $result = [];
        foreach ($rows as $row) {
            $result[(int) $row['field_id']] = $row['field_value'];
        }

        return $result;
    }

    public function saveCustomValues(int $assetId, array $customFields): void
    {
        foreach ($customFields as $fieldId => $value) {
            $fieldId = (int) $fieldId;

            if (is_array($value)) {
                $value = implode(',', $value);
            }

            $value = is_string($value) ? trim($value) : $value;

            $existing = $this->where('asset_id', $assetId)
                ->where('field_id', $fieldId)
                ->first();

            if ($existing) {
                $this->update($existing['value_id'], [
                    'field_value' => $value,
                ]);
            } else {
                $this->insert([
                    'asset_id'    => $assetId,
                    'field_id'    => $fieldId,
                    'field_value' => $value,
                ]);
            }
        }
    }

public function deleteMissingValues(int $assetId, array $fieldIds): void
{
    if (empty($fieldIds)) {
        $this->where('asset_id', $assetId)->delete();
        return;
    }

    $this->where('asset_id', $assetId)
         ->whereNotIn('field_id', $fieldIds)
         ->delete();
}
}