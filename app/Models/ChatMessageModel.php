<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatMessageModel extends Model
{
    protected $table      = 'tblchatmessages';
    protected $primaryKey = 'message_id';

    protected $allowedFields = [
        'session_id',
        'sender_id',
        'message',
        'is_read',
        'created_at'
    ];

    protected $useTimestamps = false;

    protected $returnType = 'array';

    public function getSessionMessages(int $sessionId): array
    {
        return $this->select('tblchatmessages.*, tbluser.firstName, tbluser.lastName, tbluser.role')
                    ->join('tbluser', 'tbluser.user_id = tblchatmessages.sender_id')
                    ->where('tblchatmessages.session_id', $sessionId)
                    ->orderBy('tblchatmessages.created_at', 'ASC')
                    ->findAll();
    }


    public function getUnreadCount(int $sessionId, int $userId): int
    {
        return $this->where('session_id', $sessionId)
                    ->where('sender_id !=', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    public function markAsRead(int $sessionId, int $userId): bool
    {
        return $this->where('session_id', $sessionId)
                    ->where('sender_id !=', $userId)
                    ->set('is_read', 1)
                    ->update();
    }
    public function getNewMessages(int $sessionId, string $since): array
    {
        return $this->select('tblchatmessages.*, tbluser.firstName, tbluser.lastName, tbluser.role')
                    ->join('tbluser', 'tbluser.user_id = tblchatmessages.sender_id')
                    ->where('tblchatmessages.session_id', $sessionId)
                    ->where('tblchatmessages.created_at >', $since)
                    ->orderBy('tblchatmessages.created_at', 'ASC')
                    ->findAll();
    }
}

