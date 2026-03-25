<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table      = 'tblnotifications';
    protected $primaryKey = 'notification_id';

    protected $allowedFields = [
        'user_id',
        'ticket_id',
        'message',
        'is_read',
        'created_at'
    ];

    protected $useTimestamps = false;

    protected $returnType = 'array';


    public function getUnreadNotifications(int $userId): array
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getUserNotifications(int $userId, int $limit = 50): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function markAsRead(int $notificationId): bool
    {
        return $this->update($notificationId, ['is_read' => 1]);
    }

    public function markAllAsRead(int $userId): bool
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->set(['is_read' => 1])
                    ->update();
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    public function createNotification(int $userId, int $ticketId, string $message): bool
    {
        return $this->insert([
            'user_id' => $userId,
            'ticket_id' => $ticketId,
            'message' => $message,
            'created_at' => date('Y-m-d H:i:s')
        ]) !== false;
    }
}

