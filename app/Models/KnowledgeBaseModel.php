<?php

namespace App\Models;

use CodeIgniter\Model;

class KnowledgeBaseModel extends Model
{
    protected $table      = 'tblknowledge_base';
    protected $primaryKey = 'knowledge_id';

    protected $allowedFields = [
        'knowledge_title',
        'status',
        'created_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType = 'array';

    public function getKnowledgeBaseWithDetails(): array
    {
        return $this->select('tblknowledge_base.*,
                             creator.firstName as creator_firstName,
                             creator.lastName as creator_lastName')
                    ->join('tbluser as creator', 'creator.user_id = tblknowledge_base.created_by', 'left')
                    ->orderBy('tblknowledge_base.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get knowledge base article with subjects
     */
    public function getKnowledgeBaseWithSubjects(int $knowledgeId): ?array
    {
        $article = $this->getKnowledgeBaseById($knowledgeId);

        if (!$article) {
            return null;
        }

        $subjectModel = new KnowledgeSubjectModel();
        $article['subjects'] = $subjectModel->getSubjectsByKnowledgeId($knowledgeId);

        return $article;
    }

    public function getByStatus(string $status): array
    {
        return $this->select('tblknowledge_base.*,
                             creator.firstName as creator_firstName,
                             creator.lastName as creator_lastName')
                    ->join('tbluser as creator', 'creator.user_id = tblknowledge_base.created_by', 'left')
                    ->where('tblknowledge_base.status', $status)
                    ->orderBy('tblknowledge_base.created_at', 'DESC')
                    ->findAll();
    }

    public function getByCreator(int $userId): array
    {
        return $this->select('tblknowledge_base.*')
                    ->where('tblknowledge_base.created_by', $userId)
                    ->orderBy('tblknowledge_base.created_at', 'DESC')
                    ->findAll();
    }

    public function getPendingApproval(): array
    {
        return $this->getByStatus('PENDING_APPROVAL');
    }

    public function getPublishedArticles(): array
    {
        return $this->select('tblknowledge_base.*,
                             creator.firstName as creator_firstName,
                             creator.lastName as creator_lastName')
                    ->join('tbluser as creator', 'creator.user_id = tblknowledge_base.created_by', 'left')
                    ->where('tblknowledge_base.status', 'PUBLISHED')
                    ->orderBy('tblknowledge_base.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get all published articles, each with their published subjects attached
     * (moved from EmployeeController::getPublishedKnowledgeBase)
     */
    public function getPublishedArticlesWithSubjects(): array
    {
        $articles = $this->db->query("
            SELECT DISTINCT
                kb.knowledge_id,
                kb.knowledge_title,
                kb.created_at,
                creator.firstName as creator_firstName,
                creator.lastName as creator_lastName
            FROM tblknowledge_base kb
            INNER JOIN tblknowledge_subjects ks ON ks.knowledge_id = kb.knowledge_id
            LEFT JOIN tbluser creator ON creator.user_id = kb.created_by
            WHERE ks.status = 'PUBLISHED'
            ORDER BY kb.created_at DESC
        ")->getResultArray();

        foreach ($articles as &$article) {
            $article['subjects'] = $this->db->query("
                SELECT
                    subject_id,
                    subject_title,
                    subject_description,
                    approval_date,
                    approved_by,
                    subject_order
                FROM tblknowledge_subjects
                WHERE knowledge_id = ? AND status = 'PUBLISHED'
                ORDER BY subject_order ASC, subject_title ASC
            ", [$article['knowledge_id']])->getResultArray();
        }

        return $articles;
    }

    public function getKnowledgeBaseById(int $knowledgeId): ?array
    {
        return $this->select('tblknowledge_base.*,
                             creator.firstName as creator_firstName,
                             creator.lastName as creator_lastName,
                             creator.role as creator_role')
                    ->join('tbluser as creator', 'creator.user_id = tblknowledge_base.created_by', 'left')
                    ->where('tblknowledge_base.knowledge_id', $knowledgeId)
                    ->first();
    }

    public function getPendingKnowledgeBaseByTeam(string $teamRole): array
    {
        return $this->select('tblknowledge_base.*,
                             creator.firstName as creator_firstName,
                             creator.lastName as creator_lastName,
                             creator.role as creator_role')
                    ->join('tbluser as creator', 'creator.user_id = tblknowledge_base.created_by', 'left')
                    ->whereIn('tblknowledge_base.status', ['PENDING_APPROVAL', 'PARTIALLY_APPROVED'])
                    ->where('creator.role', $teamRole)
                    ->orderBy('tblknowledge_base.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get articles with pending subjects by team
     */
    public function getArticlesWithPendingSubjectsByTeam(string $teamRole): array
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT DISTINCT
                kb.*,
                creator.firstName as creator_firstName,
                creator.lastName as creator_lastName,
                creator.role as creator_role,
                (SELECT COUNT(*) FROM tblknowledge_subjects
                 WHERE knowledge_id = kb.knowledge_id AND status = 'PENDING_APPROVAL') as pending_count,
                (SELECT COUNT(*) FROM tblknowledge_subjects
                 WHERE knowledge_id = kb.knowledge_id AND status = 'APPROVED') as approved_count,
                (SELECT COUNT(*) FROM tblknowledge_subjects
                 WHERE knowledge_id = kb.knowledge_id AND status = 'REJECTED') as rejected_count,
                (SELECT COUNT(*) FROM tblknowledge_subjects
                 WHERE knowledge_id = kb.knowledge_id) as total_subjects
            FROM tblknowledge_base kb
            LEFT JOIN tbluser as creator ON creator.user_id = kb.created_by
            WHERE kb.status IN ('PENDING_APPROVAL', 'PARTIALLY_APPROVED')
              AND creator.role = ?
            ORDER BY kb.created_at DESC
        ", [$teamRole]);

        return $query->getResultArray();
    }

    public function canUserApproveReject(string $userRole, string $creatorRole): bool
    {
        $approvalMap = [
            'SDTH' => 'SDT',
            'DMTH' => 'DMT',
            'NMTH' => 'NMT'
        ];

        return isset($approvalMap[$userRole]) && $approvalMap[$userRole] === $creatorRole;
    }

    /**
     * Approve all pending subjects in an article
     * @deprecated Use KnowledgeSubjectModel::approveSubject() for individual subject approval
     */
    public function approveKnowledgeBase(int $knowledgeId, int $userId): array
    {
        $article = $this->getKnowledgeBaseById($knowledgeId);
        if (!$article) {
            return ['success' => false, 'message' => 'Knowledge base article not found'];
        }

        $subjectModel = new KnowledgeSubjectModel();
        $subjects = $subjectModel->where('knowledge_id', $knowledgeId)
                                 ->where('status', 'PENDING_APPROVAL')
                                 ->findAll();

        if (empty($subjects)) {
            return ['success' => false, 'message' => 'No pending subjects to approve'];
        }

        $approvedCount = 0;
        foreach ($subjects as $subject) {
            $result = $subjectModel->approveSubject($subject['subject_id'], $userId);
            if ($result['success']) {
                $approvedCount++;
            }
        }

        return [
            'success'        => true,
            'message'        => "Approved {$approvedCount} subject(s) successfully",
            'article'        => $article,
            'approved_count' => $approvedCount
        ];
    }

    /**
     * Reject all pending subjects in an article
     * @deprecated Use KnowledgeSubjectModel::rejectSubject() for individual subject rejection
     */
    public function rejectKnowledgeBase(int $knowledgeId, int $userId, string $rejectionReason): array
    {
        $article = $this->select('tblknowledge_base.*, creator.role as creator_role')
                        ->join('tbluser as creator', 'creator.user_id = tblknowledge_base.created_by', 'left')
                        ->where('tblknowledge_base.knowledge_id', $knowledgeId)
                        ->first();

        if (!$article) {
            return ['success' => false, 'message' => 'Knowledge base article not found'];
        }

        $subjectModel = new KnowledgeSubjectModel();
        $subjects = $subjectModel->where('knowledge_id', $knowledgeId)
                                 ->where('status', 'PENDING_APPROVAL')
                                 ->findAll();

        if (empty($subjects)) {
            return ['success' => false, 'message' => 'No pending subjects to reject'];
        }

        $rejectedCount = 0;
        foreach ($subjects as $subject) {
            $result = $subjectModel->rejectSubject($subject['subject_id'], $userId, $rejectionReason);
            if ($result['success']) {
                $rejectedCount++;
            }
        }

        return [
            'success'          => true,
            'message'          => "Rejected {$rejectedCount} subject(s)",
            'article'          => $article,
            'rejected_count'   => $rejectedCount,
            'rejection_reason' => $rejectionReason
        ];
    }

    /**
     * Publish an article (publish all approved subjects)
     */
    public function publishArticle(int $knowledgeId): array
    {
        $article = $this->find($knowledgeId);

        if (!$article) {
            return ['success' => false, 'message' => 'Article not found'];
        }

        if ($article['status'] !== 'APPROVED') {
            return ['success' => false, 'message' => 'Only approved articles can be published'];
        }

        $subjectModel = new KnowledgeSubjectModel();
        $result = $subjectModel->publishApprovedSubjects($knowledgeId);

        if ($result['success']) {
            $this->update($knowledgeId, ['status' => 'PUBLISHED']);
        }

        return $result;
    }
}