<?= $this->extend('Layouts/Admin/UserManagement-Layout') ?>

<?= $this->section('content') ?>

<style>
    .page-header {
        background: #fff;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .stats-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }

    .stats-card .icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }

    .stats-card.total .icon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .stats-card.employees .icon {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .stats-card.technical .icon {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .stats-card.admins .icon {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }

    .stats-card h3 {
        font-size: 2rem;
        font-weight: 700;
        margin: 0.5rem 0;
        color: #333;
    }

    .stats-card p {
        color: #666;
        margin: 0;
        font-size: 0.95rem;
    }

    .users-table-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .table-header h5 {
        margin: 0;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .search-filter-group {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .search-box {
        position: relative;
        min-width: 250px;
    }

    .search-box input {
        padding-left: 2.5rem;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }

    .users-table {
        width: 100%;
        margin-bottom: 1rem;
    }

    .users-table thead {
        background: #f8f9fa;
    }

    .users-table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #666;
        padding: 1rem;
        border: none;
    }

    .users-table td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .users-table tbody tr:hover {
        background: #f8f9fa;
    }

    .badge-role {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-cmt {
    background: #fff3e0;
    color: #e65100;
}

    .badge-employee {
        background: #e3f2fd;
        color: #1976d2;
    }

    .badge-technical {
        background: #f3e5f5;
        color: #7b1fa2;
    }

    .badge-admin {
        background: #e8f5e9;
        color: #388e3c;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pagination-info {
        color: #666;
        font-size: 0.9rem;
    }

    .pagination {
        margin: 0;
    }

    .page-link {
        color: #333;
        border: 1px solid #dee2e6;
        padding: 0.5rem 0.75rem;
    }

    .page-link:hover {
        background: #f8f9fa;
        color: #333;
    }

    .page-item.active .page-link {
        background: #333;
        border-color: #333;
        color: white;
    }

    /* Modal Styles */
    .modal-header {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }

    .modal-title {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #333;
        box-shadow: 0 0 0 0.2rem rgba(51, 51, 51, 0.15);
    }

    .required::after {
        content: " *";
        color: #dc3545;
    }

    .user-detail-row {
        display: flex;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .user-detail-row:last-child {
        border-bottom: none;
    }

    .user-detail-label {
        font-weight: 600;
        color: #666;
        width: 150px;
        flex-shrink: 0;
    }

    .user-detail-value {
        color: #333;
        flex: 1;
    }

    .btn-dark {
        background: #333;
        border-color: #333;
    }

    .btn-dark:hover {
        background: #222;
        border-color: #222;
    }
</style>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2><i class="bx bx-user-circle"></i> User Management</h2>
                <p class="text-muted mb-0">Manage system users, roles, and permissions.</p>
            </div>
            <button class="btn btn-dark" onclick="openAddUserModal()">
                <i class="bx bx-plus-circle"></i> Add New User
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="stats-card total">
                <div class="icon">
                    <i class="bx bx-group"></i>
                </div>
                <h3 id="totalUsersCount">0</h3>
                <p>Total Users</p>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stats-card employees">
                <div class="icon">
                    <i class="bx bx-user"></i>
                </div>
                <h3 id="employeesCount">0</h3>
                <p>Employees</p>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stats-card technical">
                <div class="icon">
                    <i class="bx bx-code-alt"></i>
                </div>
                <h3 id="technicalCount">0</h3>
                <p>Technical Staff</p>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stats-card admins">
                <div class="icon">
                    <i class="bx bx-shield"></i>
                </div>
                <h3 id="adminsCount">0</h3>
                <p>Administrators</p>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="users-table-card">
        <div class="table-header">
            <h5><i class="bx bx-list-ul"></i> Users List</h5>
            <div class="search-filter-group">
                <div class="search-box">
                    <i class="bx bx-search"></i>
                    <input type="text" class="form-control" id="searchInput" placeholder="Search users...">
                </div>
                <select class="form-select" id="roleFilter" style="width: auto;">
                    <option value="">All Roles</option>
                    <option value="E">Employee</option>
                    <option value="NMT">Network Management Team</option>
                    <option value="SDT">Software Development Team</option>
                    <option value="DMT">Data Management Team</option>
                    <option value="NMTH">Network Management Head</option>
                    <option value="SDTH">Software Development Head</option>
                    <option value="DMTH">Data Management Head</option>
                    <option value="A">Administrator</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAME</th>
                        <th>EMAIL</th>
                        <th>ROLE</th>
                        <th>DIVISION</th>
                        <th>POSITION</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <tr>
                        <td colspan="7" class="text-center text-muted">Loading users...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing <span id="showingStart">0</span> to <span id="showingEnd">0</span> of <span id="totalUsers">0</span> users
            </div>
            <nav>
                <ul class="pagination" id="paginationControls">
                    <!-- Pagination buttons will be inserted here -->
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">
                    <i class="bx bx-user-plus"></i> Add New User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addUserForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="addFirstName" class="form-label required">First Name</label>
                            <input type="text" class="form-control" id="addFirstName" required>
                        </div>
                        <div class="col-md-4">
                            <label for="addLastName" class="form-label required">Last Name</label>
                            <input type="text" class="form-control" id="addLastName" required>
                        </div>
                        <div class="col-md-4">
                            <label for="addMiddleInitial" class="form-label">Middle Initial</label>
                            <input type="text" class="form-control" id="addMiddleInitial" maxlength="1">
                        </div>
                        <div class="col-md-6">
                            <label for="addEmail" class="form-label required">Email Address</label>
                            <input type="email" class="form-control" id="addEmail" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addRole" class="form-label required">Role</label>
                            <select class="form-select" id="addRole" required>
                                <option value="">Select Role</option>
                                <option value="E">Employee</option>
                                <option value="NMT">Network Management Team</option>
                                <option value="SDT">Software Development Team</option>
                                <option value="CMT2">Computer Maintenance Technologist II</option>
                                <option value="DMT">Data Management Team</option>
                                <option value="NMTH">Network Management Head</option>
                                <option value="SDTH">Software Development Head</option>
                                <option value="DMTH">Data Management Head</option>
                                <option value="A">Administrator</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addDivision" class="form-label">Division</label>
                            <select class="form-select" id="addDivision">
                                <option value="">Select Division</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addPosition" class="form-label">Position</label>
                            <select class="form-select" id="addPosition">
                                <option value="">Select Position</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addPassword" class="form-label required">Password</label>
                            <input type="password" class="form-control" id="addPassword" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addConfirmPassword" class="form-label required">Confirm Password</label>
                            <input type="password" class="form-control" id="addConfirmPassword" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-dark" onclick="saveNewUser()">
                    <i class="bx bx-save"></i> Save User
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View User Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewUserModalLabel">
                    <i class="bx bx-user"></i> User Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="viewUserContent">
                    <!-- User details will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-dark" onclick="openEditFromView()">
                    <i class="bx bx-edit"></i> Edit User
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">
                    <i class="bx bx-edit"></i> Edit User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" id="editUserId">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="editFirstName" class="form-label required">First Name</label>
                            <input type="text" class="form-control" id="editFirstName" required>
                        </div>
                        <div class="col-md-4">
                            <label for="editLastName" class="form-label required">Last Name</label>
                            <input type="text" class="form-control" id="editLastName" required>
                        </div>
                        <div class="col-md-4">
                            <label for="editMiddleInitial" class="form-label">Middle Initial</label>
                            <input type="text" class="form-control" id="editMiddleInitial" maxlength="1">
                        </div>
                        <div class="col-md-6">
                            <label for="editEmail" class="form-label required">Email Address</label>
                            <input type="email" class="form-control" id="editEmail" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editRole" class="form-label required">Role</label>
                            <select class="form-select" id="editRole" required>
                                <option value="">Select Role</option>
                                <option value="E">Employee</option>
                                <option value="NMT">Network Management Team</option>
                                <option value="CMT2">Computer Maintenance Technologist II</option>
                                <option value="SDT">Software Development Team</option>
                                <option value="DMT">Data Management Team</option>
                                <option value="NMTH">Network Management Head</option>
                                <option value="SDTH">Software Development Head</option>
                                <option value="DMTH">Data Management Head</option>
                                <option value="A">Administrator</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editDivision" class="form-label">Division</label>
                            <select class="form-select" id="editDivision">
                                <option value="">Select Division</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editPosition" class="form-label">Position</label>
                            <select class="form-select" id="editPosition">
                                <option value="">Select Position</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <hr>
                            <p class="text-muted mb-2"><small>Leave password fields empty to keep current password</small></p>
                        </div>
                        <div class="col-md-6">
                            <label for="editPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="editPassword">
                        </div>
                        <div class="col-md-6">
                            <label for="editConfirmPassword" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="editConfirmPassword">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-dark" onclick="saveEditUser()">
                    <i class="bx bx-save"></i> Update User
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>