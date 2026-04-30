<?= $this->extend('Layouts/Head/AllTicket-Layout') ?>

<?= $this->section('title') ?>All Tickets<?= $this->endSection() ?>

<?= $this->section('content') ?>
<style>
    .tickets-table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .table-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e9ecef;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .table-header h5 {
        margin: 0;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .tickets-table {
        margin: 0;
    }

    .tickets-table thead {
        background-color: #f8f9fa;
    }

    .tickets-table thead th {
        border: none;
        padding: 16px;
        font-weight: 600;
        color: #495057;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .tickets-table tbody td {
        padding: 16px;
        vertical-align: middle;
        border-top: 1px solid #e9ecef;
    }

    .tickets-table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .empty-state {
        padding: 60px 20px !important;
        text-align: center;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        opacity: 0.3;
        display: block;
        margin-bottom: 16px;
    }

    .empty-state p {
        margin: 0;
        font-size: 1rem;
    }

    .btn-view {
        padding: 6px 16px;
        font-size: 0.875rem;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .page-header {
        margin-bottom: 24px;
    }

    .page-header h4 {
        color: #2d3748;
        font-weight: 600;
        margin: 0;
    }

    .page-header p {
        color: #718096;
        margin: 4px 0 0 0;
    }

    /* Category details column - show category and property number */
    .category-details {
        max-width: 200px;
        font-size: 13px;
        line-height: 1.5;
    }

    .category-details-line {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header">
        <h4><i class="bx bx-list-ul"></i> All Tickets</h4>
        <p>View all submitted tickets</p>
    </div>

    <!-- Filter Section -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="filterStatus" class="form-label">Filter by Status</label>
                    <select class="form-select" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="OPEN">Open</option>
                        <option value="ON-GOING">On-Going</option>
                        <option value="ESCALATED">Escalated</option>
                        <option value="RESOLVED">Resolved</option>
                        <option value="CLOSED">Closed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary" id="applyFilterBtn">
                        <i class="bx bx-search"></i> Apply Filter
                    </button>
                    <button class="btn btn-secondary" id="resetFilterBtn">
                        <i class="bx bx-reset"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tickets Table -->
    <div class="tickets-table-card">
        <div class="table-header">
            <h5><i class="bx bx-file"></i> All Tickets</h5>
        </div>
        <div class="table-responsive">
            <table class="table tickets-table" id="ticketsTable">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Requestor Name</th>
                        <th>Position</th>
                        <th>Division/Region</th>
                        <th>Category Details</th>
                        <th>Problem Description</th>
                        <th>Date Created</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="9" class="empty-state">
                            <i class="bx bx-inbox"></i>
                            <p>Loading tickets...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- View Ticket Modal -->
<div class="modal fade" id="viewTicketModal" tabindex="-1" aria-labelledby="viewTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewTicketModalLabel">
                    <i class="bx bx-file"></i> Ticket Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="ticketDetailsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="acceptTicketBtn" style="display: none;">
                    <i class="bx bx-check"></i> Accept Ticket
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bx bx-x"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <?= $this->include('JS/Head/AllTicket') ?>
<?= $this->endSection() ?>