<?php

namespace App\Models;

use CodeIgniter\Model;

class DataCenterModel extends Model {
    protected $table = 'tbldatacenter';
    protected $primaryKey = 'dc_id';

    protected $allowedFields = [
        'monitoring_date',
        'physical_1',
        'physical_2',
        'physical_3',
        'physical_4',
        'airflow',
        'power_backup',
        'accomplished_by',
        'remarks'
    ];

    protected $useTimestamps = false;
    protected $returnType = 'array';


    public function getMonitoringRecordsWithUser()
    {
        return $this->select('tbldatacenter.*,
                             tbluser.firstName,
                             tbluser.lastName,
                             tbluser.middleInitial')
                    ->join('tbluser', 'tbluser.user_id = tbldatacenter.accomplished_by', 'left')
                    ->orderBy('tbldatacenter.dc_id', 'DESC')
                    ->findAll();
    }
}