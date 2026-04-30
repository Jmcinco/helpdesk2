<?php

namespace App\Controllers;

use App\Models\UserModel;

class EmployeeController extends BaseController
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

        if ($userRole !== 'E' && $userRole !== 'DC') {
            $redirectUrl = $this->userModel->getRedirectUrl($userRole);
            header('Location: ' . base_url($redirectUrl));
            exit();
        }
    }

    public function employeeDashboard()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->getUserWithDivision($userId);

        if ($user) {
            $fullName = trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? ''));
            $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

            session()->set([
                'name'              => $fullName,
                'firstName'         => $user['firstName'],
                'lastName'          => $user['lastName'],
                'middleInitial'     => $user['middleInitial'] ?? '',
                'div_id'            => $user['div_id'] ?? '',
                'divisionName'      => $user['divisionName'] ?? 'N/A',
                'roleDisplayName'   => $roleDisplayName,
            ]);
        }

        // Get assets assigned to this user
        $db = \Config\Database::connect();
        $assets = $db->query("
            SELECT
                a.asset_id,
                a.category_id,
                a.hardware_id,
                a.property_number,
                a.serial_number,
                a.status,
                c.category_name,
                ht.hardware_type
            FROM tblict_assets a
            LEFT JOIN tblcategory c ON c.cat_id = a.category_id
            LEFT JOIN tblhardware_type ht ON ht.hardware_id = a.hardware_id
            WHERE a.end_user = ?
            ORDER BY a.asset_id DESC
        ", [$userId])->getResultArray();

        // Get ticket statistics for the user
        $ticketModel = new \App\Models\TicketModel();
        $openTickets = $ticketModel->where('user_id', $userId)->where('status', 'OPEN')->countAllResults();
        $ongoingTickets = $ticketModel->where('user_id', $userId)->where('status', 'ON-GOING')->countAllResults();
        $closedTickets = $ticketModel->where('user_id', $userId)->where('status', 'CLOSED')->countAllResults();

        return view('EmployeeDashboard', [
            'assets' => $assets,
            'totalAssets' => count($assets),
            'openTickets' => $openTickets,
            'ongoingTickets' => $ongoingTickets,
            'closedTickets' => $closedTickets
        ]);
    }
    public function knowledgeBasedDashboard()
    {
        $user = $this->userModel->getUserWithDivision(session()->get('user_id'));
        if ($user) {
            $fullName = trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? ''));
            $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

            session()->set([
                'name'              => $fullName,
                'firstName'         => $user['firstName'],
                'lastName'          => $user['lastName'],
                'middleInitial'     => $user['middleInitial'] ?? '',
                'div_id'            => $user['div_id'] ?? '',
                'divisionName'      => $user['divisionName'] ?? 'N/A',
                'roleDisplayName'   => $roleDisplayName,
            ]);
        }

        $employees = $this->userModel->getUsersByRoleCategory('Employee');

        return view('Employee/KnowledgeBasedDashboard', ['employees' => $employees]);
    }

    public function getPublishedKnowledgeBase()
    {
        try {
            $db = \Config\Database::connect();

            // Get all articles that have at least one published subject
            $query = $db->query("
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
            ");

            $articles = $query->getResultArray();

            // For each article, get its published subjects
            foreach ($articles as &$article) {
                $subjectsQuery = $db->query("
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
                ", [$article['knowledge_id']]);

                $article['subjects'] = $subjectsQuery->getResultArray();
            }

            return $this->response->setJSON([
                'success' => true,
                'articles' => $articles
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getPublishedKnowledgeBase: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load knowledge base articles',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function createTicket()
    {
        $user = $this->userModel->getUserWithDivision(session()->get('user_id'));
        if ($user) {
            $fullName = trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? ''));
            $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

            session()->set([
                'name'              => $fullName,
                'firstName'         => $user['firstName'],
                'lastName'          => $user['lastName'],
                'middleInitial'     => $user['middleInitial'] ?? '',
                'div_id'            => $user['div_id'] ?? '',
                'divisionName'      => $user['divisionName'] ?? 'N/A',
                'positionName'      => $user['positionName'] ?? 'N/A',
                'roleDisplayName'   => $roleDisplayName,
            ]);
        }

        $employees = $this->userModel->getUsersByRoleCategory('Employee');

        $categoryModel = new \App\Models\CategoryModel();
        $categories = $categoryModel->findAll();

        return view('Employee/CreateTicket', [
            'employees' => $employees,
            'categories' => $categories
        ]);
    }

    public function searchAsset()
    {
        $searchValue = $this->request->getGet('search_value');
        $selectedCategory = $this->request->getGet('selected_category');

        if (empty($searchValue)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property number or serial number is required'
            ]);
        }

        $assetModel = new \App\Models\ICTAssetsModel();
        $categoryModel = new \App\Models\CategoryModel();
        $userModel = new \App\Models\UserModel();

        $searchValue = trim($searchValue);
        $userId = session()->get('user_id');

        // Get user's division
        $user = $userModel->find($userId);
        if (!$user || empty($user['div_id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User division not found. Please contact administrator.'
            ]);
        }

        $userDivisionId = $user['div_id'];

        // Search asset by property number or serial number within user's division
        $asset = $assetModel->searchAssetByDivision($searchValue, $userDivisionId);

        if (!$asset) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Asset not found in your division. Assets can only be searched within your division.'
            ]);
        }

        $categoryName = '';
        if (!empty($asset['category_id'])) {
            $category = $categoryModel->find($asset['category_id']);
            $categoryName = $category ? $category['category_name'] : '';
        }

        if (!empty($selectedCategory) && !empty($categoryName)) {
            if (strtoupper($categoryName) !== strtoupper($selectedCategory)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Asset found but belongs to '{$categoryName}', not '{$selectedCategory}'. Please select the correct category or enter details manually."
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'asset_id' => $asset['asset_id'],
                'category_name' => $categoryName,
                'property_number' => $asset['property_number'],
                'serial_number' => $asset['serial_number'] ?? null
            ],
            'search_type' => $asset['search_type'] ?? 'property'
        ]);
    }

    public function submitTicket()
    {
        $ticketModel = new \App\Models\TicketModel();
        $categoryModel = new \App\Models\CategoryModel();
        $assetModel = new \App\Models\ICTAssetsModel();

        $requestorName = $this->request->getPost('requestorName');
        $position = $this->request->getPost('position');
        $division = $this->request->getPost('division');
        $categoryName = $this->request->getPost('category');
        $categoryDetails = $this->request->getPost('categoryDetails');
        $problemDescription = $this->request->getPost('problemDescription');
        $propertyNumber = $this->request->getPost('propertyNumber');

        if (empty($requestorName) || empty($categoryName) || empty($categoryDetails) || empty($problemDescription)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'All required fields must be filled'
            ]);
        }

        $category = $categoryModel->where('category_name', $categoryName)->first();
        if (!$category) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid category'
            ]);
        }

        $assetId = null;
        $finalPropertyNumber = null;

        if (!empty($propertyNumber)) {
            $asset = $assetModel->where('property_number', trim($propertyNumber))->first();
            if ($asset) {
                $assetId = $asset['asset_id'];
                $finalPropertyNumber = $asset['property_number'];
            }
        }

        $ticketData = [
            'user_id' => session()->get('user_id'),
            'requestor_name' => $requestorName,
            'position' => $position,
            'division' => $division,
            'cat_id' => $category['cat_id'],
            'asset_id' => $assetId,
            'property_number' => $finalPropertyNumber,
            'category_details' => $categoryDetails,
            'problem_description' => $problemDescription,
            'status' => 'OPEN'
        ];

        if ($ticketModel->insert($ticketData)) {
            $ticketId = $ticketModel->getInsertID();

            $notificationModel = new \App\Models\NotificationModel();
            $userModel = new \App\Models\UserModel();

            $technicalRoles = ['SDT', 'SDTH', 'DMT', 'DMTH', 'NMT', 'NMTH'];
            $technicalUsers = $userModel->whereIn('role', $technicalRoles)->findAll();

            $ticketYear = date('Y');
            $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);
            $employeeName = session()->get('name');
            $message = "New ticket {$ticketIdFormatted} created by {$employeeName}";

            foreach ($technicalUsers as $techUser) {
                $notificationModel->createNotification($techUser['user_id'], $ticketId, $message);
            }

            $userId = session()->get('user_id');
            $ipAddress = get_real_ip_address();
            $auditDescription = "Employee {$employeeName} created ticket {$ticketIdFormatted} - Category: {$categoryName}, Problem: " . substr($problemDescription, 0, 100);

            log_audit($userId, 'TICKET_CREATE', $auditDescription, [
                'ticket_id' => $ticketId,
                'new_data' => [
                    'ticket_id' => $ticketIdFormatted,
                    'requestor_name' => $requestorName,
                    'category' => $categoryName,
                    'category_details' => $categoryDetails,
                    'problem_description' => $problemDescription,
                    'property_number' => $finalPropertyNumber,
                    'status' => 'OPEN'
                ]
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Ticket created successfully',
                'ticket_id' => $ticketId
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create ticket'
            ]);
        }
    }

    public function getMyTickets()
    {
        $ticketModel = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $userId = session()->get('user_id');

        $tickets = $ticketModel->getTicketsByUser($userId);

        foreach ($tickets as &$ticket) {
            $resolution = $ticketSupportModel->where('ticket_id', $ticket['ticket_id'])->first();

            if ($resolution) {
                if (empty($ticket['status'])) {
                    $ticket['status'] = 'RESOLVED';
                }
            } else {
                if (!empty($ticket['accepted_by'])) {
                    if (empty($ticket['status'])) {
                        $ticket['status'] = 'ON-GOING';
                    }
                } else {
                    if (empty($ticket['status'])) {
                        $ticket['status'] = 'OPEN';
                    }
                }
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets
        ]);
    }

    public function getTicketDetails($ticketId)
    {
        $ticketModel = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $userId = session()->get('user_id');
        
        $ticket = $ticketModel->select('tbl_ticket.*, tblcategory.category_name,
                                acceptedBy.firstName as accepted_firstName,
                                acceptedBy.lastName as accepted_lastName,
                                acceptedBy.role as accepted_role,
                                CONCAT(resolvedBy.lastName, ", ", resolvedBy.firstName) as resolved_by_name')
                      ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                      ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                      ->join('tbluser as resolvedBy', 'resolvedBy.user_id = tbl_ticket.resolved_by', 'left')
                      ->where('tbl_ticket.ticket_id', $ticketId)
                      ->where('tbl_ticket.user_id', $userId)
                      ->first();

        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found or access denied'
            ]);
        }

        $resolution = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        return $this->response->setJSON([
            'success' => true,
            'ticket' => $ticket,
            'resolution' => $resolution
        ]);
    }

    public function printTSRForm($ticketId)
    {
        $ticketModel = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $userId = session()->get('user_id');

        $ticket = $ticketModel->select('tbl_ticket.*, tblcategory.category_name,
                                        acceptedBy.firstName as accepted_firstName,
                                        acceptedBy.lastName as accepted_lastName,
                                        tblict_assets.serial_number as asset_serial_number')
                              ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                              ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                              ->join('tblict_assets', 'tblict_assets.asset_id = tbl_ticket.asset_id', 'left')
                              ->where('tbl_ticket.ticket_id', $ticketId)
                              ->where('tbl_ticket.user_id', $userId)
                              ->first();

        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found or access denied');
        }

        $resolution = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        if (!$resolution) {
            return redirect()->back()->with('error', 'Resolution not found for this ticket');
        }

        $ticketYear = date('Y', strtotime($ticket['date_reported']));
        $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticket['ticket_id'], 6, '0', STR_PAD_LEFT);

        $acceptedByName = ($ticket['accepted_firstName'] && $ticket['accepted_lastName'])
            ? $ticket['accepted_lastName'] . ', ' . $ticket['accepted_firstName']
            : 'N/A';

        $dateReported = $ticket['date_reported'] ? date('F d, Y h:i A', strtotime($ticket['date_reported'])) : 'N/A';
        $dateResolved = $resolution['datetime_resolved'] ? date('F d, Y h:i A', strtotime($resolution['datetime_resolved'])) : 'N/A';

        $categoryShade = $this->getCategoryShade($ticket['category_name']);

        $sourceShade = $this->getSourceShade($resolution['source_of_request']);

        return view('Employee/TSRForm-ClientPrint', [
            'ticket' => $ticket,
            'resolution' => $resolution,
            'ticketIdFormatted' => $ticketIdFormatted,
            'dateReported' => $dateReported,
            'dateResolved' => $dateResolved,
            'acceptedByName' => $acceptedByName,
            'categoryShade' => $categoryShade,
            'sourceShade' => $sourceShade
        ]);
    }

    private function getCategoryShade($categoryName)
    {
        $categories = [
            'HARDWARE' => '',
            'SOFTWARE' => '',
            'NETWORK / CONNECTIVITY' => '',
            'PRINTERS' => '',
            'APPLICATION SYSTEM' => '',
            'OTHERS' => ''
        ];

        $categoryNameUpper = strtoupper($categoryName ?? '');

        if (isset($categories[$categoryNameUpper])) {
            $categories[$categoryNameUpper] = 'background-color: black;';
        } elseif (strpos($categoryNameUpper, 'HARDWARE') !== false) {
            $categories['HARDWARE'] = 'background-color: black;';
        } elseif (strpos($categoryNameUpper, 'PRINTER') !== false) {
            $categories['PRINTERS'] = 'background-color: black;';
        } else {
            $categories['OTHERS'] = 'background-color: black;';
        }

        return $categories;
    }

    private function getSourceShade($source)
    {
        $sources = [
            'Walk-in' => '',
            'Call' => '',
            'Email' => '',
            'Messaging' => '',
            'System' => ''
        ];

        $sourceMap = [
            'Walk-in' => 'Walk-in',
            'Phone Call' => 'Call',
            'Email' => 'Email',
            'Messaging' => 'Messaging',
            'System' => 'System'
        ];

        $matchedSource = $sourceMap[$source] ?? 'System';
        $sources[$matchedSource] = 'background-color: black;';

        return $sources;
    }

    public function getNotifications()
    {
        $notificationModel = new \App\Models\NotificationModel();
        $userId = session()->get('user_id');

        $notifications = $notificationModel->getUnreadNotifications($userId);
        $unreadCount = $notificationModel->getUnreadCount($userId);

        return $this->response->setJSON([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    public function markNotificationRead($notificationId)
    {
        $notificationModel = new \App\Models\NotificationModel();

        if ($notificationModel->markAsRead($notificationId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ]);
        }
    }

    public function markAllNotificationsRead()
    {
        $notificationModel = new \App\Models\NotificationModel();
        $userId = session()->get('user_id');

        if ($notificationModel->markAllAsRead($userId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'All notifications marked as read'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark notifications as read'
            ]);
        }
    }

    public function clientFeedback()
    {
        $user = $this->userModel->getUserWithDivision(session()->get('user_id'));
        if ($user) {
            $fullName = trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? ''));
            $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

            session()->set([
                'name'              => $fullName,
                'firstName'         => $user['firstName'],
                'lastName'          => $user['lastName'],
                'middleInitial'     => $user['middleInitial'] ?? '',
                'div_id'            => $user['div_id'] ?? '',
                'divisionName'      => $user['divisionName'] ?? 'N/A',
                'roleDisplayName'   => $roleDisplayName,
            ]);
        }

        return view('Employee/ClientFeedback');
    }

    public function getClosedTickets()
    {
        $ticketModel = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $feedbackModel = new \App\Models\ClientFeedbackModel();
        $userId = session()->get('user_id');

        // Get tickets that are CLOSED and belong to the current user
        // Include the name of the technical team member who accepted/closed the ticket
        $tickets = $ticketModel->select('tbl_ticket.*, tblcategory.category_name, tblticket_support.datetime_resolved,
                                        acceptedBy.firstName as accepted_firstName,
                                        acceptedBy.lastName as accepted_lastName')
                              ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                              ->join('tblticket_support', 'tblticket_support.ticket_id = tbl_ticket.ticket_id', 'left')
                              ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                              ->where('tbl_ticket.user_id', $userId)
                              ->where('tbl_ticket.status', 'CLOSED')
                              ->orderBy('tblticket_support.datetime_resolved', 'DESC')
                              ->findAll();

        // Check if each ticket has feedback and format the accepted by name
        foreach ($tickets as &$ticket) {
            $feedback = $feedbackModel->where('ticket_id', $ticket['ticket_id'])->first();
            $ticket['has_feedback'] = $feedback ? true : false;

            // Format the name of the technical team member who closed the ticket
            if ($ticket['accepted_firstName'] && $ticket['accepted_lastName']) {
                $ticket['accepted_name'] = $ticket['accepted_firstName'] . ' ' . $ticket['accepted_lastName'];
            } else {
                $ticket['accepted_name'] = 'N/A';
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets
        ]);
    }

    public function submitFeedback()
    {
        $feedbackModel = new \App\Models\ClientFeedbackModel();
        $ticketModel = new \App\Models\TicketModel();

        $json = $this->request->getJSON(true);

        if (!$json) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request data'
            ]);
        }

        $userId = session()->get('user_id');
        $ticketId = $json['ticket_id'] ?? null;

        // Verify ticket belongs to user and is closed
        $ticket = $ticketModel->where('ticket_id', $ticketId)
                             ->where('user_id', $userId)
                             ->where('status', 'CLOSED')
                             ->first();

        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found or not eligible for feedback'
            ]);
        }

        // Check if feedback already exists
        $existingFeedback = $feedbackModel->where('ticket_id', $ticketId)->first();
        if ($existingFeedback) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Feedback already submitted for this ticket'
            ]);
        }

        // Prepare feedback data
        $feedbackData = [
            'ticket_id' => $ticketId,
            'client_type' => $json['client_type'] ?? null,
            'gender' => $json['gender'] ?? null,
            'age_range' => $json['age_range'] ?? null,
            'pia_office' => $json['pia_office'] ?? null,
            'transaction_date' => $json['transaction_date'] ?? null,
            'service_availed' => $json['service_availed'] ?? null,
            'cc1' => $json['cc1'] ?? null,
            'cc2' => $json['cc2'] ?? null,
            'cc3' => $json['cc3'] ?? null,
            'sqd0' => $json['sqd0'] ?? null,
            'sqd1' => $json['sqd1'] ?? null,
            'sqd2' => $json['sqd2'] ?? null,
            'sqd3' => $json['sqd3'] ?? null,
            'sqd4' => $json['sqd4'] ?? null,
            'sqd5' => $json['sqd5'] ?? null,
            'sqd6' => $json['sqd6'] ?? null,
            'sqd7' => $json['sqd7'] ?? null,
            'sqd8' => $json['sqd8'] ?? null,
            'pia1' => $json['pia1'] ?? null,
            'pia2' => $json['pia2'] ?? null,
            'pia3' => $json['pia3'] ?? null,
        ];

        if ($feedbackModel->insert($feedbackData)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Feedback submitted successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to submit feedback',
                'errors' => $feedbackModel->errors()
            ]);
        }
    }

    public function getFeedback($ticketId)
    {
        $feedbackModel = new \App\Models\ClientFeedbackModel();
        $ticketModel = new \App\Models\TicketModel();
        $userId = session()->get('user_id');

        // Verify ticket belongs to user
        $ticket = $ticketModel->where('ticket_id', $ticketId)
                             ->where('user_id', $userId)
                             ->first();

        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found or access denied'
            ]);
        }

        // Get feedback
        $feedback = $feedbackModel->where('ticket_id', $ticketId)->first();

        if ($feedback) {
            return $this->response->setJSON([
                'success' => true,
                'feedback' => $feedback
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No feedback found for this ticket'
            ]);
        }
    }

    public function printFeedback($ticketId)
    {
        $feedbackModel = new \App\Models\ClientFeedbackModel();
        $ticketModel = new \App\Models\TicketModel();
        $userId = session()->get('user_id');

        // Verify ticket belongs to user
        $ticket = $ticketModel->where('ticket_id', $ticketId)
                             ->where('user_id', $userId)
                             ->first();

        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found or access denied');
        }

        // Get feedback
        $feedback = $feedbackModel->where('ticket_id', $ticketId)->first();

        if (!$feedback) {
            return redirect()->back()->with('error', 'No feedback found for this ticket');
        }

        // Load the print view with feedback data
        $data = [
            'feedback' => $feedback,
            'ticket' => $ticket
        ];

        return view('Employee/CSMFormPrint', $data);
    }

    public function cpmSubmission()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->getUserWithDivision($userId);

        if ($user) {
            $fullName = trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? ''));
            $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

            session()->set([
                'name'              => $fullName,
                'firstName'         => $user['firstName'],
                'lastName'          => $user['lastName'],
                'middleInitial'     => $user['middleInitial'] ?? '',
                'div_id'            => $user['div_id'] ?? '',
                'divisionName'      => $user['divisionName'] ?? 'N/A',
                'roleDisplayName'   => $roleDisplayName,
            ]);
        }

        return view('Employee/CPMChecklistSubmission');
    }
    public function downloadCpmChecklist($checklistId)
{
    try {
        $cpmModel = new \App\Models\CpmModel();
        $userId = session()->get('user_id');

        $checklist = $cpmModel->getChecklistWithAsset($checklistId);

        if (!$checklist || $checklist['end_user_id'] != $userId) {
            return redirect()->back()->with('error', 'Access denied');
        }

        // Reuse the view but trigger browser print dialog via JS
        $inspector = $this->userModel->find($checklist['inspected_by']);
        $endUser = $this->userModel->find($checklist['end_user_id']);

        return view('Employee/CPMChecklist', [
            'checklist'      => $checklist,
            'inspectorName'  => $inspector ? trim($inspector['firstName'] . ' ' . $inspector['lastName']) : 'N/A',
            'endUserName'    => $endUser ? trim($endUser['firstName'] . ' ' . $endUser['lastName']) : 'N/A',
            'isPrintMode'    => true,
            'autoprint'      => true,   // flag to trigger window.print() on load
        ]);
    } catch (\Exception $e) {
        log_message('error', 'Error in downloadCpmChecklist: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to download checklist');
    }
}

    public function getPendingCpmChecklists()
    {
        try {
            $userId = session()->get('user_id');
            $db = \Config\Database::connect();

            // Get all CPM checklists for this user's assets
            $checklists = $db->query("
                SELECT
                    c.checklist_id,
                    c.asset_id,
                    c.control_number,
                    c.inspection_date,
                    c.computer_property_number,
                    a.property_number,
                    a.serial_number,
                    cat.category_name,
                    ht.hardware_type,
                    s.submitted_file,
                    s.submitted_date,
                    CASE
                        WHEN s.submission_id IS NOT NULL THEN 1
                        ELSE 0
                    END as is_submitted
                FROM tblcpm_checklist c
                LEFT JOIN tblict_assets a ON a.asset_id = c.asset_id
                LEFT JOIN tblcategory cat ON cat.cat_id = a.category_id
                LEFT JOIN tblhardware_type ht ON ht.hardware_id = a.hardware_id
                LEFT JOIN tblcpm_submissions s ON s.checklist_id = c.checklist_id
                WHERE c.end_user_id = ?
                ORDER BY c.inspection_date DESC, c.checklist_id DESC
            ", [$userId])->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'checklists' => $checklists
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getPendingCpmChecklists: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load checklists: ' . $e->getMessage()
            ]);
        }
    }

    public function submitCpmChecklist()
    {
        try {
            $submissionModel = new \App\Models\CpmSubmissionModel();
            $cpmModel = new \App\Models\CpmModel();

            $checklistId = $this->request->getPost('checklist_id');
            $userId = session()->get('user_id');

            if (empty($checklistId)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Checklist ID is required'
                ]);
            }

            // Verify the checklist belongs to this user
            $checklist = $cpmModel->where('checklist_id', $checklistId)
                                  ->where('end_user_id', $userId)
                                  ->first();

            if (!$checklist) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Checklist not found or access denied'
                ]);
            }

            // Check if already submitted
            if ($submissionModel->isChecklistSubmitted($checklistId)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This checklist has already been submitted'
                ]);
            }

            // Handle file upload
            $file = $this->request->getFile('checklist_file');
            $fileName = null;

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $fileName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads/cpm_submissions', $fileName);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Valid PDF file is required'
                ]);
            }

            // Handle signature upload
            $signatureFileName = null;
            $signatureData = $this->request->getPost('signature');

            if (!empty($signatureData)) {
                // Extract base64 image data
                if (preg_match('/^data:image\/(\w+);base64,/', $signatureData, $type)) {
                    $signatureData = substr($signatureData, strpos($signatureData, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, gif

                    $signatureData = base64_decode($signatureData);

                    if ($signatureData !== false) {
                        $signatureFileName = 'signature_' . $checklistId . '_' . time() . '.' . $type;
                        file_put_contents(WRITEPATH . 'uploads/cpm_submissions/' . $signatureFileName, $signatureData);
                    }
                }
            }

            // Create submission record
            $submissionData = [
                'checklist_id' => $checklistId,
                'end_user_id' => $userId,
                'asset_id' => $checklist['asset_id'],
                'submitted_file' => $fileName,
                'signature_file' => $signatureFileName,
                'submitted_date' => date('Y-m-d H:i:s'),
                'remarks' => $this->request->getPost('remarks') ?: null
            ];

            if ($submissionModel->insert($submissionData)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Checklist submitted successfully'
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to submit checklist'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in submitCpmChecklist: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to submit checklist: ' . $e->getMessage()
            ]);
        }
    }

    public function viewCpmChecklist($checklistId)
    {
        try {
            $cpmModel = new \App\Models\CpmModel();
            $userId = session()->get('user_id');

            // Get checklist with asset data
            $checklist = $cpmModel->getChecklistWithAsset($checklistId);

            if (!$checklist) {
                return redirect()->back()->with('error', 'Checklist not found');
            }

            // Verify the checklist belongs to this user
            if ($checklist['end_user_id'] != $userId) {
                return redirect()->back()->with('error', 'Access denied');
            }

            // Get inspector name
            $inspector = $this->userModel->find($checklist['inspected_by']);
            $inspectorName = $inspector ? trim($inspector['firstName'] . ' ' . $inspector['lastName']) : 'N/A';

            // Get end user name
            $endUser = $this->userModel->find($checklist['end_user_id']);
            $endUserName = $endUser ? trim($endUser['firstName'] . ' ' . $endUser['lastName']) : 'N/A';

            // Prepare data for view
            $data = [
                'checklist' => $checklist,
                'inspectorName' => $inspectorName,
                'endUserName' => $endUserName,
                'isPrintMode' => true
            ];

            return view('Employee/CPMChecklist', $data);
        } catch (\Exception $e) {
            log_message('error', 'Error in viewCpmChecklist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to load checklist');
        }
    }

    public function viewSubmittedPdf($checklistId)
    {
        try {
            $submissionModel = new \App\Models\CpmSubmissionModel();
            $userId = session()->get('user_id');

            // Get submission
            $submission = $submissionModel->where('checklist_id', $checklistId)
                                         ->where('end_user_id', $userId)
                                         ->first();

            if (!$submission) {
                return redirect()->back()->with('error', 'Submission not found or access denied');
            }

            $filePath = WRITEPATH . 'uploads/cpm_submissions/' . $submission['submitted_file'];

            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'File not found');
            }

            // Set headers to display PDF in browser
            return $this->response
                        ->setHeader('Content-Type', 'application/pdf')
                        ->setHeader('Content-Disposition', 'inline; filename="' . $submission['submitted_file'] . '"')
                        ->setBody(file_get_contents($filePath));

        } catch (\Exception $e) {
            log_message('error', 'Error in viewSubmittedPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to view PDF');
        }
    }
}