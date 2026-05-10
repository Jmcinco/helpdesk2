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
                    'checklist_id' => $log['checklist_id'] ?? null,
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
            'ASSET_CREATE' => 'ICT Asset Created',
            'ASSET_UPDATE' => 'ICT Asset Updated',
            'ASSET_DELETE' => 'ICT Asset Deleted',
            'CPM_CREATE' => 'CPM Checklist Created',
            'CPM_SIGN' => 'CPM Checklist Signed',
            'CPM_SUBMIT' => 'CPM Checklist Submitted',
            'USER_CREATE' => 'User Created',
            'USER_UPDATE' => 'User Updated'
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
            'Asset ID',
            'Checklist ID'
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
                $log['asset_id'] ?? '',
                $log['checklist_id'] ?? ''
            ]);
        }

        fclose($output);
        exit;
    }
    
    // Data Management Methods
    public function dataManagement()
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

        return view('Admin/DataManagement');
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
                ->select('a.*, c.category_name, h.hardware_type, u.firstName, u.lastName, u.middleInitial')
                ->join('tblcategory c', 'c.cat_id = a.category_id', 'left')
                ->join('tblhardware_type h', 'h.hardware_id = a.hardware_id', 'left')
                ->join('tbluser u', 'u.user_id = a.end_user', 'left')
                ->where('a.asset_id', $assetId)
                ->get()
                ->getRowArray();

            if (!$asset) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Asset not found',
                ]);
            }

            $customValues = $customValueModel->getCustomValuesByAssetId((int) $assetId);

            return $this->response->setJSON([
                'success' => true,
                'asset' => $asset,
                'custom_values' => $customValues,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getAssetDetails: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load asset details: ' . $e->getMessage(),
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
                'fields' => $fields,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getAssetCustomFields: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load custom fields'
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
            'lookup_table'        => $fieldType === 'lookup' ? $lookupTable : null,
            'lookup_value_column' => $fieldType === 'lookup'
                ? (trim((string) $this->request->getPost('lookup_value_column')) ?: null)
                : null,
            'lookup_label_column' => $fieldType === 'lookup'
                ? (trim((string) $this->request->getPost('lookup_label_column')) ?: null)
                : null,
            'hardware_type_filter'  => $hardwareTypeFilter,
            'is_required'         => $this->request->getPost('is_required') ? 1 : 0,
            'is_immutable'        => $this->request->getPost('is_immutable') ? 1 : 0,
            'is_active'           => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'          => (int) ($this->request->getPost('sort_order') ?: 0),
        ];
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
            if (empty($data['lookup_table']) || empty($data['lookup_value_column']) || empty($data['lookup_label_column'])) {
                $message = 'Lookup table, value column, and label column are required for lookup fields';
                return false;
            }
        }

        return true;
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

    // ========================
    // DEFAULT FIELDS CONFIG
    // ========================

    public function getDefaultFieldsConfig()
    {
        try {
            $categoryId = $this->request->getGet('category_id');
            $hardwareTypeId = $this->request->getGet('hardware_type_id');

            if (empty($categoryId)) {
                // Clear any output buffers
                while (ob_get_level() > 0) {
                    ob_end_clean();
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Category ID is required',
                ]);
            }

            $configModel = new \App\Models\DefaultFieldConfigModel();
            $configs = $configModel->getConfigsByScope((int)$categoryId, $hardwareTypeId ? (int)$hardwareTypeId : null);

            // Clear any output buffers
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            return $this->response->setJSON([
                'success' => true,
                'configs' => $configs,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getDefaultFieldsConfig: ' . $e->getMessage());

            // Clear any output buffers
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load default field configurations',
            ]);
        }
    }

    public function updateDefaultFieldConfig()
    {
        try {
            $categoryId = $this->request->getPost('category_id');
            $hardwareTypeId = $this->request->getPost('hardware_type_id');
            $fieldName = $this->request->getPost('field_name');
            $isEnabled = $this->request->getPost('is_enabled') ? 1 : 0;
            $isImmutable = $this->request->getPost('is_immutable') ? 1 : 0;

            if (empty($categoryId) || empty($fieldName)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Category ID and Field name are required',
                ]);
            }

            $configModel = new \App\Models\DefaultFieldConfigModel();

            $data = [
                'is_enabled' => $isEnabled,
                'is_immutable' => $isImmutable,
            ];

            $result = $configModel->updateFieldConfig(
                (int)$categoryId,
                $hardwareTypeId ? (int)$hardwareTypeId : null,
                $fieldName,
                $data
            );

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Default field configuration updated successfully',
                ]);
            }

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update default field configuration',
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error in updateDefaultFieldConfig for field ' . ($fieldName ?? 'unknown') . ': ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to update: ' . $e->getMessage(),
            ]);
        }
    }

    // ========================
    // CUSTOM FIELDS
    // ========================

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

            $lookupTable = $field['lookup_table'] ?? '';
            $valueColumn = $field['lookup_value_column'] ?? '';
            $labelColumn = $field['lookup_label_column'] ?? '';

            if (!$lookupTable || !$valueColumn || !$labelColumn) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Lookup configuration is incomplete',
                ]);
            }

            $db = \Config\Database::connect();

            $allowedTables = ['tblcategory', 'tblbrand', 'tbloperating_system', 'tblhardware_type', 'tbluser'];
            if (!in_array($lookupTable, $allowedTables, true)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid lookup table',
                ]);
            }

            $options = $db->table($lookupTable)
                ->select("{$valueColumn} as value, {$labelColumn} as label")
                ->orderBy($labelColumn, 'ASC')
                ->get()
                ->getResultArray();

            return $this->response->setJSON([
                'success' => true,
                'options' => $options,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error in getCustomFieldLookupOptions: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to load lookup options: ' . $e->getMessage(),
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

            $assetsUsingType = $db->table('tblict_assets')
                ->where('hardware_id', $hardwareId)
                ->countAllResults();

            if ($assetsUsingType > 0) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Cannot delete hardware type that is being used by assets'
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

}
