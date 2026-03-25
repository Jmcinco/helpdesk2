<?php

namespace App\Models;

use CodeIgniter\Model;

class BrandModel extends Model
{
    protected $table      = 'tblbrand';
    protected $primaryKey = 'brand_id';

    protected $allowedFields = [
        'brand_name'
    ];

    protected $returnType = 'array';

    public function getBrandsByHardwareType(?int $hardwareId = null): array
    {
        if ($hardwareId) {
            // Use junction table to get brands for specific hardware type
            return $this->distinct()
                        ->select('tblbrand.*')
                        ->join('tblbrand_hardware', 'tblbrand_hardware.brand_id = tblbrand.brand_id')
                        ->where('tblbrand_hardware.hardware_id', $hardwareId)
                        ->orderBy('tblbrand.brand_name', 'ASC')
                        ->findAll();
        }

        return $this->orderBy('brand_name', 'ASC')->findAll();
    }
}
