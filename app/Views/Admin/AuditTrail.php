<?= $this->extend('Layouts/Admin/AuditTrail-Layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bx bx-history"></i> Audit Trail</h2>
                <p class="text-muted">Track all system activities and user actions</p>
            </div>
            <div>
                <button class="btn btn-success" id="exportBtn">
                    <i class="bx bx-download"></i> Export to CSV
                </button>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bx bx-filter"></i> Filters</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <!-- Date From -->
                <div class="col-md-3">
                    <label for="filterDateFrom" class="form-label">Date From</label>
                    <input type="date" class="form-control" id="filterDateFrom">
                </div>

                <!-- Date To -->
                <div class="col-md-3">
                    <label for="filterDateTo" class="form-label">Date To</label>
                    <input type="date" class="form-control" id="filterDateTo">
                </div>

                <!-- Filter Buttons -->
                <div class="col-md-6 d-flex align-items-end">
                    <button class="btn btn-primary me-2" id="applyFiltersBtn">
                        <i class="bx bx-search"></i> Apply Filters
                    </button>
                    <button class="btn btn-secondary" id="resetFiltersBtn">
                        <i class="bx bx-reset"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Audit Trail Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bx bx-list-ul"></i> Audit Logs</h5>
        </div>
        <div class="card-body">
            <!-- Loading Spinner -->
            <div id="loadingSpinner" class="text-center py-5" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading audit logs...</p>
            </div>

            <!-- Table -->
            <div class="table-responsive" id="auditTableContainer">
                <table class="table table-hover table-striped" id="auditTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Date/Time</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Action Type</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody id="auditTableBody">
                        <!-- Data will be loaded here -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <span id="recordInfo">Showing 0 to 0 of 0 entries</span>
                </div>
                <nav>
                    <ul class="pagination mb-0" id="pagination">
                        <!-- Pagination will be generated here -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Audit Log Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsModalBody">
                <!-- Details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    padding: 20px 0;
    border-bottom: 2px solid #e9ecef;
}

.table-responsive {
    max-height: 600px;
    overflow-y: auto;
}

.badge-action {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}

.action-description {
    max-width: 300px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.btn-view-details {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>

<script>
let currentPage = 1;
let limit = 50;
let totalRecords = 0;
let filters = {};

document.addEventListener('DOMContentLoaded', function() {
    // Load initial data
    loadAuditTrail();

    // Event listeners
    document.getElementById('applyFiltersBtn').addEventListener('click', applyFilters);
    document.getElementById('resetFiltersBtn').addEventListener('click', resetFilters);
    document.getElementById('exportBtn').addEventListener('click', exportAuditTrail);
});

// Load audit trail data
async function loadAuditTrail(page = 1) {
    currentPage = page;
    const offset = (page - 1) * limit;

    // Show loading spinner
    document.getElementById('loadingSpinner').style.display = 'block';
    document.getElementById('auditTableContainer').style.display = 'none';

    // Build query string
    const params = new URLSearchParams({
        limit: limit,
        offset: offset,
        ...filters
    });

    try {
        const response = await fetch(`<?= base_url('AuditTrail/getAuditTrail') ?>?${params}`);
        const data = await response.json();

        if (data.success) {
            totalRecords = data.total;
            renderTable(data.data);
            renderPagination();
            updateRecordInfo(offset);
        }
    } catch (error) {
        console.error('Error loading audit trail:', error);
        showError('Failed to load audit trail data');
    } finally {
        document.getElementById('loadingSpinner').style.display = 'none';
        document.getElementById('auditTableContainer').style.display = 'block';
    }
}

// Render table rows
function renderTable(logs) {
    const tbody = document.getElementById('auditTableBody');
    tbody.innerHTML = '';

    if (logs.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4">No audit logs found</td></tr>';
        return;
    }

    logs.forEach(log => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${log.audit_id}</td>
            <td>${formatDateTime(log.created_at)}</td>
            <td>
                <div><strong>${log.user_name || 'N/A'}</strong></div>
                <small class="text-muted">${log.email || ''}</small>
            </td>
            <td><span class="badge bg-info">${log.role || 'N/A'}</span></td>
            <td>${getActionBadge(log.action_type)}</td>
            <td>
                <div class="action-description" title="${log.action_description}">
                    ${log.action_description}
                </div>
            </td>
            <td><code>${log.ip_address}</code></td>
            <td>
                <button class="btn btn-sm btn-primary btn-view-details" onclick="viewDetails(${log.audit_id}, ${escapeJson(log)})">
                    <i class="bx bx-show"></i> View
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Get action badge with color
function getActionBadge(actionType) {
    const badges = {
        'PAGE_ACCESS': 'secondary',
        'LOGIN': 'success',
        'LOGOUT': 'warning',
        'TICKET_CREATE': 'primary',
        'TICKET_ACCEPT': 'info',
        'TICKET_UPDATE_STATUS': 'warning',
        'TICKET_RESOLVE': 'success',
        'KB_CREATE': 'primary',
        'KB_APPROVE': 'success',
        'KB_REJECT': 'danger',
        'KB_PUBLISH': 'success',
        'ASSET_CREATE': 'primary',
        'ASSET_UPDATE': 'warning',
        'ASSET_DELETE': 'danger'
    };

    const color = badges[actionType] || 'secondary';
    const text = actionType.replace(/_/g, ' ');
    return `<span class="badge bg-${color} badge-action">${text}</span>`;
}

// Format date time
function formatDateTime(dateTime) {
    if (!dateTime) return 'N/A';
    const date = new Date(dateTime);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
}

// Escape JSON for onclick attribute
function escapeJson(obj) {
    return JSON.stringify(obj).replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

// View details modal
function viewDetails(auditId, log) {
    const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
    const modalBody = document.getElementById('detailsModalBody');

    let oldData = '';
    let newData = '';

    try {
        if (log.old_data) {
            const parsed = typeof log.old_data === 'string' ? JSON.parse(log.old_data) : log.old_data;
            oldData = `<pre class="bg-light p-3 rounded">${JSON.stringify(parsed, null, 2)}</pre>`;
        }
    } catch (e) {
        oldData = '<p class="text-muted">No old data</p>';
    }

    try {
        if (log.new_data) {
            const parsed = typeof log.new_data === 'string' ? JSON.parse(log.new_data) : log.new_data;
            newData = `<pre class="bg-light p-3 rounded">${JSON.stringify(parsed, null, 2)}</pre>`;
        }
    } catch (e) {
        newData = '<p class="text-muted">No new data</p>';
    }

    modalBody.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <p><strong>Audit ID:</strong> ${log.audit_id}</p>
                <p><strong>User:</strong> ${log.user_name || 'N/A'}</p>
                <p><strong>Email:</strong> ${log.email || 'N/A'}</p>
                <p><strong>Role:</strong> ${log.role || 'N/A'}</p>
                <p><strong>Division:</strong> ${log.division_name || 'N/A'}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Action Type:</strong> ${getActionBadge(log.action_type)}</p>
                <p><strong>IP Address:</strong> <code>${log.ip_address}</code></p>
                <p><strong>Date/Time:</strong> ${formatDateTime(log.created_at)}</p>
                <p><strong>Ticket ID:</strong> ${log.ticket_id || 'N/A'}</p>
                <p><strong>Knowledge ID:</strong> ${log.knowledge_id || 'N/A'}</p>
                <p><strong>Asset ID:</strong> ${log.asset_id || 'N/A'}</p>
                <p><strong>Checklist ID:</strong> ${log.checklist_id || 'N/A'}</p>
            </div>
        </div>
        <hr>
        <p><strong>Description:</strong></p>
        <p class="bg-light p-3 rounded">${log.action_description}</p>

        ${log.page_url ? `<p><strong>Page URL:</strong> <code>${log.page_url}</code></p>` : ''}
        ${log.user_agent ? `<p><strong>User Agent:</strong> <small>${log.user_agent}</small></p>` : ''}

        ${oldData || newData ? '<hr>' : ''}
        ${oldData ? `<h6>Old Data:</h6>${oldData}` : ''}
        ${newData ? `<h6>New Data:</h6>${newData}` : ''}
    `;

    modal.show();
}

// Render pagination
function renderPagination() {
    const totalPages = Math.ceil(totalRecords / limit);
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';

    if (totalPages <= 1) return;

    // Previous button
    const prevLi = document.createElement('li');
    prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
    prevLi.innerHTML = `<a class="page-link" href="#" onclick="loadAuditTrail(${currentPage - 1}); return false;">Previous</a>`;
    pagination.appendChild(prevLi);

    // Page numbers
    const startPage = Math.max(1, currentPage - 2);
    const endPage = Math.min(totalPages, currentPage + 2);

    for (let i = startPage; i <= endPage; i++) {
        const li = document.createElement('li');
        li.className = `page-item ${i === currentPage ? 'active' : ''}`;
        li.innerHTML = `<a class="page-link" href="#" onclick="loadAuditTrail(${i}); return false;">${i}</a>`;
        pagination.appendChild(li);
    }

    // Next button
    const nextLi = document.createElement('li');
    nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
    nextLi.innerHTML = `<a class="page-link" href="#" onclick="loadAuditTrail(${currentPage + 1}); return false;">Next</a>`;
    pagination.appendChild(nextLi);
}

// Update record info
function updateRecordInfo(offset) {
    const start = totalRecords === 0 ? 0 : offset + 1;
    const end = Math.min(offset + limit, totalRecords);
    document.getElementById('recordInfo').textContent = `Showing ${start} to ${end} of ${totalRecords} entries`;
}

// Apply filters
function applyFilters() {
    filters = {};

    const dateFrom = document.getElementById('filterDateFrom').value;
    const dateTo = document.getElementById('filterDateTo').value;

    if (dateFrom) filters.date_from = dateFrom;
    if (dateTo) filters.date_to = dateTo;

    loadAuditTrail(1);
}

// Reset filters
function resetFilters() {
    document.getElementById('filterDateFrom').value = '';
    document.getElementById('filterDateTo').value = '';

    filters = {};
    loadAuditTrail(1);
}

// Export to CSV
function exportAuditTrail() {
    const params = new URLSearchParams(filters);
    window.location.href = `<?= base_url('AuditTrail/exportAuditTrail') ?>?${params}`;
}

// Show error message
function showError(message) {
    const tbody = document.getElementById('auditTableBody');
    tbody.innerHTML = `<tr><td colspan="8" class="text-center text-danger py-4">${message}</td></tr>`;
}
</script>

<?= $this->endSection() ?>
