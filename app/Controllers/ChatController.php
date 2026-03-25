<?php

namespace App\Controllers;

use App\Models\ChatSessionModel;
use App\Models\ChatMessageModel;
use App\Models\SupportAvailabilityModel;

class ChatController extends BaseController
{
    protected $sessionModel;
    protected $messageModel;
    protected $availabilityModel;

    public function __construct()
    {
        $this->sessionModel = new ChatSessionModel();
        $this->messageModel = new ChatMessageModel();
        $this->availabilityModel = new SupportAvailabilityModel();
    }


    public function startSession()
    {
        try {
            if (!session()->get('isLoggedIn')) {
                return $this->response->setJSON(['success' => false, 'message' => 'Not authenticated']);
            }

            $userId = session()->get('user_id');
            log_message('debug', 'Starting chat session for user: ' . $userId);

            $activeSession = $this->sessionModel->getActiveSession($userId);

            if ($activeSession) {
                log_message('debug', 'Active session found: ' . $activeSession['session_id']);
                return $this->response->setJSON([
                    'success' => true,
                    'session_id' => $activeSession['session_id'],
                    'status' => $activeSession['status']
                ]);
            }

            $sessionId = $this->sessionModel->insert([
                'user_id' => $userId,
                'status' => 'waiting'
            ]);

            log_message('debug', 'New session created: ' . $sessionId);

            if ($sessionId) {

                $this->messageModel->insert([
                    'session_id' => $sessionId,
                    'sender_id' => $userId,
                    'message' => 'User has started a chat session',
                    'is_read' => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                $this->autoAssignSupport($sessionId);

                return $this->response->setJSON([
                    'success' => true,
                    'session_id' => $sessionId,
                    'status' => 'waiting'
                ]);
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create session']);
        } catch (\Exception $e) {
            log_message('error', 'Chat start session error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }


    public function sendMessage()
    {
        try {
            if (!session()->get('isLoggedIn')) {
                return $this->response->setJSON(['success' => false, 'message' => 'Not authenticated']);
            }

            $data = $this->request->getJSON(true);
            $sessionId = $data['session_id'] ?? null;
            $message = $data['message'] ?? '';

            log_message('debug', 'Send message request: ' . json_encode($data));

            if (!$sessionId || empty($message)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid data']);
            }

            $userId = session()->get('user_id');

            $session = $this->sessionModel->find($sessionId);

            log_message('debug', 'Session found: ' . json_encode($session));
            log_message('debug', 'User ID: ' . $userId);

            if (!$session || ($session['user_id'] != $userId && $session['support_user_id'] != $userId)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
            }

            $messageId = $this->messageModel->insert([
                'session_id' => $sessionId,
                'sender_id' => $userId,
                'message' => $message,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            log_message('debug', 'Message ID: ' . $messageId);

            if ($messageId) {
                return $this->response->setJSON(['success' => true, 'message_id' => $messageId]);
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Failed to send message']);
        } catch (\Exception $e) {
            log_message('error', 'Chat send message error: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    public function getMessages($sessionId)
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authenticated']);
        }

        $userId = session()->get('user_id');

        $session = $this->sessionModel->find($sessionId);
        if (!$session || ($session['user_id'] != $userId && $session['support_user_id'] != $userId)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        // Get session with support staff details
        $sessionDetails = $this->sessionModel->getSessionWithDetails($sessionId);

        $messages = $this->messageModel->getSessionMessages($sessionId);

        $this->messageModel->markAsRead($sessionId, $userId);

        return $this->response->setJSON([
            'success' => true,
            'messages' => $messages,
            'session' => $sessionDetails
        ]);
    }

    public function pollMessages()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authenticated']);
        }

        $data = $this->request->getJSON(true);
        $sessionId = $data['session_id'] ?? null;
        $since = $data['since'] ?? date('Y-m-d H:i:s', strtotime('-1 hour'));

        if (!$sessionId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid data']);
        }

        $userId = session()->get('user_id');

        $session = $this->sessionModel->find($sessionId);
        if (!$session || ($session['user_id'] != $userId && $session['support_user_id'] != $userId)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        // Get session with support staff details
        $sessionDetails = $this->sessionModel->getSessionWithDetails($sessionId);

        $newMessages = $this->messageModel->getNewMessages($sessionId, $since);

        return $this->response->setJSON([
            'success' => true,
            'messages' => $newMessages,
            'session_status' => $session['status'],
            'session' => $sessionDetails
        ]);
    }

    public function closeSession()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authenticated']);
        }

        $data = $this->request->getJSON(true);
        $sessionId = $data['session_id'] ?? null;

        if (!$sessionId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid data']);
        }

        $userId = session()->get('user_id');

        $session = $this->sessionModel->find($sessionId);
        if (!$session || ($session['user_id'] != $userId && $session['support_user_id'] != $userId)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        if ($this->sessionModel->closeSession($sessionId)) {
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to close session']);
    }

    private function autoAssignSupport($sessionId)
    {
        $availableSupport = $this->availabilityModel->getAvailableSupport();

        if (!empty($availableSupport)) {
            $support = $availableSupport[0];
            $team = $this->getTeamFromRole($support['role']);

            $this->sessionModel->assignToSupport($sessionId, $support['user_id'], $team);
        }
    }

    private function getTeamFromRole($role)
    {
        if (in_array($role, ['NMT', 'NMTH'])) return 'NMT';
        if (in_array($role, ['SDT', 'SDTH'])) return 'SDT';
        if (in_array($role, ['DMT', 'DMTH'])) return 'DMT';
        return null;
    }

    public function getActiveSession()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authenticated']);
        }

        $userId = session()->get('user_id');
        $activeSession = $this->sessionModel->getActiveSession($userId);

        if ($activeSession) {
            $sessionDetails = $this->sessionModel->getSessionWithDetails($activeSession['session_id']);
            return $this->response->setJSON([
                'success' => true,
                'session' => $sessionDetails
            ]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'No active session']);
    }

    public function getSupportSessions()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authenticated']);
        }

        $userId = session()->get('user_id');
        $role = session()->get('role');

        $supportTeams = ['NMT', 'NMTH', 'SDT', 'SDTH', 'DMT', 'DMTH'];
        if (!in_array($role, $supportTeams)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authorized']);
        }

        $activeSessions = $this->sessionModel
            ->select('tblchatsessions.*, tbluser.firstName, tbluser.lastName, tbluser.emailAddress')
            ->join('tbluser', 'tbluser.user_id = tblchatsessions.user_id')
            ->where('tblchatsessions.support_user_id', $userId)
            ->where('tblchatsessions.status', 'active')
            ->orderBy('tblchatsessions.updated_at', 'DESC')
            ->findAll();

        $waitingSessions = $this->sessionModel
            ->select('tblchatsessions.*, tbluser.firstName, tbluser.lastName, tbluser.emailAddress')
            ->join('tbluser', 'tbluser.user_id = tblchatsessions.user_id')
            ->where('tblchatsessions.status', 'waiting')
            ->where('tblchatsessions.support_user_id', null)
            ->orderBy('tblchatsessions.created_at', 'ASC')
            ->findAll();

        foreach ($activeSessions as &$session) {
            $session['unread_count'] = $this->messageModel->getUnreadCount($session['session_id'], $userId);
        }

        return $this->response->setJSON([
            'success' => true,
            'active_sessions' => $activeSessions,
            'waiting_sessions' => $waitingSessions
        ]);
    }

    public function acceptSession()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not authenticated']);
        }

        $data = $this->request->getJSON(true);
        $sessionId = $data['session_id'] ?? null;

        if (!$sessionId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Session ID required']);
        }

        $userId = session()->get('user_id');
        $role = session()->get('role');

        $supportTeam = null;
        if (in_array($role, ['NMT', 'NMTH'])) {
            $supportTeam = 'NMT';
        } elseif (in_array($role, ['SDT', 'SDTH'])) {
            $supportTeam = 'SDT';
        } elseif (in_array($role, ['DMT', 'DMTH'])) {
            $supportTeam = 'DMT';
        }

        $updated = $this->sessionModel->update($sessionId, [
            'support_user_id' => $userId,
            'support_team' => $supportTeam,
            'status' => 'active'
        ]);

        if ($updated) {
            return $this->response->setJSON(['success' => true, 'message' => 'Session accepted']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to accept session']);
    }
}
