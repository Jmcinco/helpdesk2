<?= $this->extend('Layouts/Technical/AllTicket-Layout') ?>

<?= $this->section('title') ?>My Tickets<?= $this->endSection() ?>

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
        color: #2d3748;
        font-weight: 600;
        margin: 0;
    }

    .page-header p {
        color: #718096;
        margin: 4px 0 0 0;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
    }

    .status-open {
        background-color: #fef3c7;
        color: #92400e;
    }

    .status-on-going {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .status-resolved {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status-closed {
        background-color: #e5e7eb;
        color: #374151;
    }

    .status-escalated {
        background-color: #fee2e2;
        color: #991b1b;
    }
</style>

<div class="page-header">
    <h4><i class="bx bx-file"></i> My Tickets</h4>
    <p>View all tickets you have accepted and are working on</p>
</div>

<div class="tickets-table-card">
    <div class="table-header">
        <h5><i class="bx bx-list-ul"></i> My Accepted Tickets</h5>
    </div>
    <div class="table-responsive">
        <table class="table tickets-table">
            <thead>
                <tr>
                    <th>TICKET ID</th>
                    <th>REQUESTOR NAME</th>
                    <th>POSITION</th>
                    <th>DIVISION/REGION</th>
                    <th>CATEGORY DETAILS</th>
                    <th>PROBLEM DESCRIPTION</th>
                    <th>DATE ACCEPTED</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody id="ticketsTableBody">
                <tr>
                    <td colspan="9" class="empty-state">
                        <i class="bx bx-loader-alt bx-spin"></i>
                        <p>Loading tickets...</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- View Ticket Modal -->
<div class="modal fade" id="viewTicketModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ticket Details & Resolution</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="ticketDetailsBody">
                <div class="text-center py-5">
                    <i class="bx bx-loader-alt bx-spin" style="font-size: 3rem;"></i>
                    <p>Loading ticket details...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="printTSRBtn" style="display: none;">
                    <i class="bx bx-printer"></i> Print TSR Form
                </button>
                <button type="button" class="btn btn-success" id="saveResolutionBtn" style="display: none;">
                    <i class="bx bx-save"></i> Save Resolution
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <?= $this->include('JS/Technical/MyTicket') ?>
<?= $this->endSection() ?>
