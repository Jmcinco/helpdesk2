<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\TicketModel;
use App\Models\CategoryModel;
use App\Models\ICTAssetsModel;
use App\Models\CpmModel;
use App\Models\CpmSubmissionModel;
use App\Models\KnowledgeBaseModel;
use App\Models\NotificationModel;
use App\Models\ClientFeedbackModel;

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

    // -----------------------------------------------------------------------
    // Helper: sync session with latest user data
    // -----------------------------------------------------------------------

    private function syncUserSession(): void
    {
        $user = $this->userModel->getUserWithDivision(session()->get('user_id'));

        if ($user) {
            $fullName        = trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? ''));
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

    // -----------------------------------------------------------------------
    // Dashboard
    // -----------------------------------------------------------------------

    public function employeeDashboard()
    {
        $userId      = session()->get('user_id');
        $assetModel  = new ICTAssetsModel();
        $ticketModel = new TicketModel();

        $this->syncUserSession();

        $assets         = $assetModel->getAssetsByUser($userId);
        $openTickets    = $ticketModel->countByUserAndStatus($userId, 'OPEN');
        $ongoingTickets = $ticketModel->countByUserAndStatus($userId, 'ON-GOING');
        $closedTickets  = $ticketModel->countByUserAndStatus($userId, 'CLOSED');

        return view('EmployeeDashboard', [
            'assets'         => $assets,
            'totalAssets'    => count($assets),
            'openTickets'    => $openTickets,
            'ongoingTickets' => $ongoingTickets,
            'closedTickets'  => $closedTickets,
        ]);
    }

    // -----------------------------------------------------------------------
    // Knowledge Base
    // -----------------------------------------------------------------------

    public function knowledgeBasedDashboard()
    {
        $this->syncUserSession();

        $employees = $this->userModel->getUsersByRoleCategory('Employee');

        return view('Employee/KnowledgeBasedDashboard', ['employees' => $employees]);
    }

    public function getPublishedKnowledgeBase()
    {
        try {
            $knowledgeBaseModel = new KnowledgeBaseModel();
            $articles           = $knowledgeBaseModel->getPublishedArticlesWithSubjects();

            return $this->response->setJSON([
                'success'  => true,
                'articles' => $articles,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getPublishedKnowledgeBase: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load knowledge base articles',
                'error'   => $e->getMessage(),
            ]);
        }
    }

    // -----------------------------------------------------------------------
    // Tickets
    // -----------------------------------------------------------------------

    public function createTicket()
    {
        $this->syncUserSession();

        // Also set positionName which is only needed on this page
        $user = $this->userModel->getUserWithDivision(session()->get('user_id'));
        if ($user) {
            session()->set('positionName', $user['positionName'] ?? 'N/A');
        }

        $employees     = $this->userModel->getUsersByRoleCategory('Employee');
        $categoryModel = new CategoryModel();
        $categories    = $categoryModel->findAll();

        return view('Employee/CreateTicket', [
            'employees'  => $employees,
            'categories' => $categories,
        ]);
    }

    public function searchAsset()
    {
        $searchValue      = $this->request->getGet('search_value');
        $selectedCategory = $this->request->getGet('selected_category');

        if (empty($searchValue)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Property number or serial number is required',
            ]);
        }

        $assetModel    = new ICTAssetsModel();
        $categoryModel = new CategoryModel();
        $userId        = session()->get('user_id');

        $user = $this->userModel->find($userId);
        if (!$user || empty($user['div_id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User division not found. Please contact administrator.',
            ]);
        }

        $asset = $assetModel->searchAssetByDivision(trim($searchValue), $user['div_id']);

        if (!$asset) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Asset not found in your division. Assets can only be searched within your division.',
            ]);
        }

        $categoryName = '';
        if (!empty($asset['category_id'])) {
            $category     = $categoryModel->find($asset['category_id']);
            $categoryName = $category ? $category['category_name'] : '';
        }

        if (!empty($selectedCategory) && !empty($categoryName)) {
            if (strtoupper($categoryName) !== strtoupper($selectedCategory)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "Asset found but belongs to '{$categoryName}', not '{$selectedCategory}'. Please select the correct category or enter details manually.",
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => [
                'asset_id'        => $asset['asset_id'],
                'category_name'   => $categoryName,
                'property_number' => $asset['property_number'],
                'serial_number'   => $asset['serial_number'] ?? null,
            ],
            'search_type' => $asset['search_type'] ?? 'property',
        ]);
    }

    public function submitTicket()
    {
        $ticketModel   = new TicketModel();
        $categoryModel = new CategoryModel();
        $assetModel    = new ICTAssetsModel();

        $requestorName      = $this->request->getPost('requestorName');
        $position           = $this->request->getPost('position');
        $division           = $this->request->getPost('division');
        $categoryName       = $this->request->getPost('category');
        $categoryDetails    = $this->request->getPost('categoryDetails');
        $problemDescription = $this->request->getPost('problemDescription');
        $propertyNumber     = $this->request->getPost('propertyNumber');

        if (empty($requestorName) || empty($categoryName) || empty($categoryDetails) || empty($problemDescription)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'All required fields must be filled',
            ]);
        }

        $category = $categoryModel->where('category_name', $categoryName)->first();
        if (!$category) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid category',
            ]);
        }

        $assetId             = null;
        $finalPropertyNumber = null;

        if (!empty($propertyNumber)) {
            $asset = $assetModel->where('property_number', trim($propertyNumber))->first();
            if ($asset) {
                $assetId             = $asset['asset_id'];
                $finalPropertyNumber = $asset['property_number'];
            }
        }

        $ticketData = [
            'user_id'            => session()->get('user_id'),
            'requestor_name'     => $requestorName,
            'position'           => $position,
            'division'           => $division,
            'cat_id'             => $category['cat_id'],
            'asset_id'           => $assetId,
            'property_number'    => $finalPropertyNumber,
            'category_details'   => $categoryDetails,
            'problem_description'=> $problemDescription,
            'status'             => 'OPEN',
        ];

        if ($ticketModel->insert($ticketData)) {
            $ticketId            = $ticketModel->getInsertID();
            $notificationModel   = new NotificationModel();
            $technicalRoles      = ['SDT', 'SDTH', 'DMT', 'DMTH', 'NMT', 'NMTH'];
            $technicalUsers      = $this->userModel->whereIn('role', $technicalRoles)->findAll();

            $ticketYear         = date('Y');
            $ticketIdFormatted  = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);
            $employeeName       = session()->get('name');
            $message            = "New ticket {$ticketIdFormatted} created by {$employeeName}";

            foreach ($technicalUsers as $techUser) {
                $notificationModel->createNotification($techUser['user_id'], $ticketId, $message);
            }

            $userId           = session()->get('user_id');
            $auditDescription = "Employee {$employeeName} created ticket {$ticketIdFormatted} - Category: {$categoryName}, Problem: " . substr($problemDescription, 0, 100);

            log_audit($userId, 'TICKET_CREATE', $auditDescription, [
                'ticket_id' => $ticketId,
                'new_data'  => [
                    'ticket_id'          => $ticketIdFormatted,
                    'requestor_name'     => $requestorName,
                    'category'           => $categoryName,
                    'category_details'   => $categoryDetails,
                    'problem_description'=> $problemDescription,
                    'property_number'    => $finalPropertyNumber,
                    'status'             => 'OPEN',
                ],
            ]);

            return $this->response->setJSON([
                'success'   => true,
                'message'   => 'Ticket created successfully',
                'ticket_id' => $ticketId,
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to create ticket',
        ]);
    }

    public function getMyTickets()
    {
        $ticketModel        = new TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $userId             = session()->get('user_id');

        $tickets = $ticketModel->getTicketsByUser($userId);

        foreach ($tickets as &$ticket) {
            $resolution = $ticketSupportModel->where('ticket_id', $ticket['ticket_id'])->first();

            if ($resolution) {
                if (empty($ticket['status'])) {
                    $ticket['status'] = 'RESOLVED';
                }
            } elseif (!empty($ticket['accepted_by'])) {
                if (empty($ticket['status'])) {
                    $ticket['status'] = 'ON-GOING';
                }
            } else {
                if (empty($ticket['status'])) {
                    $ticket['status'] = 'OPEN';
                }
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets,
        ]);
    }

    public function getTicketDetails($ticketId)
    {
        $ticketModel        = new TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $userId             = session()->get('user_id');

        $ticket = $ticketModel->getTicketWithDetails($ticketId);

        if (!$ticket || $ticket['user_id'] != $userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found or access denied',
            ]);
        }

        $resolution = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        return $this->response->setJSON([
            'success'    => true,
            'ticket'     => $ticket,
            'resolution' => $resolution,
        ]);
    }

    public function printTSRForm($ticketId)
    {
        $ticketModel        = new TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $userId             = session()->get('user_id');
        
        $ticket = $ticketModel->getTicketWithDetails($ticketId);
        if (!$ticket || $ticket['user_id'] != $userId)
            {
                return redirect()->back()->with('error', 'Ticket not found or access denied');
            }

        $resolution = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        if (!$resolution) {
            return redirect()->back()->with('error', 'Resolution not found for this ticket');
        }

        $ticketYear        = date('Y', strtotime($ticket['date_reported']));
        $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticket['ticket_id'], 6, '0', STR_PAD_LEFT);

        $acceptedByName = ($ticket['accepted_firstName'] && $ticket['accepted_lastName'])
            ? $ticket['accepted_lastName'] . ', ' . $ticket['accepted_firstName']
            : 'N/A';

        $dateReported = $ticket['date_reported']
            ? date('F d, Y h:i A', strtotime($ticket['date_reported']))
            : 'N/A';

        $dateResolved = $resolution['datetime_resolved']
            ? date('F d, Y h:i A', strtotime($resolution['datetime_resolved']))
            : 'N/A';

        return view('Employee/TSRForm-ClientPrint', [
            'ticket'            => $ticket,
            'resolution'        => $resolution,
            'ticketIdFormatted' => $ticketIdFormatted,
            'dateReported'      => $dateReported,
            'dateResolved'      => $dateResolved,
            'acceptedByName'    => $acceptedByName,
            'categoryShade'     => $this->getCategoryShade($ticket['category_name']),
            'sourceShade'       => $this->getSourceShade($resolution['source_of_request']),
        ]);
    }

    // Notifications

    public function getNotifications()
    {
        $notificationModel = new NotificationModel();
        $userId            = session()->get('user_id');

        return $this->response->setJSON([
            'success'        => true,
            'notifications'  => $notificationModel->getUnreadNotifications($userId),
            'unread_count'   => $notificationModel->getUnreadCount($userId),
        ]);
    }

    public function markNotificationRead($notificationId)
    {
        $notificationModel = new NotificationModel();

        if ($notificationModel->markAsRead($notificationId)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Notification marked as read']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to mark notification as read']);
    }

    public function markAllNotificationsRead()
    {
        $notificationModel = new NotificationModel();
        $userId            = session()->get('user_id');

        if ($notificationModel->markAllAsRead($userId)) {
            return $this->response->setJSON(['success' => true, 'message' => 'All notifications marked as read']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to mark notifications as read']);
    }

    // Client Feedback

    public function clientFeedback()
    {
        $this->syncUserSession();
        return view('Employee/ClientFeedback');
    }

    public function getClosedTickets()
    {
        $ticketModel   = new TicketModel();
        $feedbackModel = new ClientFeedbackModel();
        $userId        = session()->get('user_id');

        $tickets = $ticketModel->getClosedTicketsByUser($userId);

        foreach ($tickets as &$ticket) {
            $feedback              = $feedbackModel->where('ticket_id', $ticket['ticket_id'])->first();
            $ticket['has_feedback'] = $feedback ? true : false;

            $ticket['accepted_name'] = ($ticket['accepted_firstName'] && $ticket['accepted_lastName'])
                ? $ticket['accepted_firstName'] . ' ' . $ticket['accepted_lastName']
                : 'N/A';
        }

        return $this->response->setJSON([
            'success' => true,
            'tickets' => $tickets,
        ]);
    }

    public function submitFeedback()
    {
        $feedbackModel = new ClientFeedbackModel();
        $ticketModel   = new TicketModel();

        $json = $this->request->getJSON(true);

        if (!$json) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request data']);
        }

        $userId   = session()->get('user_id');
        $ticketId = $json['ticket_id'] ?? null;

        $ticket = $ticketModel->where('ticket_id', $ticketId)
                              ->where('user_id', $userId)
                              ->where('status', 'CLOSED')
                              ->first();

        if (!$ticket) {
            return $this->response->setJSON(['success' => false, 'message' => 'Ticket not found or not eligible for feedback']);
        }

        $existingFeedback = $feedbackModel->where('ticket_id', $ticketId)->first();
        if ($existingFeedback) {
            return $this->response->setJSON(['success' => false, 'message' => 'Feedback already submitted for this ticket']);
        }

        $feedbackData = [
            'ticket_id'        => $ticketId,
            'client_type'      => $json['client_type'] ?? null,
            'gender'           => $json['gender'] ?? null,
            'age_range'        => $json['age_range'] ?? null,
            'pia_office'       => $json['pia_office'] ?? null,
            'transaction_date' => $json['transaction_date'] ?? null,
            'service_availed'  => $json['service_availed'] ?? null,
            'cc1'              => $json['cc1'] ?? null,
            'cc2'              => $json['cc2'] ?? null,
            'cc3'              => $json['cc3'] ?? null,
            'sqd0'             => $json['sqd0'] ?? null,
            'sqd1'             => $json['sqd1'] ?? null,
            'sqd2'             => $json['sqd2'] ?? null,
            'sqd3'             => $json['sqd3'] ?? null,
            'sqd4'             => $json['sqd4'] ?? null,
            'sqd5'             => $json['sqd5'] ?? null,
            'sqd6'             => $json['sqd6'] ?? null,
            'sqd7'             => $json['sqd7'] ?? null,
            'sqd8'             => $json['sqd8'] ?? null,
            'pia1'             => $json['pia1'] ?? null,
            'pia2'             => $json['pia2'] ?? null,
            'pia3'             => $json['pia3'] ?? null,
        ];

        if ($feedbackModel->insert($feedbackData)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Feedback submitted successfully']);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to submit feedback',
            'errors'  => $feedbackModel->errors(),
        ]);
    }

    public function getFeedback($ticketId)
    {
        $feedbackModel = new ClientFeedbackModel();
        $ticketModel   = new TicketModel();
        $userId        = session()->get('user_id');

        $ticket = $ticketModel->where('ticket_id', $ticketId)
                              ->where('user_id', $userId)
                              ->first();

        if (!$ticket) {
            return $this->response->setJSON(['success' => false, 'message' => 'Ticket not found or access denied']);
        }

        $feedback = $feedbackModel->where('ticket_id', $ticketId)->first();

        if ($feedback) {
            return $this->response->setJSON(['success' => true, 'feedback' => $feedback]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'No feedback found for this ticket']);
    }

    public function printFeedback($ticketId)
    {
        $feedbackModel = new ClientFeedbackModel();
        $ticketModel   = new TicketModel();
        $userId        = session()->get('user_id');

        $ticket = $ticketModel->where('ticket_id', $ticketId)
                              ->where('user_id', $userId)
                              ->first();

        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found or access denied');
        }

        $feedback = $feedbackModel->where('ticket_id', $ticketId)->first();

        if (!$feedback) {
            return redirect()->back()->with('error', 'No feedback found for this ticket');
        }

        return view('Employee/CSMFormPrint', [
            'feedback' => $feedback,
            'ticket'   => $ticket,
        ]);
    }

    //CPM Checklist
    public function cpmSubmission()
    {
        $this->syncUserSession();
        return view('Employee/CPMChecklistSubmission');
    }

    public function getPendingCpmChecklists()
    {
        try {
            $cpmModel = new CpmModel();
            $userId   = session()->get('user_id');

            return $this->response->setJSON([
                'success'    => true,
                'checklists' => $cpmModel->getPendingChecklistsByUser($userId),
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getPendingCpmChecklists: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load checklists: ' . $e->getMessage(),
            ]);
        }
    }

    public function submitCpmChecklist()
    {
        try {
            $submissionModel = new CpmSubmissionModel();
            $cpmModel        = new CpmModel();
            $assetModel      = new ICTAssetsModel();

            $checklistId = $this->request->getPost('checklist_id');
            $userId      = session()->GET('user_id');

            if (empty($checklistId)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Checklist ID is required']);
            }

            $checklist = $cpmModel->where('checklist_id', $checklistId)
                                  ->where('end_user_id', $userId)
                                  ->first();

            if (!$checklist) {
                return $this->response->setJSON(['success' => false, 'message' => 'Checklist not found or access denied']);
            }

            if ($submissionModel->isChecklistSubmitted($checklistId)) {
                return $this->response->setJSON(['success' => false, 'message' => 'This checklist has already been submitted']);
            }

            $file     = $this->request->getFile('checklist_file');
            $fileName = null;

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $fileName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads/cpm_submissions', $fileName);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Valid PDF file is required']);
            }

            $signatureFileName = null;
            $signatureData     = $this->request->getPost('signature');

            if (!empty($signatureData)) {
                if (preg_match('/^data:image\/(\w+);base64,/', $signatureData, $type)) {
                    $signatureData = substr($signatureData, strpos($signatureData, ',') + 1);
                    $type          = strtolower($type[1]);
                    $signatureData = base64_decode($signatureData);

                    if ($signatureData !== false) {
                        $signatureFileName = 'signature_' . $checklistId . '_' . time() . '.' . $type;
                        file_put_contents(WRITEPATH . 'uploads/cpm_submissions/' . $signatureFileName, $signatureData);
                    }
                }
            }

            $submissionData = [
                'checklist_id'   => $checklistId,
                'end_user_id'    => $userId,
                'asset_id'       => $checklist['asset_id'],
                'submitted_file' => $fileName,
                'signature_file' => $signatureFileName,
                'submitted_date' => date('Y-m-d H:i:s'),
                'remarks'        => $this->request->getPost('remarks') ?: null,
            ];

            if ($submissionModel->insert($submissionData)) {
                $asset          = $assetModel->find($checklist['asset_id']);
                $propertyNumber = $asset['property_number'] ?? 'N/A';
                $employeeName   = session()->get('name');
                $remarks        = $this->request->getPost('remarks') ?: 'No remarks';

                log_audit($userId, 'CPM_SUBMIT',
                    "Employee {$employeeName} submitted CPM Checklist (ID: {$checklistId}) for Property #: {$propertyNumber}",
                    [
                        'checklist_id' => $checklistId,
                        'asset_id'     => $checklist['asset_id'],
                        'new_data'     => [
                            'control_number'  => $checklist['control_number'],
                            'property_number' => $propertyNumber,
                            'submitted_by'    => $employeeName,
                            'submitted_date'  => $submissionData['submitted_date'],
                            'remarks'         => substr($remarks, 0, 200),
                        ],
                    ]
                );

                return $this->response->setJSON(['success' => true, 'message' => 'Checklist submitted successfully']);
            }

            return $this->response->setJSON(['success' => false, 'message' => 'Failed to submit checklist']);

        } catch (\Exception $e) {
            log_message('error', 'Error in submitCpmChecklist: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to submit checklist: ' . $e->getMessage(),
            ]);
        }
    }

    public function viewCpmChecklist($checklistId)
    {
        try {
            $cpmModel = new CpmModel();
            $userId   = session()->GET('user_id');

            $checklist = $cpmModel->getChecklistWithAsset($checklistId);

            if (!$checklist) {
                return redirect()->back()->with('error', 'Checklist not found');
            }

            if ($checklist['end_user_id'] != $userId) {
                return redirect()->back()->with('error', 'Access denied');
            }

            $inspector   = $this->userModel->find($checklist['inspected_by']);
            $endUser     = $this->userModel->find($checklist['end_user_id']);

            return view('Employee/CPMChecklist', [
                'checklist'     => $checklist,
                'inspectorName' => $inspector ? trim($inspector['firstName'] . ' ' . $inspector['lastName']) : 'N/A',
                'endUserName'   => $endUser ? trim($endUser['firstName'] . ' ' . $endUser['lastName']) : 'N/A',
                'isPrintMode'   => true,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in viewCpmChecklist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to load checklist');
        }
    }

    public function downloadCpmChecklist($checklistId)
    {
        try {
            $cpmModel = new CpmModel();
            $userId   = session()->GET('user_id');

            $checklist = $cpmModel->getChecklistWithAsset($checklistId);

            if (!$checklist || $checklist['end_user_id'] != $userId) {
                return redirect()->back()->with('error', 'Access denied');
            }

            $inspector = $this->userModel->find($checklist['inspected_by']);
            $endUser   = $this->userModel->find($checklist['end_user_id']);

            return view('Employee/CPMChecklist', [
                'checklist'     => $checklist,
                'inspectorName' => $inspector ? trim($inspector['firstName'] . ' ' . $inspector['lastName']) : 'N/A',
                'endUserName'   => $endUser ? trim($endUser['firstName'] . ' ' . $endUser['lastName']) : 'N/A',
                'isPrintMode'   => true,
                'autoprint'     => true,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in downloadCpmChecklist: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to download checklist');
        }
    }

    public function viewSubmittedPdf($checklistId)
    {
        try {
            $submissionModel = new CpmSubmissionModel();
            $userId          = session()->GET('user_id');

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

            return $this->response
                        ->setHeader('Content-Type', 'application/pdf')
                        ->setHeader('Content-Disposition', 'inline; filename="' . $submission['submitted_file'] . '"')
                        ->setBody(file_get_contents($filePath));

        } catch (\Exception $e) {
            log_message('error', 'Error in viewSubmittedPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to view PDF');
        }
    }

    public function viewTechnicalSignedPdf($checklistId)
    {
        try {
            $cpmModel = new CpmModel();
            $userId   = session()->get('user_id');

            $checklist = $cpmModel->where('checklist_id', $checklistId)
                                  ->where('end_user_id', $userId)
                                  ->first();

            if (!$checklist) {
                return redirect()->back()->with('error', 'Checklist not found or access denied');
            }

            if (empty($checklist['technical_signed_file'])) {
                return redirect()->back()->with('error', 'Technical signed PDF not found');
            }

            $filePath = WRITEPATH . 'uploads/cpm_technical_signed/' . $checklist['technical_signed_file'];

            if (!file_exists($filePath)) {
                return redirect()->back()->with('error', 'File not found');
            }

            return $this->response
                        ->setHeader('Content-Type', 'application/pdf')
                        ->setHeader('Content-Disposition', 'attachment; filename="signed_checklist_' . $checklistId . '.pdf"')
                        ->setBody(file_get_contents($filePath));

        } catch (\Exception $e) {
            log_message('error', 'Error in viewTechnicalSignedPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to view PDF');
        }
    }

    private function getCategoryShade($categoryName): array
    {
        $categories = [
            'HARDWARE'             => '',
            'SOFTWARE'             => '',
            'NETWORK / CONNECTIVITY' => '',
            'PRINTERS'             => '',
            'APPLICATION SYSTEM'   => '',
            'OTHERS'               => '',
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

    private function getSourceShade($source): array
    {
        $sources = [
            'Walk-in'   => '',
            'Call'      => '',
            'Email'     => '',
            'Messaging' => '',
            'System'    => '',
        ];

        $sourceMap = [
            'Walk-in'    => 'Walk-in',
            'Phone Call' => 'Call',
            'Email'      => 'Email',
            'Messaging'  => 'Messaging',
            'System'     => 'System',
        ];

        $matchedSource            = $sourceMap[$source] ?? 'System';
        $sources[$matchedSource]  = 'background-color: black;';

        return $sources;
    }
}