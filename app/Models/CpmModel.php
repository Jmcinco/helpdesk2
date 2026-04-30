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
}
 