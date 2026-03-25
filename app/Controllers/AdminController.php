<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AuditTrailModel;

class AdminController extends BaseController
{
    protected $userModel;
    protected $auditTrailModel;

    public function __construct()
    {
        if (!session()->get('user_id')) {
            header('Location: ' . base_url('auth/login'));
            exit();
        }

        $userRole = session()->get('role');
        $this->userModel = new UserModel();

        if ($userRole !== 'A') {
            $redirectUrl = $this->userModel->getRedirectUrl($userRole);
            header('Location: ' . base_url($redirectUrl));
            exit();
        }

        $this->auditTrailModel = new AuditTrailModel();
    }

    public function index()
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

        return view('Admin/AuditTrail');
    }

    public function getAuditTrail()
    {
        try {
            $limit = $this->request->getGet('limit') ?? 50;
            $offset = $this->request->getGet('offset') ?? 0;

            $filters = [];

            if ($this->request->getGet('user_id')) {
                $filters['user_id'] = $this->request->getGet('user_id');
            }

            if ($this->request->getGet('action_type')) {
                $filters['action_type'] = $this->request->getGet('action_type');
            }

            if ($this->request->getGet('date_from')) {
                $filters['date_from'] = $this->request->getGet('date_from');
            }

            if ($this->request->getGet('date_to')) {
                $filters['date_to'] = $this->request->getGet('date_to');
            }

            if ($this->request->getGet('ip_address')) {
                $filters['ip_address'] = $this->request->getGet('ip_address');
            }

            if ($this->request->getGet('ticket_id')) {
                $filters['ticket_id'] = $this->request->getGet('ticket_id');
            }

            if ($this->request->getGet('knowledge_id')) {
                $filters['knowledge_id'] = $this->request->getGet('knowledge_id');
            }

            $auditLogs = $this->auditTrailModel->getAuditTrailWithDetails($filters, $limit, $offset);
            $totalCount = $this->auditTrailModel->getAuditTrailCount($filters);

            $formattedLogs = array_map(function($log) {
                return [
                    'audit_id' => $log['audit_id'],
                    'user_id' => $log['user_id'],
                    'user_name' => isset($log['firstName']) && isset($log['lastName'])
                        ? trim($log['lastName'] . ', ' . $log['firstName'] . ' ' . ($log['middleInitial'] ?? ''))
                        : 'N/A',
                    'email' => $log['emailAddress'] ?? 'N/A',
                    'role' => $log['role'] ?? 'N/A',
                    'division_name' => $log['division'] ?? 'N/A',
                    'action_type' => $log['action_type'],
                    'action_description' => $log['action_description'],
                    'ip_address' => $log['ip_address'],
                    'user_agent' => $log['user_agent'] ?? '',
                    'page_url' => $log['page_url'] ?? '',
                    'ticket_id' => $log['ticket_id'] ?? null,
                    'knowledge_id' => $log['knowledge_id'] ?? null,
                    'asset_id' => $log['asset_id'] ?? null,
                    'old_data' => $log['old_data'] ?? null,
                    'new_data' => $log['new_data'] ?? null,
                    'created_at' => $log['created_at']
                ];
            }, $auditLogs);

            return $this->response->setJSON([
                'success' => true,
                'data' => $formattedLogs,
                'total' => $totalCount,
                'limit' => $limit,
                'offset' => $offset
            ]);
        } catch (\Exception $e) {
            log_message('error', 'AdminController::getAuditTrail error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load audit trail data: ' . $e->getMessage()
            ]);
        }
    }


    public function getUsers()
    {
        $users = $this->userModel->select('user_id, firstName, lastName, middleInitial, emailAddress, role')
                                 ->orderBy('lastName', 'ASC')
                                 ->findAll();

        $formattedUsers = array_map(function($user) {
            return [
                'user_id' => $user['user_id'],
                'name' => trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? '')),
                'email' => $user['emailAddress'],
                'role' => $user['role']
            ];
        }, $users);

        return $this->response->setJSON([
            'success' => true,
            'users' => $formattedUsers
        ]);
    }

    public function getAllUsers()
    {
        try {
            $users = $this->userModel->select('tbluser.*, tbldivision.division, tblposition.position')
                                     ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
                                     ->join('tblposition', 'tblposition.pos_id = tbluser.pos_id', 'left')
                                     ->orderBy('tbluser.lastName', 'ASC')
                                     ->findAll();

            $formattedUsers = array_map(function($user) {
                return [
                    'user_id' => (int)$user['user_id'],
                    'name' => trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? '')),
                    'email' => $user['emailAddress'],
                    'role' => $user['role'],
                    'division' => $user['division'] ?? null,
                    'position' => $user['position'] ?? null,
                    'firstName' => $user['firstName'],
                    'lastName' => $user['lastName'],
                    'middleInitial' => $user['middleInitial'] ?? '',
                    'div_id' => $user['div_id'] ?? null,
                    'pos_id' => $user['pos_id'] ?? null
                ];
            }, $users);

            return $this->response->setJSON([
                'success' => true,
                'users' => $formattedUsers
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getAllUsers: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load users'
            ]);
        }
    }

    public function userManagement()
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

        return view('Admin/UserManagement');
    }

    public function getDivisions()
    {
        try {
            $divisionModel = new \App\Models\DivisionModel();
            $divisions = $divisionModel->findAll();

            return $this->response->setJSON([
                'success' => true,
                'divisions' => $divisions
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getDivisions: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load divisions'
            ]);
        }
    }

    public function getPositions()
    {
        try {
            $positionModel = new \App\Models\PositionModel();
            $positions = $positionModel->findAll();

            return $this->response->setJSON([
                'success' => true,
                'positions' => $positions
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getPositions: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load positions'
            ]);
        }
    }

    public function getUserDetails($userId)
    {
        try {
            $user = $this->userModel->find($userId);

            if (!$user) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getUserDetails: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load user details'
            ]);
        }
    }

    public function createUser()
    {
        try {
            $json = $this->request->getJSON(true);

            // Validation
            if (empty($json['firstName']) || empty($json['lastName']) || empty($json['emailAddress']) || empty($json['role']) || empty($json['password'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Please fill in all required fields'
                ]);
            }

            // Check if email already exists
            $existingUser = $this->userModel->where('emailAddress', $json['emailAddress'])->first();
            if ($existingUser) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Email address already exists'
                ]);
            }

            // Hash password
            $hashedPassword = password_hash($json['password'], PASSWORD_DEFAULT);

            // Prepare data
            $userData = [
                'firstName' => $json['firstName'],
                'lastName' => $json['lastName'],
                'middleInitial' => $json['middleInitial'] ?? null,
                'emailAddress' => $json['emailAddress'],
                'role' => $json['role'],
                'div_id' => $json['div_id'] ?? null,
                'pos_id' => $json['pos_id'] ?? null,
                'password' => $hashedPassword
            ];

            // Insert user
            $userId = $this->userModel->insert($userData);

            if ($userId) {
                // Log audit trail
                $auditTrailModel = new \App\Models\AuditTrailModel();
                $auditTrailModel->logAudit(
                    session()->get('user_id'),
                    'USER_CREATE',
                    'Created new user: ' . $json['firstName'] . ' ' . $json['lastName'] . ' (' . $json['emailAddress'] . ')',
                    $this->request->getIPAddress()
                );

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User created successfully',
                    'user_id' => $userId
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create user'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error in createUser: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while creating the user'
            ]);
        }
    }

    public function updateUser()
    {
        try {
            $json = $this->request->getJSON(true);

            // Validation
            if (empty($json['user_id']) || empty($json['firstName']) || empty($json['lastName']) || empty($json['emailAddress']) || empty($json['role'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Please fill in all required fields'
                ]);
            }

            $userId = $json['user_id'];

            // Check if user exists
            $existingUser = $this->userModel->find($userId);
            if (!$existingUser) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }

            // Check if email is being changed and if it already exists
            if ($existingUser['emailAddress'] !== $json['emailAddress']) {
                $emailCheck = $this->userModel->where('emailAddress', $json['emailAddress'])
                                              ->where('user_id !=', $userId)
                                              ->first();
                if ($emailCheck) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Email address already exists'
                    ]);
                }
            }

            // Prepare data
            $userData = [
                'firstName' => $json['firstName'],
                'lastName' => $json['lastName'],
                'middleInitial' => $json['middleInitial'] ?? null,
                'emailAddress' => $json['emailAddress'],
                'role' => $json['role'],
                'div_id' => $json['div_id'] ?? null,
                'pos_id' => $json['pos_id'] ?? null
            ];

            // Update password if provided
            if (!empty($json['password'])) {
                $userData['password'] = password_hash($json['password'], PASSWORD_DEFAULT);
            }

            // Update user
            $success = $this->userModel->update($userId, $userData);

            if ($success) {
                // Log audit trail
                $auditTrailModel = new \App\Models\AuditTrailModel();
                $auditTrailModel->logAudit(
                    session()->get('user_id'),
                    'USER_UPDATE',
                    'Updated user: ' . $json['firstName'] . ' ' . $json['lastName'] . ' (ID: ' . $userId . ')',
                    $this->request->getIPAddress()
                );

                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User updated successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update user'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error in updateUser: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while updating the user'
            ]);
        }
    }



    public function getActionTypes()
    {
        $actionTypes = [
            'PAGE_ACCESS' => 'Page Access',
            'LOGIN' => 'Login',
            'LOGOUT' => 'Logout',
            'TICKET_CREATE' => 'Ticket Created',
            'TICKET_VIEW' => 'Ticket Viewed',
            'TICKET_ACCEPT' => 'Ticket Accepted',
            'TICKET_UPDATE_STATUS' => 'Ticket Status Updated',
            'TICKET_RESOLVE' => 'Ticket Resolved',
            'KB_CREATE' => 'Knowledge Base Created',
            'KB_UPDATE' => 'Knowledge Base Updated',
            'KB_SUBMIT_APPROVAL' => 'KB Submitted for Approval',
            'KB_APPROVE' => 'Knowledge Base Approved',
            'KB_REJECT' => 'Knowledge Base Rejected',
            'KB_PUBLISH' => 'Knowledge Base Published',
            'ASSET_CREATE' => 'Asset Created',
            'ASSET_UPDATE' => 'Asset Updated',
            'ASSET_DELETE' => 'Asset Deleted'
        ];

        return $this->response->setJSON([
            'success' => true,
            'action_types' => $actionTypes
        ]);
    }


    public function exportAuditTrail()
    {
        $filters = [];

        if ($this->request->getGet('user_id')) {
            $filters['user_id'] = $this->request->getGet('user_id');
        }

        if ($this->request->getGet('action_type')) {
            $filters['action_type'] = $this->request->getGet('action_type');
        }

        if ($this->request->getGet('date_from')) {
            $filters['date_from'] = $this->request->getGet('date_from');
        }

        if ($this->request->getGet('date_to')) {
            $filters['date_to'] = $this->request->getGet('date_to');
        }

        if ($this->request->getGet('ip_address')) {
            $filters['ip_address'] = $this->request->getGet('ip_address');
        }

        $auditLogs = $this->auditTrailModel->getAuditTrailWithDetails($filters, 10000, 0);

        $filename = 'audit_trail_' . date('Y-m-d_His') . '.csv';
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            'Audit ID',
            'Date/Time',
            'User Name',
            'Email',
            'Role',
            'Division',
            'Action Type',
            'Description',
            'IP Address',
            'User Agent',
            'Page URL',
            'Ticket ID',
            'Knowledge ID',
            'Asset ID'
        ]);

        foreach ($auditLogs as $log) {
            $userName = isset($log['firstName']) && isset($log['lastName'])
                ? trim($log['lastName'] . ', ' . $log['firstName'] . ' ' . ($log['middleInitial'] ?? ''))
                : 'N/A';

            fputcsv($output, [
                $log['audit_id'],
                $log['created_at'],
                $userName,
                $log['emailAddress'] ?? 'N/A',
                $log['role'] ?? 'N/A',
                $log['division'] ?? 'N/A',
                $log['action_type'],
                $log['action_description'],
                $log['ip_address'],
                $log['user_agent'] ?? '',
                $log['page_url'] ?? '',
                $log['ticket_id'] ?? '',
                $log['knowledge_id'] ?? '',
                $log['asset_id'] ?? ''
            ]);
        }

        fclose($output);
        exit;
    }
}
