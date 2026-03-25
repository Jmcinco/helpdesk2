<?php 

namespace App\Models;

use CodeIgniter\Model;

class TechnicalTicket extends Model
{
    protected $table = 'tblticket_support';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'ticket_id',
        'assigned_staff',
        'date',
        'response_time',
        'source_of_request',
        'action_taken',
        'datetime_resolved'
    ];
}