<?php

namespace App\Models;

use CodeIgniter\Model;

class NetworkSwitchModel extends Model {
    protected $table = 'tblnetwork';  // your actual table name
    protected $primaryKey = 'switch_id';

    protected $allowedFields = [
        'monitoring_date',
        'network_switch',
        'accessibility1',
        'accessibility2',
        'backup',
        'accomplished_by',
        'remarks'
    ];

    protected $useTimestamps = false;
    protected $returnType = 'array';

    public function getMonitoringRecordsWithUser()
    {
        $db = \Config\Database::connect();

        // Use $this->table to avoid mismatch
        return $db->query("
            SELECT
                ns.*,
                COALESCE(
                    cv.field_value,
                    a.property_number,
                    CONCAT('Asset #', ns.network_switch)
                ) as switch_name,
                CONCAT(u.lastName, ', ', u.firstName, ' ', COALESCE(NULLIF(u.middleInitial, ''), '')) as accomplished_by_name
            FROM {$this->table} ns
            LEFT JOIN tblict_assets a
                ON a.asset_id = ns.network_switch
            LEFT JOIN tblasset_custom_values cv
                ON cv.asset_id = ns.network_switch
                AND cv.field_id = 10
            LEFT JOIN tbluser u
                ON u.user_id = ns.accomplished_by
            ORDER BY ns.monitoring_date DESC
        ")->getResultArray();
    }
}