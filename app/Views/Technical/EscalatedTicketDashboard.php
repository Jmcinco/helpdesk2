<?= $this->extend('Layouts/Technical/EscalatedTicket-Layout') ?>

<?= $this->section('title') ?>Escalated Tickets<?= $this->endSection() ?>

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
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .tickets-table tbody td.category-details-cell {
        max-width: 250px;
    }

    .tickets-table tbody td.problem-description-cell {
        max-width: 200px;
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
        color: #2c3e50;
        font-weight: 600;
        margin: 0;
    }

    .page-header p {
        color: #6c757d;
        margin: 4px 0 0 0;
        font-size: 0.9rem;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }

    .status-badge.status-escalated {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }

    .status-badge.status-resolved {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-badge.status-closed {
        background-color: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    .status-badge.status-on-going {
        background-color: #cce5ff;
        color: #004085;
        border: 1px solid #b8daff;
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-bottom: none;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
</style>

<div class="container-fluid p-4">
    <div class="page-header">
        <h4><i class="bx bx-error-circle"></i> Escalated Tickets</h4>
        <p>View and manage escalated tickets from all technical teams</p>
    </div>

    <div class="tickets-table-card">
        <div class="table-header">
            <h5><i class="bx bx-list-ul"></i> Escalated Tickets List</h5>
        </div>
        <div class="table-responsive">
            <table class="table tickets-table">
                <thead>
                    <tr>
                        <th>TICKET ID</th>
                        <th>REQUESTOR</th>
                        <th>POSITION</th>
                        <th>DIV CODE</th>
                        <th>CATEGORY DETAILS</th>
                        <th>PROBLEM DESCRIPTION</th>
                        <th>ESCALATED BY</th>
                        <th>DATE ACCEPTED</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody id="ticketsTableBody">
                    <tr>
                        <td colspan="10" class="empty-state">
                            <i class="bx bx-loader-alt bx-spin"></i>
                            <p>Loading escalated tickets...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- View Ticket Modal -->
<div class="modal fade" id="viewTicketModal" tabindex="-1" aria-labelledby="viewTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewTicketModalLabel">
                    <i class="bx bx-file"></i> Ticket Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="ticketDetailsBody">
                    <!-- Ticket details will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bx bx-x"></i> Close
                </button>
                <button type="button" class="btn btn-success" id="printTSRBtn" style="display: none;">
                    <i class="bx bx-printer"></i> Print TSR Form
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <?= $this->include('JS/Technical/EscalatedTicket') ?>
<?= $this->endSection() ?>
