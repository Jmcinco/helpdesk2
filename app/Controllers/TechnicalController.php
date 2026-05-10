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

        public function escalatedTickets()
        {
            $this->setUserSessionDetails();
            return view('Technical/EscalatedTicketDashboard');
        }

        public function getEscalatedTickets()
        {
            try {
                $ticketModel = new \App\Models\TicketModel();
                return $this->response->setJSON([
                    'success' => true,
                    'tickets' => $ticketModel->getEscalatedTicketsForTechnical(),
                ]);
            } catch (\Exception $e) {
                log_message('error', 'TechnicalController::getEscalatedTickets error: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to load escalated tickets',
                ]);
            }
        }

        public function saveEscalatedTicketSupport()
        {
            $ticketSupportModel = new \App\Models\TicketSupportModel();
            $ticketModel = new \App\Models\TicketModel();
            $notificationModel = new \App\Models\NotificationModel();

            $ticketId = $this->request->getPost('ticket_id');
            $actionTaken = $this->request->getPost('action_taken');
            $status = $this->request->getPost('status');
            $userId = session()->get('user_id');
            $userName = session()->get('name');

            // Validate status - Technical users can RESOLVE, CLOSE, or keep ESCALATED
            if (!in_array($status, ['RESOLVED', 'CLOSED', 'ESCALATED'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid status.',
                ]);
            }

            $ticket = $ticketModel->find($ticketId);
            if (!$ticket) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Ticket not found',
                ]);
            }

            // Determine datetime_resolved
            $datetimeResolved = null;
            if (in_array($status, ['RESOLVED', 'CLOSED'])) {
                // Resolved or closed - set timestamp
                $datetimeResolved = date('Y-m-d H:i:s');
            }
            // If status is ESCALATED, keep it as ESCALATED with no datetime_resolved

            $existingSupport = $ticketSupportModel->where('ticket_id', $ticketId)->first();

            if ($existingSupport) {
                $updateData = [
                    'staff_id' => $userId,
                    'action_taken' => $actionTaken,
                    'source_of_request' => 'System',
                    'status' => $status,
                    'accepted_by' => $userId,
                ];
                if ($datetimeResolved) {
                    $updateData['datetime_resolved'] = $datetimeResolved;
                }
                $saved = $ticketSupportModel->update($existingSupport['support_id'], $updateData);
            } else {
                $insertData = [
                    'ticket_id' => $ticketId,
                    'staff_id' => $userId,
                    'action_taken' => $actionTaken,
                    'source_of_request' => 'System',
                    'accepted_by' => $userId,
                    'response_time' => 'N/A',
                    'status' => $status,
                ];
                if ($datetimeResolved) {
                    $insertData['datetime_resolved'] = $datetimeResolved;
                }
                $saved = $ticketSupportModel->insert($insertData);
            }

            if ($saved) {
                // Update ticket status
                $updateData = ['status' => $status];

                if (in_array($status, ['RESOLVED', 'CLOSED'])) {
                    $updateData['resolved_by'] = $userId;
                }

                $ticketModel->update($ticketId, $updateData);

                // Send notifications
                $ticketYear = date('Y', strtotime($ticket['date_reported']));
                $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);

                if ($status === 'ESCALATED') {
                    // Keep escalated - notify all technical users
                    $technicalRoles = ['SDT', 'SDTH', 'DMT', 'DMTH', 'NMT', 'NMTH'];
                    $technicalUsers = $this->userModel->whereIn('role', $technicalRoles)->findAll();
                    $message = "Ticket {$ticketIdFormatted} has been updated by {$userName} and remains escalated";
                    foreach ($technicalUsers as $techUser) {
                        if ($techUser['user_id'] != $userId) { // Don't notify the person who made the change
                            $notificationModel->createNotification($techUser['user_id'], $ticketId, $message);
                        }
                    }
                } elseif (in_array($status, ['RESOLVED', 'CLOSED'])) {
                    // Notify ticket owner
                    $ticketOwnerId = $ticket['user_id'];
                    $message = "Your ticket {$ticketIdFormatted} has been {$status} by {$userName}";
                    $notificationModel->createNotification($ticketOwnerId, $ticketId, $message);

                    // Send email notification if ticket is closed
                    if ($status === 'CLOSED') {
                        $this->sendClosedTicketEmail($ticketId, $ticket);
                    }
                }

                // Log audit trail
                $actionVerb = $status === 'ESCALATED' ? 'kept escalated' : "resolved with status {$status}";
                $auditDescription = "Technical user {$userName} {$actionVerb} ticket {$ticketIdFormatted}";

                log_audit($userId, 'TICKET_ESCALATED_RESOLUTION', $auditDescription, [
                    'ticket_id' => $ticketId,
                    'new_data' => [
                        'status' => $status,
                        'action_taken' => substr($actionTaken, 0, 200),
                        'handled_by' => $userName,
                    ],
                ]);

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

        public function getAllTickets()
        {
            $ticketModel = new \App\Models\TicketModel();

            $tickets = $ticketModel->select('tbl_ticket.*, tblcategory.category_name,
                                            acceptedBy.firstName as accepted_firstName,
                                            acceptedBy.lastName as accepted_lastName,
                                            resolvedBy.firstName as resolved_firstName,
                                            resolvedBy.lastName as resolved_lastName,
                                            resolvedBy.middleInitial as resolved_middleInitial')
                ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                ->join('tbluser as resolvedBy', 'resolvedBy.user_id = tbl_ticket.resolved_by', 'left')
                ->orderBy('tbl_ticket.date_reported', 'DESC')
                ->findAll();

            // Format resolved by name for display
            foreach ($tickets as &$ticket) {
                if ($ticket['resolved_firstName'] && $ticket['resolved_lastName']) {
                    $middleInitial = !empty($ticket['resolved_middleInitial']) ? ' ' . $ticket['resolved_middleInitial'] : '';
                    $ticket['resolved_by_name'] = $ticket['resolved_lastName'] . ', ' . $ticket['resolved_firstName'] . $middleInitial;
                } else {
                    $ticket['resolved_by_name'] = null;
                }
            }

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

        public function createTicket()
        {
            $this->setUserSessionDetails();

            $categoryModel = new \App\Models\CategoryModel();
            $categories = $categoryModel->findAll();

            // Get all employees with their division and position information
            $employees = $this->userModel->select('tbluser.user_id, tbluser.firstName, tbluser.lastName, tbluser.middleInitial,
                                                   tbldivision.division, tblposition.position')
                                         ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
                                         ->join('tblposition', 'tblposition.pos_id = tbluser.pos_id', 'left')
                                         ->whereIn('tbluser.role', ['E', 'DC'])
                                         ->orderBy('tbluser.lastName', 'ASC')
                                         ->findAll();

            return view('Technical/CreateTicket', [
                'employees' => $employees,
                'categories' => $categories,
            ]);
        }

        public function submitTicket()
        {
            $ticketModel = new \App\Models\TicketModel();
            $categoryModel = new \App\Models\CategoryModel();
            $assetModel = new \App\Models\ICTAssetsModel();
            $notificationModel = new \App\Models\NotificationModel();

            $requestorUserId = $this->request->getPost('requestorName');
            $position = $this->request->getPost('position');
            $division = $this->request->getPost('division');
            $categoryName = $this->request->getPost('category');
            $categoryDetails = $this->request->getPost('categoryDetails');
            $problemDescription = $this->request->getPost('problemDescription');
            $propertyNumber = $this->request->getPost('propertyNumber');

            // Get requestor information
            $requestor = $this->userModel->getUserWithDivision($requestorUserId);
            if (!$requestor) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid requestor selected',
                ]);
            }

            $requestorName = trim($requestor['lastName'] . ', ' . $requestor['firstName'] . ' ' . ($requestor['middleInitial'] ?? ''));

            // Get category ID
            $category = $categoryModel->where('category_name', $categoryName)->first();
            if (!$category) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid category',
                ]);
            }

            $catId = $category['cat_id'];
            $finalPropertyNumber = null;

            // Handle property number for hardware/network categories
            $categoryUpper = strtoupper($categoryName);
            $isHardwareCategory = (strpos($categoryUpper, 'HARDWARE') !== false ||
                                   strpos($categoryUpper, 'LAPTOP') !== false ||
                                   strpos($categoryUpper, 'PRINTERS') !== false ||
                                   strpos($categoryUpper, 'SCANNERS') !== false ||
                                   strpos($categoryUpper, 'NETWORK') !== false);

            if ($isHardwareCategory && !empty($propertyNumber)) {
                $asset = $assetModel->where('property_number', $propertyNumber)->first();
                if ($asset) {
                    $finalPropertyNumber = $asset['property_number'];
                }
            }

            $ticketData = [
                'user_id' => $requestorUserId,
                'requestor_name' => $requestorName,
                'position' => $position,
                'division' => $division,
                'cat_id' => $catId,
                'category_details' => $categoryDetails,
                'problem_description' => $problemDescription,
                'property_number' => $finalPropertyNumber,
                'status' => 'OPEN',
                'date_reported' => date('Y-m-d H:i:s'),
            ];

            if ($ticketModel->insert($ticketData)) {
                $ticketId = $ticketModel->getInsertID();
                $technicalRoles = ['SDT', 'SDTH', 'DMT', 'DMTH', 'NMT', 'NMTH'];
                $technicalUsers = $this->userModel->whereIn('role', $technicalRoles)->findAll();

                $ticketYear = date('Y');
                $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);
                $technicianName = session()->get('name');
                $message = "New ticket {$ticketIdFormatted} created by {$technicianName} on behalf of {$requestorName}";

                // Notify all technical users
                foreach ($technicalUsers as $techUser) {
                    $notificationModel->createNotification($techUser['user_id'], $ticketId, $message);
                }

                // Also notify the requestor
                $requestorMessage = "A ticket {$ticketIdFormatted} has been created on your behalf by {$technicianName}";
                $notificationModel->createNotification($requestorUserId, $ticketId, $requestorMessage);

                $userId = session()->get('user_id');
                $auditDescription = "Technical user {$technicianName} created ticket {$ticketIdFormatted} on behalf of {$requestorName} - Category: {$categoryName}";

                log_audit($userId, 'TICKET_CREATE', $auditDescription, [
                    'ticket_id' => $ticketId,
                    'new_data' => [
                        'ticket_id' => $ticketIdFormatted,
                        'requestor_name' => $requestorName,
                        'category' => $categoryName,
                        'category_details' => $categoryDetails,
                        'problem_description' => $problemDescription,
                        'property_number' => $finalPropertyNumber,
                        'status' => 'OPEN',
                    ],
                ]);

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Ticket created successfully',
                    'ticket_id' => $ticketId,
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create ticket',
            ]);
        }

        public function getCreatedTickets()
        {
            $ticketModel = new \App\Models\TicketModel();

            // Get recent tickets (last 50)
            $tickets = $ticketModel->select('tbl_ticket.*, tblcategory.category_name')
                ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                ->orderBy('tbl_ticket.date_reported', 'DESC')
                ->limit(50)
                ->findAll();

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

            // Merge resolution data into ticket
            if ($resolution) {
                $ticket['datetime_resolved'] = $resolution['datetime_resolved'];
                $ticket['action_taken'] = $resolution['action_taken'];
                $ticket['response_time'] = $resolution['response_time'];
            }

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
                $ticketModel->update($ticketId, [
                    'status'      => $newStatus,
                    'resolved_by' => session()->get('user_id'),
                    ]);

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

        // Data Center Monitoring Methods
        public function dataCenterMonitoring()
        {
            $this->setUserSessionDetails();
            return view('Technical/DataCenterMonitoring');
        }

        public function getAllDataCenterRecords()
        {
            try {
                $dataCenterModel = new \App\Models\DataCenterModel();
                $records = $dataCenterModel->getMonitoringRecordsWithUser();

                return $this->response->setJSON([
                    'success' => true,
                    'records' => $records ?? []
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in getAllDataCenterRecords: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to load monitoring records: ' . $e->getMessage()
                ]);
            }
        }

        public function createDataCenterRecord()
        {
            try {
                $dataCenterModel = new \App\Models\DataCenterModel();

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'physical_1' => $this->request->getPost('physical_1'),
                    'physical_2' => $this->request->getPost('physical_2'),
                    'physical_3' => $this->request->getPost('physical_3'),
                    'physical_4' => $this->request->getPost('physical_4'),
                    'airflow' => $this->request->getPost('airflow'),
                    'power_backup' => $this->request->getPost('power_backup'),
                    'accomplished_by' => session()->get('user_id'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['physical_1']) || empty($data['physical_2']) ||
                    empty($data['physical_3']) || empty($data['physical_4']) ||
                    empty($data['airflow']) || empty($data['power_backup'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All monitoring fields are required'
                    ]);
                }

                $recordId = $dataCenterModel->insert($data);

                if ($recordId) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Data center monitoring record created successfully',
                        'record_id' => $recordId
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in createDataCenterRecord: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function updateDataCenterRecord()
        {
            try {
                $dataCenterModel = new \App\Models\DataCenterModel();

                $recordId = $this->request->getPost('dc_id');

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'physical_1' => $this->request->getPost('physical_1'),
                    'physical_2' => $this->request->getPost('physical_2'),
                    'physical_3' => $this->request->getPost('physical_3'),
                    'physical_4' => $this->request->getPost('physical_4'),
                    'airflow' => $this->request->getPost('airflow'),
                    'power_backup' => $this->request->getPost('power_backup'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                if ($dataCenterModel->update($recordId, $data)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Monitoring record updated successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in updateDataCenterRecord: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function deleteDataCenterRecord($recordId)
        {
            try {
                $dataCenterModel = new \App\Models\DataCenterModel();

                if ($dataCenterModel->delete($recordId)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Monitoring record deleted successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in deleteDataCenterRecord: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        // Firewall Monitoring Methods
        public function firewallMonitoring()
        {
            $this->setUserSessionDetails();
            return view('Technical/FirewallMonitoring');
        }

        public function getAllFirewallRecords()
        {
            try {
                $firewallModel = new \App\Models\FirewallModel();
                $records = $firewallModel->getMonitoringRecordsWithUser();

                return $this->response->setJSON([
                    'success' => true,
                    'records' => $records ?? []
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in getAllFirewallRecords: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to load firewall monitoring records: ' . $e->getMessage()
                ]);
            }
        }

        public function createFirewallRecord()
        {
            try {
                $firewallModel = new \App\Models\FirewallModel();

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'firewall' => $this->request->getPost('firewall'),
                    'accessibility1' => $this->request->getPost('accessibility1'),
                    'accessibility2' => $this->request->getPost('accessibility2'),
                    'software_updates' => $this->request->getPost('software_updates'),
                    'firewall_backup' => $this->request->getPost('firewall_backup'),
                    'threats' => $this->request->getPost('threats') ?? '',
                    'accomplished_by' => session()->get('user_id'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['firewall']) || empty($data['accessibility1']) || empty($data['accessibility2']) ||
                    empty($data['software_updates']) || empty($data['firewall_backup'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All required monitoring fields must be filled'
                    ]);
                }

                $recordId = $firewallModel->insert($data);

                if ($recordId) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Firewall monitoring record created successfully',
                        'record_id' => $recordId
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create firewall monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in createFirewallRecord: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function updateFirewallRecord()
        {
            try {
                $firewallModel = new \App\Models\FirewallModel();

                $recordId = $this->request->getPost('fw_id');

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'firewall' => $this->request->getPost('firewall'),
                    'accessibility1' => $this->request->getPost('accessibility1'),
                    'accessibility2' => $this->request->getPost('accessibility2'),
                    'software_updates' => $this->request->getPost('software_updates'),
                    'firewall_backup' => $this->request->getPost('firewall_backup'),
                    'threats' => $this->request->getPost('threats') ?? '',
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['firewall']) || empty($data['accessibility1']) || empty($data['accessibility2']) ||
                    empty($data['software_updates']) || empty($data['firewall_backup'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All required monitoring fields must be filled'
                    ]);
                }

                if ($firewallModel->update($recordId, $data)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Firewall monitoring record updated successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update firewall monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in updateFirewallRecord: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function deleteFirewallRecord($recordId)
        {
            try {
                $firewallModel = new \App\Models\FirewallModel();

                if ($firewallModel->delete($recordId)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Firewall monitoring record deleted successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete firewall monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in deleteFirewallRecord: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        // Application Server Monitoring Methods
        public function applicationServerMonitoring()
        {
            $this->setUserSessionDetails();
            return view('Technical/ApplicationServerMonitoring');
        }

        public function getAllApplicationServerRecords()
        {
            try {
                $appServerModel = new \App\Models\ApplicationServerModel();
                $records = $appServerModel->getMonitoringRecordsWithUser();

                return $this->response->setJSON([
                    'success' => true,
                    'records' => $records ?? []
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in getAllApplicationServerRecords: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to load application server monitoring records: ' . $e->getMessage()
                ]);
            }
        }

        public function createApplicationServerRecord()
        {
            try {
                $appServerModel = new \App\Models\ApplicationServerModel();

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'application_server' => $this->request->getPost('application_server'),
                    'hardware_inspection1' => $this->request->getPost('hardware_inspection1'),
                    'hardware_inspection2' => $this->request->getPost('hardware_inspection2'),
                    'software_update1' => $this->request->getPost('software_update1'),
                    'software_update2' => $this->request->getPost('software_update2'),
                    'accomplished_by' => session()->get('user_id'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['application_server']) || empty($data['hardware_inspection1']) ||
                    empty($data['hardware_inspection2']) || empty($data['software_update1']) ||
                    empty($data['software_update2'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All required monitoring fields must be filled'
                    ]);
                }

                $recordId = $appServerModel->insert($data);

                if ($recordId) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Application server monitoring record created successfully',
                        'record_id' => $recordId
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create application server monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in createApplicationServerRecord: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function updateApplicationServerRecord()
        {
            try {
                $appServerModel = new \App\Models\ApplicationServerModel();

                $recordId = $this->request->getPost('application_id');

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'application_server' => $this->request->getPost('application_server'),
                    'hardware_inspection1' => $this->request->getPost('hardware_inspection1'),
                    'hardware_inspection2' => $this->request->getPost('hardware_inspection2'),
                    'software_update1' => $this->request->getPost('software_update1'),
                    'software_update2' => $this->request->getPost('software_update2'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['application_server']) || empty($data['hardware_inspection1']) ||
                    empty($data['hardware_inspection2']) || empty($data['software_update1']) ||
                    empty($data['software_update2'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All required monitoring fields must be filled'
                    ]);
                }

                if ($appServerModel->update($recordId, $data)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Application server monitoring record updated successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update application server monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in updateApplicationServerRecord: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function deleteApplicationServerRecord($recordId)
        {
            try {
                $appServerModel = new \App\Models\ApplicationServerModel();

                if ($appServerModel->delete($recordId)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Application server monitoring record deleted successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete application server monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in deleteApplicationServerRecord: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        // Network Server Monitoring Methods
        public function networkServerMonitoring()
        {
            $this->setUserSessionDetails();
            return view('Technical/NetworkServerMonitoring');
        }

        public function getAllNetworkServerRecords()
        {
            try {
                $networkServerModel = new \App\Models\NetworkServerModel();
                $records = $networkServerModel->getMonitoringRecordsWithUser();

                return $this->response->setJSON([
                    'success' => true,
                    'records' => $records ?? []
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in getAllNetworkServerRecords: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to load network server monitoring records: ' . $e->getMessage()
                ]);
            }
        }

        public function createNetworkServerRecord()
        {
            try {
                $networkServerModel = new \App\Models\NetworkServerModel();

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'network_server' => $this->request->getPost('network_server'),
                    'monitoring1' => $this->request->getPost('monitoring1'),
                    'monitoring2' => $this->request->getPost('monitoring2'),
                    'accomplished_by' => session()->get('user_id'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['network_server']) || empty($data['monitoring1']) || empty($data['monitoring2'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All required monitoring fields must be filled'
                    ]);
                }

                $recordId = $networkServerModel->insert($data);

                if ($recordId) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Network server monitoring record created successfully',
                        'record_id' => $recordId
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create network server monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in createNetworkServerRecord: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function updateNetworkServerRecord()
        {
            try {
                $networkServerModel = new \App\Models\NetworkServerModel();

                $recordId = $this->request->getPost('network_id');

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'network_server' => $this->request->getPost('network_server'),
                    'monitoring1' => $this->request->getPost('monitoring1'),
                    'monitoring2' => $this->request->getPost('monitoring2'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['network_server']) || empty($data['monitoring1']) || empty($data['monitoring2'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All required monitoring fields must be filled'
                    ]);
                }

                if ($networkServerModel->update($recordId, $data)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Network server monitoring record updated successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update network server monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in updateNetworkServerRecord: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function deleteNetworkServerRecord($recordId)
        {
            try {
                $networkServerModel = new \App\Models\NetworkServerModel();

                if ($networkServerModel->delete($recordId)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Network server monitoring record deleted successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete network server monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in deleteNetworkServerRecord: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        // Network Switch Monitoring Methods
        public function networkSwitchMonitoring()
        {
            $this->setUserSessionDetails();
            return view('Technical/NetworkSwitchMonitoring');
        }

        public function getAllNetworkSwitchRecords()
        {
            try {
                $networkSwitchModel = new \App\Models\NetworkSwitchModel();
                $records = $networkSwitchModel->getMonitoringRecordsWithUser();

                return $this->response->setJSON([
                    'success' => true,
                    'records' => $records ?? []
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in getAllNetworkSwitchRecords: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to load network switch monitoring records: ' . $e->getMessage()
                ]);
            }
        }

public function getNetworkSwitchAssets()
{
    try {
        $db = \Config\Database::connect();

        // Step 1: Find field_ids of custom fields that apply to hardware_id = 8 (Network Switch)
        $customFields = $db->query("
            SELECT field_id, field_label
            FROM tblasset_custom_fields
            WHERE is_active = 1
              AND (
                hardware_type_filter IS NULL
                OR hardware_type_filter = ''
                OR FIND_IN_SET('8', hardware_type_filter) > 0
              )
            ORDER BY sort_order ASC, field_label ASC
        ")->getResultArray();

        $fieldIds = array_column($customFields, 'field_id');

        // Step 2: Build the asset query
        // We'll COALESCE across custom field values (first non-null wins),
        // then fall back to property_number, then serial_number, then Asset #id
        if (!empty($fieldIds)) {
            // Build a subquery that picks the first custom value for this asset
            // among fields relevant to hardware_id = 8
            $fieldIdList = implode(',', array_map('intval', $fieldIds));

            $assets = $db->query("
                SELECT
                    a.asset_id,
                    a.property_number,
                    a.serial_number,
                    ht.hardware_type,
                    COALESCE(
                        (
                            SELECT cv.field_value
                            FROM tblasset_custom_values cv
                            INNER JOIN tblasset_custom_fields cf
                                ON cf.field_id = cv.field_id
                               AND cf.is_active = 1
                               AND (
                                    cf.hardware_type_filter IS NULL
                                    OR cf.hardware_type_filter = ''
                                    OR FIND_IN_SET('8', cf.hardware_type_filter) > 0
                               )
                            WHERE cv.asset_id = a.asset_id
                              AND cv.field_value IS NOT NULL
                              AND cv.field_value != ''
                            ORDER BY cf.sort_order ASC
                            LIMIT 1
                        ),
                        a.property_number,
                        a.serial_number,
                        CONCAT('Asset #', a.asset_id)
                    ) AS switch_name
                FROM tblict_assets a
                LEFT JOIN tblhardware_type ht
                    ON ht.hardware_id = a.hardware_id
                WHERE a.hardware_id = 8
                ORDER BY switch_name ASC
            ")->getResultArray();
        } else {
            // No custom fields defined — fall back to property_number / serial_number
            $assets = $db->query("
                SELECT
                    a.asset_id,
                    a.property_number,
                    a.serial_number,
                    ht.hardware_type,
                    COALESCE(
                        a.property_number,
                        a.serial_number,
                        CONCAT('Asset #', a.asset_id)
                    ) AS switch_name
                FROM tblict_assets a
                LEFT JOIN tblhardware_type ht
                    ON ht.hardware_id = a.hardware_id
                WHERE a.hardware_id = 8
                ORDER BY switch_name ASC
            ")->getResultArray();
        }

        return $this->response->setJSON([
            'success' => true,
            'assets'  => $assets ?? [],
            'count'   => count($assets ?? [])
        ]);

    } catch (\Exception $e) {
        log_message('error', 'Error in getNetworkSwitchAssets: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to load network switch assets: ' . $e->getMessage()
        ]);
    }
}
        public function createNetworkSwitchRecord()
        {
            try {
                $networkSwitchModel = new \App\Models\NetworkSwitchModel();

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'network_switch' => $this->request->getPost('network_switch'),
                    'accessibility1' => $this->request->getPost('accessibility1'),
                    'accessibility2' => $this->request->getPost('accessibility2'),
                    'backup' => $this->request->getPost('backup'),
                    'accomplished_by' => session()->get('user_id'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['network_switch']) || empty($data['accessibility1']) ||
                    empty($data['accessibility2']) || empty($data['backup'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All required monitoring fields must be filled'
                    ]);
                }

                $recordId = $networkSwitchModel->insert($data);

                if ($recordId) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Network switch monitoring record created successfully',
                        'record_id' => $recordId
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create network switch monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in createNetworkSwitchRecord: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function updateNetworkSwitchRecord()
        {
            try {
                $networkSwitchModel = new \App\Models\NetworkSwitchModel();

                $recordId = $this->request->getPost('network_id');

                $data = [
                    'monitoring_date' => $this->request->getPost('monitoring_date') ?: date('Y-m-d'),
                    'network_switch' => $this->request->getPost('network_switch'),
                    'accessibility1' => $this->request->getPost('accessibility1'),
                    'accessibility2' => $this->request->getPost('accessibility2'),
                    'backup' => $this->request->getPost('backup'),
                    'remarks' => $this->request->getPost('remarks') ?? ''
                ];

                // Validate required fields
                if (empty($data['network_switch']) || empty($data['accessibility1']) ||
                    empty($data['accessibility2']) || empty($data['backup'])) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'All required monitoring fields must be filled'
                    ]);
                }

                if ($networkSwitchModel->update($recordId, $data)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Network switch monitoring record updated successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update network switch monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in updateNetworkSwitchRecord: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update monitoring record: ' . $e->getMessage()
                ]);
            }
        }

        public function deleteNetworkSwitchRecord($recordId)
        {
            try {
                $networkSwitchModel = new \App\Models\NetworkSwitchModel();

                if ($networkSwitchModel->delete($recordId)) {
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Network switch monitoring record deleted successfully'
                    ]);
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete network switch monitoring record'
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Error in deleteNetworkSwitchRecord: ' . $e->getMessage());
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete monitoring record: ' . $e->getMessage()
                ]);
            }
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
                    d.division AS end_user_division,
                    cpm.checklist_id AS latest_checklist_id,
                    cpm_full.technical_signed_date,
                    cpm_full.email_sent_to_employee,
                    s.submission_id AS checklist_submission_id,
                    s.submitted_file AS submission_file_path
                FROM tblict_assets a
                LEFT JOIN tblcategory c
                    ON c.cat_id = a.category_id
                LEFT JOIN tblhardware_type ht
                    ON ht.hardware_id = a.hardware_id
                LEFT JOIN tbluser u
                    ON u.user_id = a.end_user
                LEFT JOIN tbldivision d
                    ON d.div_id = u.div_id
                LEFT JOIN (
                    SELECT asset_id, MAX(checklist_id) as checklist_id
                    FROM tblcpm_checklist
                    WHERE asset_id IS NOT NULL
                    GROUP BY asset_id
                ) cpm ON cpm.asset_id = a.asset_id
                LEFT JOIN tblcpm_checklist cpm_full ON cpm_full.checklist_id = cpm.checklist_id
                LEFT JOIN tblcpm_submissions s ON s.checklist_id = cpm.checklist_id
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
                    ->orderBy('hardware_id', 'ASC')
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
            $assetModel       = new \App\Models\ICTAssetsModel();
            $customValueModel = new \App\Models\AssetCustomValueModel();
            $configModel      = new \App\Models\DefaultFieldConfigModel();

            $categoryId     = $this->request->getPost('category_id') ?: null;
            $hardwareTypeId = $this->request->getPost('hardware_type') ?: null;

            if (empty($categoryId)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Category is required'
                ]);
            }

            // ✅ Load which fields are enabled for this category + hardware scope
            $configs      = $configModel->getConfigsByScope(
                (int) $categoryId,
                $hardwareTypeId ? (int) $hardwareTypeId : null
            );
            $fieldEnabled = [];
            foreach ($configs as $config) {
                $fieldEnabled[$config['field_name']] = (int) $config['is_enabled'] === 1;
            }

            // ✅ Validate only enabled fields
            if (($fieldEnabled['property_number'] ?? true) && empty(trim((string) $this->request->getPost('property_number')))) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property Number is required'
                ]);
            }

            if (($fieldEnabled['serial_number'] ?? true) && empty(trim((string) $this->request->getPost('serial_number')))) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Serial Number is required'
                ]);
            }

            if (($fieldEnabled['status'] ?? true) && empty($this->request->getPost('status'))) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Status is required'
                ]);
            }

            // ✅ Build insert data — only include enabled fields
            $data = [
                'category_id' => $categoryId,
                'hardware_id' => $hardwareTypeId ?: null,
            ];

            if ($fieldEnabled['property_number'] ?? true) {
                $data['property_number'] = trim((string) $this->request->getPost('property_number'));
            }

            if ($fieldEnabled['serial_number'] ?? true) {
                $data['serial_number'] = trim((string) $this->request->getPost('serial_number'));
            }

            if ($fieldEnabled['status'] ?? true) {
                $data['status'] = $this->request->getPost('status');
            }

            if ($fieldEnabled['end_user'] ?? true) {
                $data['end_user'] = $this->request->getPost('end_user') ?: null;
            }

            // Hardware type required check (unchanged)
            $selectedCategory = \Config\Database::connect()
                ->table('tblcategory')
                ->where('cat_id', $categoryId)
                ->get()
                ->getRowArray();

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

            $assetId      = (int) $assetModel->getInsertID();
            $customFields = $this->request->getPost('custom_fields');
            if (!is_array($customFields)) {
                $customFields = [];
            }
            $customValueModel->saveCustomValues($assetId, $customFields);

            // Get additional asset details for audit log
            $db = \Config\Database::connect();
            $categoryName = $db->table('tblcategory')
                ->where('cat_id', $categoryId)
                ->get()
                ->getRowArray()['category_name'] ?? 'Unknown';

            $hardwareTypeName = null;
            if ($hardwareTypeId) {
                $hardwareTypeName = $db->table('tblhardware_type')
                    ->where('hardware_id', $hardwareTypeId)
                    ->get()
                    ->getRowArray()['hardware_type'] ?? null;
            }

            $endUserName = 'Not Assigned';
            if (!empty($data['end_user'])) {
                $endUser = $db->table('tbluser')
                    ->where('user_id', $data['end_user'])
                    ->get()
                    ->getRowArray();
                if ($endUser) {
                    $endUserName = trim($endUser['lastName'] . ', ' . $endUser['firstName'] . ' ' . ($endUser['middleInitial'] ?? ''));
                }
            }

            // Log audit trail for asset creation
            $userId = session()->get('user_id');
            $userName = session()->get('name');
            $propertyNumber = $data['property_number'] ?? 'N/A';
            $serialNumber = $data['serial_number'] ?? 'N/A';

            $auditDescription = "User {$userName} created ICT Asset - Property #: {$propertyNumber}, Serial #: {$serialNumber}, Category: {$categoryName}";
            if ($hardwareTypeName) {
                $auditDescription .= ", Hardware: {$hardwareTypeName}";
            }
            $auditDescription .= ", End User: {$endUserName}";

            log_audit($userId, 'ASSET_CREATE', $auditDescription, [
                'asset_id' => $assetId,
                'new_data' => [
                    'property_number' => $propertyNumber,
                    'serial_number' => $serialNumber,
                    'category' => $categoryName,
                    'hardware_type' => $hardwareTypeName,
                    'status' => $data['status'] ?? null,
                    'end_user' => $endUserName,
                    'custom_fields_count' => count($customFields)
                ]
            ]);

            // Send email notification to end user if assigned
            if (!empty($data['end_user'])) {
                try {
                    $this->sendAssetAssignmentEmail($assetId, $data['end_user'], $data);
                } catch (\Exception $e) {
                    log_message('error', 'Failed to send asset assignment email: ' . $e->getMessage());
                    // Don't fail the whole operation if email fails
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'ICT Asset created successfully' .
                            (!empty($data['end_user']) ? ' and notification sent to end user' : '')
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
            $assetModel       = new \App\Models\ICTAssetsModel();
            $customValueModel = new \App\Models\AssetCustomValueModel();
            $configModel      = new \App\Models\DefaultFieldConfigModel();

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

            $categoryId     = $this->request->getPost('category_id') ?: null;
            $hardwareTypeId = $this->request->getPost('hardware_type') ?: null;

            if (empty($categoryId)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Category is required'
                ]);
            }

            // ✅ Load field config for this scope
            $configs      = $configModel->getConfigsByScope(
                (int) $categoryId,
                $hardwareTypeId ? (int) $hardwareTypeId : null
            );

            // ✅ Build lookup for both enabled and immutable per field
            $fieldEnabled   = [];
            $fieldImmutable = [];
            foreach ($configs as $config) {
                $fieldEnabled[$config['field_name']]   = (int) $config['is_enabled']   === 1;
                $fieldImmutable[$config['field_name']] = (int) $config['is_immutable'] === 1;
            }

            // ✅ Validate only enabled AND non-immutable fields
            // Immutable fields already have a value — no need to validate POST input
            $propertyEnabled   = $fieldEnabled['property_number']   ?? true;
            $propertyImmutable = $fieldImmutable['property_number'] ?? false;
            if ($propertyEnabled && !$propertyImmutable && empty(trim((string) $this->request->getPost('property_number')))) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Property Number is required'
                ]);
            }

            $serialEnabled   = $fieldEnabled['serial_number']   ?? true;
            $serialImmutable = $fieldImmutable['serial_number'] ?? false;
            if ($serialEnabled && !$serialImmutable && empty(trim((string) $this->request->getPost('serial_number')))) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Serial Number is required'
                ]);
            }

            $statusEnabled   = $fieldEnabled['status']   ?? true;
            $statusImmutable = $fieldImmutable['status'] ?? false;
            if ($statusEnabled && !$statusImmutable && empty($this->request->getPost('status'))) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Status is required'
                ]);
            }

            // ✅ Build update data with 3-way logic per field:
            //    - Disabled   → preserve existing DB value (field was hidden, POST is empty)
            //    - Immutable  → preserve existing DB value (field was readonly, POST must not overwrite)
            //    - Enabled + editable → use POST value
            $data = [
                'category_id' => $categoryId,
                'hardware_id' => $hardwareTypeId ?: null,
            ];

            // Property Number
            if (!$propertyEnabled || $propertyImmutable) {
                // Disabled or immutable — never overwrite with POST data
                $data['property_number'] = $existingAsset['property_number'];
            } else {
                $data['property_number'] = trim((string) $this->request->getPost('property_number'));
            }

            // Serial Number
            if (!$serialEnabled || $serialImmutable) {
                $data['serial_number'] = $existingAsset['serial_number'];
            } else {
                $data['serial_number'] = trim((string) $this->request->getPost('serial_number'));
            }

            // Status
            if (!$statusEnabled || $statusImmutable) {
                $data['status'] = $existingAsset['status'];
            } else {
                $data['status'] = $this->request->getPost('status');
            }

            // End User
            $endUserEnabled   = $fieldEnabled['end_user']   ?? true;
            $endUserImmutable = $fieldImmutable['end_user'] ?? false;
            if (!$endUserEnabled || $endUserImmutable) {
                $data['end_user'] = $existingAsset['end_user'];
            } else {
                $data['end_user'] = $this->request->getPost('end_user') ?: null;
            }

            // Hardware type required check (unchanged)
            $selectedCategory = \Config\Database::connect()
                ->table('tblcategory')
                ->where('cat_id', $categoryId)
                ->get()
                ->getRowArray();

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

            // Get asset details for audit log
            $db = \Config\Database::connect();
            $categoryName = $db->table('tblcategory')
                ->where('cat_id', $categoryId)
                ->get()
                ->getRowArray()['category_name'] ?? 'Unknown';

            // Track changes for audit log
            $changes = [];
            if (($existingAsset['property_number'] ?? '') !== ($data['property_number'] ?? '')) {
                $changes[] = "Property Number: {$existingAsset['property_number']} → {$data['property_number']}";
            }
            if (($existingAsset['serial_number'] ?? '') !== ($data['serial_number'] ?? '')) {
                $changes[] = "Serial Number: {$existingAsset['serial_number']} → {$data['serial_number']}";
            }
            if (($existingAsset['status'] ?? '') !== ($data['status'] ?? '')) {
                $changes[] = "Status: {$existingAsset['status']} → {$data['status']}";
            }

            // Send email notification if end user changed
            $oldEndUser = $existingAsset['end_user'] ?? null;
            $newEndUser = $data['end_user'] ?? null;

            if ($newEndUser != $oldEndUser) {
                $oldUserName = 'Not Assigned';
                if ($oldEndUser) {
                    $oldUser = $db->table('tbluser')->where('user_id', $oldEndUser)->get()->getRowArray();
                    if ($oldUser) {
                        $oldUserName = trim($oldUser['lastName'] . ', ' . $oldUser['firstName'] . ' ' . ($oldUser['middleInitial'] ?? ''));
                    }
                }

                $newUserName = 'Not Assigned';
                if ($newEndUser) {
                    $newUser = $db->table('tbluser')->where('user_id', $newEndUser)->get()->getRowArray();
                    if ($newUser) {
                        $newUserName = trim($newUser['lastName'] . ', ' . $newUser['firstName'] . ' ' . ($newUser['middleInitial'] ?? ''));
                    }
                }

                $changes[] = "End User: {$oldUserName} → {$newUserName}";
            }

            // Log audit trail for asset update
            $userId = session()->get('user_id');
            $userName = session()->get('name');
            $propertyNumber = $data['property_number'] ?? 'N/A';

            $changesText = !empty($changes) ? implode(', ', $changes) : 'Custom fields or category updated';
            $auditDescription = "User {$userName} updated ICT Asset (Property #: {$propertyNumber}) - Changes: {$changesText}";

            log_audit($userId, 'ASSET_UPDATE', $auditDescription, [
                'asset_id' => $assetId,
                'old_data' => [
                    'property_number' => $existingAsset['property_number'] ?? null,
                    'serial_number' => $existingAsset['serial_number'] ?? null,
                    'status' => $existingAsset['status'] ?? null,
                    'end_user' => $oldEndUser
                ],
                'new_data' => [
                    'property_number' => $data['property_number'] ?? null,
                    'serial_number' => $data['serial_number'] ?? null,
                    'status' => $data['status'] ?? null,
                    'end_user' => $newEndUser,
                    'custom_fields_count' => count($customFields)
                ]
            ]);

            if ($newEndUser && $newEndUser != $oldEndUser) {
                try {
                    $this->sendAssetAssignmentEmail($assetId, $newEndUser, $data);
                } catch (\Exception $e) {
                    log_message('error', 'Failed to send asset assignment email: ' . $e->getMessage());
                    // Don't fail the whole operation if email fails
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'ICT Asset updated successfully' .
                            ($newEndUser && $newEndUser != $oldEndUser ? ' and notification sent to new end user' : '')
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

                // Get asset details before deletion for audit log
                $categoryName = $db->table('tblcategory')
                    ->where('cat_id', $asset['category_id'])
                    ->get()
                    ->getRowArray()['category_name'] ?? 'Unknown';

                $endUserName = 'Not Assigned';
                if (!empty($asset['end_user'])) {
                    $endUser = $db->table('tbluser')
                        ->where('user_id', $asset['end_user'])
                        ->get()
                        ->getRowArray();
                    if ($endUser) {
                        $endUserName = trim($endUser['lastName'] . ', ' . $endUser['firstName'] . ' ' . ($endUser['middleInitial'] ?? ''));
                    }
                }

                if ($assetModel->delete($assetId)) {
                    // Log audit trail for asset deletion
                    $userId = session()->get('user_id');
                    $userName = session()->get('name');
                    $propertyNumber = $asset['property_number'] ?? 'N/A';
                    $serialNumber = $asset['serial_number'] ?? 'N/A';

                    $auditDescription = "User {$userName} deleted ICT Asset - Property #: {$propertyNumber}, Serial #: {$serialNumber}, Category: {$categoryName}, End User: {$endUserName}";

                    log_audit($userId, 'ASSET_DELETE', $auditDescription, [
                        'asset_id' => $assetId,
                        'old_data' => [
                            'property_number' => $propertyNumber,
                            'serial_number' => $serialNumber,
                            'category' => $categoryName,
                            'status' => $asset['status'] ?? null,
                            'end_user' => $endUserName
                        ]
                    ]);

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

        // Check if field name exists within the same category and hardware type filter
        $existingQuery = $db->table('tblasset_custom_fields')
            ->where('field_name', $data['field_name'])
            ->where('category_id', $data['category_id']);

        // Compare hardware_type_filter (can be NULL, empty, or comma-separated IDs)
        $hardwareFilter = $data['hardware_type_filter'] ?? null;
        if ($hardwareFilter === null || $hardwareFilter === '') {
            // Field applies to all hardware types in this category
            $existingQuery->groupStart()
                ->where('hardware_type_filter IS NULL', null, false)
                ->orWhere('hardware_type_filter', '')
                ->groupEnd();
        } else {
            // Field applies to specific hardware types
            $existingQuery->where('hardware_type_filter', $hardwareFilter);
        }

        if ($isUpdate && $fieldId) {
            $existingQuery->where('field_id !=', $fieldId);
        }

        $exists = $existingQuery->countAllResults();
        if ($exists > 0) {
            $message = 'Field name already exists for this category and hardware type combination';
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

    // ========================
    // DEFAULT FIELDS CONFIG
    // ========================

    // In TechnicalController.php — add these two methods

    public function getDefaultFieldsConfig()
    {
        try {
            $categoryId     = $this->request->getGet('category_id');
            $hardwareTypeId = $this->request->getGet('hardware_type_id');

            if (empty($categoryId)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Category ID is required',
                ]);
            }

            $configModel = new \App\Models\DefaultFieldConfigModel();
            $configs = $configModel->getConfigsByScope(
                (int) $categoryId,
                $hardwareTypeId ? (int) $hardwareTypeId : null
            );

            return $this->response->setJSON([
                'success' => true,
                'configs' => $configs,
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in getDefaultFieldsConfig: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load default field configurations',
            ]);
        }
    }

    public function updateDefaultFieldConfig()
    {
        try {
            $categoryId     = $this->request->getPost('category_id');
            $hardwareTypeId = $this->request->getPost('hardware_type_id');
            $fieldName      = $this->request->getPost('field_name');
            $isEnabled      = $this->request->getPost('is_enabled')   ? 1 : 0;
            $isImmutable    = $this->request->getPost('is_immutable') ? 1 : 0;

            if (empty($categoryId) || empty($fieldName)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Category ID and field name are required',
                ]);
            }

            $configModel = new \App\Models\DefaultFieldConfigModel();

            $result = $configModel->updateFieldConfig(
                (int) $categoryId,
                $hardwareTypeId ? (int) $hardwareTypeId : null,
                $fieldName,
                ['is_enabled' => $isEnabled, 'is_immutable' => $isImmutable]
            );

            return $this->response->setJSON([
                'success' => (bool) $result,
                'message' => $result
                    ? 'Default field configuration updated successfully'
                    : 'Failed to update default field configuration',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in updateDefaultFieldConfig: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update: ' . $e->getMessage(),
            ]);
        }
    }

    // ========================
    // CUSTOM FIELDS
    // ========================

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
            'is_immutable'        => $this->request->getPost('is_immutable') ? 1 : 0,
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
        public function saveCpmChecklist()
    {
        try {
            $cpmModel = new \App\Models\CpmModel();

            $inspectionDate = $this->request->getPost('inspection_date');
            $assetId = $this->request->getPost('asset_id');

            if (empty($inspectionDate)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Inspection date is required',
                ]);
            }

            // Get asset and end user information
            $db = \Config\Database::connect();
            $asset = null;
            $endUserId = null;

            if (!empty($assetId)) {
                $asset = $db->table('tblict_assets')
                    ->select('asset_id, end_user, property_number')
                    ->where('asset_id', $assetId)
                    ->get()
                    ->getRowArray();

                if ($asset) {
                    $endUserId = $asset['end_user'];
                }
            }

            $data = [
                'asset_id'                 => $assetId ?: null,
                'end_user_id'              => $endUserId,
                'control_number'           => $this->request->getPost('control_number') ?: null,
                'inspection_date'          => $inspectionDate,
                'computer_property_number' => $this->request->getPost('computer_property_number') ?: null,
                'printer_property_number'  => $this->request->getPost('printer_property_number') ?: null,
                'scanner_property_number'  => $this->request->getPost('scanner_property_number') ?: null,
                'computer_hostname'        => $this->request->getPost('computer_hostname') ?: null,
                'physical_condition'       => $this->request->getPost('physical_condition') ?: null,
                'login_system'             => $this->request->getPost('login_system') ?: null,
                'startup_programs'         => $this->request->getPost('startup_programs') ?: null,
                'hard_drive_condition'     => $this->request->getPost('hard_drive_condition') ?: null,
                'hard_drive_status'        => $this->request->getPost('hard_drive_status') ?: null,
                'backup_data'              => $this->request->getPost('backup_data') ?: null,
                'system_update'            => $this->request->getPost('system_update') ?: null,
                'pmis_accessible'          => $this->request->getPost('pmis_accessible') ?: null,
                'office_productivity_tool' => $this->request->getPost('office_productivity_tool') ?: null,
                'time_sync'                => $this->request->getPost('time_sync') ?: null,
                'lan_speed'                => $this->request->getPost('lan_speed') ?: null,
                'wifi_speed'               => $this->request->getPost('wifi_speed') ?: null,
                'mac_address_lan'          => $this->request->getPost('mac_address_lan') ?: null,
                'mac_address_wifi'         => $this->request->getPost('mac_address_wifi') ?: null,
                'ip_address_lan'           => $this->request->getPost('ip_address_lan') ?: null,
                'ip_address_wifi'          => $this->request->getPost('ip_address_wifi') ?: null,
                'printer_connected'        => $this->request->getPost('printer_connected') ?: null,
                'scanner_connected'        => $this->request->getPost('scanner_connected') ?: null,
                'findings_recommendations' => $this->request->getPost('findings_recommendations') ?: null,
                'inspected_by'             => $this->request->getPost('inspected_by') ?: session()->get('user_id'),
            ];

            if ($cpmModel->insert($data)) {
                $checklistId = $cpmModel->getInsertID();

                // Get end user name for audit log
                $db = \Config\Database::connect();
                $endUserName = 'Not Assigned';
                if ($endUserId) {
                    $endUser = $db->table('tbluser')
                        ->where('user_id', $endUserId)
                        ->get()
                        ->getRowArray();
                    if ($endUser) {
                        $endUserName = trim($endUser['lastName'] . ', ' . $endUser['firstName'] . ' ' . ($endUser['middleInitial'] ?? ''));
                    }
                }

                $propertyNumber = $asset['property_number'] ?? 'N/A';

                // Log audit trail for CPM checklist creation
                $userId = session()->get('user_id');
                $userName = session()->get('name');
                $auditDescription = "Technical staff {$userName} created CPM Checklist (ID: {$checklistId}) for Property #: {$propertyNumber}, End User: {$endUserName}";

                log_audit($userId, 'CPM_CREATE', $auditDescription, [
                    'checklist_id' => $checklistId,
                    'asset_id' => $assetId,
                    'new_data' => [
                        'control_number' => $data['control_number'],
                        'inspection_date' => $inspectionDate,
                        'property_number' => $propertyNumber,
                        'end_user' => $endUserName,
                        'inspected_by' => $userName
                    ]
                ]);

                // NOTE: Email will be sent AFTER technical staff signs the checklist
                // Removed automatic email sending here

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'CPM Checklist saved successfully. Please view and sign the checklist to notify the employee.',
                    'checklist_id' => $checklistId,
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to save checklist',
                'errors'  => $cpmModel->errors(),
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in saveCpmChecklist: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to save checklist: ' . $e->getMessage(),
            ]);
        }
    }

    private function sendCpmChecklistEmail($checklistId, $endUserId, $asset)
    {
        try {
            $userModel = new \App\Models\UserModel();
            $endUser = $userModel->find($endUserId);

            if (!$endUser || empty($endUser['emailAddress'])) {
                log_message('warning', "Cannot send CPM email for checklist {$checklistId}: End user email not found");
                return;
            }

            $propertyNumber = $asset['property_number'] ?? 'N/A';
            $userName = $endUser['firstName'] . ' ' . $endUser['lastName'];
            $submissionUrl = base_url('employee/cpmSubmission');

            $email = \Config\Services::email();

            $email->setFrom('helpdesk@pia.gov.ph', 'PIA Helpdesk System');
            $email->setTo($endUser['emailAddress']);
            $email->setSubject('Computer Preventive Maintenance Checklist - Action Required');

            $message = "Dear {$userName},\n\n";
            $message .= "A Computer Preventive Maintenance (CPM) Checklist has been completed for your assigned ICT asset.\n\n";
            $message .= "Asset Property Number: {$propertyNumber}\n";
            $message .= "Checklist ID: {$checklistId}\n\n";
            $message .= "Please submit your signed CPM checklist by visiting:\n";
            $message .= "{$submissionUrl}\n\n";
            $message .= "To submit:\n";
            $message .= "1. Download and sign the checklist\n";
            $message .= "2. Upload the signed PDF document\n";
            $message .= "3. Click Submit\n\n";
            $message .= "Thank you for your cooperation.\n\n";
            $message .= "Best regards,\n";
            $message .= "PIA ICT Support Team";

            $email->setMessage($message);

            if ($email->send()) {
                log_message('info', "CPM email sent successfully for checklist {$checklistId} to {$endUser['emailAddress']}");
            } else {
                log_message('error', "Failed to send CPM email for checklist {$checklistId}: " . $email->printDebugger(['headers']));
            }
        } catch (\Exception $e) {
            log_message('error', "Error sending CPM email for checklist {$checklistId}: " . $e->getMessage());
        }
    }

    private function sendAssetAssignmentEmail($assetId, $endUserId, $assetData)
    {
        try {
            $userModel = new \App\Models\UserModel();
            $endUser = $userModel->find($endUserId);

            if (!$endUser || empty($endUser['emailAddress'])) {
                log_message('warning', "Cannot send asset assignment email for asset {$assetId}: End user email not found");
                return;
            }

            $propertyNumber = $assetData['property_number'] ?? 'N/A';
            $serialNumber = $assetData['serial_number'] ?? 'N/A';
            $userName = $endUser['firstName'] . ' ' . $endUser['lastName'];

            // Get category and hardware type names
            $db = \Config\Database::connect();
            $categoryName = 'N/A';
            $hardwareType = 'N/A';

            if (!empty($assetData['category_id'])) {
                $category = $db->table('tblcategory')
                    ->where('cat_id', $assetData['category_id'])
                    ->get()
                    ->getRowArray();
                if ($category) {
                    $categoryName = $category['category_name'];
                }
            }

            if (!empty($assetData['hardware_id'])) {
                $hardware = $db->table('tblhardware_type')
                    ->where('hardware_id', $assetData['hardware_id'])
                    ->get()
                    ->getRowArray();
                if ($hardware) {
                    $hardwareType = $hardware['hardware_type'];
                }
            }

            $email = \Config\Services::email();

            $email->setFrom('helpdesk@pia.gov.ph', 'PIA Helpdesk System');
            $email->setTo($endUser['emailAddress']);
            $email->setSubject('ICT Asset Assignment Notification');

            $message = "Dear {$userName},\n\n";
            $message .= "An ICT asset has been assigned to you.\n\n";
            $message .= "Asset Details:\n";
            $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
            $message .= "Property Number: {$propertyNumber}\n";
            $message .= "Serial Number: {$serialNumber}\n";
            $message .= "Category: {$categoryName}\n";
            $message .= "Hardware Type: {$hardwareType}\n";
            $message .= "Status: " . ($assetData['status'] ?? 'N/A') . "\n";
            $message .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
            $message .= "Please take note of this assignment. You are now responsible for this ICT asset.\n\n";
            $message .= "If you have any questions or concerns about this assignment, please contact the ICT Support Team.\n\n";
            $message .= "Thank you.\n\n";
            $message .= "Best regards,\n";
            $message .= "PIA ICT Support Team";

            $email->setMessage($message);

            if ($email->send()) {
                log_message('info', "Asset assignment email sent successfully for asset {$assetId} to {$endUser['emailAddress']}");
            } else {
                log_message('error', "Failed to send asset assignment email for asset {$assetId}: " . $email->printDebugger(['headers']));
            }
        } catch (\Exception $e) {
            log_message('error', "Error sending asset assignment email for asset {$assetId}: " . $e->getMessage());
        }
    }

    public function printCpmChecklist($checklistId)
    {
        try {
            $cpmModel = new \App\Models\CpmModel();
            $checklist = $cpmModel->getChecklistWithAsset($checklistId);

            if (!$checklist) {
                return redirect()->back()->with('error', 'Checklist not found');
            }

            // Get inspector name
            $userModel = new \App\Models\UserModel();
            $inspector = $userModel->find($checklist['inspected_by']);
            $inspectorName = $inspector ? trim($inspector['firstName'] . ' ' . $inspector['lastName']) : 'N/A';

            // Get end user name
            $endUserName = 'N/A';
            if (!empty($checklist['end_user_id'])) {
                $endUser = $userModel->find($checklist['end_user_id']);
                $endUserName = $endUser ? trim($endUser['firstName'] . ' ' . $endUser['lastName']) : 'N/A';
            }

            // Prepare data for print view
            $data = [
                'checklist' => $checklist,
                'inspectorName' => $inspectorName,
                'endUserName' => $endUserName,
                'isPrintMode' => true,
                'autoprint' => true  // Auto-trigger print dialog
            ];

            return view('Technical/CPMChecklist', $data);
        } catch (\Exception $e) {
            log_message('error', 'Error in printCpmChecklist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to load checklist for printing');
        }
    }

    public function viewCpmChecklistForSigning($checklistId)
    {
        try {
            $cpmModel = new \App\Models\CpmModel();
            $userModel = new \App\Models\UserModel();

            // Get checklist with asset data
            $checklist = $cpmModel->getChecklistWithAsset($checklistId);

            if (!$checklist) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Checklist not found'
                ]);
            }

            // Get inspector name
            $inspector = $userModel->find($checklist['inspected_by']);
            $inspectorName = $inspector ? trim($inspector['firstName'] . ' ' . $inspector['lastName']) : 'N/A';

            // Get end user name
            $endUserName = 'N/A';
            if (!empty($checklist['end_user_id'])) {
                $endUser = $userModel->find($checklist['end_user_id']);
                $endUserName = $endUser ? trim($endUser['firstName'] . ' ' . $endUser['lastName']) : 'N/A';
            }

            return $this->response->setJSON([
                'success' => true,
                'checklist' => $checklist,
                'inspectorName' => $inspectorName,
                'endUserName' => $endUserName
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in viewCpmChecklistForSigning: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load checklist: ' . $e->getMessage()
            ]);
        }
    }

    public function submitSignedCpmChecklist()
    {
        try {
            log_message('info', 'submitSignedCpmChecklist called');

            $cpmModel = new \App\Models\CpmModel();
            $userId = session()->get('user_id');

            $checklistId = $this->request->getPost('checklist_id');
            log_message('info', 'Checklist ID: ' . $checklistId);

            if (empty($checklistId)) {
                log_message('error', 'Checklist ID is empty');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Checklist ID is required'
                ]);
            }

            // Get checklist
            $checklist = $cpmModel->find($checklistId);

            if (!$checklist) {
                log_message('error', 'Checklist not found: ' . $checklistId);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Checklist not found'
                ]);
            }

            // Handle signed PDF file upload (accepts both 'signed_pdf' and 'checklist_file')
            $file = $this->request->getFile('signed_pdf');
            if (!$file || !$file->isValid()) {
                log_message('info', 'signed_pdf not found, trying checklist_file');
                $file = $this->request->getFile('checklist_file'); // Fallback for old implementation
            }

            $fileName = null;

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $fileName = $file->getRandomName();
                log_message('info', 'Saving PDF file: ' . $fileName);

                // Ensure directory exists
                $uploadPath = WRITEPATH . 'uploads/cpm_technical_signed';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                    log_message('info', 'Created directory: ' . $uploadPath);
                }

                $file->move($uploadPath, $fileName);
                log_message('info', 'PDF file saved successfully');
            } else {
                $errorMsg = 'Valid PDF file is required';
                if ($file) {
                    $errorMsg .= ' - Error: ' . $file->getErrorString();
                }
                log_message('error', $errorMsg);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $errorMsg
                ]);
            }

            // Handle signature image file upload (accepts both 'signature_image' and 'signature_data')
            $signatureFile = $this->request->getFile('signature_image');
            $signatureFileName = null;
            $signatureData = null;

            if ($signatureFile && $signatureFile->isValid() && !$signatureFile->hasMoved()) {
                // Save signature image file
                $signatureFileName = 'signature_' . $checklistId . '_' . time() . '.' . $signatureFile->getExtension();
                log_message('info', 'Saving signature file: ' . $signatureFileName);

                $uploadPath = WRITEPATH . 'uploads/cpm_technical_signed';
                $signatureFile->move($uploadPath, $signatureFileName);
                log_message('info', 'Signature file saved successfully');
            } else {
                // Fallback: Check for base64 signature data (current implementation)
                log_message('info', 'signature_image not found, trying signature_data');
                $signatureData = $this->request->getPost('signature_data');

                if ($signatureData) {
                    log_message('info', 'signature_data received (base64)');
                } else {
                    log_message('warning', 'No signature data provided');
                }
            }

            // Update checklist with technical signature
            $updateData = [
                'technical_signed_file' => $fileName,
                'technical_signature_file' => $signatureFileName,  // New: separate signature file
                'technical_signature_data' => $signatureData,       // Old: base64 data (for backward compatibility)
                'technical_signed_date' => date('Y-m-d H:i:s'),
                'email_sent_to_employee' => 0  // Will be set to 1 after email is sent
            ];

            log_message('info', 'Updating checklist with data: ' . json_encode([
                'technical_signed_file' => $fileName,
                'has_signature_file' => !empty($signatureFileName),
                'has_signature_data' => !empty($signatureData)
            ]));

            if ($cpmModel->update($checklistId, $updateData)) {
                log_message('info', 'Checklist updated successfully');

                // Get asset and end user details for audit log
                $db = \Config\Database::connect();
                $asset = $db->table('tblict_assets')
                    ->select('property_number')
                    ->where('asset_id', $checklist['asset_id'])
                    ->get()
                    ->getRowArray();

                $endUserName = 'Not Assigned';
                if (!empty($checklist['end_user_id'])) {
                    $endUser = $db->table('tbluser')
                        ->where('user_id', $checklist['end_user_id'])
                        ->get()
                        ->getRowArray();
                    if ($endUser) {
                        $endUserName = trim($endUser['lastName'] . ', ' . $endUser['firstName'] . ' ' . ($endUser['middleInitial'] ?? ''));
                    }
                }

                $propertyNumber = $asset['property_number'] ?? 'N/A';

                // Log audit trail for CPM checklist signing
                $techUserId = session()->get('user_id');
                $techUserName = session()->get('name');
                $auditDescription = "Technical staff {$techUserName} signed CPM Checklist (ID: {$checklistId}) for Property #: {$propertyNumber}, End User: {$endUserName}";

                log_audit($techUserId, 'CPM_SIGN', $auditDescription, [
                    'checklist_id' => $checklistId,
                    'asset_id' => $checklist['asset_id'],
                    'new_data' => [
                        'control_number' => $checklist['control_number'],
                        'property_number' => $propertyNumber,
                        'end_user' => $endUserName,
                        'signed_by' => $techUserName,
                        'signed_date' => $updateData['technical_signed_date']
                    ]
                ]);

                // NOW send email to end user
                if (!empty($checklist['end_user_id'])) {
                    try {
                        $this->sendCpmChecklistEmail($checklistId, $checklist['end_user_id'], $asset);

                        // Mark email as sent
                        $cpmModel->update($checklistId, ['email_sent_to_employee' => 1]);
                    } catch (\Exception $e) {
                        log_message('error', 'Failed to send CPM email: ' . $e->getMessage());
                        // Don't fail the whole operation if email fails
                    }
                }

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Checklist signed and submitted successfully. Email sent to employee.'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to submit signed checklist'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in submitSignedCpmChecklist: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to submit signed checklist: ' . $e->getMessage()
            ]);
        }
    }

    public function viewSignedCpmChecklist($checklistId)
    {
        try {
            $cpmModel = new \App\Models\CpmModel();

            // Get checklist
            $checklist = $cpmModel->find($checklistId);

            if (!$checklist) {
                return redirect()->back()->with('error', 'Checklist not found');
            }

            // Check if signed
            if (empty($checklist['technical_signed_file'])) {
                return redirect()->back()->with('error', 'This checklist has not been signed yet');
            }

            $filePath = WRITEPATH . 'uploads/cpm_technical_signed/' . $checklist['technical_signed_file'];

            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'Signed file not found');
            }

            // Set headers to display PDF in browser
            return $this->response
                        ->setHeader('Content-Type', 'application/pdf')
                        ->setHeader('Content-Disposition', 'inline; filename="' . $checklist['technical_signed_file'] . '"')
                        ->setBody(file_get_contents($filePath));

        } catch (\Exception $e) {
            log_message('error', 'Error in viewSignedCpmChecklist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to view signed PDF');
        }
    }

    public function viewSubmittedCpmChecklist($checklistId)
    {
        try {
            $submissionModel = new \App\Models\CpmSubmissionModel();

            // Get submission by checklist ID
            $submission = $submissionModel->where('checklist_id', $checklistId)->first();

            if (!$submission) {
                return redirect()->back()->with('error', 'Submission not found');
            }

            // Check if file exists
            if (empty($submission['submitted_file'])) {
                return redirect()->back()->with('error', 'Submitted file not found');
            }

            $filePath = WRITEPATH . 'uploads/cpm_submissions/' . $submission['submitted_file'];

            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'File not found on server');
            }

            // Set headers to display PDF in browser
            return $this->response
                        ->setHeader('Content-Type', 'application/pdf')
                        ->setHeader('Content-Disposition', 'inline; filename="submitted_checklist_' . $checklistId . '.pdf"')
                        ->setBody(file_get_contents($filePath));

        } catch (\Exception $e) {
            log_message('error', 'Error in viewSubmittedCpmChecklist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to view submitted PDF');
        }
    }

    public function getAssetChecklistStatus($assetId)
    {
        try {
            $cpmModel = new \App\Models\CpmModel();

            // Get the most recent checklist for this asset
            $checklist = $cpmModel->where('asset_id', $assetId)
                                  ->orderBy('checklist_id', 'DESC')
                                  ->first();

            return $this->response->setJSON([
                'success' => true,
                'has_checklist' => !empty($checklist),
                'checklist_id' => $checklist['checklist_id'] ?? null
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getAssetChecklistStatus: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to check checklist status'
            ]);
        }
    }

    public function clientFeedback()
    {
        $this->setUserSessionDetails();
        return view('Technical/ClientFeedback');
    }

    public function getAllFeedbacks()
    {
        try {
            $db = \Config\Database::connect();

            $feedbacks = $db->query("
                SELECT
                    cf.*,
                    t.ticket_id,
                    t.date_reported,
                    t.status,
                    t.problem_description,
                    cat.category_name,
                    emp.firstName as employee_firstName,
                    emp.lastName as employee_lastName,
                    emp.middleInitial as employee_middleInitial,
                    tech.firstName as tech_firstName,
                    tech.lastName as tech_lastName,
                    tech.middleInitial as tech_middleInitial,
                    ts.datetime_resolved
                FROM tbl_client_feedback cf
                LEFT JOIN tbl_ticket t ON cf.ticket_id = t.ticket_id
                LEFT JOIN tblcategory cat ON t.cat_id = cat.cat_id
                LEFT JOIN tbluser emp ON t.user_id = emp.user_id
                LEFT JOIN tbluser tech ON t.accepted_by = tech.user_id
                LEFT JOIN tblticket_support ts ON t.ticket_id = ts.ticket_id
                ORDER BY cf.created_at DESC
            ")->getResultArray();

            foreach ($feedbacks as &$feedback) {
                // Format ticket ID
                $ticketYear = date('Y', strtotime($feedback['date_reported']));
                $feedback['ticket_id_formatted'] = 'TSR-' . $ticketYear . '-' . str_pad($feedback['ticket_id'], 6, '0', STR_PAD_LEFT);

                // Format employee name
                $feedback['employee_name'] = trim(
                    $feedback['employee_firstName'] . ' ' .
                    ($feedback['employee_middleInitial'] ? $feedback['employee_middleInitial'] . ' ' : '') .
                    $feedback['employee_lastName']
                );

                // Format technician name (who closed the ticket)
                $feedback['tech_name'] = trim(
                    $feedback['tech_firstName'] . ' ' .
                    ($feedback['tech_middleInitial'] ? $feedback['tech_middleInitial'] . ' ' : '') .
                    $feedback['tech_lastName']
                );
            }

            return $this->response->setJSON([
                'success' => true,
                'feedbacks' => $feedbacks
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getAllFeedbacks: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load feedbacks'
            ]);
        }
    }
    }