<?= $this->extend('Layouts/Employee/CreateTicket-Layout') ?>
<?= $this->section('styles') ?>
<style>
    .page-header {
        background: #ffffff;
        color: #000000;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e0e0e0;
    }

    .page-header h2 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 600;
    }

    .page-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
    }

    .create-ticket-btn {
        background: #ffffff;
        color: #000000;
        border: 2px solid #000000;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .create-ticket-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        background: #f5f5f5;
        color: #000000;
    }

    .tickets-table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e0e0e0;
        overflow: hidden;
    }

    .table-header {
        background: #ffffff;
        padding: 1.5rem;
        border-bottom: 2px solid #e0e0e0;
    }

    .table-header h5 {
        margin: 0;
        color: #000000;
        font-weight: 600;
    }

    .table-responsive {
        padding: 1.5rem;
    }

    .tickets-table {
        width: 100%;
        margin: 0;
    }

    .tickets-table thead th {
        background: #ffffff;
        color: #000000;
        font-weight: 600;
        padding: 1rem;
        border-bottom: 2px solid #e0e0e0;
        text-align: left;
    }

    .tickets-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
    }

    .tickets-table tbody tr:hover {
        background: #f8f9fa;
    }

    .badge-category {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        border: 1px solid #000000;
    }

    .badge-hardware { background: #ffffff; color: #000000; }
    .badge-software { background: #ffffff; color: #000000; }
    .badge-network { background: #ffffff; color: #000000; }
    .badge-connectivity { background: #ffffff; color: #000000; }
    .badge-application { background: #ffffff; color: #000000; }
    .badge-others { background: #ffffff; color: #000000; }

    .modal-header {
        background: #ffffff;
        color: #000000;
        border-bottom: 2px solid #e0e0e0;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .form-label {
        font-weight: 500;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 0.75rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #000000;
        box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.1);
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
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
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bx bx-headphone"></i> Create Ticket</h2>
                <p>Submit a new support ticket for technical assistance</p>
            </div>
            <button class="btn create-ticket-btn" data-bs-toggle="modal" data-bs-target="#createTicketModal">
                <i class="bx bx-plus"></i> New Ticket
            </button>
        </div>
    </div>

    <div class="tickets-table-card">
        <div class="table-header">
            <h5><i class="bx bx-list-ul"></i> My Tickets</h5>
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
                            <p>No tickets found. Click "New Ticket" to create your first ticket.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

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
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createTicketModal" tabindex="-1" aria-labelledby="createTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createTicketModalLabel">
                    <i class="bx bx-plus-circle"></i> Create New Ticket
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createTicketForm">
                <div class="modal-body">
                    <div class="mb-4">
                        <h6 class="text-muted mb-3"><i class="bx bx-user"></i> Requestor Information</h6>

                            <div class="mb-3">
                                <label for="requestorName" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="requestorName" name="requestorName"
                                       value="<?= esc(session()->get('name')) ?>" readonly>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="position" name="position"
                                           value="<?= esc(session()->get('positionName')) ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="division" class="form-label">Division/Region <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="division" name="division"
                                           value="<?= esc(session()->get('divisionName')) ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="text-muted mb-3"><i class="bx bx-category"></i> Category & Details</h6>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Select Category <span class="text-danger">*</span></label>
                                        <select class="form-select" id="category" name="category">
                                            <option value="">-- Select Category --</option>
                                            <?php if (!empty($categories)): ?>
                                                <?php foreach ($categories as $category): ?>
                                                    <option value="<?= esc($category['category_name']) ?>">
                                                        <?= esc($category['category_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>

                                    <!-- Property Number / Serial Number Search (shown for hardware categories) -->
                                    <div class="mb-3" id="propertySearchSection" style="display: none;">
                                        <label for="assetSearch" class="form-label">
                                            Property Number or Serial Number
                                            <small class="text-muted">(Search from ICT Assets in your division)</small>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="assetSearch" name="assetSearch"
                                                   placeholder="Enter property number or serial number...">
                                            <button class="btn btn-outline-secondary" type="button" id="searchAssetBtn">
                                                <i class="bx bx-search"></i> Search
                                            </button>
                                        </div>
                                        <small id="assetSearchMessage" class="form-text"></small>
                                        <input type="hidden" id="propertyNumber" name="propertyNumber">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="categoryDetails" class="form-label">
                                            Category Details <span class="text-danger">*</span>
                                            <small class="text-muted">(e.g., hardware model / software / serial number, etc.)</small>
                                        </label>
                                        <textarea class="form-control" id="categoryDetails" name="categoryDetails" rows="5"
                                                  placeholder="Enter specific details about the category..." required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-3"><i class="bx bx-info-circle"></i> Problem Description</h6>
                            <label for="problemDescription" class="form-label">
                                Describe the Problem <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="problemDescription" name="problemDescription" rows="4"
                                      placeholder="Describe the problem you're experiencing in detail..." required></textarea>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bx bx-x"></i> Cancel
                    </button>
                    <button type="submit" class="btn create-ticket-btn">
                        <i class="bx bx-check"></i> Create Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->include('JS/Employee/CreateTicket') ?>
<?= $this->endSection() ?>