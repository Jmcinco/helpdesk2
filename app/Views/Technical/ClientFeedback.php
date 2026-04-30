<?= $this->extend('Layouts/Technical/TechnicalDashboard-Layout') ?>
<?= $this->section('content') ?>

<style>
    .page-header {
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .page-subtitle {
        color: #64748b;
        margin-top: 0.25rem;
    }

    .feedback-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        background: #ffffff;
    }

    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }

    .feedback-table {
        font-size: 0.875rem;
        margin-bottom: 0;
    }

    .feedback-table thead th {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 1rem 0.75rem;
        white-space: nowrap;
    }

    .feedback-table tbody td {
        padding: 0.875rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .feedback-table tbody tr:hover {
        background: #f8fafc;
    }

    .badge-rating {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-excellent {
        background: #dcfce7;
        color: #166534;
    }

    .badge-good {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-average {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-poor {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-action {
        padding: 0.375rem 0.75rem;
        font-size: 0.813rem;
        border-radius: 6px;
        transition: all 0.2s;
    }

    .btn-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .search-box {
        position: relative;
        max-width: 400px;
    }

    .search-box input {
        padding-left: 2.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .search-box i {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .stat-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        background: #eff6ff;
        color: #1e40af;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .stat-badge i {
        font-size: 1.25rem;
    }

    .pagination-info {
        color: #64748b;
        font-size: 0.875rem;
    }
</style>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">Client Feedback Forms</h1>
                <p class="page-subtitle mb-0">View all submitted feedback forms from employees</p>
            </div>
            <div class="stat-badge">
                <i class='bx bx-clipboard'></i>
                <span>Total: <strong id="totalFeedbacksCount">0</strong></span>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="search-box">
                <i class='bx bx-search'></i>
                <input type="text"
                       id="searchInput"
                       class="form-control"
                       placeholder="Search by ticket ID, employee name, or technician...">
            </div>
        </div>
    </div>

    <!-- Feedbacks Table -->
    <div class="feedback-card">
        <div class="table-responsive">
            <table class="table feedback-table">
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 15%;">Ticket ID</th>
                        <th style="width: 20%;">Employee</th>
                        <th style="width: 25%;">Problem</th>
                        <th style="width: 15%;">Closed By</th>
                        <th style="width: 10%;">Submitted Date</th>
                        <th style="width: 10%;">Actions</th>
                    </tr>
                </thead>
                <tbody id="feedbacksTableBody">
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class='bx bx-loader-alt bx-spin'></i>
                            <p class="mb-0">Loading feedbacks...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center p-3 border-top">
            <div class="pagination-info" id="paginationInfo">Showing 0 of 0 items</div>
            <nav>
                <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
            </nav>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->include('JS/Technical/ClientFeedback') ?>
<?= $this->endSection() ?>