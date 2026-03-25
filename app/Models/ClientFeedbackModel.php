<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientFeedbackModel extends Model
{
    protected $table            = 'tbl_client_feedback';
    protected $primaryKey       = 'feedback_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'ticket_id',
        'client_type',
        'gender',
        'age_range',
        'pia_office',
        'transaction_date',
        'service_availed',
        'cc1',
        'cc2',
        'cc3',
        'sqd0',
        'sqd1',
        'sqd2',
        'sqd3',
        'sqd4',
        'sqd5',
        'sqd6',
        'sqd7',
        'sqd8',
        'pia1',
        'pia2',
        'pia3',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat    = 'datetime';

    protected $validationRules = [
        'ticket_id'        => 'required|integer',
        'client_type'      => 'permit_empty|in_list[citizen,business,govt_pia,govt_non_pia]',
        'gender'           => 'permit_empty|in_list[male,female,lgbtqia,prefer_not]',
        'age_range'        => 'permit_empty|in_list[18-24,25-34,35-44,45-54,55-64,65+]',
        'pia_office'       => 'permit_empty|max_length[255]',
        'transaction_date' => 'permit_empty',
        'service_availed'  => 'permit_empty|max_length[255]',
        'cc1'              => 'permit_empty',
        'cc2'              => 'permit_empty',
        'cc3'              => 'permit_empty',
        'sqd0'             => 'permit_empty',
        'sqd1'             => 'permit_empty',
        'sqd2'             => 'permit_empty',
        'sqd3'             => 'permit_empty',
        'sqd4'             => 'permit_empty',
        'sqd5'             => 'permit_empty',
        'sqd6'             => 'permit_empty',
        'sqd7'             => 'permit_empty',
        'sqd8'             => 'permit_empty',
        'pia1'             => 'permit_empty|in_list[yes,no,maybe,na]',
        'pia2'             => 'permit_empty|in_list[yes,no,maybe,na]',
        'pia3'             => 'permit_empty|max_length[2000]',
    ];
}