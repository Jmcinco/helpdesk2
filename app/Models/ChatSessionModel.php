<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatSessionModel extends Model
{
    protected $table      = 'tblchatsessions';
    protected $primaryKey = 'session_id';

    protected $allowedFields = [
        'user_id',
        'support_user_id',
        'support_team',
        'status',
        'closed_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType = 'array';


    public function getActiveSession(int $userId): ?array
    {
        return $this->where('user_id', $userId)
                    ->whereIn('status', ['waiting', 'active'])
                    ->orderBy('created_at', 'DESC')
                    ->first();
    }


    public function getWaitingSessions(): array
    {
        return $this->select('tblchatsessions.*, tbluser.firstName, tbluser.lastName, tbluser.emailAddress')
                    ->join('tbluser', 'tbluser.user_id = tblchatsessions.user_id')
                    ->where('tblchatsessions.status', 'waiting')
                    ->orderBy('tblchatsessions.created_at', 'ASC')
                    ->findAll();
    }


    public function getSupportActiveSessions(int $supportUserId): array
    {
        return $this->select('tblchatsessions.*, tbluser.firstName, tbluser.lastName, tbluser.emailAddress')
                    ->join('tbluser', 'tbluser.user_id = tblchatsessions.user_id')
                    ->where('tblchatsessions.support_user_id', $supportUserId)
                    ->where('tblchatsessions.status', 'active')
                    ->orderBy('tblchatsessions.updated_at', 'DESC')
                    ->findAll();
    }


    public function assignToSupport(int $sessionId, int $supportUserId, string $supportTeam): bool
    {
        return $this->update($sessionId, [
            'support_user_id' => $supportUserId,
            'support_team' => $supportTeam,
            'status' => 'active'
        ]);
    }


    public function closeSession(int $sessionId): bool
    {
        return $this->update($sessionId, [
            'status' => 'closed',
            'closed_at' => date('Y-m-d H:i:s')
        ]);
    }


    public function getSessionWithDetails(int $sessionId): ?array
    {
        return $this->select('tblchatsessions.*, 
                             u1.firstName as user_firstName, 
                             u1.lastName as user_lastName,
                             u1.emailAddress as user_email,
                             u2.firstName as support_firstName,
                             u2.lastName as support_lastName')
                    ->join('tbluser u1', 'u1.user_id = tblchatsessions.user_id')
                    ->join('tbluser u2', 'u2.user_id = tblchatsessions.support_user_id', 'left')
                    ->where('tblchatsessions.session_id', $sessionId)
                    ->first();
    }
}

