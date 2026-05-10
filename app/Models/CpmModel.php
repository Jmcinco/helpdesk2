<?php

namespace App\Models;

use CodeIgniter\Model;

class CpmModel extends Model
{
    protected $table      = 'tblcpm_checklist';
    protected $primaryKey = 'checklist_id';

    protected $allowedFields = [
        'asset_id',
        'end_user_id',
        'control_number',
        'inspection_date',
        'computer_property_number',
        'printer_property_number',
        'scanner_property_number',
        'computer_hostname',
        'physical_condition',
        'login_system',
        'startup_programs',
        'hard_drive_condition',
        'hard_drive_status',
        'backup_data',
        'system_update',
        'pmis_accessible',
        'office_productivity_tool',
        'time_sync',
        'lan_speed',
        'wifi_speed',
        'mac_address_lan',
        'mac_address_wifi',
        'ip_address_lan',
        'ip_address_wifi',
        'printer_connected',
        'scanner_connected',
        'findings_recommendations',
        'inspected_by',
        'technical_signed_file',
        'technical_signature_file',
        'technical_signature_data',
        'technical_signed_date',
        'email_sent_to_employee',
    ];

    public function getChecklistWithAsset($checklistId)
    {
        return $this->db->table($this->table . ' c')
            ->select('c.*, a.property_number, a.serial_number, u.emailAddress, u.firstName, u.lastName, d.div_code as end_user_division')
            ->join('tblict_assets a', 'a.asset_id = c.asset_id', 'left')
            ->join('tbluser u', 'u.user_id = c.end_user_id', 'left')
            ->join('tbldivision d', 'd.div_id = u.div_id', 'left')
            ->where('c.checklist_id', $checklistId)
            ->get()
            ->getRowArray();
    }

    public function getPendingChecklistsByUser(int $userId): array
    {
        return $this->db->query("
            SELECT
                c.checklist_id,
                c.asset_id,
                c.control_number,
                c.inspection_date,
                c.computer_property_number,
                a.property_number,
                a.serial_number,
                cat.category_name,
                ht.hardware_type,
                s.submitted_file,
                s.submitted_date,
                CASE
                    WHEN s.submission_id IS NOT NULL THEN 1
                    ELSE 0
                END as is_submitted
            FROM tblcpm_checklist c
            LEFT JOIN tblict_assets a ON a.asset_id = c.asset_id
            LEFT JOIN tblcategory cat ON cat.cat_id = a.category_id
            LEFT JOIN tblhardware_type ht ON ht.hardware_id = a.hardware_id
            LEFT JOIN tblcpm_submissions s ON s.checklist_id = c.checklist_id
            WHERE c.end_user_id = ?
            ORDER BY c.inspection_date DESC, c.checklist_id DESC
        ", [$userId])->getResultArray();
    }
}