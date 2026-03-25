<?php

namespace App\Models;

use CodeIgniter\Model;

class ICTAssetsModel extends Model
{
    protected $table      = 'tblict_assets';
    protected $primaryKey = 'asset_id';

    protected $allowedFields = [
        'category_id',
        'hardware_id',
        'property_number',
        'serial_number',
        'status',
        'end_user',
    ];

    protected $returnType = 'array';


    public function searchAssetByDivision(string $searchValue, int $divisionId): ?array
    {
        $asset = $this->select('tblict_assets.*, tbluser.div_id')
                      ->join('tbluser', 'tbluser.user_id = tblict_assets.end_user', 'left')
                      ->where('tblict_assets.property_number', $searchValue)
                      ->first();

        if ($asset) {
            if ($asset['div_id'] == $divisionId || $asset['div_id'] === null) {
                $asset['search_type'] = 'property';
                return $asset;
            }
            return null;
        }

        $asset = $this->select('tblict_assets.*, tbluser.div_id')
                      ->join('tbluser', 'tbluser.user_id = tblict_assets.end_user', 'left')
                      ->where('tblict_assets.serial_number', $searchValue)
                      ->first();

        if ($asset) {
            if ($asset['div_id'] == $divisionId || $asset['div_id'] === null) {
                $asset['search_type'] = 'serial';
                return $asset;
            }
            return null;
        }

        return null;
    }
}
