<?= $this->extend('Layouts/Technical/ApplicationServerMonitoring-Layout') ?>

<?= $this->section('styles') ?>
<style>
    .page-header {
        background: #fff;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .page-header h2 {
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .monitoring-card {
        background: #fff;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 1.5rem;
    }

    .form-section {
        margin-bottom: 2rem;
    }

    .form-section h5 {
        font-weight: 600;
        margin-bottom: 1rem;
        color: var(--text-primary);
        border-bottom: 2px solid var(--gray-border);
        padding-bottom: 0.5rem;
    }

    .radio-group {
        display: flex;
        gap: 2rem;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-responsive {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table {
        border: 1px solid #000;
        background: #fff;
        width: 100%;
        min-width: 1200px;
    }

    .table-bordered {
        border: 2px solid #000 !important;
        background: #fff !important;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #000 !important;
    }

    .table-section-header {
        background: #fff !important;
        color: #000 !important;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 0.75rem !important;
        border: 1px solid #000 !important;
    }

    .table-date-header {
        background: #fff !important;
        color: #000 !important;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 0.75rem !important;
        border: 1px solid #000 !important;
        vertical-align: middle;
    }

    .table thead {
        background: #fff;
    }

    .table thead th {
        padding: 0.75rem;
        font-weight: 600;
        color: #000;
        font-size: 0.85rem;
        vertical-align: middle;
        min-width: 120px;
        border: 1px solid #000 !important;
    }

    .table thead tr:last-child th {
        background: #fff !important;
        color: #000 !important;
    }

    .table tbody td {
        padding: 0.75rem;
        vertical-align: middle;
        text-align: center;
        font-size: 0.9rem;
        background: #fff;
        color: #000;
        border: 1px solid #000 !important;
    }

    .table tbody tr:hover td {
        background: #f8f9fa;
    }

    .badge {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-weight: 500;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }

    .empty-state {
        padding: 3rem;
        text-align: center;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .required::after {
        content: " *";
        color: #dc3545;
    }

    /* Responsive Design for Different Screen Sizes */

    /* Large Desktop (1920px and above) - Default */
    @media screen and (min-width: 1920px) {
        .table {
            min-width: 1400px;
        }
    }

    /* Standard Desktop & MacBook Pro 16" (1440px - 1920px) */
    @media screen and (max-width: 1920px) {
        .table {
            min-width: 1300px;
        }
    }

    /* MacBook Pro 13"/14" & Windows Laptop (1366px - 1440px) */
    @media screen and (max-width: 1440px) {
        .table {
            min-width: 1200px;
        }

        .table thead th,
        .table tbody td {
            padding: 0.65rem;
            font-size: 0.813rem;
        }

        .table-section-header,
        .table-date-header {
            font-size: 0.75rem;
        }
    }

    /* MacBook Air & Smaller Windows Laptops (1280px - 1366px) */
    @media screen and (max-width: 1366px) {
        .table {
            min-width: 1100px;
        }

        .table thead th,
        .table tbody td {
            padding: 0.6rem;
            font-size: 0.75rem;
        }

        .table-section-header,
        .table-date-header {
            font-size: 0.7rem;
            padding: 0.6rem !important;
        }

        .btn-sm {
            padding: 0.3rem 0.6rem;
            font-size: 0.75rem;
        }
    }

    /* Smaller Laptops & Tablets Landscape (1024px - 1280px) */
    @media screen and (max-width: 1280px) {
        .container-fluid {
            padding: 16px;
        }

        .table {
            min-width: 1000px;
        }

        .page-header {
            padding: 1.5rem;
        }

        .page-header h2 {
            font-size: 1.5rem;
        }
    }

    /* Tablets (768px - 1024px) */
    @media screen and (max-width: 1024px) {
        .table {
            min-width: 900px;
        }

        .table thead th,
        .table tbody td {
            padding: 0.5rem;
            font-size: 0.688rem;
        }

        .table-section-header,
        .table-date-header {
            font-size: 0.65rem;
            padding: 0.5rem !important;
        }
    }

    /* Mobile Devices (< 768px) */
    @media screen and (max-width: 768px) {
        .container-fluid {
            padding: 12px;
        }

        .page-header {
            padding: 1rem;
        }

        .page-header h2 {
            font-size: 1.25rem;
        }

        .page-header p {
            font-size: 0.813rem;
        }

        .table {
            min-width: 800px;
        }
    }

    /* Custom Scrollbar for Better UX */
    .table-responsive::-webkit-scrollbar {
        height: 10px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 5px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 5px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2><i class="bx bx-server"></i> Application Server Monitoring</h2>
                <p class="text-muted mb-0">Monitor and record application server hardware inspection and software updates.</p>
            </div>
            <button class="btn btn-primary" onclick="openMonitoringForm()">
                <i class="bx bx-plus"></i> Add Monitoring Record
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th rowspan="2" class="text-center table-date-header">Date</th>
                    <th rowspan="2" class="text-center table-section-header">Application Server</th>
                    <th colspan="2" class="text-center table-section-header">Hardware Inspection</th>
                    <th colspan="2" class="text-center table-section-header">Software Updates</th>
                    <th rowspan="2" class="text-center table-section-header">Accomplished By</th>
                    <th rowspan="2" class="text-center table-section-header">Remarks</th>
                    <th rowspan="2" class="text-center table-section-header">Actions</th>
                </tr>
                <tr>
                    <th class="text-center">Check and verify servers' harddisk filesystem and capacity</th>
                    <th class="text-center">Check for memory usage (not more than 75%)</th>
                    <th class="text-center">Check and/or install for OS latest available security patch</th>
                    <th class="text-center">Check and/or install OS upgrade</th>
                </tr>
            </thead>
            <tbody id="monitoringTableBody">
                <tr>
                    <td colspan="9" class="empty-state">
                        <i class="bx bx-loader-alt bx-spin"></i>
                        <p>Loading application server monitoring records...</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Monitoring Form Modal -->
<div class="modal fade" id="monitoringModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="monitoringModalTitle">Add Application Server Monitoring Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="monitoringForm">
                <div class="modal-body">
                    <input type="hidden" id="recordId" name="application_id">

                    <!-- Date Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-calendar"></i> Monitoring Date</h5>
                        <div class="mb-3">
                            <label for="monitoringDate" class="form-label required">Date</label>
                            <input type="date" class="form-control" id="monitoringDate" name="monitoring_date" required>
                        </div>
                    </div>

                    <!-- Application Server Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-server"></i> Application Server Information</h5>
                        <div class="mb-3">
                            <label for="applicationServer" class="form-label required">Application Server</label>
                            <input type="text" class="form-control" id="applicationServer" name="application_server"
                                   placeholder="Enter application server name or identifier" required>
                        </div>
                    </div>

                    <!-- Hardware Inspection Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-chip"></i> Hardware Inspection</h5>

                        <div class="mb-3">
                            <label class="form-label required">Check and verify servers' harddisk filesystem and capacity</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="hardwareInspection1Passed" name="hardware_inspection1" value="Passed" required>
                                    <label class="form-check-label" for="hardwareInspection1Passed">Passed</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="hardwareInspection1AtRisk" name="hardware_inspection1" value="At Risk" required>
                                    <label class="form-check-label" for="hardwareInspection1AtRisk">At Risk</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="hardwareInspection1Failed" name="hardware_inspection1" value="Failed" required>
                                    <label class="form-check-label" for="hardwareInspection1Failed">Failed</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="hardwareInspection2" class="form-label required">Check for memory usage (not more than 75%)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="hardwareInspection2" name="hardware_inspection2"
                                       placeholder="Enter memory usage percentage" step="0.1" min="0" max="100" required>
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="text-muted">Recommended: ≤ 75%</small>
                        </div>
                    </div>

                    <!-- Software Updates Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-download"></i> Software Updates</h5>

                        <div class="mb-3">
                            <label class="form-label required">Check and/or install for OS latest available security patch</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="softwareUpdate1Updated" name="software_update1" value="Updated" required>
                                    <label class="form-check-label" for="softwareUpdate1Updated">Updated</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="softwareUpdate1Outdated" name="software_update1" value="Outdated" required>
                                    <label class="form-check-label" for="softwareUpdate1Outdated">Outdated</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Check and/or install OS upgrade</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="softwareUpdate2Updated" name="software_update2" value="Updated" required>
                                    <label class="form-check-label" for="softwareUpdate2Updated">Updated</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="softwareUpdate2Outdated" name="software_update2" value="Outdated" required>
                                    <label class="form-check-label" for="softwareUpdate2Outdated">Outdated</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-note"></i> Remarks</h5>

                        <div class="mb-3">
                            <label for="remarks" class="form-label">Additional Notes</label>
                            <textarea class="form-control" id="remarks" name="remarks" rows="3"
                                      placeholder="Enter any additional observations or notes..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save"></i> Save Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<?= $this->endSection() ?>