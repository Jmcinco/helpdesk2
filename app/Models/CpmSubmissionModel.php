<?php

namespace App\Models;

use CodeIgniter\Model;

class CpmSubmissionModel extends Model
{
    protected $table      = 'tblcpm_submissions';
    protected $primaryKey = 'submission_id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'checklist_id',
        'end_user_id',
        'asset_id',
        'submitted_file',
        'signature_file',
        'submitted_date',
        'remarks',
    ];

    protected $useTimestamps = false;

    public function getSubmissionsByUser($userId)
    {
        return $this->db->table($this->table . ' s')
            ->select('s.*, c.control_number, c.inspection_date, c.computer_property_number, 
                      a.property_number, a.serial_number, a.category_id,
                      cat.category_name')
            ->join('tblcpm_checklist c', 'c.checklist_id = s.checklist_id', 'left')
            ->join('tblict_assets a', 'a.asset_id = s.asset_id', 'left')
            ->join('tblcategory cat', 'cat.cat_id = a.category_id', 'left')
            ->where('s.end_user_id', $userId)
            ->orderBy('s.submitted_date', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Check if checklist has already been submitted
     */
    public function isChecklistSubmitted($checklistId)
    {
        return $this->where('checklist_id', $checklistId)->first() !== null;
    }
}
