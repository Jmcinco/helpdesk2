<?php

namespace App\Controllers;

use App\Models\UserModel;

class TechnicalController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        if (!session()->get('user_id')) {
            header('Location: ' . base_url('auth/login'));
            exit();
        }

        $userRole = session()->get('role');
        $this->userModel = new UserModel();

        if ($userRole !== 'SDT' && $userRole !== 'DMT' && $userRole !== 'NMT') {
            $redirectUrl = $this->userModel->getRedirectUrl($userRole);
            header('Location: ' . base_url($redirectUrl));
            exit();
        }
    }

    public function index()
    {
        $this->setUserSessionDetails();
        return view('TechnicalTeamDashboard');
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

    public function getTicketStatistics()
    {
        $db = \Config\Database::connect();

        $openTickets = $db->table('tbl_ticket')
            ->groupStart()
                ->where('accepted_by IS NULL', null, false)
                ->orWhere('accepted_by', 0)
            ->groupEnd()
            ->countAllResults();

        $ongoingTickets = $db->table('tbl_ticket')
            ->where('status', 'ON-GOING')
            ->countAllResults();

        $escalatedTickets = $db->table('tbl_ticket')
            ->where('status', 'ESCALATED')
            ->countAllResults();

        $closedTickets = $db->table('tbl_ticket')
            ->where('status', 'CLOSED')
            ->countAllResults();

        return $this->response->setJSON([
            'success' => true,
            'statistics' => [
                'open'      => $openTickets,
                'ongoing'   => $ongoingTickets,
                'escalated' => $escalatedTickets,
                'closed'    => $closedTickets,
            ],
        ]);
    }

    public function getTeamTickets()
    {
        $ticketModel = new \App\Models\TicketModel();
        $userId = session()->get('user_id');

        $technicalRoles = ['SDT', 'SDTH', 'DMT', 'DMTH', 'NMT', 'NMTH'];

        $tickets = $ticketModel->select('tbl_ticket.*, tblcategory.category_name,
                                         acceptedBy.firstName as accepted_firstName,
                                         acceptedBy.lastName as accepted_lastName,
                                         acceptedBy.role as accepted_role')
            ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
            ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
            ->where('tbl_ticket.accepted_by IS NOT NULL')
            ->where('tbl_ticket.accepted_by !=', $userId)
            ->whereIn('acceptedBy.role', $technicalRoles)
            ->orderBy('tbl_ticket.date_accepted', 'DESC')
            ->limit(10)
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets,
        ]);
    }

    public function getDashboardStats()
    {
        try {
            $db = \Config\Database::connect();

            $filter = $this->request->getGet('filter') ?? 'last7days';
            $startDate = $this->request->getGet('start_date');
            $endDate = $this->request->getGet('end_date');

            $dateRange = $this->calculateDateRange($filter, $startDate, $endDate);

            $totalTickets = $this->getTotalTicketsCreated($db, $dateRange);
            $avgResolutionTime = $this->getAverageResolutionTime($db, $dateRange);
            $ticketsByCategory = $this->getTicketsByCategory($db, $dateRange);
            $ticketsByDepartment = $this->getTicketsByDepartment($db, $dateRange);
            $ticketsByTechnician = $this->getTicketsByTechnician($db, $dateRange);

            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            return $this->response
                ->setContentType('application/json')
                ->setHeader('X-Content-Type-Options', 'nosniff')
                ->setBody(json_encode([
                    'success' => true,
                    'total_tickets' => $totalTickets,
                    'avg_resolution_time' => $avgResolutionTime,
                    'tickets_by_category' => $ticketsByCategory,
                    'tickets_by_department' => $ticketsByDepartment,
                    'tickets_by_technician' => $ticketsByTechnician,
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
                    'trace' => $e->getTraceAsString(),
                ]));
        }
    }

    public function getTechnicianStats()
    {
        try {
            $db = \Config\Database::connect();
            $technicianId = session()->get('user_id');

            $filter = $this->request->getGet('filter') ?? 'currentMonth';
            $startDate = $this->request->getGet('start_date');
            $endDate = $this->request->getGet('end_date');

            $dateRange = $this->calculateDateRange($filter, $startDate, $endDate);

            $ticketsHandled = $this->getTicketsHandledByTechnician($db, $technicianId, $dateRange);
            $avgResolutionTime = $this->getTechnicianAvgResolutionTime($db, $technicianId, $dateRange);
            $ticketsByCategory = $this->getTechnicianTicketsByCategory($db, $technicianId, $dateRange);

            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            return $this->response
                ->setContentType('application/json')
                ->setHeader('X-Content-Type-Options', 'nosniff')
                ->setBody(json_encode([
                    'success' => true,
                    'tickets_handled' => $ticketsHandled,
                    'avg_resolution_time' => $avgResolutionTime,
                    'tickets_by_category' => $ticketsByCategory,
                ]));
        } catch (\Exception $e) {
            log_message('error', 'Error in getTechnicianStats: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());

            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            return $this->response
                ->setContentType('application/json')
                ->setBody(json_encode([
                    'success' => false,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]));
        }
    }

    private function calculateDateRange($filter, $customStart = null, $customEnd = null)
    {
        $endDate = date('Y-m-d 23:59:59');
        $startDate = date('Y-m-d 00:00:00');

        switch ($filter) {
            case 'last7days':
                $startDate = date('Y-m-d 00:00:00', strtotime('-7 days'));
                break;
            case 'last15days':
                $startDate = date('Y-m-d 00:00:00', strtotime('-15 days'));
                break;
            case 'last30days':
                $startDate = date('Y-m-d 00:00:00', strtotime('-30 days'));
                break;
            case 'currentMonth':
                $startDate = date('Y-m-01 00:00:00');
                $endDate = date('Y-m-t 23:59:59');
                break;
            case 'thisYear':
                $startDate = date('Y-01-01 00:00:00');
                $endDate = date('Y-12-31 23:59:59');
                break;
            case 'custom':
                if ($customStart && $customEnd) {
                    $startDate = date('Y-m-d 00:00:00', strtotime($customStart));
                    $endDate = date('Y-m-d 23:59:59', strtotime($customEnd));
                }
                break;
        }

        return [
            'start' => $startDate,
            'end'   => $endDate,
            'filter' => $filter,
        ];
    }

    private function getTotalTicketsCreated($db, $dateRange)
    {
        $daysDiff = (strtotime($dateRange['end']) - strtotime($dateRange['start'])) / (60 * 60 * 24);

        if ($daysDiff <= 31) {
            $groupFormat = '%Y-%m-%d';
            $labelFormat = 'M d';
        } elseif ($daysDiff <= 90) {
            $groupFormat = '%Y-%u';
            $labelFormat = 'Week';
        } else {
            $groupFormat = '%Y-%m';
            $labelFormat = 'M Y';
        }

        $query = $db->query("
            SELECT
                DATE_FORMAT(date_reported, '{$groupFormat}') as period,
                COUNT(*) as count,
                MIN(date_reported) as first_date
            FROM tbl_ticket
            WHERE date_reported BETWEEN ? AND ?
            GROUP BY period
            ORDER BY first_date ASC
        ", [$dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();

        $labels = [];
        $values = [];

        foreach ($results as $row) {
            $labels[] = $labelFormat === 'Week'
                ? 'Week ' . date('W', strtotime($row['first_date']))
                : date($labelFormat, strtotime($row['first_date']));
            $values[] = (int) $row['count'];
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }

    private function getAverageResolutionTime($db, $dateRange)
    {
        $query = $db->query("
            SELECT AVG(TIMESTAMPDIFF(HOUR, t.date_reported, ts.datetime_resolved)) as avg_hours
            FROM tbl_ticket t
            INNER JOIN tblticket_support ts ON ts.ticket_id = t.ticket_id
            WHERE t.date_reported BETWEEN ? AND ?
            AND ts.datetime_resolved IS NOT NULL
        ", [$dateRange['start'], $dateRange['end']]);

        $result = $query->getRowArray();

        return [
            'hours' => round($result['avg_hours'] ?? 0, 2),
        ];
    }

    private function getTicketsByCategory($db, $dateRange)
    {
        $query = $db->query("
            SELECT c.category_name, COUNT(*) as count
            FROM tbl_ticket t
            LEFT JOIN tblcategory c ON c.cat_id = t.cat_id
            WHERE t.date_reported BETWEEN ? AND ?
            GROUP BY t.cat_id, c.category_name
            ORDER BY count DESC
        ", [$dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();
        $labels = [];
        $values = [];

        foreach ($results as $row) {
            $labels[] = $row['category_name'] ?? 'Uncategorized';
            $values[] = (int) $row['count'];
        }

        return compact('labels', 'values');
    }

    private function getTicketsByDepartment($db, $dateRange)
    {
        $query = $db->query("
            SELECT t.division as department, COUNT(*) as count
            FROM tbl_ticket t
            WHERE t.date_reported BETWEEN ? AND ?
            AND t.division IS NOT NULL
            AND t.division != ''
            GROUP BY t.division
            ORDER BY count DESC
        ", [$dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();
        $labels = [];
        $values = [];

        foreach ($results as $row) {
            $labels[] = $row['department'] ?? 'Unknown';
            $values[] = (int) $row['count'];
        }

        return compact('labels', 'values');
    }

    private function getTicketsByTechnician($db, $dateRange)
    {
        $query = $db->query("
            SELECT CONCAT(u.lastName, ', ', u.firstName) as technician_name, COUNT(*) as count
            FROM tbl_ticket t
            INNER JOIN tbluser u ON u.user_id = t.accepted_by
            WHERE t.date_reported BETWEEN ? AND ?
            AND t.accepted_by IS NOT NULL
            AND u.role IN ('SDT', 'DMT', 'NMT', 'SDTH', 'DMTH', 'NMTH')
            GROUP BY t.accepted_by, technician_name
            ORDER BY count DESC
        ", [$dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();
        $labels = [];
        $values = [];

        foreach ($results as $row) {
            $labels[] = $row['technician_name'];
            $values[] = (int) $row['count'];
        }

        return compact('labels', 'values');
    }

    private function getTicketsHandledByTechnician($db, $technicianId, $dateRange)
    {
        $query = $db->query("
            SELECT COUNT(*) as count
            FROM tbl_ticket
            WHERE accepted_by = ?
            AND date_reported BETWEEN ? AND ?
        ", [$technicianId, $dateRange['start'], $dateRange['end']]);

        $result = $query->getRowArray();
        return (int) ($result['count'] ?? 0);
    }

    private function getTechnicianAvgResolutionTime($db, $technicianId, $dateRange)
    {
        $query = $db->query("
            SELECT AVG(TIMESTAMPDIFF(HOUR, t.date_accepted, ts.datetime_resolved)) as avg_hours
            FROM tbl_ticket t
            INNER JOIN tblticket_support ts ON ts.ticket_id = t.ticket_id
            WHERE t.accepted_by = ?
            AND t.date_reported BETWEEN ? AND ?
            AND ts.datetime_resolved IS NOT NULL
            AND t.date_accepted IS NOT NULL
        ", [$technicianId, $dateRange['start'], $dateRange['end']]);

        $result = $query->getRowArray();

        return ($result && $result['avg_hours'] !== null)
            ? ['hours' => (float) $result['avg_hours']]
            : null;
    }

    private function getTechnicianTicketsByCategory($db, $technicianId, $dateRange)
    {
        $query = $db->query("
            SELECT c.category_name, COUNT(*) as count
            FROM tbl_ticket t
            INNER JOIN tblcategory c ON c.cat_id = t.cat_id
            WHERE t.accepted_by = ?
            AND t.date_reported BETWEEN ? AND ?
            GROUP BY c.cat_id, c.category_name
            ORDER BY count DESC
        ", [$technicianId, $dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();
        $labels = [];
        $values = [];

        foreach ($results as $row) {
            $labels[] = $row['category_name'];
            $values[] = (int) $row['count'];
        }

        return compact('labels', 'values');
    }

    public function allTickets()
    {
        $this->setUserSessionDetails();
        return view('Technical/AllTicket');
    }

    public function myTickets()
    {
        $this->setUserSessionDetails();
        return view('Technical/MyTicket');
    }

    public function getAllTickets()
    {
        $ticketModel = new \App\Models\TicketModel();

        $tickets = $ticketModel->select('tbl_ticket.*, tblcategory.category_name,
                                         acceptedBy.firstName as accepted_firstName,
                                         acceptedBy.lastName as accepted_lastName')
            ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
            ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
            ->orderBy('tbl_ticket.date_reported', 'DESC')
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets,
        ]);
    }

    public function getMyTickets()
    {
        $ticketModel = new \App\Models\TicketModel();
        $userId = session()->get('user_id');

        $tickets = $ticketModel->getTicketsByAcceptedBy($userId);

        foreach ($tickets as &$ticket) {
            if (empty($ticket['status'])) {
                $ticket['status'] = 'ON-GOING';
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets,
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
                'message' => 'Ticket not found',
            ]);
        }

        $resolution = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        return $this->response->setJSON([
            'success' => true,
            'ticket' => $ticket,
            'resolution' => $resolution,
        ]);
    }

    public function acceptTicket($ticketId)
    {
        $ticketModel = new \App\Models\TicketModel();
        $notificationModel = new \App\Models\NotificationModel();
        $userId = session()->get('user_id');
        $ongoingTicket = $ticketModel->where('accepted_by', $userId)
                                      ->where('status', 'ON-GOING')
                                      ->first();

        if ($ongoingTicket) {
            $ticketYear = date('Y', strtotime($ongoingTicket['date_reported']));
            $ongoingTicketId = 'TSR-' . $ticketYear . '-' . str_pad($ongoingTicket['ticket_id'], 6, '0', STR_PAD_LEFT);

            return $this->response->setJSON([
                'success' => false,
                'message' => "You cannot accept a new ticket because you still have an ON-GOING ticket ({$ongoingTicketId}). Please resolve it first before accepting a new one.",
            ]);
        }

        $ticket = $ticketModel->find($ticketId);
        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found',
            ]);
        }

        if ($ticket['accepted_by']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket has already been accepted by another team member',
            ]);
        }

        $timezone = new \DateTimeZone('Asia/Manila');
        $currentDateTime = new \DateTime('now', $timezone);

        $responseTimeFormatted = '0 seconds';
        if ($ticket['date_reported']) {
            $dateReported = new \DateTime($ticket['date_reported']);
            $interval = $dateReported->diff($currentDateTime);

            $responseTimeParts = [];
            if ($interval->d > 0) $responseTimeParts[] = $interval->d . ' day' . ($interval->d > 1 ? 's' : '');
            if ($interval->h > 0) $responseTimeParts[] = $interval->h . ' hour' . ($interval->h > 1 ? 's' : '');
            if ($interval->i > 0) $responseTimeParts[] = $interval->i . ' minute' . ($interval->i > 1 ? 's' : '');
            if (empty($responseTimeParts) && $interval->s > 0) {
                $responseTimeParts[] = $interval->s . ' second' . ($interval->s > 1 ? 's' : '');
            }

            $responseTimeFormatted = !empty($responseTimeParts) ? implode(', ', $responseTimeParts) : '0 seconds';
        }

        $updateData = [
            'accepted_by' => $userId,
            'date_accepted' => $currentDateTime->format('Y-m-d H:i:s'),
            'status' => 'ON-GOING',
        ];

        if ($ticketModel->update($ticketId, $updateData)) {
            $ticketOwnerId = $ticket['user_id'];
            $technicalName = session()->get('name');

            $ticketYear = date('Y', strtotime($ticket['date_reported']));
            $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);

            if ($ticketOwnerId != $userId) {
                $message = "Technical Team ({$technicalName}) has viewed and accepted your ticket {$ticketIdFormatted}";
                $notificationModel->createNotification($ticketOwnerId, $ticketId, $message);
            }

            $auditDescription = "Technical Team member {$technicalName} accepted and viewed ticket {$ticketIdFormatted} (Initial Response Time: {$responseTimeFormatted})";

            log_audit($userId, 'TICKET_ACCEPT', $auditDescription, [
                'ticket_id' => $ticketId,
                'old_data' => [
                    'status' => $ticket['status'],
                    'accepted_by' => null,
                ],
                'new_data' => [
                    'status' => 'ON-GOING',
                    'accepted_by' => $technicalName,
                    'date_accepted' => $currentDateTime->format('Y-m-d H:i:s'),
                ],
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Ticket accepted successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to accept ticket',
        ]);
    }

    public function getNotifications()
    {
        $notificationModel = new \App\Models\NotificationModel();
        $userId = session()->get('user_id');

        return $this->response->setJSON([
            'success' => true,
            'notifications' => $notificationModel->getUnreadNotifications($userId),
            'unread_count' => $notificationModel->getUnreadCount($userId),
        ]);
    }

    public function markNotificationRead($notificationId)
    {
        $notificationModel = new \App\Models\NotificationModel();

        return $this->response->setJSON([
            'success' => $notificationModel->markAsRead($notificationId),
            'message' => $notificationModel->markAsRead($notificationId)
                ? 'Notification marked as read'
                : 'Failed to mark notification as read',
        ]);
    }

    public function markAllNotificationsRead()
    {
        $notificationModel = new \App\Models\NotificationModel();
        $userId = session()->get('user_id');

        return $this->response->setJSON([
            'success' => $notificationModel->markAllAsRead($userId),
            'message' => $notificationModel->markAllAsRead($userId)
                ? 'All notifications marked as read'
                : 'Failed to mark notifications as read',
        ]);
    }

    public function updateTicketStatus()
    {
        $ticketModel = new \App\Models\TicketModel();

        $ticketId = $this->request->getPost('ticket_id');
        $status = $this->request->getPost('status');

        if (!$ticketId || !$status) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket ID and status are required',
            ]);
        }

        $validStatuses = ['OPEN', 'ON-GOING', 'RESOLVED', 'CLOSED', 'ESCALATED'];
        if (!in_array($status, $validStatuses)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid status value',
            ]);
        }

        $ticket = $ticketModel->find($ticketId);
        $oldStatus = $ticket['status'] ?? 'UNKNOWN';

        if ($ticketModel->update($ticketId, ['status' => $status])) {
            $userId = session()->get('user_id');
            $userName = session()->get('name');

            $ticketYear = date('Y', strtotime($ticket['date_reported']));
            $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);

            $auditDescription = "Technical Team member {$userName} updated ticket {$ticketIdFormatted} status from {$oldStatus} to {$status}";

            log_audit($userId, 'TICKET_UPDATE_STATUS', $auditDescription, [
                'ticket_id' => $ticketId,
                'old_data' => ['status' => $oldStatus],
                'new_data' => ['status' => $status],
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Ticket status updated successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update ticket status',
        ]);
    }

    public function printTSRForm($ticketId)
    {
        $ticketModel = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $userModel = new \App\Models\UserModel();

        $ticket = $ticketModel->getTicketWithDetails($ticketId);
        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found');
        }

        $resolution = $ticketSupportModel->where('ticket_id', $ticketId)->first();
        if (!$resolution) {
            return redirect()->back()->with('error', 'Resolution not found for this ticket');
        }

        $ticketYear = date('Y', strtotime($ticket['date_reported']));
        $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticket['ticket_id'], 6, '0', STR_PAD_LEFT);

        $acceptedByName = 'N/A';
        if ($resolution && $resolution['staff_id']) {
            $resolver = $userModel->find($resolution['staff_id']);
            if ($resolver) {
                $acceptedByName = $resolver['lastName'] . ', ' . $resolver['firstName'];
            } else {
                $acceptedByName = ($ticket['accepted_firstName'] && $ticket['accepted_lastName'])
                    ? $ticket['accepted_lastName'] . ', ' . $ticket['accepted_firstName']
                    : 'N/A';
            }
        } else {
            $acceptedByName = ($ticket['accepted_firstName'] && $ticket['accepted_lastName'])
                ? $ticket['accepted_lastName'] . ', ' . $ticket['accepted_firstName']
                : 'N/A';
        }

        return view('Technical/TSRFormPrint', [
            'ticket' => $ticket,
            'resolution' => $resolution,
            'ticketIdFormatted' => $ticketIdFormatted,
            'dateReported' => $ticket['date_reported'] ? date('F d, Y h:i A', strtotime($ticket['date_reported'])) : 'N/A',
            'dateResolved' => $resolution['datetime_resolved'] ? date('F d, Y h:i A', strtotime($resolution['datetime_resolved'])) : 'N/A',
            'acceptedByName' => $acceptedByName,
            'categoryShade' => $this->getCategoryShade($ticket['category_name']),
            'sourceShade' => $this->getSourceShade($resolution['source_of_request']),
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
            'OTHERS' => '',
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

    private function getSourceShade($sourceOfRequest)
    {
        $sourceShade = [
            'Walk-in' => '',
            'Call' => '',
            'Email' => '',
            'Messaging' => '',
            'System' => '',
        ];

        $source = $sourceOfRequest ?? 'System';
        if (isset($sourceShade[$source])) {
            $sourceShade[$source] = 'background-color: #333; color: #fff;';
        }

        return $sourceShade;
    }

    public function saveTicketSupport()
    {
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $ticketModel = new \App\Models\TicketModel();

        $ticketId = $this->request->getPost('ticket_id');
        $actionTaken = $this->request->getPost('action_taken');
        $status = $this->request->getPost('status');

        $ticket = $ticketModel->find($ticketId);
        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found',
            ]);
        }

        if (!$ticket['date_accepted']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket has not been accepted yet',
            ]);
        }

        $existingSupport = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        $datetimeResolved = null;
        if ($status === 'RESOLVED' || $status === 'CLOSED') {
            $datetimeResolved = date('Y-m-d H:i:s');
        }

        $responseTimeFormatted = 'N/A';
        if ($ticket['date_reported'] && $ticket['date_accepted']) {
            $dateReported = new \DateTime($ticket['date_reported']);
            $dateAccepted = new \DateTime($ticket['date_accepted']);
            $interval = $dateReported->diff($dateAccepted);

            $responseTimeParts = [];
            if ($interval->d > 0) $responseTimeParts[] = $interval->d . ' day' . ($interval->d > 1 ? 's' : '');
            if ($interval->h > 0) $responseTimeParts[] = $interval->h . ' hour' . ($interval->h > 1 ? 's' : '');
            if ($interval->i > 0) $responseTimeParts[] = $interval->i . ' minute' . ($interval->i > 1 ? 's' : '');
            if (empty($responseTimeParts) && $interval->s > 0) {
                $responseTimeParts[] = $interval->s . ' second' . ($interval->s > 1 ? 's' : '');
            }

            $responseTimeFormatted = !empty($responseTimeParts) ? implode(', ', $responseTimeParts) : '0 seconds';
        }

        if ($existingSupport) {
            $saved = $ticketSupportModel->update($existingSupport['support_id'], [
                'staff_id' => session()->get('user_id'),
                'action_taken' => $actionTaken,
                'datetime_resolved' => $datetimeResolved,
                'status' => $status ?: 'RESOLVED',
            ]);
        } else {
            $saved = $ticketSupportModel->insert([
                'ticket_id' => $ticketId,
                'staff_id' => session()->get('user_id'),
                'action_taken' => $actionTaken,
                'source_of_request' => 'System',
                'accepted_by' => $ticket['accepted_by'],
                'response_time' => $responseTimeFormatted,
                'datetime_resolved' => $datetimeResolved,
                'status' => $status ?: 'RESOLVED',
            ]);
        }

        if ($saved) {
            $newStatus = $status ?: 'RESOLVED';
            $ticketModel->update($ticketId, ['status' => $newStatus]);

            $updatedSupport = $ticketSupportModel->where('ticket_id', $ticketId)->first();
            $responseTime = $updatedSupport['response_time'] ?? 'N/A';

            $userId = session()->get('user_id');
            $userName = session()->get('name');

            $ticketYear = date('Y', strtotime($ticket['date_reported']));
            $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);

            $auditDescription = "Technical Team member {$userName} resolved ticket {$ticketIdFormatted} with status {$newStatus}";

            log_audit($userId, 'TICKET_RESOLVE', $auditDescription, [
                'ticket_id' => $ticketId,
                'new_data' => [
                    'status' => $newStatus,
                    'action_taken' => substr($actionTaken, 0, 200),
                    'response_time' => $responseTime,
                    'datetime_resolved' => $datetimeResolved,
                ],
            ]);

            if ($newStatus === 'CLOSED') {
                $this->sendClosedTicketEmail($ticketId, $ticket);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Ticket resolution saved successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save ticket resolution',
        ]);
    }

    public function updateProblemDescription()
    {
        $ticketModel = new \App\Models\TicketModel();

        $json = $this->request->getJSON();
        $ticketId = $json->ticket_id ?? null;
        $problemDescription = $json->problem_description ?? null;
        $categoryDetails = $json->category_details ?? null;

        if (!$ticketId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket ID is required',
            ]);
        }

        $updateData = [];
        $fieldName = '';

        if ($problemDescription !== null) {
            $updateData['problem_description'] = $problemDescription;
            $fieldName = 'Problem description';
        } elseif ($categoryDetails !== null) {
            $updateData['category_details'] = $categoryDetails;
            $fieldName = 'Category details';
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No data to update',
            ]);
        }

        if ($ticketModel->update($ticketId, $updateData)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => $fieldName . ' updated successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update ' . strtolower($fieldName),
        ]);
    }

    public function updateTicketCategory()
    {
        $ticketModel = new \App\Models\TicketModel();

        $json = $this->request->getJSON();
        $ticketId = $json->ticket_id ?? null;
        $catId = $json->cat_id ?? null;

        if (!$ticketId || !$catId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket ID and Category ID are required',
            ]);
        }

        if ($ticketModel->update($ticketId, ['cat_id' => $catId])) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Category updated successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update category',
        ]);
    }

    public function knowledgeBaseCreation()
    {
        $this->setUserSessionDetails();
        return view('Technical/KnowledgeBasedCreation');
    }

    public function getAllKnowledgeBase()
    {
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();
        $subjectModel = new \App\Models\KnowledgeSubjectModel();

        $articles = $knowledgeBaseModel->getKnowledgeBaseWithDetails();

        foreach ($articles as &$article) {
            $subjects = $subjectModel->getSubjectsByKnowledgeId($article['knowledge_id']);
            $article['subjects'] = $subjects;

            if (!empty($subjects)) {
                $subjectStatuses = array_column($subjects, 'status');
                $hasPublished = in_array('PUBLISHED', $subjectStatuses);
                $hasApproved = in_array('APPROVED', $subjectStatuses);
                $hasPending = in_array('PENDING_APPROVAL', $subjectStatuses);
                $hasRejected = in_array('REJECTED', $subjectStatuses);
                $allDraft = count(array_filter($subjectStatuses, fn($s) => $s === 'DRAFT')) === count($subjectStatuses);

                if ($hasPublished) {
                    $article['status'] = 'PUBLISHED';
                } elseif ($hasApproved) {
                    $article['status'] = 'APPROVED';
                } elseif ($hasPending) {
                    $article['status'] = 'PENDING_APPROVAL';
                } elseif ($hasRejected && !$hasPending && !$hasApproved) {
                    $article['status'] = 'REJECTED';
                } elseif ($allDraft) {
                    $article['status'] = 'DRAFT';
                }
            }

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
            'articles' => $articles,
        ]);
    }

    public function getKnowledgeBaseById()
    {
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();
        $subjectModel = new \App\Models\KnowledgeSubjectModel();

        $knowledgeId = $this->request->getGet('knowledge_id');

        if (empty($knowledgeId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge ID is required',
            ]);
        }

        $article = $knowledgeBaseModel->getKnowledgeBaseById($knowledgeId);

        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Article not found',
            ]);
        }

        $subjects = $subjectModel->getSubjectsByKnowledgeId($knowledgeId);
        $article['subjects'] = $subjects;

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

        return $this->response->setJSON([
            'success' => true,
            'article' => $article,
        ]);
    }

    public function createKnowledgeBase()
    {
        try {
            $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();
            $subjectModel = new \App\Models\KnowledgeSubjectModel();

            $knowledgeTitle = $this->request->getPost('knowledge_title');
            $knowledgeSubjects = $this->request->getPost('knowledge_subjects');
            $submitForApproval = $this->request->getPost('submit_for_approval');

            $userId = session()->get('user_id');
            if (empty($userId)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User not logged in. Please log in again.',
                ]);
            }

            if (empty($knowledgeTitle) || empty($knowledgeSubjects) || !is_array($knowledgeSubjects)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'All fields are required',
                ]);
            }

            foreach ($knowledgeSubjects as $subject) {
                if (empty($subject['subject']) || empty($subject['description'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All subject fields and descriptions are required',
                    ]);
                }
            }

            $firstSubject = $knowledgeSubjects[0]['subject'] ?? '';
            $combinedDescription = implode(' | ', array_column($knowledgeSubjects, 'description'));
            $status = $submitForApproval === 'true' ? 'PENDING_APPROVAL' : 'DRAFT';

            $insertResult = $knowledgeBaseModel->insert([
                'knowledge_title' => $knowledgeTitle,
                'status' => $status,
                'created_by' => $userId,
            ]);

            if ($insertResult) {
                $knowledgeId = $knowledgeBaseModel->getInsertID();

                foreach ($knowledgeSubjects as $index => $subject) {
                    $subjectModel->insert([
                        'knowledge_id' => $knowledgeId,
                        'subject_title' => $subject['subject'],
                        'subject_description' => $subject['description'],
                        'subject_order' => $index + 1,
                        'status' => $status,
                    ]);
                }

                if ($status === 'PENDING_APPROVAL') {
                    try {
                        $this->notifyTechnicalHeads($knowledgeId, $knowledgeTitle);
                    } catch (\Exception $e) {
                        log_message('error', 'Failed to send notification: ' . $e->getMessage());
                    }
                }

                $userName = session()->get('name');
                $actionType = $status === 'PENDING_APPROVAL' ? 'KB_SUBMIT_APPROVAL' : 'KB_CREATE';
                $auditDescription = "Technical Team member {$userName} created Knowledge Base article '{$knowledgeTitle}' with status {$status}";

                log_audit($userId, $actionType, $auditDescription, [
                    'knowledge_id' => $knowledgeId,
                    'new_data' => [
                        'knowledge_title' => $knowledgeTitle,
                        'knowledge_subject' => $firstSubject,
                        'subjects_count' => count($knowledgeSubjects),
                        'status' => $status,
                        'description_length' => strlen($combinedDescription),
                    ],
                ]);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => $status === 'PENDING_APPROVAL'
                        ? 'Knowledge base article created and submitted for approval'
                        : 'Knowledge base article saved as draft',
                    'knowledge_id' => $knowledgeId,
                ]);
            }

            $errors = $knowledgeBaseModel->errors();
            $db = \Config\Database::connect();
            $dbError = $db->error();

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create knowledge base article: ' . ($dbError['message'] ?? 'Unknown error'),
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in createKnowledgeBase: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ]);
        }
    }

    public function updateKnowledgeBase()
    {
        try {
            $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();
            $subjectModel = new \App\Models\KnowledgeSubjectModel();

            $knowledgeId = $this->request->getPost('knowledge_id');
            $knowledgeTitle = $this->request->getPost('knowledge_title');
            $knowledgeSubjects = $this->request->getPost('knowledge_subjects');
            $submitForApproval = $this->request->getPost('submit_for_approval');

            if (empty($knowledgeId) || empty($knowledgeTitle) || empty($knowledgeSubjects) || !is_array($knowledgeSubjects)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'All fields are required',
                ]);
            }

            $article = $knowledgeBaseModel->find($knowledgeId);
            if (!$article) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Knowledge base article not found',
                ]);
            }

            if ($article['created_by'] != session()->get('user_id')) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'You can only edit your own articles',
                ]);
            }

            foreach ($knowledgeSubjects as $subject) {
                if (empty($subject['subject']) || empty($subject['description'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All subject fields and descriptions are required',
                    ]);
                }
            }

            $status = $article['status'];
            if ($submitForApproval === 'true' && ($status === 'DRAFT' || $status === 'REJECTED')) {
                $status = 'PENDING_APPROVAL';
            }

            if ($knowledgeBaseModel->update($knowledgeId, [
                'knowledge_title' => $knowledgeTitle,
                'status' => $status,
            ])) {
                $subjectModel->where('knowledge_id', $knowledgeId)->delete();

                foreach ($knowledgeSubjects as $index => $subject) {
                    $subjectModel->insert([
                        'knowledge_id' => $knowledgeId,
                        'subject_title' => $subject['subject'],
                        'subject_description' => $subject['description'],
                        'subject_order' => $index + 1,
                        'status' => $status,
                    ]);
                }

                if ($status === 'PENDING_APPROVAL') {
                    try {
                        $this->notifyTechnicalHeads($knowledgeId, $knowledgeTitle);
                    } catch (\Exception $e) {
                        log_message('error', 'Failed to send notification: ' . $e->getMessage());
                    }
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Knowledge base article updated successfully',
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update knowledge base article',
                'errors' => $knowledgeBaseModel->errors(),
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in updateKnowledgeBase: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ]);
        }
    }

    public function deleteKnowledgeBase($knowledgeId)
    {
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();

        $article = $knowledgeBaseModel->find($knowledgeId);
        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base article not found',
            ]);
        }

        if ($article['created_by'] != session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only delete your own articles',
            ]);
        }

        if ($article['status'] === 'APPROVED' || $article['status'] === 'PUBLISHED') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete approved or published articles',
            ]);
        }

        return $this->response->setJSON([
            'success' => $knowledgeBaseModel->delete($knowledgeId),
            'message' => $knowledgeBaseModel->delete($knowledgeId)
                ? 'Knowledge base article deleted successfully'
                : 'Failed to delete knowledge base article',
        ]);
    }

    public function publishKnowledgeBase()
    {
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();
        $knowledgeId = $this->request->getPost('knowledge_id');

        if (empty($knowledgeId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base ID is required',
            ]);
        }

        $article = $knowledgeBaseModel->find($knowledgeId);
        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base article not found',
            ]);
        }

        if ($article['created_by'] != session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only publish your own articles',
            ]);
        }

        if ($article['status'] !== 'APPROVED') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Only approved articles can be published',
            ]);
        }

        $result = $knowledgeBaseModel->publishArticle($knowledgeId);

        if ($result['success']) {
            $userId = session()->get('user_id');
            $userName = session()->get('name');
            $articleTitle = $article['knowledge_title'] ?? 'Unknown';

            $auditDescription = "Technical Team member {$userName} published Knowledge Base article '{$articleTitle}' (ID: {$knowledgeId})";

            log_audit($userId, 'KB_PUBLISH', $auditDescription, [
                'knowledge_id' => $knowledgeId,
                'old_data' => [
                    'status' => $article['status'],
                ],
                'new_data' => [
                    'status' => 'PUBLISHED',
                    'published_by' => $userName,
                    'published_date' => date('Y-m-d H:i:s'),
                    'subjects_published' => $result['count'] ?? 0,
                ],
            ]);
        }

        return $this->response->setJSON($result);
    }

    public function publishSubject()
    {
        $subjectModel = new \App\Models\KnowledgeSubjectModel();
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();

        $subjectId = $this->request->getPost('subject_id');
        $knowledgeId = $this->request->getPost('knowledge_id');

        if (empty($subjectId) || empty($knowledgeId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject ID and Knowledge ID are required',
            ]);
        }

        $article = $knowledgeBaseModel->find($knowledgeId);
        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base article not found',
            ]);
        }

        if ($article['created_by'] != session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only publish subjects from your own articles',
            ]);
        }

        $subject = $subjectModel->find($subjectId);
        if (!$subject) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject not found',
            ]);
        }

        if ($subject['knowledge_id'] != $knowledgeId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject does not belong to this article',
            ]);
        }

        if ($subject['status'] !== 'APPROVED') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Only approved subjects can be published',
            ]);
        }

        $subjectModel->update($subjectId, ['status' => 'PUBLISHED']);
        $subjectModel->updateArticleStatus($knowledgeId);

        $userId = session()->get('user_id');
        log_audit($userId, 'KB_SUBJECT_PUBLISH', "Published subject '{$subject['subject_title']}' in article ID: {$knowledgeId}", [
            'subject_id' => $subjectId,
            'knowledge_id' => $knowledgeId,
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Subject published successfully',
        ]);
    }

    public function unpublishSubject()
    {
        $subjectModel = new \App\Models\KnowledgeSubjectModel();
        $knowledgeBaseModel = new \App\Models\KnowledgeBaseModel();

        $subjectId = $this->request->getPost('subject_id');
        $knowledgeId = $this->request->getPost('knowledge_id');

        if (empty($subjectId) || empty($knowledgeId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject ID and Knowledge ID are required',
            ]);
        }

        $article = $knowledgeBaseModel->find($knowledgeId);
        if (!$article) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Knowledge base article not found',
            ]);
        }

        if ($article['created_by'] != session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only unpublish subjects from your own articles',
            ]);
        }

        $subject = $subjectModel->find($subjectId);
        if (!$subject) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject not found',
            ]);
        }

        if ($subject['knowledge_id'] != $knowledgeId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Subject does not belong to this article',
            ]);
        }

        if ($subject['status'] !== 'PUBLISHED') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Only published subjects can be unpublished',
            ]);
        }

        $subjectModel->update($subjectId, ['status' => 'APPROVED']);
        $subjectModel->updateArticleStatus($knowledgeId);

        $userId = session()->get('user_id');
        log_audit($userId, 'KB_SUBJECT_UNPUBLISH', "Unpublished subject '{$subject['subject_title']}' in article ID: {$knowledgeId}", [
            'subject_id' => $subjectId,
            'knowledge_id' => $knowledgeId,
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Subject unpublished successfully',
        ]);
    }

    private function notifyTechnicalHeads($knowledgeId, $subject)
    {
        $userModel = new \App\Models\UserModel();
        $userRole = session()->get('role');
        $headRole = '';

        switch ($userRole) {
            case 'SDT':
                $headRole = 'SDTH';
                break;
            case 'DMT':
                $headRole = 'DMTH';
                break;
            case 'NMT':
                $headRole = 'NMTH';
                break;
        }

        if ($headRole) {
            $heads = $userModel->where('role', $headRole)->findAll();
            $creatorName = session()->get('name');
            $message = "New Knowledge Base article '{$subject}' submitted for approval by {$creatorName}";

            foreach ($heads as $head) {
                log_message('info', "KB Notification for user {$head['user_id']}: {$message}");
            }
        }
    }

    public function dataManagement()
    {
        $this->setUserSessionDetails();
        return view('Technical/DataManagement');
    }

    public function ictAssetsCreation()
    {
        return view('Technical/ICTAssetsCreation');
    }

public function getAllAssets()
{
    try {
        $db = \Config\Database::connect();

        $assets = $db->query("
            SELECT
                a.asset_id,
                a.category_id,
                a.hardware_id,
                a.property_number,
                a.serial_number,
                a.status,
                a.end_user,
                c.category_name,
                ht.hardware_type,
                CONCAT(
                    u.firstName,
                    ' ',
                    COALESCE(NULLIF(u.middleInitial, ''), ''),
                    CASE
                        WHEN u.middleInitial IS NOT NULL AND u.middleInitial != '' THEN ' '
                        ELSE ''
                    END,
                    u.lastName
                ) AS end_user_name,
                u.emailAddress AS end_user_email,
                d.division AS end_user_division
            FROM tblict_assets a
            LEFT JOIN tblcategory c
                ON c.cat_id = a.category_id
            LEFT JOIN tblhardware_type ht
                ON ht.hardware_id = a.hardware_id
            LEFT JOIN tbluser u
                ON u.user_id = a.end_user
            LEFT JOIN tbldivision d
                ON d.div_id = u.div_id
            ORDER BY a.asset_id DESC
        ")->getResultArray();

        return $this->response->setJSON([
            'success' => true,
            'assets'  => $assets,
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in getAllAssets: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to load assets: ' . $e->getMessage(),
        ]);
    }
}

    public function getAssetCategories()
    {
        try {
            $db = \Config\Database::connect();

            $categories = $db->table('tblcategory')
                ->select('cat_id, category_name')
                ->orderBy('category_name', 'ASC')
                ->get()
                ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'categories' => $categories,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getAssetCategories: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load categories: ' . $e->getMessage(),
            ]);
        }
    }

    public function getBrands()
    {
        try {
            $brandModel = new \App\Models\BrandModel();
            $hardwareId = $this->request->getGet('hardware_id');

            $brands = $hardwareId
                ? $brandModel->getBrandsByHardwareType((int) $hardwareId)
                : $brandModel->orderBy('brand_name', 'ASC')->findAll();

            return $this->response->setJSON([
                'success' => true,
                'brands' => $brands,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getBrands: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load brands: ' . $e->getMessage(),
            ]);
        }
    }

    public function getOperatingSystems()
    {
        try {
            $osModel = new \App\Models\OperatingSystemModel();
            $operatingSystems = $osModel->orderBy('os_name', 'ASC')->findAll();

            return $this->response->setJSON([
                'success' => true,
                'operatingSystems' => $operatingSystems,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getOperatingSystems: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load operating systems: ' . $e->getMessage(),
            ]);
        }
    }

    public function getHardwareTypes()
    {
        try {
            $db = \Config\Database::connect();

            $hardwareTypes = $db->table('tblhardware_type')
                ->select('hardware_id, hardware_type')
                ->orderBy('hardware_type', 'ASC')
                ->get()
                ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'hardwareTypes' => $hardwareTypes,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getHardwareTypes: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load hardware types: ' . $e->getMessage(),
            ]);
        }
    }

    public function searchUsers()
    {
        try {
            $searchTerm = $this->request->getGet('search');

            if (empty($searchTerm)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Search term is required',
                ]);
            }

            $db = \Config\Database::connect();

            $users = $db->query("
                SELECT
                    u.user_id,
                    u.firstName,
                    u.middleInitial,
                    u.lastName,
                    u.emailAddress,
                    d.division,
                    p.position
                FROM tbluser u
                LEFT JOIN tbldivision d ON d.div_id = u.div_id
                LEFT JOIN tblposition p ON p.pos_id = u.pos_id
                WHERE u.firstName LIKE ?
                   OR u.lastName LIKE ?
                   OR u.emailAddress LIKE ?
                ORDER BY u.lastName, u.firstName
                LIMIT 10
            ", [
                "%{$searchTerm}%",
                "%{$searchTerm}%",
                "%{$searchTerm}%",
            ])->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'users' => $users,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in searchUsers: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to search users',
            ]);
        }
    }

public function createAsset()
{
    try {
        $assetModel = new \App\Models\ICTAssetsModel();
        $customValueModel = new \App\Models\AssetCustomValueModel();

        $data = [
            'category_id'     => $this->request->getPost('category_id') ?: null,
            'hardware_id'     => $this->request->getPost('hardware_type') ?: null,
            'property_number' => trim((string) $this->request->getPost('property_number')),
            'serial_number'   => trim((string) $this->request->getPost('serial_number')),
            'status'          => $this->request->getPost('status'),
            'end_user'        => $this->request->getPost('end_user') ?: null,
        ];

        if (empty($data['category_id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Category is required'
            ]);
        }

        if (empty($data['property_number'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property Number is required'
            ]);
        }

        if (empty($data['serial_number'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Serial Number is required'
            ]);
        }

        if (empty($data['status'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Status is required'
            ]);
        }

        $selectedCategory = null;
        if (!empty($data['category_id'])) {
            $selectedCategory = \Config\Database::connect()
                ->table('tblcategory')
                ->where('cat_id', $data['category_id'])
                ->get()
                ->getRowArray();
        }

        $categoryName = strtoupper($selectedCategory['category_name'] ?? '');
        if (strpos($categoryName, 'HARDWARE') !== false && empty($data['hardware_id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Hardware Type is required for HARDWARE category'
            ]);
        }

        if ($assetModel->insert($data) === false) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create asset',
                'errors'  => $assetModel->errors()
            ]);
        }

        $assetId = (int) $assetModel->getInsertID();

        $customFields = $this->request->getPost('custom_fields');
        if (!is_array($customFields)) {
            $customFields = [];
        }

        $customValueModel->saveCustomValues($assetId, $customFields);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'ICT Asset created successfully'
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in createAsset: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create asset: ' . $e->getMessage()
        ]);
    }
}

public function updateAsset()
{
    try {
        $assetModel = new \App\Models\ICTAssetsModel();
        $customValueModel = new \App\Models\AssetCustomValueModel();

        $assetId = (int) $this->request->getPost('asset_id');

        if (empty($assetId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Asset ID is required'
            ]);
        }

        $existingAsset = $assetModel->find($assetId);
        if (!$existingAsset) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Asset not found'
            ]);
        }

        $data = [
            'category_id'     => $this->request->getPost('category_id') ?: null,
            'hardware_id'     => $this->request->getPost('hardware_type') ?: null,
            'property_number' => trim((string) $this->request->getPost('property_number')),
            'serial_number'   => trim((string) $this->request->getPost('serial_number')),
            'status'          => $this->request->getPost('status'),
            'end_user'        => $this->request->getPost('end_user') ?: null,
        ];

        if (empty($data['category_id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Category is required'
            ]);
        }

        if (empty($data['property_number'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property Number is required'
            ]);
        }

        if (empty($data['serial_number'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Serial Number is required'
            ]);
        }

        if (empty($data['status'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Status is required'
            ]);
        }

        $selectedCategory = null;
        if (!empty($data['category_id'])) {
            $selectedCategory = \Config\Database::connect()
                ->table('tblcategory')
                ->where('cat_id', $data['category_id'])
                ->get()
                ->getRowArray();
        }

        $categoryName = strtoupper($selectedCategory['category_name'] ?? '');
        if (strpos($categoryName, 'HARDWARE') !== false && empty($data['hardware_id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Hardware Type is required for HARDWARE category'
            ]);
        }

        if ($assetModel->update($assetId, $data) === false) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update asset',
                'errors'  => $assetModel->errors()
            ]);
        }

        $customFields = $this->request->getPost('custom_fields');
        if (!is_array($customFields)) {
            $customFields = [];
        }

        $customValueModel->saveCustomValues($assetId, $customFields);
        $customValueModel->deleteMissingValues($assetId, array_keys($customFields));

        return $this->response->setJSON([
            'success' => true,
            'message' => 'ICT Asset updated successfully'
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in updateAsset: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update asset: ' . $e->getMessage()
        ]);
    }
}

public function getAssetDetails($assetId)
{
    try {
        $db = \Config\Database::connect();
        $customValueModel = new \App\Models\AssetCustomValueModel();

        if (empty($assetId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Asset ID is required',
            ]);
        }

        $asset = $db->table('tblict_assets a')
            ->select("
                a.asset_id,
                a.category_id,
                a.hardware_id,
                a.property_number,
                a.serial_number,
                a.status,
                a.end_user,
                c.category_name,
                ht.hardware_type,
                CONCAT(
                    u.firstName,
                    ' ',
                    COALESCE(NULLIF(u.middleInitial, ''), ''),
                    CASE
                        WHEN u.middleInitial IS NOT NULL AND u.middleInitial != '' THEN ' '
                        ELSE ''
                    END,
                    u.lastName
                ) AS end_user_name,
                u.emailAddress AS end_user_email,
                d.division AS end_user_division
            ")
            ->join('tblcategory c', 'c.cat_id = a.category_id', 'left')
            ->join('tblhardware_type ht', 'ht.hardware_id = a.hardware_id', 'left')
            ->join('tbluser u', 'u.user_id = a.end_user', 'left')
            ->join('tbldivision d', 'd.div_id = u.div_id', 'left')
            ->where('a.asset_id', $assetId)
            ->get()
            ->getRowArray();

        if (!$asset) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Asset not found',
            ]);
        }

        return $this->response->setJSON([
            'success'       => true,
            'asset'         => $asset,
            'custom_values' => $customValueModel->getValuesByAsset((int) $assetId),
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in getAssetDetails: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to load asset details: ' . $e->getMessage(),
        ]);
    }
}


    public function deleteAsset($assetId)
    {
        try {
            $assetModel = new \App\Models\ICTAssetsModel();
            $db = \Config\Database::connect();

            if (empty($assetId)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Asset ID is required',
                ]);
            }

            $asset = $assetModel->find($assetId);
            if (!$asset) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Asset not found',
                ]);
            }

            $ticketCount = $db->table('tbl_ticket')
                ->where('asset_id', $assetId)
                ->countAllResults();

            if ($ticketCount > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Cannot delete this asset because it is referenced by {$ticketCount} ticket(s). Please remove the asset reference from all tickets before deleting.",
                ]);
            }

            if ($assetModel->delete($assetId)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'ICT Asset deleted successfully',
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete asset',
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in deleteAsset: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete asset: ' . $e->getMessage(),
            ]);
        }
    }

public function getAssetCustomFields()
{
    try {
        $db = \Config\Database::connect();

        $categoryId = $this->request->getGet('category_id');
        $hardwareId = $this->request->getGet('hardware_id');

        $builder = $db->table('tblasset_custom_fields f')
            ->select('f.*, c.category_name')
            ->join('tblcategory c', 'c.cat_id = f.category_id', 'left')
            ->where('f.is_active', 1);

        if (!empty($categoryId)) {
            $builder->where('f.category_id', $categoryId);
        }

        if (!empty($hardwareId)) {
            $builder->groupStart()
                ->where('f.hardware_type_filter IS NULL', null, false)
                ->orWhere('f.hardware_type_filter', '')
                ->orLike('CONCAT(",", f.hardware_type_filter, ",")', ',' . $hardwareId . ',')
            ->groupEnd();
        }

        $fields = $builder
            ->orderBy('f.sort_order', 'ASC')
            ->orderBy('f.field_label', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'success' => true,
            'fields' => $fields
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in getAssetCustomFields: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to load custom fields'
        ]);
    }
}
private function validateAssetCustomFieldData(array &$data, bool $isUpdate = false, ?string &$message = null, ?int $fieldId = null): bool
{
    $message = null;

    if ($data['field_name'] === '' || $data['field_label'] === '' || $data['field_type'] === '') {
        $message = 'Field name, label, and type are required';
        return false;
    }

    if (!preg_match('/^[a-z0-9_]+$/', $data['field_name'])) {
        $message = 'Field name must use lowercase letters, numbers, and underscores only';
        return false;
    }

    $allowedTypes = ['text', 'number', 'date', 'textarea', 'select', 'checkbox', 'lookup'];
    if (!in_array($data['field_type'], $allowedTypes, true)) {
        $message = 'Invalid field type';
        return false;
    }

    if (empty($data['category_id'])) {
        $message = 'Category is required';
        return false;
    }

    if ((int) $data['category_id'] <= 0) {
        $message = 'Invalid category';
        return false;
    }

    $db = \Config\Database::connect();

    $existingQuery = $db->table('tblasset_custom_fields')
        ->where('field_name', $data['field_name']);

    if ($isUpdate && $fieldId) {
        $existingQuery->where('field_id !=', $fieldId);
    }

    $exists = $existingQuery->countAllResults();
    if ($exists > 0) {
        $message = 'Field name already exists';
        return false;
    }

    if (in_array($data['field_type'], ['select', 'checkbox'], true) && empty($data['field_options'])) {
        $message = 'Options are required for select and checkbox fields';
        return false;
    }

    if ($data['field_type'] === 'lookup') {
        $allowedLookups = $this->getAllowedLookupTables();

        if (empty($data['lookup_table'])) {
            $message = 'Lookup table is required for lookup fields';
            return false;
        }

        if (!isset($allowedLookups[$data['lookup_table']])) {
            $message = 'Selected lookup table is not allowed';
            return false;
        }

        $allowedUiTypes = ['dropdown', 'select', 'search'];
        if (empty($data['lookup_ui_type']) || !in_array($data['lookup_ui_type'], $allowedUiTypes, true)) {
            $message = 'Invalid lookup type';
            return false;
        }

        if (empty($data['lookup_value_column'])) {
            $data['lookup_value_column'] = $allowedLookups[$data['lookup_table']]['value'];
        }

        if (empty($data['lookup_label_column'])) {
            $data['lookup_label_column'] = $allowedLookups[$data['lookup_table']]['label'];
        }

        if (
            !$this->isAllowedLookupColumn($data['lookup_table'], $data['lookup_value_column'], $allowedLookups) ||
            !$this->isAllowedLookupColumn($data['lookup_table'], $data['lookup_label_column'], $allowedLookups)
        ) {
            $message = 'Invalid lookup columns';
            return false;
        }
    }

    return true;
}
private function getAllowedLookupTables(): array
{
    return [
        'tblhardware_type' => [
            'value' => 'hardware_id',
            'label' => 'hardware_type',
            'allowed_columns' => ['hardware_id', 'hardware_type'],
        ],
        'tbloperating_system' => [
            'value' => 'os_id',
            'label' => 'os_name',
            'allowed_columns' => ['os_id', 'os_name'],
        ],
        'tblbrand' => [
            'value' => 'brand_id',
            'label' => 'brand_name',
            'allowed_columns' => ['brand_id', 'brand_name'],
        ],
    ];
}

private function isAllowedLookupColumn(string $table, string $column, array $allowedLookups): bool
{
    if (!isset($allowedLookups[$table])) {
        return false;
    }

    return in_array($column, $allowedLookups[$table]['allowed_columns'], true);
}

public function createAssetCustomField()
{
    try {
        $fieldModel = new \App\Models\AssetCustomFieldModel();

        $data = $this->collectAssetCustomFieldData();

        if (!$this->validateAssetCustomFieldData($data, false, $message)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $message,
            ]);
        }

        if ($fieldModel->insert($data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Custom field created successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create custom field',
            'errors' => $fieldModel->errors(),
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in createAssetCustomField: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create custom field: ' . $e->getMessage(),
        ]);
    }
}



public function updateAssetCustomField()
{
    try {
        $fieldModel = new \App\Models\AssetCustomFieldModel();
        $fieldId = $this->request->getPost('field_id');

        if (empty($fieldId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Field ID is required',
            ]);
        }

        $existingField = $fieldModel->find($fieldId);
        if (!$existingField) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Custom field not found',
            ]);
        }

        $data = $this->collectAssetCustomFieldData();

        if (!$this->validateAssetCustomFieldData($data, true, $message, (int) $fieldId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $message,
            ]);
        }

        if ($fieldModel->update($fieldId, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Custom field updated successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update custom field',
            'errors' => $fieldModel->errors(),
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in updateAssetCustomField: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update custom field: ' . $e->getMessage(),
        ]);
    }
}

public function deleteAssetCustomField($fieldId)
{
    try {
        if (empty($fieldId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Field ID is required',
            ]);
        }

        $fieldModel = new \App\Models\AssetCustomFieldModel();
        $valueModel = new \App\Models\AssetCustomValueModel();

        $field = $fieldModel->find($fieldId);
        if (!$field) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Custom field not found',
            ]);
        }

        // Delete saved values first to avoid orphan records
        $valueModel->where('field_id', $fieldId)->delete();

        if ($fieldModel->delete($fieldId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Custom field deleted successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete custom field',
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in deleteAssetCustomField: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete custom field: ' . $e->getMessage(),
        ]);
    }
}
private function collectAssetCustomFieldData(): array
{
    $fieldType = strtolower(trim((string) $this->request->getPost('field_type')));
    $lookupTable = trim((string) $this->request->getPost('lookup_table'));
    $lookupUiType = strtolower(trim((string) $this->request->getPost('lookup_ui_type')));

    $hardwareTypeFilter = $this->request->getPost('apply_hardware_ids');
    if (is_array($hardwareTypeFilter)) {
        $hardwareTypeFilter = implode(',', array_filter(array_map('trim', $hardwareTypeFilter)));
    } else {
        $hardwareTypeFilter = null;
    }

    return [
        'field_name'          => trim((string) $this->request->getPost('field_name')),
        'field_label'         => trim((string) $this->request->getPost('field_label')),
        'category_id'         => $this->request->getPost('category_id') ?: null,
        'field_type'          => $fieldType,
        'field_options'       => $fieldType === 'lookup'
            ? null
            : (trim((string) $this->request->getPost('field_options')) ?: null),
        'lookup_table'        => $fieldType === 'lookup' ? ($lookupTable ?: null) : null,
        'lookup_ui_type'      => $fieldType === 'lookup' ? ($lookupUiType ?: 'dropdown') : null,
        'lookup_value_column' => $fieldType === 'lookup'
            ? (trim((string) $this->request->getPost('lookup_value_column')) ?: null)
            : null,
        'lookup_label_column' => $fieldType === 'lookup'
            ? (trim((string) $this->request->getPost('lookup_label_column')) ?: null)
            : null,
        'hardware_type_filter'  => $hardwareTypeFilter,
        'is_required'         => $this->request->getPost('is_required') ? 1 : 0,
        'is_active'           => $this->request->getPost('is_active') ? 1 : 0,
        'sort_order'          => (int) ($this->request->getPost('sort_order') ?: 0),
    ];
}



public function getCustomFieldLookupOptions($fieldId)
{
    try {
        if (empty($fieldId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Field ID is required',
            ]);
        }

        $fieldModel = new \App\Models\AssetCustomFieldModel();
        $field = $fieldModel->find($fieldId);

        if (!$field) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Custom field not found',
            ]);
        }

        if (($field['field_type'] ?? '') !== 'lookup') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This field is not a lookup field',
            ]);
        }

        $allowedLookups = $this->getAllowedLookupTables();
        $lookupTable = trim((string) ($field['lookup_table'] ?? ''));

        if (!isset($allowedLookups[$lookupTable])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Lookup table is not allowed',
            ]);
        }

        $defaultValueColumn = $allowedLookups[$lookupTable]['value'];
        $defaultLabelColumn = $allowedLookups[$lookupTable]['label'];

        $valueColumn = trim((string) ($field['lookup_value_column'] ?? '')) ?: $defaultValueColumn;
        $labelColumn = trim((string) ($field['lookup_label_column'] ?? '')) ?: $defaultLabelColumn;

        if (
            !$this->isAllowedLookupColumn($lookupTable, $valueColumn, $allowedLookups) ||
            !$this->isAllowedLookupColumn($lookupTable, $labelColumn, $allowedLookups)
        ) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid lookup columns',
            ]);
        }

        $db = \Config\Database::connect();

        $options = $db->table($lookupTable)
            ->select("{$valueColumn} AS value, {$labelColumn} AS label")
            ->orderBy($labelColumn, 'ASC')
            ->get()
            ->getResultArray();

        $options = array_map(static function ($row) {
            return [
                'value' => (string) $row['value'],
                'label' => (string) $row['label'],
            ];
        }, $options);

        return $this->response->setJSON([
            'success' => true,
            'options' => $options,
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in getCustomFieldLookupOptions: ' . $e->getMessage());

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to load lookup options',
        ]);
    }
}

public function createHardwareType()
{
    try {
        $db = \Config\Database::connect();
        $hardwareType = trim($this->request->getPost('hardware_type'));

        if ($hardwareType === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Hardware type is required'
            ]);
        }

        $exists = $db->table('tblhardware_type')
            ->where('hardware_type', $hardwareType)
            ->countAllResults();

        if ($exists > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Hardware type already exists'
            ]);
        }

        $db->table('tblhardware_type')->insert([
            'hardware_type' => $hardwareType
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Hardware type created successfully'
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in createHardwareType: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create hardware type'
        ]);
    }
}

public function updateHardwareType()
{
    try {
        $db = \Config\Database::connect();
        $hardwareId = $this->request->getPost('hardware_id');
        $hardwareType = trim($this->request->getPost('hardware_type'));

        if (empty($hardwareId) || $hardwareType === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Hardware ID and hardware type are required'
            ]);
        }

        $db->table('tblhardware_type')
            ->where('hardware_id', $hardwareId)
            ->update([
                'hardware_type' => $hardwareType
            ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Hardware type updated successfully'
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in updateHardwareType: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update hardware type'
        ]);
    }
}

public function deleteHardwareType($hardwareId)
{
    try {
        $db = \Config\Database::connect();

        if (empty($hardwareId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Hardware ID is required'
            ]);
        }

        $assetCount = $db->table('tblict_assets')
            ->where('hardware_id', $hardwareId)
            ->countAllResults();

        if ($assetCount > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Cannot delete hardware type because it is already used by assets'
            ]);
        }

        $db->table('tblhardware_type')
            ->where('hardware_id', $hardwareId)
            ->delete();

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Hardware type deleted successfully'
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in deleteHardwareType: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to delete hardware type'
        ]);
    }
}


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