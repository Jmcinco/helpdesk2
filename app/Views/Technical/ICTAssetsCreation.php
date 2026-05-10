<?= $this->extend('Layouts/Technical/ICTAssetsCreation-Layout') ?>
<?= $this->section('content') ?>

<style>
    .page-header {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .page-header h2 {
        font-size: 1.75rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 0.5rem;
    }

    .page-header p {
        color: #718096;
        margin: 0;
    }

    .assets-table-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .table-header h3 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1a202c;
        margin: 0;
    }

    .table thead th {
        background: #f7fafc;
        color: #2d3748;
        font-weight: 600;
        border-bottom: 2px solid #e2e8f0;
        padding: 1rem;
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        color: #4a5568;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn-action {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #a0aec0;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }

    .user-search-container,
    .lookup-search-container {
        position: relative;
    }

    .user-search-results,
    .lookup-search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #dee2e6;
        border-top: none;
        border-radius: 0 0 0.375rem 0.375rem;
        max-height: 220px;
        overflow-y: auto;
        z-index: 1060;
        display: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .user-search-results.show,
    .lookup-search-results.show {
        display: block;
    }

    .user-search-item,
    .lookup-search-item {
        padding: 0.75rem 1rem;
        cursor: pointer;
        border-bottom: 1px solid #f7fafc;
        transition: background 0.2s;
    }

    .user-search-item:hover,
    .lookup-search-item:hover {
        background: #f7fafc;
    }

    .user-search-item:last-child,
    .lookup-search-item:last-child {
        border-bottom: none;
    }

    .user-name,
    .lookup-option-label {
        font-weight: 500;
        color: #2d3748;
    }

    .user-details,
    .lookup-option-value {
        font-size: 0.875rem;
        color: #718096;
        margin-top: 0.25rem;
    }

    .selected-user-badge,
    .selected-lookup-badge {
        display: inline-flex;
        align-items: flex-start;
        gap: 0.75rem;
        background: #edf2f7;
        padding: 0.75rem 1rem;
        border-radius: 0.375rem;
        margin-top: 0.5rem;
    }

    .selected-user-badge .remove-user,
    .selected-lookup-badge .remove-lookup {
        cursor: pointer;
        color: #e53e3e;
        font-weight: bold;
        font-size: 1rem;
        line-height: 1;
    }

    .custom-fields-card {
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        overflow: hidden;
    }

    .custom-fields-card .card-header {
        background: #f8fafc;
        font-weight: 600;
    }

    .lookup-help-text {
        font-size: 0.85rem;
        color: #718096;
        margin-top: 0.35rem;
    }
    /* Add this CSS */
.field-immutable {
    background-color: #f3f4f6 !important;
    color: #6b7280 !important;
    cursor: not-allowed !important;
    border-color: #d1d5db !important;
    pointer-events: none;
}

.field-immutable-wrapper {
    position: relative;
}

.field-immutable-wrapper::after {
    content: '\f023'; 
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 12px;
    color: #9ca3af;
    pointer-events: none;
}

    #cpmForm .row {
        align-items: center;
    }

    #cpmForm .form-label {
        margin-bottom: 0;
        font-size: 0.9rem;
        color: #2d3748;
    }

    #cpmForm .fw-semibold {
        font-weight: 600;
    }

    #cpmForm .fw-bold {
        font-weight: 700;
    }

    #cpmForm input[type="text"],
    #cpmForm input[type="number"],
    #cpmForm input[type="date"],
    #cpmForm textarea {
        border: 1px solid #cbd5e0;
        font-size: 0.9rem;
    }

    #cpmForm input[type="text"]:focus,
    #cpmForm input[type="number"]:focus,
    #cpmForm input[type="date"]:focus,
    #cpmForm textarea:focus {
        border-color: #3182ce;
        box-shadow: 0 0 0 0.2rem rgba(49, 130, 206, 0.15);
    }

    #cpmForm .text-secondary {
        color: #6c757d !important;
    }

    #cpmForm .border-bottom {
        border-bottom: 2px solid #e2e8f0 !important;
    }
</style>

<div class="container-fluid">
    <div class="page-header">
        <div>
            <h2 class="mb-2"><i class="bx bx-desktop"></i> ICT Assets Management</h2>
            <p class="text-muted mb-0">Create, edit, and manage ICT assets inventory</p>
        </div>
    </div>

    <div class="assets-table-card mb-4">
        <div class="table-header d-flex justify-content-between align-items-center mb-3">
            <h3><i class="bx bx-devices"></i> All ICT Assets</h3>
            <div>
                <button class="btn btn-success btn-sm me-2" onclick="exportToCSV()">
                    <i class="bx bx-download"></i> Export CSV
                </button>
                <button class="btn btn-primary btn-sm" onclick="openCreateModal()">
                    <i class="bx bx-plus"></i> Add Asset
                </button>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="hardwareTypeFilter" class="form-label fw-semibold">
                    <i class="bx bx-filter"></i> Filter by Hardware Type
                </label>
                <select class="form-select" id="hardwareTypeFilter" onchange="filterAssetsByHardwareType()">
                    <option value="">All Hardware Types</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Hardware Type</th>
                        <th>Property Number</th>
                        <th>Serial Number</th>
                        <th>Status</th>
                        <th>End User</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="assetsTableBody">
                    <tr>
                        <td colspan="8" class="empty-state">
                            <i class="bx bx-loader-alt bx-spin"></i>
                            <p>Loading assets...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 px-3 pb-3">
            <div class="text-muted" id="paginationInfo">Showing 0 of 0 items</div>
            <nav>
                <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
            </nav>
        </div>
    </div>
</div>

<!-- ===================== CREATE / EDIT ASSET MODAL ===================== -->
<div class="modal fade" id="assetModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assetModalTitle">Create ICT Asset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="assetForm">
                    <input type="hidden" id="assetId" name="asset_id">
                    <input type="hidden" id="preselectedCategory" name="category_id_hidden">

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="mb-3" id="categoryField">
                                <label for="categorySelect" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" id="categorySelect" name="category_id" required>
                                    <option value="">Select Category</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3" id="hardwareTypeField" style="display:none;">
                                <label for="hardwareTypeSelect" class="form-label">Hardware Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="hardwareTypeSelect" name="hardware_type">
                                    <option value="">Select Type</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3" id="propertySerialRow" style="display:none;">
                        <div class="col-md-6" id="propertyNumberCol">
                            <div class="mb-3">
                                <label for="propertyNumberInput" class="form-label">
                                    Property Number <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="propertyNumberInput" name="property_number">
                            </div>
                        </div>

                        <div class="col-md-6" id="serialNumberCol">
                            <div class="mb-3">
                                <label for="serialNumberInput" class="form-label">
                                    Serial Number <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="serialNumberInput" name="serial_number">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3" id="statusEndUserRow" style="display:none;">
                        <div class="col-md-4" id="statusCol">
                            <div class="mb-3">
                                <label for="statusSelect" class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="statusSelect" name="status">
                                    <option value="">Select Status</option>
                                    <option value="Good Condition">Good Condition</option>
                                    <option value="Needing Repair">Needing Repair</option>
                                    <option value="Unserviceable">Unserviceable</option>
                                    <option value="Obsolete">Obsolete</option>
                                    <option value="Not used since purchase / delivery">Not used since purchase / delivery</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-8" id="endUserCol">
                            <div class="mb-3">
                                <label for="endUserSearch" class="form-label">End User</label>
                                <div class="user-search-container">
                                    <input type="text" class="form-control" id="endUserSearch"
                                           placeholder="Search user by name..." autocomplete="off">
                                    <input type="hidden" id="endUserId" name="end_user">
                                    <div class="user-search-results" id="userSearchResults"></div>
                                </div>
                                <div id="selectedUserBadge"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card custom-fields-card mt-4" id="customFieldsCard" style="display:none;">
                        <div class="card-header">
                            <i class="bx bx-list-plus"></i> Specification / Additional Custom Fields
                        </div>
                        <div class="card-body">
                            <div class="row" id="customFieldsContainer">
                                <div class="col-12 text-muted">No custom fields available.</div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveAsset()">
                    <i class="bx bx-save"></i> Save Asset
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ===================== VIEW ASSET MODAL ===================== -->
<div class="modal fade" id="viewAssetModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">View ICT Asset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewAssetBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ===================== CPM CHECKLIST MODAL ===================== -->
<div class="modal fade" id="cpmModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bx bx-check-square"></i> Computer Preventive Maintenance Checklist
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="cpmForm">
                    <input type="hidden" id="cpm_asset_id" name="asset_id">
                    <input type="hidden" name="control_number">
                    <input type="hidden" name="inspected_by" value="<?= esc(session()->get('user_id') ?? '') ?>">

                    <!-- CPM Checklist Form Layout -->

                    <!-- Computer hostname -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Computer hostname</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="computer_hostname" maxlength="100"
                                   placeholder="e.g. PIAWKSTN01">
                        </div>
                    </div>

                    <!-- Physical condition -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Physical condition of computer (e.g., laptop, desktop, cables, connectors, keyboard, mouse)</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="physical_condition"
                                   placeholder="Enter condition">
                        </div>
                    </div>

                    <!-- Login system -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Login system is password protected (compliant with ICT policy)</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="login_system"
                                   placeholder="Enter status">
                        </div>
                    </div>

                    <!-- Startup programs -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Startup programs on boot up</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="startup_programs"
                                   placeholder="Enter status">
                        </div>
                    </div>

                    <!-- Hard drive condition -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Condition of the computer hard drive</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="hard_drive_condition"
                                   placeholder="Enter condition">
                        </div>
                    </div>

                    <!-- Hard drive status -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Status of the computer hard drive (not exceeding 75% utilization)</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="hard_drive_status"
                                   placeholder="Enter status">
                        </div>
                    </div>

                    <!-- Backup data -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Available backup data (e.g., external drive, cloud storage)</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="backup_data"
                                   placeholder="Enter details">
                        </div>
                    </div>

                    <!-- System update -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Updated system (e.g., OS, antivirus)</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="system_update"
                                   placeholder="Enter status">
                        </div>
                    </div>

                    <!-- PMIS Accessible -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Accessible PMIS</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="pmis_accessible"
                                   placeholder="Enter status">
                        </div>
                    </div>

                    <!-- Office Productivity Tool -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Office Productivity Tool (e.g., Microsoft, Open Office)</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="office_productivity_tool"
                                   placeholder="Enter details">
                        </div>
                    </div>

                    <!-- Time Sync -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Synchronize with Philippine Standard Time (http.pagasa.dost.gov.ph)</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="time_sync"
                                   placeholder="Enter status">
                        </div>
                    </div>

                    <!-- Network Separator Row -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Default network connectivity:</label>
                        </div>
                        <div class="col-md-7">
                            <div class="row g-2">
                                <div class="col-6 text-center">
                                    <strong>LAN Cable</strong>
                                </div>
                                <div class="col-6 text-center">
                                    <strong>WiFi</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Speed test result -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Speed test result:</label>
                        </div>
                        <div class="col-md-7">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label mb-1 small">LAN Speed (Mbps)</label>
                                    <input type="number" class="form-control"
                                           name="lan_speed" step="0.01" min="0" max="9999.99"
                                           placeholder="e.g. 100.00">
                                </div>
                                <div class="col-6">
                                    <label class="form-label mb-1 small">WiFi Speed (Mbps)</label>
                                    <input type="number" class="form-control"
                                           name="wifi_speed" step="0.01" min="0" max="9999.99"
                                           placeholder="e.g. 54.00">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Adapter Mac Address -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Adapter Mac Address:</label>
                        </div>
                        <div class="col-md-7">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label mb-1 small">LAN</label>
                                    <input type="text" class="form-control"
                                           name="mac_address_lan" maxlength="17"
                                           placeholder="AA:BB:CC:DD:EE:FF"
                                           pattern="^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$">
                                </div>
                                <div class="col-6">
                                    <label class="form-label mb-1 small">WiFi</label>
                                    <input type="text" class="form-control"
                                           name="mac_address_wifi" maxlength="17"
                                           placeholder="AA:BB:CC:DD:EE:FF"
                                           pattern="^([0-9A-Fa-f]{2}:){5}[0-9A-Fa-f]{2}$">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- IP Address -->
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">IP Address</label>
                        </div>
                        <div class="col-md-7">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label mb-1 small">LAN</label>
                                    <input type="text" class="form-control"
                                           name="ip_address_lan" maxlength="45"
                                           placeholder="192.168.x.x">
                                </div>
                                <div class="col-6">
                                    <label class="form-label mb-1 small">WiFi</label>
                                    <input type="text" class="form-control"
                                           name="ip_address_wifi" maxlength="45"
                                           placeholder="192.168.x.x">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Connected Devices Section Header -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="fw-bold text-secondary border-bottom pb-2">Connected Devices (if any):</h6>
                        </div>
                    </div>

                    <!-- Printer -->
                    <div class="row mb-3">
                        <div class="col-md-5 ps-4">
                            <label class="form-label fw-semibold">Printer:</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control"
                                   name="printer_property_number" maxlength="50"
                                   placeholder="Enter printer property number (if applicable)">
                        </div>
                    </div>

                    <!-- Scanner -->
                    <div class="row mb-3">
                        <div class="col-md-5 ps-4">
                            <label class="form-label fw-semibold">Scanner:</label>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control" 
                                   name="scanner_property_number" maxlength="50"
                                   placeholder="Enter scanner property number (if applicable)">
                        </div>
                    </div>

                    <!-- Findings and Recommendations -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Findings and Recommendations:</label>
                            <textarea class="form-control mt-2"
                                      name="findings_recommendations" rows="4"
                                      placeholder="Enter findings and recommendations..."></textarea>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Additional Information -->
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Inspection Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="cpm_inspection_date"
                                   name="inspection_date" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Computer Property Number</label>
                            <input type="text" class="form-control" id="cpm_computer_property"
                                   name="computer_property_number" maxlength="50"
                                   placeholder="e.g. PC-2024-001">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Inspected By</label>
                            <input type="text" class="form-control bg-light"
                                   value="<?= esc(session()->get('name') ?? '') ?>" readonly>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveCpmChecklist()">
                    <i class="bx bx-save"></i> Save Checklist
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        // Set PDF.js worker
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    </script>
    <?= $this->include('JS/Technical/ICTAssetsCreation') ?>
<?= $this->endSection() ?>