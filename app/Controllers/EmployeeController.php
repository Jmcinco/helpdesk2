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

        return view('EmployeeDashboard', ['employees' => $employees]);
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
                                        acceptedBy.role as accepted_role')
                              ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                              ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                              ->where('tbl_ticket.ticket_id', $ticketId)
                              ->where('tbl_ticket.user_id', $userId) // Ensure employee can only view their own tickets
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
}