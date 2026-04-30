<?php

namespace App\Models;

use CodeIgniter\Model;

class NetworkServerModel extends Model {
    protected $table = 'tblnetwork_server';
    protected $primaryKey = 'network_id';

    protected $allowedFields = [
        'monitoring_date',
        'network_server',
        'monitoring1',
        'monitoring2',
        'accomplished_by',
        'remarks'
    ];

    protected $useTimestamps = false;
    protected $returnType = 'array';

    public function getMonitoringRecordsWithUser()
    {
        return $this->select('tblnetwork_server.*,
                             tbluser.firstName,
                             tbluser.lastName,
                             tbluser.middleInitial')
                    ->join('tbluser', 'tbluser.user_id = tblnetwork_server.accomplished_by', 'left')
                    ->orderBy('tblnetwork_server.network_id', 'DESC')
                    ->findAll();
    }
}