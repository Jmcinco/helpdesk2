<?php

namespace App\Controllers;

use App\Models\UserModel;

class HeadController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
       if (! session()->get('user_id')) {
           header('Location: ' . base_url('auth/login'));
           exit();
       }
       $userRole = session()->get('role');
       $this->userModel = new UserModel();
       $technicalHeadRoles = ['SDTH','DMTH', 'NMTH'];
       if (!in_array($userRole, $technicalHeadRoles)) {
          $redirectUrl = $this->userModel->getRedirectUrl($userRole);
          header('Location: ' . base_url($redirectUrl));
          exit();
       }
    }

    private function setUserSessionDetails(): void
    {
        $user = $this->userModel->getUserWithDivision(session()->get('user_id'));

        if ($user) {
            $fullName = trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? ''));
            $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

            session()->set([
                'name'            => $fullName,
                'firstName'       => $user['firstName'],
                'lastName'        => $user['lastName'],
                'middleInitial'   => $user['middleInitial'] ?? '',
                'div_id'          => $user['div_id'] ?? '',
                'divisionName'    => $user['divisionName'] ?? 'N/A',
                'roleDisplayName' => $roleDisplayName,
            ]);
        }
    }

    public function index()
    {
        $this->setUserSessionDetails();
        return view('/HeadDashboard');
    }

    public function allTickets()
    {
        $this->setUserSessionDetails();
        return view('Head/AllTicket');
    }

    public function getAllTickets()
    {
        $ticketModel = new \App\Models\TicketModel();
        $tickets = $ticketModel->getAllTicketsWithAcceptor();

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets
        ]);
    }

    public function acceptTicket($ticketId)
    {
        $ticketModel = new \App\Models\TicketModel();
        $notificationModel = new \App\Models\NotificationModel();
        $userId = session()->get('user_id');
        $headName = session()->get('name');

        $result = $ticketModel->acceptTicket($ticketId, $userId);

        if (!$result['success']) {
            return $this->response->setJSON($result);
        }

        $ticket = $result['ticket'];
        $responseTimeFormatted = $result['response_time'];
        $ticketOwnerId = $ticket['user_id'];
        $ticketYear = date('Y', strtotime($ticket['date_reported']));
        $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);

        if ($ticketOwnerId != $userId) {
            $message = "Technical Head ({$headName}) has viewed and accepted your ticket {$ticketIdFormatted}";
            $notificationModel->createNotification($ticketOwnerId, $ticketId, $message);
        }

        $auditDescription = "Technical Head {$headName} accepted and viewed ticket {$ticketIdFormatted} (Initial Response Time: {$responseTimeFormatted})";

        log_audit($userId, 'TICKET_ACCEPT', $auditDescription, [
            'ticket_id' => $ticketId,
            'old_data' => [
                'status' => $ticket['status'],
                'accepted_by' => null
            ],
            'new_data' => [
                'status' => 'ON-GOING',
                'accepted_by' => $headName,
                'date_accepted' => $result['date_accepted']
            ]
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Ticket accepted successfully'
        ]);
    }

    public function escalatedTickets()
    {
        $this->setUserSessionDetails();
        return view('Head/EscalatedTicketDashboard');
    }

public function getEscalatedTickets()
{
    try {
        $ticketModel = new \App\Models\TicketModel();
        return $this->response->setJSON([
            'success' => true,
            'tickets' => $ticketModel->getEscalatedTicketsForHead(),
        ]);
    } catch (\Exception $e) {
        log_message('error', 'HeadController::getEscalatedTickets error: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to load escalated tickets',
        ]);
    }
}


    public function getTicketStatistics()
    {
        $ticketModel = new \App\Models\TicketModel();
        $statistics = $ticketModel->getTicketStatistics();

        return $this->response->setJSON([
            'success' => true,
            'statistics' => $statistics
        ]);
    }

    public function getTeamTickets()
    {
        $ticketModel = new \App\Models\TicketModel();
        $userId = session()->get('user_id');
        $technicalRoles = ['SDT', 'SDTH', 'DMT', 'DMTH', 'NMT', 'NMTH'];

        $tickets = $ticketModel->getTeamTickets($userId, $technicalRoles);

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets
        ]);
    }

    public function getTicketDetails($ticketId)
    {
        $ticketModel = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();

        $ticket = $ticketModel->getTicketWithDetails($ticketId);

        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found'
            ]);
        }

        $resolution = $ticketSupportModel->getResolutionByTicketId($ticketId);

        if ($resolution) {
            $ticket['datetime_resolved'] = $resolution['datetime_resolved'];
            $ticket['action_taken'] = $resolution['action_taken'];
            $ticket['response_time'] = $resolution['response_time'];
        }

        return $this->response->setJSON([
            'success' => true,
            'ticket' => $ticket,
            'resolution' => $resolution
        ]);
    }

    public function updateProblemDescription()
    {
        $ticketModel = new \App\Models\TicketModel();

        $json = $this->request->getJSON();
        $ticketId = $json->ticket_id ?? null;
        $problemDescription = $json->problem_description ?? null;

        if (!$ticketId || !$problemDescription) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket ID and problem description are required'
            ]);
        }

        $updated = $ticketModel->updateProblemDescription($ticketId, $problemDescription);

        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Problem description updated successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update problem description'
            ]);
        }
    }

    public function saveTicketSupport()
    {
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $ticketModel = new \App\Models\TicketModel();

        $ticketId = $this->request->getPost('ticket_id');
        $actionTaken = $this->request->getPost('action_taken');
        $status = $this->request->getPost('status');
        $sourceOfRequest = $this->request->getPost('source_of_request');
        $userId = session()->get('user_id');

        $ticket = $ticketModel->find($ticketId);

        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found'
            ]);
        }

        $result = $ticketSupportModel->saveTicketSupport(
            $ticketId,
            $ticket,
            $userId,
            $actionTaken,
            $sourceOfRequest,
            $status
        );

if ($result['success']) {
    $updateData = ['status' => $result['new_status']];

    if (
        in_array($result['new_status'], ['RESOLVED', 'CLOSED']) ||
        $ticket['status'] === 'ESCALATED'   // ← ADD THIS CONDITION
    ) {
        $updateData['resolved_by'] = $userId;
    }

    $ticketModel->update($ticketId, $updateData);

    if ($result['new_status'] === 'CLOSED') {
        $this->sendClosedTicketEmail($ticketId, $ticket);
    }
}

        return $this->response->setJSON($result);
    }

    public function printTSRForm($ticketId)
    {
        $ticketModel = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $userModel = new UserModel();

        $ticket = $ticketModel->getTicketWithDetails($ticketId);
        $resolution = $ticketSupportModel->getResolutionByTicketId($ticketId);

        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found');
        }

        $ticketYear = date('Y', strtotime($ticket['date_reported']));
        $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticket['ticket_id'], 6, '0', STR_PAD_LEFT);

        $acceptedByName = 'N/A';
        if ($resolution && $resolution['staff_id']) {
            $acceptedByName = $userModel->getResolverInfo($resolution['staff_id'], $ticket);
        } else {
            $acceptedByName = ($ticket['accepted_firstName'] && $ticket['accepted_lastName'])
                ? $ticket['accepted_lastName'] . ', ' . $ticket['accepted_firstName']
                : 'N/A';
        }

        $dateReported = $ticket['date_reported'] ? date('F d, Y h:i A', strtotime($ticket['date_reported'])) : 'N/A';
        $dateResolved = $resolution['datetime_resolved'] ? date('F d, Y h:i A', strtotime($resolution['datetime_resolved'])) : 'N/A';

        return view('Technical/TSRFormPrint', [
            'ticket' => $ticket,
            'resolution' => $resolution,
            'ticketIdFormatted' => $ticketIdFormatted,
            'dateReported' => $dateReported,
            'dateResolved' => $dateResolved,
            'acceptedByName' => $acceptedByName,
            'categoryShade' => $this->getCategoryShade($ticket['category_name']),
            'sourceShade' => $this->getSourceShade($resolution['source_of_request'])
        ]);
    }

    private function getCategoryShade($categoryName)
    {
        $categoryShade = [
            'HARDWARE' => '',
            'SOFTWARE' => '',
            'NETWORK / CONNECTIVITY' => '',
            'PRINTERS' => '',
            'APPLICATION SYSTEM' => '',
            'OTHERS' => ''
        ];

        $categoryNameUpper = strtoupper($categoryName ?? '');
        if (isset($categoryShade[$categoryNameUpper])) {
            $categoryShade[$categoryNameUpper] = 'background-color: #333; color: #fff;';
        } elseif (strpos($categoryNameUpper, 'HARDWARE') !== false) {
            $categoryShade['HARDWARE'] = 'background-color: #333; color: #fff;';
        } elseif (strpos($categoryNameUpper, 'PRINTER') !== false) {
            $categoryShade['PRINTERS'] = 'background-color: #333; color: #fff;';
        } else {
            $categoryShade['OTHERS'] = 'background-color: #333; color: #fff;';
        }

        return $categoryShade;
    }

    private function getSourceShade($source)
    {
        $sourceShade = [
            'Walk-in' => '',
            'Call' => '',
            'Email' => '',
            'Messaging' => '',
            'System' => ''
        ];

        if (isset($sourceShade[$source])) {
            $sourceShade[$source] = 'background-color: #333; color: #fff;';
        }

        return $sourceShade;
    }

    public function knowledgeBaseApproval()
    {
        $this->setUserSessionDetails();
        return view('Head/KnowledgeBasedApproval');
    }

    public function getPendingKnowledgeBase()
    {
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();
        $subjectModel = new \App\Models\KnowledgeSubjectModel();
        $userRole = session()->get('role');
        $teamRole = $this->userModel->getTeamRoleByHeadRole($userRole);

        $articles = $knowledgeBaseModel->getArticlesWithPendingSubjectsByTeam($teamRole);

        // Get subjects for each article and format description
        foreach ($articles as &$article) {
            $subjects = $subjectModel->getSubjectsByKnowledgeId($article['knowledge_id']);
            $article['subjects'] = $subjects;

            // For backward compatibility and display
            if (!empty($subjects)) {
                $article['knowledge_subj'] = $subjects[0]['subject_title'] ?? '';

                $combinedDescription = '';
                foreach ($subjects as $index => $subject) {
                    $combinedDescription .= '<div class="kb-subject-section">';
                    $combinedDescription .= '<h3>' . htmlspecialchars($subject['subject_title']) . '</h3>';
                    $combinedDescription .= $subject['subject_description'];
                    $combinedDescription .= '</div>';

                    if ($index < count($subjects) - 1) {
                        $combinedDescription .= '<hr style="margin: 2rem 0; border-top: 2px solid #dee2e6;">';
                    }
                }
                $article['description'] = $combinedDescription;
            } else {
                $article['knowledge_subj'] = '';
                $article['description'] = '';
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'articles' => $articles
        ]);
    }

    public function approveKnowledgeBase()
    {
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();

        $knowledgeId = $this->request->getPost('knowledge_id');

        if (empty($knowledgeId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base ID is required'
            ]);
        }

        $article = $knowledgeBaseModel->getKnowledgeBaseById($knowledgeId);
        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base article not found'
            ]);
        }

        $userRole = session()->get('role');
        $creatorRole = $article['creator_role'] ?? '';

        if (!$knowledgeBaseModel->canUserApproveReject($userRole, $creatorRole)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only approve articles from your team'
            ]);
        }

        $userId = session()->get('user_id');
        $result = $knowledgeBaseModel->approveKnowledgeBase($knowledgeId, $userId);

        if ($result['success']) {
            $userName = session()->get('name');
            $subject = $result['article']['knowledge_subj'] ?? 'Unknown';

            $auditDescription = "Technical Head {$userName} approved Knowledge Base article '{$subject}' (ID: {$knowledgeId})";

            log_audit($userId, 'KB_APPROVE', $auditDescription, [
                'knowledge_id' => $knowledgeId,
                'old_data' => [
                    'status' => $result['article']['status']
                ],
                'new_data' => [
                    'status' => 'APPROVED',
                    'approved_by' => $userName,
                    'approval_date' => date('Y-m-d H:i:s')
                ]
            ]);
        }

        return $this->response->setJSON($result);
    }

    public function rejectKnowledgeBase()
    {
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();

        $knowledgeId = $this->request->getPost('knowledge_id');
        $rejectionReason = $this->request->getPost('rejection_reason');

        if (empty($knowledgeId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base ID is required'
            ]);
        }

        if (empty($rejectionReason)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Rejection reason is required'
            ]);
        }

        $article = $knowledgeBaseModel->getKnowledgeBaseById($knowledgeId);
        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base article not found'
            ]);
        }

        $userRole = session()->get('role');
        $creatorRole = $article['creator_role'] ?? '';

        if (!$knowledgeBaseModel->canUserApproveReject($userRole, $creatorRole)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only reject articles from your team'
            ]);
        }

        $userId = session()->get('user_id');
        $result = $knowledgeBaseModel->rejectKnowledgeBase($knowledgeId, $userId, $rejectionReason);

        if ($result['success']) {
            $userName = session()->get('name');
            $articleTitle = $article['knowledge_title'] ?? 'Unknown';

            $auditDescription = "Technical Head {$userName} rejected all pending subjects in Knowledge Base article '{$articleTitle}' (ID: {$knowledgeId}) - Reason: " . substr($rejectionReason, 0, 100);

            log_audit($userId, 'KB_REJECT', $auditDescription, [
                'knowledge_id' => $knowledgeId,
                'old_data' => [
                    'status' => $result['article']['status']
                ],
                'new_data' => [
                    'status' => 'REJECTED',
                    'rejected_by' => $userName,
                    'rejection_date' => date('Y-m-d H:i:s'),
                    'rejection_reason' => substr($rejectionReason, 0, 200),
                    'subjects_rejected' => $result['rejected_count'] ?? 0
                ]
            ]);
        }

        return $this->response->setJSON($result);
    }

    /**
     * Approve individual subject
     */
    public function approveSubject()
    {
        $subjectModel = new \App\Models\KnowledgeSubjectModel();
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();

        $subjectId = $this->request->getPost('subject_id');
        $knowledgeId = $this->request->getPost('knowledge_id');

        if (empty($subjectId) || empty($knowledgeId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject ID and Knowledge ID are required'
            ]);
        }

        // Get the article to check permissions
        $article = $knowledgeBaseModel->getKnowledgeBaseById($knowledgeId);
        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base article not found'
            ]);
        }

        $userRole = session()->get('role');
        $creatorRole = $article['creator_role'] ?? '';

        if (!$knowledgeBaseModel->canUserApproveReject($userRole, $creatorRole)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only approve subjects from your team'
            ]);
        }

        $userId = session()->get('user_id');
        $result = $subjectModel->approveSubject($subjectId, $userId);

        if ($result['success']) {
            $userName = session()->get('name');
            $subjectTitle = $result['subject']['subject_title'] ?? 'Unknown';
            $articleTitle = $article['knowledge_title'] ?? 'Unknown';

            $auditDescription = "Technical Head {$userName} approved subject '{$subjectTitle}' in article '{$articleTitle}' (Article ID: {$knowledgeId}, Subject ID: {$subjectId})";

            log_audit($userId, 'KB_SUBJECT_APPROVE', $auditDescription, [
                'knowledge_id' => $knowledgeId,
                'subject_id' => $subjectId,
                'old_data' => [
                    'status' => $result['subject']['status']
                ],
                'new_data' => [
                    'status' => 'APPROVED',
                    'approved_by' => $userName,
                    'approval_date' => date('Y-m-d H:i:s')
                ]
            ]);
        }

        return $this->response->setJSON($result);
    }

    /**
     * Reject individual subject
     */
    public function rejectSubject()
    {
        $subjectModel = new \App\Models\KnowledgeSubjectModel();
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();

        $subjectId = $this->request->getPost('subject_id');
        $knowledgeId = $this->request->getPost('knowledge_id');
        $rejectionReason = $this->request->getPost('rejection_reason');

        if (empty($subjectId) || empty($knowledgeId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject ID and Knowledge ID are required'
            ]);
        }

        if (empty($rejectionReason)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Rejection reason is required'
            ]);
        }

        // Get the article to check permissions
        $article = $knowledgeBaseModel->getKnowledgeBaseById($knowledgeId);
        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base article not found'
            ]);
        }

        $userRole = session()->get('role');
        $creatorRole = $article['creator_role'] ?? '';

        if (!$knowledgeBaseModel->canUserApproveReject($userRole, $creatorRole)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only reject subjects from your team'
            ]);
        }

        $userId = session()->get('user_id');
        $result = $subjectModel->rejectSubject($subjectId, $userId, $rejectionReason);

        if ($result['success']) {
            $userName = session()->get('name');
            $subjectTitle = $result['subject']['subject_title'] ?? 'Unknown';
            $articleTitle = $article['knowledge_title'] ?? 'Unknown';

            $auditDescription = "Technical Head {$userName} rejected subject '{$subjectTitle}' in article '{$articleTitle}' (Article ID: {$knowledgeId}, Subject ID: {$subjectId}) - Reason: " . substr($rejectionReason, 0, 100);

            log_audit($userId, 'KB_SUBJECT_REJECT', $auditDescription, [
                'knowledge_id' => $knowledgeId,
                'subject_id' => $subjectId,
                'old_data' => [
                    'status' => $result['subject']['status']
                ],
                'new_data' => [
                    'status' => 'REJECTED',
                    'rejected_by' => $userName,
                    'rejection_date' => date('Y-m-d H:i:s'),
                    'rejection_reason' => substr($rejectionReason, 0, 200)
                ]
            ]);
        }

        return $this->response->setJSON($result);
    }

    public function getDashboardStats()
    {
        try {
            $statisticsModel = new \App\Models\HeadStatisticsModel();

            $filter = $this->request->getGet('filter') ?? 'last7days';
            $startDate = $this->request->getGet('start_date');
            $endDate = $this->request->getGet('end_date');

            $stats = $statisticsModel->getDashboardStats($filter, $startDate, $endDate);

            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            return $this->response
                ->setContentType('application/json')
                ->setHeader('X-Content-Type-Options', 'nosniff')
                ->setBody(json_encode([
                    'success' => true,
                    'total_tickets' => $stats['total_tickets'],
                    'avg_resolution_time' => $stats['avg_resolution_time'],
                    'tickets_by_category' => $stats['tickets_by_category'],
                    'tickets_by_department' => $stats['tickets_by_department'],
                    'tickets_by_technician' => $stats['tickets_by_technician']
                ]));

        } catch (\Exception $e) {
            log_message('error', 'Error in getDashboardStats: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());

            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            return $this->response
                ->setContentType('application/json')
                ->setBody(json_encode([
                    'success' => false,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]));
        }
    }

    /**
     * Send email notification to employee when ticket is closed
     */
    private function sendClosedTicketEmail(int $ticketId, array $ticket): void
    {
        try {
            $userModel = new \App\Models\UserModel();
            $employee = $userModel->find($ticket['user_id']);

            if (!$employee || empty($employee['emailAddress'])) {
                log_message('warning', "Cannot send email for ticket {$ticketId}: Employee email not found");
                return;
            }

            $ticketYear = date('Y', strtotime($ticket['date_reported']));
            $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);

            $employeeName = $employee['firstName'] . ' ' . $employee['lastName'];
            $feedbackUrl = base_url('employee/clientFeedback');

            $email = \Config\Services::email();

            $email->setFrom('helpdesk@pia.gov.ph', 'PIA Helpdesk System');
            $email->setTo($employee['emailAddress']);
            $email->setSubject('Ticket Closed - Please Complete Feedback Form');

            $message = "Dear {$employeeName},\n\n";
            $message .= "Your ticket {$ticketIdFormatted} has been closed.\n\n";
            $message .= "We would appreciate your feedback on the service you received.\n";
            $message .= "Please take a moment to complete the Client Feedback Form by visiting:\n\n";
            $message .= "{$feedbackUrl}\n\n";
            $message .= "Thank you for using the PIA Helpdesk System.\n\n";
            $message .= "Best regards,\n";
            $message .= "PIA ICT Support Team";

            $email->setMessage($message);

            if ($email->send()) {
                log_message('info', "Feedback email sent successfully for ticket {$ticketId} to {$employee['emailAddress']}");
            } else {
                log_message('error', "Failed to send feedback email for ticket {$ticketId}: " . $email->printDebugger(['headers']));
            }
        } catch (\Exception $e) {
            log_message('error', "Error sending feedback email for ticket {$ticketId}: " . $e->getMessage());
        }
    }

}

