<?php

namespace App\Models;

use CodeIgniter\Model;

class KnowledgeSubjectModel extends Model
{
    protected $table      = 'tblknowledge_subjects';
    protected $primaryKey = 'subject_id';

    protected $allowedFields = [
        'knowledge_id',
        'subject_title',
        'subject_description',
        'subject_order',
        'status',
        'approved_by',
        'approval_date',
        'rejection_reason'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType = 'array';

    /**
     * Get all subjects for a knowledge base article with approver details
     */
    public function getSubjectsByKnowledgeId(int $knowledgeId): array
    {
        return $this->select('tblknowledge_subjects.*,
                             approver.firstName as approver_firstName,
                             approver.lastName as approver_lastName')
                    ->join('tbluser as approver', 'approver.user_id = tblknowledge_subjects.approved_by', 'left')
                    ->where('tblknowledge_subjects.knowledge_id', $knowledgeId)
                    ->orderBy('tblknowledge_subjects.subject_order', 'ASC')
                    ->findAll();
    }

    /**
     * Get a single subject by ID with details
     */
    public function getSubjectById(int $subjectId): ?array
    {
        return $this->select('tblknowledge_subjects.*,
                             approver.firstName as approver_firstName,
                             approver.lastName as approver_lastName')
                    ->join('tbluser as approver', 'approver.user_id = tblknowledge_subjects.approved_by', 'left')
                    ->where('tblknowledge_subjects.subject_id', $subjectId)
                    ->first();
    }

    /**
     * Approve a subject
     */
    public function approveSubject(int $subjectId, int $approverId): array
    {
        $subject = $this->find($subjectId);
        
        if (!$subject) {
            return [
                'success' => false,
                'message' => 'Subject not found'
            ];
        }

        if ($subject['status'] !== 'PENDING_APPROVAL') {
            return [
                'success' => false,
                'message' => 'Only pending subjects can be approved'
            ];
        }

        // Automatically publish when approved
        $updateData = [
            'status' => 'PUBLISHED',
            'approved_by' => $approverId,
            'approval_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => null
        ];

        $this->update($subjectId, $updateData);

        // Update the parent article status
        $this->updateArticleStatus($subject['knowledge_id']);

        return [
            'success' => true,
            'message' => 'Subject approved and published successfully',
            'subject' => $subject
        ];
    }

    /**
     * Reject a subject
     */
    public function rejectSubject(int $subjectId, int $approverId, string $rejectionReason): array
    {
        $subject = $this->find($subjectId);
        
        if (!$subject) {
            return [
                'success' => false,
                'message' => 'Subject not found'
            ];
        }

        if ($subject['status'] !== 'PENDING_APPROVAL') {
            return [
                'success' => false,
                'message' => 'Only pending subjects can be rejected'
            ];
        }

        $updateData = [
            'status' => 'REJECTED',
            'approved_by' => $approverId,
            'approval_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => $rejectionReason
        ];

        $this->update($subjectId, $updateData);

        // Update the parent article status
        $this->updateArticleStatus($subject['knowledge_id']);

        return [
            'success' => true,
            'message' => 'Subject rejected successfully',
            'subject' => $subject
        ];
    }

    /**
     * Update the parent article status based on subject statuses
     */
    private function updateArticleStatus(int $knowledgeId): void
    {
        $subjects = $this->where('knowledge_id', $knowledgeId)->findAll();

        if (empty($subjects)) {
            return;
        }

        $statuses = array_column($subjects, 'status');
        $knowledgeBaseModel = new KnowledgeBaseModel();

        // Determine overall status
        $allApproved = !in_array('DRAFT', $statuses) &&
                       !in_array('PENDING_APPROVAL', $statuses) &&
                       !in_array('REJECTED', $statuses) &&
                       in_array('APPROVED', $statuses);

        $allRejected = count(array_filter($statuses, fn($s) => $s === 'REJECTED')) === count($statuses);

        $hasApproved = in_array('APPROVED', $statuses);
        $hasPending = in_array('PENDING_APPROVAL', $statuses);
        $hasRejected = in_array('REJECTED', $statuses);

        if ($allApproved) {
            $newStatus = 'APPROVED';
        } elseif ($allRejected) {
            $newStatus = 'REJECTED';
        } elseif ($hasPending) {
            if ($hasApproved || $hasRejected) {
                $newStatus = 'PARTIALLY_APPROVED';
            } else {
                $newStatus = 'PENDING_APPROVAL';
            }
        } else {
            $newStatus = 'DRAFT';
        }

        $knowledgeBaseModel->update($knowledgeId, ['status' => $newStatus]);
    }

    /**
     * Publish approved subjects
     */
    public function publishApprovedSubjects(int $knowledgeId): array
    {
        $subjects = $this->where('knowledge_id', $knowledgeId)
                         ->where('status', 'APPROVED')
                         ->findAll();

        if (empty($subjects)) {
            return [
                'success' => false,
                'message' => 'No approved subjects to publish'
            ];
        }

        foreach ($subjects as $subject) {
            $this->update($subject['subject_id'], ['status' => 'PUBLISHED']);
        }

        // Update article status
        $this->updateArticleStatus($knowledgeId);

        return [
            'success' => true,
            'message' => 'Subjects published successfully',
            'count' => count($subjects)
        ];
    }

    /**
     * Get subjects by status
     */
    public function getSubjectsByStatus(string $status): array
    {
        return $this->select('tblknowledge_subjects.*,
                             tblknowledge_base.knowledge_title,
                             creator.firstName as creator_firstName,
                             creator.lastName as creator_lastName,
                             creator.role as creator_role')
                    ->join('tblknowledge_base', 'tblknowledge_base.knowledge_id = tblknowledge_subjects.knowledge_id')
                    ->join('tbluser as creator', 'creator.user_id = tblknowledge_base.created_by', 'left')
                    ->where('tblknowledge_subjects.status', $status)
                    ->orderBy('tblknowledge_subjects.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get pending subjects by team
     */
    public function getPendingSubjectsByTeam(string $teamRole): array
    {
        return $this->select('tblknowledge_subjects.*,
                             tblknowledge_base.knowledge_title,
                             creator.firstName as creator_firstName,
                             creator.lastName as creator_lastName,
                             creator.role as creator_role')
                    ->join('tblknowledge_base', 'tblknowledge_base.knowledge_id = tblknowledge_subjects.knowledge_id')
                    ->join('tbluser as creator', 'creator.user_id = tblknowledge_base.created_by', 'left')
                    ->where('tblknowledge_subjects.status', 'PENDING_APPROVAL')
                    ->like('creator.role', $teamRole)
                    ->orderBy('tblknowledge_subjects.created_at', 'DESC')
                    ->findAll();
    }
}

