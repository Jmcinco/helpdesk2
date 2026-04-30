<?php

namespace App\Models;

use CodeIgniter\Model;

class ApplicationServerModel extends Model {
    protected $table = 'tblapplication';
    protected $primaryKey = 'application_id';

    protected $allowedFields = [
        'monitoring_date',
        'application_server',
        'hardware_inspection1',
        'hardware_inspection2',
        'software_update1',
        'software_update2',
        'accomplished_by',
        'remarks'
    ];

    protected $useTimestamps = false;
    protected $returnType = 'array';

    public function getMonitoringRecordsWithUser()
    {
        return $this->select('tblapplication.*,
                             tbluser.firstName,
                             tbluser.lastName,
                             tbluser.middleInitial')
                    ->join('tbluser', 'tbluser.user_id = tblapplication.accomplished_by', 'left')
                    ->orderBy('tblapplication.application_id', 'DESC')
                    ->findAll();
    }
}