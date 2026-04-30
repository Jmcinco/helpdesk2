<script>
let allUsers = [];
let filteredUsers = [];
let currentPage = 1;
const usersPerPage = 10;
let currentViewUserId = null;
let divisions = [];
let positions = [];

document.addEventListener('DOMContentLoaded', function() {
    loadUsers();
    loadDivisions();
    loadPositions();

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
        filterUsers();
    });

    // Role filter
    document.getElementById('roleFilter').addEventListener('change', function() {
        filterUsers();
    });
});

async function loadUsers() {
    try {
        const response = await fetch('<?= base_url('admin/getAllUsers') ?>');
        const data = await response.json();

        if (data.success) {
            allUsers = data.users || [];
            filteredUsers = [...allUsers];
            updateStatistics();
            renderUsers();
        } else {
            showError('Failed to load users');
        }
    } catch (error) {
        console.error('Error loading users:', error);
        showError('An error occurred while loading users');
    }
}

function updateStatistics() {
    const totalUsers = allUsers.length;
    const employees = allUsers.filter(u => u.role === 'E' || u.role === 'DC').length;
    const technical = allUsers.filter(u => ['NMT', 'SDT', 'DMT', 'NMTH', 'SDTH', 'DMTH', 'CMT2'].includes(u.role)).length;
    const admins = allUsers.filter(u => u.role === 'A').length;

    document.getElementById('totalUsersCount').textContent = totalUsers;
    document.getElementById('employeesCount').textContent = employees;
    document.getElementById('technicalCount').textContent = technical;
    document.getElementById('adminsCount').textContent = admins;
}

function filterUsers() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const roleFilter = document.getElementById('roleFilter').value;

    filteredUsers = allUsers.filter(user => {
        const matchesSearch = !searchTerm ||
            user.name.toLowerCase().includes(searchTerm) ||
            user.email.toLowerCase().includes(searchTerm) ||
            (user.division && user.division.toLowerCase().includes(searchTerm)) ||
            (user.position && user.position.toLowerCase().includes(searchTerm));

        const matchesRole = !roleFilter || user.role === roleFilter;

        return matchesSearch && matchesRole;
    });

    currentPage = 1;
    renderUsers();
}

function renderUsers() {
    const tbody = document.getElementById('usersTableBody');

    if (filteredUsers.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No users found</td></tr>';
        updatePaginationInfo(0, 0, 0);
        renderPagination(0);
        return;
    }

    const startIndex = (currentPage - 1) * usersPerPage;
    const endIndex = Math.min(startIndex + usersPerPage, filteredUsers.length);
    const usersToShow = filteredUsers.slice(startIndex, endIndex);

    let html = '';
    usersToShow.forEach(user => {
        const roleInfo = getRoleInfo(user.role);

        html += `
            <tr>
                <td>${user.user_id}</td>
                <td><strong>${escapeHtml(user.name)}</strong></td>
                <td>${escapeHtml(user.email)}</td>
                <td><span class="badge-role ${roleInfo.class}">${roleInfo.label}</span></td>
                <td>${user.division ? escapeHtml(user.division) : 'N/A'}</td>
                <td>${user.position ? escapeHtml(user.position) : 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="viewUser(${user.user_id})" title="View Details">
                        <i class="bx bx-show"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="editUser(${user.user_id})" title="Edit User">
                        <i class="bx bx-edit"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
    updatePaginationInfo(startIndex + 1, endIndex, filteredUsers.length);
    renderPagination(Math.ceil(filteredUsers.length / usersPerPage));
}

function getRoleInfo(role) {
    const roleMap = {
        'E': { label: 'Employee', class: 'badge-employee' },
        'DC': { label: 'Employee', class: 'badge-employee' },
        'CMT2': { label: 'CMT2', class: 'badge-cmt' },
        'NMT': { label: 'NMT', class: 'badge-technical' },
        'SDT': { label: 'SDT', class: 'badge-technical' },
        'DMT': { label: 'DMT', class: 'badge-technical' },
        'NMTH': { label: 'NMT Section Chief', class: 'badge-technical' },
        'SDTH': { label: 'SDT Section Chief', class: 'badge-technical' },
        'DMTH': { label: 'DMT Section Chief', class: 'badge-technical' },
        'A': { label: 'Administrator', class: 'badge-admin' }
    };

    return roleMap[role] || { label: role, class: 'badge-employee' };
}

function updatePaginationInfo(start, end, total) {
    document.getElementById('showingStart').textContent = start;
    document.getElementById('showingEnd').textContent = end;
    document.getElementById('totalUsers').textContent = total;
}

function renderPagination(totalPages) {
    const paginationControls = document.getElementById('paginationControls');

    if (totalPages <= 1) {
        paginationControls.innerHTML = '';
        return;
    }

    let html = '';

    // Previous button
    html += `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${currentPage - 1}); return false;">
                <i class="bx bx-chevron-left"></i>
            </a>
        </li>
    `;

    // Page numbers
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

    if (endPage - startPage < maxVisiblePages - 1) {
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }

    if (startPage > 1) {
        html += `
            <li class="page-item">
                <a class="page-link" href="#" onclick="changePage(1); return false;">1</a>
            </li>
        `;
        if (startPage > 2) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }

    for (let i = startPage; i <= endPage; i++) {
        html += `
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
            </li>
        `;
    }

    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        html += `
            <li class="page-item">
                <a class="page-link" href="#" onclick="changePage(${totalPages}); return false;">${totalPages}</a>
            </li>
        `;
    }

    // Next button
    html += `
        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${currentPage + 1}); return false;">
                <i class="bx bx-chevron-right"></i>
            </a>
        </li>
    `;

    paginationControls.innerHTML = html;
}

function changePage(page) {
    const totalPages = Math.ceil(filteredUsers.length / usersPerPage);
    if (page < 1 || page > totalPages) return;

    currentPage = page;
    renderUsers();

    // Scroll to top of table
    document.querySelector('.users-table-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showError(message) {
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger"><i class="bx bx-error-circle"></i> ${message}</td></tr>`;
}

async function loadDivisions() {
    try {
        const response = await fetch('<?= base_url('admin/getDivisions') ?>');
        const data = await response.json();

        if (data.success) {
            divisions = data.divisions || [];
            populateDivisionDropdowns();
        }
    } catch (error) {
        console.error('Error loading divisions:', error);
    }
}

async function loadPositions() {
    try {
        const response = await fetch('<?= base_url('admin/getPositions') ?>');
        const data = await response.json();

        if (data.success) {
            positions = data.positions || [];
            populatePositionDropdowns();
        }
    } catch (error) {
        console.error('Error loading positions:', error);
    }
}

function populateDivisionDropdowns() {
    const addDivision = document.getElementById('addDivision');
    const editDivision = document.getElementById('editDivision');

    let options = '<option value="">Select Division</option>';
    divisions.forEach(div => {
        options += `<option value="${div.div_id}">${escapeHtml(div.division)}</option>`;
    });

    addDivision.innerHTML = options;
    editDivision.innerHTML = options;
}

function populatePositionDropdowns() {
    const addPosition = document.getElementById('addPosition');
    const editPosition = document.getElementById('editPosition');

    let options = '<option value="">Select Position</option>';
    positions.forEach(pos => {
        options += `<option value="${pos.pos_id}">${escapeHtml(pos.position)}</option>`;
    });

    addPosition.innerHTML = options;
    editPosition.innerHTML = options;
}

function openAddUserModal() {
    // Reset form
    document.getElementById('addUserForm').reset();

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('addUserModal'));
    modal.show();
}

async function saveNewUser() {
    const firstName = document.getElementById('addFirstName').value.trim();
    const lastName = document.getElementById('addLastName').value.trim();
    const middleInitial = document.getElementById('addMiddleInitial').value.trim();
    const email = document.getElementById('addEmail').value.trim();
    const role = document.getElementById('addRole').value;
    const divId = document.getElementById('addDivision').value;
    const posId = document.getElementById('addPosition').value;
    const password = document.getElementById('addPassword').value;
    const confirmPassword = document.getElementById('addConfirmPassword').value;

    // Validation
    if (!firstName || !lastName || !email || !role || !password) {
        alert('Please fill in all required fields');
        return;
    }

    if (password !== confirmPassword) {
        alert('Passwords do not match');
        return;
    }

    if (password.length < 6) {
        alert('Password must be at least 6 characters long');
        return;
    }

    try {
        const response = await fetch('<?= base_url('admin/createUser') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                firstName,
                lastName,
                middleInitial,
                emailAddress: email,
                role,
                div_id: divId || null,
                pos_id: posId || null,
                password
            })
        });

        const data = await response.json();

        if (data.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();

            // Show success message
            alert('User created successfully!');

            // Reload users
            await loadUsers();
        } else {
            alert(data.message || 'Failed to create user');
        }
    } catch (error) {
        console.error('Error creating user:', error);
        alert('An error occurred while creating the user');
    }
}

async function viewUser(userId) {
    currentViewUserId = userId;

    const user = allUsers.find(u => u.user_id == userId);
    if (!user) {
        console.error('User not found. userId:', userId, 'allUsers:', allUsers);
        alert('User not found');
        return;
    }

    const roleInfo = getRoleInfo(user.role);

    const content = `
        <div class="user-detail-row">
            <div class="user-detail-label">User ID:</div>
            <div class="user-detail-value">${user.user_id}</div>
        </div>
        <div class="user-detail-row">
            <div class="user-detail-label">Full Name:</div>
            <div class="user-detail-value"><strong>${escapeHtml(user.name)}</strong></div>
        </div>
        <div class="user-detail-row">
            <div class="user-detail-label">First Name:</div>
            <div class="user-detail-value">${escapeHtml(user.firstName)}</div>
        </div>
        <div class="user-detail-row">
            <div class="user-detail-label">Last Name:</div>
            <div class="user-detail-value">${escapeHtml(user.lastName)}</div>
        </div>
        <div class="user-detail-row">
            <div class="user-detail-label">Middle Initial:</div>
            <div class="user-detail-value">${user.middleInitial || 'N/A'}</div>
        </div>
        <div class="user-detail-row">
            <div class="user-detail-label">Email Address:</div>
            <div class="user-detail-value">${escapeHtml(user.email)}</div>
        </div>
        <div class="user-detail-row">
            <div class="user-detail-label">Role:</div>
            <div class="user-detail-value"><span class="badge-role ${roleInfo.class}">${roleInfo.label}</span></div>
        </div>
        <div class="user-detail-row">
            <div class="user-detail-label">Division:</div>
            <div class="user-detail-value">${user.division ? escapeHtml(user.division) : 'N/A'}</div>
        </div>
        <div class="user-detail-row">
            <div class="user-detail-label">Position:</div>
            <div class="user-detail-value">${user.position ? escapeHtml(user.position) : 'N/A'}</div>
        </div>
    `;

    document.getElementById('viewUserContent').innerHTML = content;

    const modal = new bootstrap.Modal(document.getElementById('viewUserModal'));
    modal.show();
}

function openEditFromView() {
    // Close view modal
    bootstrap.Modal.getInstance(document.getElementById('viewUserModal')).hide();

    // Open edit modal with the same user
    if (currentViewUserId) {
        editUser(currentViewUserId);
    }
}

async function editUser(userId) {
    const user = allUsers.find(u => u.user_id == userId);
    if (!user) {
        console.error('User not found. userId:', userId, 'allUsers:', allUsers);
        alert('User not found');
        return;
    }

    // Load divisions and positions if not already loaded
    await loadDivisions();
    await loadPositions();

    // Populate form with user data
    document.getElementById('editUserId').value = user.user_id;
    document.getElementById('editFirstName').value = user.firstName || '';
    document.getElementById('editLastName').value = user.lastName || '';
    document.getElementById('editMiddleInitial').value = user.middleInitial || '';
    document.getElementById('editEmail').value = user.email || '';
    document.getElementById('editRole').value = user.role || '';
    document.getElementById('editDivision').value = user.div_id || '';
    document.getElementById('editPosition').value = user.pos_id || '';
    document.getElementById('editPassword').value = '';
    document.getElementById('editConfirmPassword').value = '';

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
    modal.show();
}

async function saveEditUser() {
    const userId = document.getElementById('editUserId').value;
    const firstName = document.getElementById('editFirstName').value.trim();
    const lastName = document.getElementById('editLastName').value.trim();
    const middleInitial = document.getElementById('editMiddleInitial').value.trim();
    const email = document.getElementById('editEmail').value.trim();
    const role = document.getElementById('editRole').value;
    const divId = document.getElementById('editDivision').value;
    const posId = document.getElementById('editPosition').value;
    const password = document.getElementById('editPassword').value;
    const confirmPassword = document.getElementById('editConfirmPassword').value;

    // Validation
    if (!firstName || !lastName || !email || !role) {
        alert('Please fill in all required fields');
        return;
    }

    // Check password match if password is being changed
    if (password || confirmPassword) {
        if (password !== confirmPassword) {
            alert('Passwords do not match');
            return;
        }

        if (password.length < 6) {
            alert('Password must be at least 6 characters long');
            return;
        }
    }

    try {
        const response = await fetch('<?= base_url('admin/updateUser') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                user_id: userId,
                firstName,
                lastName,
                middleInitial,
                emailAddress: email,
                role,
                div_id: divId || null,
                pos_id: posId || null,
                password: password || null
            })
        });

        const data = await response.json();

        if (data.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('editUserModal')).hide();

            // Show success message
            alert('User updated successfully!');

            // Reload users
            await loadUsers();
        } else {
            alert(data.message || 'Failed to update user');
        }
    } catch (error) {
        console.error('Error updating user:', error);
        alert('An error occurred while updating the user');
    }
}
</script>