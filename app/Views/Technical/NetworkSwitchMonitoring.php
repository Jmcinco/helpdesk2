<?= $this->extend('Layouts/Technical/NetworkSwitchMonitoring-Layout') ?>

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
        min-width: 1000px;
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
            min-width: 1100px;
        }
    }

    /* Standard Desktop & MacBook Pro 16" (1440px - 1920px) */
    @media screen and (max-width: 1920px) {
        .table {
            min-width: 1050px;
        }
    }

    /* MacBook Pro 13"/14" & Windows Laptop (1366px - 1440px) */
    @media screen and (max-width: 1440px) {
        .table {
            min-width: 1000px;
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
            min-width: 950px;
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
            min-width: 900px;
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
            min-width: 850px;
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
            min-width: 750px;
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
                <h2><i class="bx bx-sitemap"></i> Network Switch Monitoring</h2>
                <p class="text-muted mb-0">Monitor and record network switch port status, logs, and backup configurations.</p>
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
                    <th rowspan="2" class="text-center table-section-header">Network Switch</th>
                    <th colspan="2" class="text-center table-section-header">Accessibility</th>
                    <th colspan="1" class="text-center table-section-header">Backup</th>
                    <th rowspan="2" class="text-center table-section-header">Accomplished By</th>
                    <th rowspan="2" class="text-center table-section-header">Remarks</th>
                    <th rowspan="2" class="text-center table-section-header">Actions</th>
                </tr>
                <tr>
                    <th class="text-center">Check the status and usage of switch ports</th>
                    <th class="text-center">Check switch logs for potential issues or security events</th>
                    <th class="text-center">Back up the switch's configuration</th>
                </tr>
            </thead>
            <tbody id="monitoringTableBody">
                <tr>
                    <td colspan="8" class="empty-state">
                        <i class="bx bx-loader-alt bx-spin"></i>
                        <p>Loading network switch monitoring records...</p>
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
                <h5 class="modal-title" id="monitoringModalTitle">Add Network Switch Monitoring Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="monitoringForm">
                <div class="modal-body">
                    <input type="hidden" id="recordId" name="switch_id">

                    <!-- Date Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-calendar"></i> Monitoring Date</h5>
                        <div class="mb-3">
                            <label for="monitoringDate" class="form-label required">Date</label>
                            <input type="date" class="form-control" id="monitoringDate" name="monitoring_date" required>
                        </div>
                    </div>

                    <!-- Network Switch Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-sitemap"></i> Network Switch Information</h5>
                        <div class="mb-3">
                            <label for="networkSwitch" class="form-label required">Network Switch</label>
                            <select class="form-select" id="networkSwitch" name="network_switch" required>
                                <option value="">Select Network Switch</option>
                            </select>
                        </div>
                    </div>

                    <!-- Accessibility Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-check-shield"></i> Switch Accessibility</h5>

                        <div class="mb-3">
                            <label class="form-label required">Check the status and usage of switch ports</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="accessibility1Passed" name="accessibility1" value="Passed" required>
                                    <label class="form-check-label" for="accessibility1Passed">Passed</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="accessibility1Failed" name="accessibility1" value="Failed" required>
                                    <label class="form-check-label" for="accessibility1Failed">Failed</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Check switch logs for potential issues or security events</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="accessibility2Passed" name="accessibility2" value="Passed" required>
                                    <label class="form-check-label" for="accessibility2Passed">Passed</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="accessibility2Failed" name="accessibility2" value="Failed" required>
                                    <label class="form-check-label" for="accessibility2Failed">Failed</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Backup Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-save"></i> Configuration Backup</h5>

                        <div class="mb-3">
                            <label class="form-label required">Back up the switch's configuration</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="backupYes" name="backup" value="Yes" required>
                                    <label class="form-check-label" for="backupYes">Yes</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="backupNo" name="backup" value="No" required>
                                    <label class="form-check-label" for="backupNo">No</label>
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