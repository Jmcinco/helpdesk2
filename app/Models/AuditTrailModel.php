<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditTrailModel extends Model
{
    protected $table      = 'tblaudit_trail';
    protected $primaryKey = 'audit_id';

    protected $allowedFields = [
        'user_id',
        'action_type',
        'action_description',
        'ip_address',
        'user_agent',
        'page_url',
        'ticket_id',
        'knowledge_id',
        'asset_id',
        'checklist_id',
        'old_data',
        'new_data',
        'created_at'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;

    public function logAudit(int $userId, string $actionType, string $actionDescription, string $ipAddress, array $additionalData = [])
    {
        $data = [
            'user_id' => $userId,
            'action_type' => $actionType,
            'action_description' => $actionDescription,
            'ip_address' => $ipAddress,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'page_url' => $_SERVER['REQUEST_URI'] ?? null,
        ];

        // Merge additional data
        if (isset($additionalData['ticket_id'])) {
            $data['ticket_id'] = $additionalData['ticket_id'];
        }
        if (isset($additionalData['knowledge_id'])) {
            $data['knowledge_id'] = $additionalData['knowledge_id'];
        }
        if (isset($additionalData['asset_id'])) {
            $data['asset_id'] = $additionalData['asset_id'];
        }
        if (isset($additionalData['checklist_id'])) {
            $data['checklist_id'] = $additionalData['checklist_id'];
        }
        if (isset($additionalData['old_data'])) {
            $data['old_data'] = json_encode($additionalData['old_data']);
        }
        if (isset($additionalData['new_data'])) {
            $data['new_data'] = json_encode($additionalData['new_data']);
        }

        return $this->insert($data);
    }


    public function getAuditTrailWithDetails(array $filters = [], int $limit = 100, int $offset = 0): array
    {
        $builder = $this->select('tblaudit_trail.*, 
                                  tbluser.firstName, 
                                  tbluser.lastName, 
                                  tbluser.middleInitial,
                                  tbluser.emailAddress,
                                  tbluser.role,
                                  tbldivision.division')
                        ->join('tbluser', 'tbluser.user_id = tblaudit_trail.user_id', 'left')
                        ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
                        ->orderBy('tblaudit_trail.created_at', 'DESC');

        // Apply filters
        if (!empty($filters['user_id'])) {
            $builder->where('tblaudit_trail.user_id', $filters['user_id']);
        }
        if (!empty($filters['action_type'])) {
            $builder->where('tblaudit_trail.action_type', $filters['action_type']);
        }
        if (!empty($filters['date_from'])) {
            $builder->where('tblaudit_trail.created_at >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $builder->where('tblaudit_trail.created_at <=', $filters['date_to'] . ' 23:59:59');
        }
        if (!empty($filters['ticket_id'])) {
            $builder->where('tblaudit_trail.ticket_id', $filters['ticket_id']);
        }
        if (!empty($filters['knowledge_id'])) {
            $builder->where('tblaudit_trail.knowledge_id', $filters['knowledge_id']);
        }
        if (!empty($filters['asset_id'])) {
            $builder->where('tblaudit_trail.asset_id', $filters['asset_id']);
        }
        if (!empty($filters['checklist_id'])) {
            $builder->where('tblaudit_trail.checklist_id', $filters['checklist_id']);
        }
        if (!empty($filters['ip_address'])) {
            $builder->like('tblaudit_trail.ip_address', $filters['ip_address']);
        }

        return $builder->findAll($limit, $offset);
    }

    public function getAuditTrailCount(array $filters = []): int
    {
        $builder = $this->builder();

        // Apply filters
        if (!empty($filters['user_id'])) {
            $builder->where('user_id', $filters['user_id']);
        }
        if (!empty($filters['action_type'])) {
            $builder->where('action_type', $filters['action_type']);
        }
        if (!empty($filters['date_from'])) {
            $builder->where('created_at >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $builder->where('created_at <=', $filters['date_to'] . ' 23:59:59');
        }
        if (!empty($filters['ticket_id'])) {
            $builder->where('ticket_id', $filters['ticket_id']);
        }
        if (!empty($filters['knowledge_id'])) {
            $builder->where('knowledge_id', $filters['knowledge_id']);
        }
        if (!empty($filters['asset_id'])) {
            $builder->where('asset_id', $filters['asset_id']);
        }
        if (!empty($filters['checklist_id'])) {
            $builder->where('checklist_id', $filters['checklist_id']);
        }

        return $builder->countAllResults();
    }
}

