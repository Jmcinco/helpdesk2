<?php

namespace App\Models;

use CodeIgniter\Model;

class FirewallModel extends Model {
    protected $table = 'tblfirewall_appliance';
    protected $primaryKey = 'fw_id';

    protected $allowedFields = [
        'monitoring_date',
        'firewall',
        'accessibility1',
        'accessibility2',
        'software_updates',
        'firewall_backup',
        'threats',
        'accomplished_by',
        'remarks'
    ];

    protected $useTimestamps = false;
    protected $returnType = 'array';

    public function getMonitoringRecordsWithUser()
    {
        return $this->select('tblfirewall_appliance.*,
                             tbluser.firstName,
                             tbluser.lastName,
                             tbluser.middleInitial')
                    ->join('tbluser', 'tbluser.user_id = tblfirewall_appliance.accomplished_by', 'left')
                    ->orderBy('tblfirewall_appliance.fw_id', 'DESC')
                    ->findAll();
    }
}