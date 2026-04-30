<?= $this->extend('Layouts/Technical/DataCenterMonitoring-Layout') ?>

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
        overflow: hidden;
    }

    .table {
        border: 1px solid #000;
        background: #fff;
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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2><i class="bx bx-server"></i> Data Center Monitoring</h2>
                <p class="text-muted mb-0">Monitor and record data center physical infrastructure, airflow, and power backup status.</p>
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
                    <th colspan="4" class="text-center table-section-header">Physical Inspection</th>
                    <th rowspan="2" class="text-center table-section-header">Airflow check</th>
                    <th rowspan="2" class="text-center table-section-header">Power Backup</th>
                    <th rowspan="2" class="text-center table-section-header">Accomplished By</th>
                    <th rowspan="2" class="text-center table-section-header">Remarks</th>
                    <th rowspan="2" class="text-center table-section-header">Actions</th>
                </tr>
                <tr>
                    <th class="text-center">Check and clean Datacenter / Server area</th>
                    <th class="text-center">Check and clean Server racks</th>
                    <th class="text-center">Check if power and data cables are arranged neatly and orderly</th>
                    <th class="text-center">Check for signs of wear on connector and wires</th>
                </tr>
            </thead>
            <tbody id="monitoringTableBody">
                <tr>
                    <td colspan="8" class="empty-state">
                        <i class="bx bx-loader-alt bx-spin"></i>
                        <p>Loading monitoring records...</p>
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
                <h5 class="modal-title" id="monitoringModalTitle">Add Monitoring Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="monitoringForm">
                <div class="modal-body">
                    <input type="hidden" id="recordId" name="dc_id">

                    <!-- Date Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-calendar"></i> Monitoring Date</h5>
                        <div class="mb-3">
                            <label for="monitoringDate" class="form-label required">Date</label>
                            <input type="date" class="form-control" id="monitoringDate" name="monitoring_date" required>
                        </div>
                    </div>

                    <!-- Physical Infrastructure Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-building"></i> Physical Infrastructure</h5>

                        <div class="mb-3">
                            <label class="form-label required">Check and clean Datacenter / Server area</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="physical1Good" name="physical_1" value="Good" required>
                                    <label class="form-check-label" for="physical1Good">Good</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="physical1NotGood" name="physical_1" value="Not Good" required>
                                    <label class="form-check-label" for="physical1NotGood">Not Good</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Check and clean Server racks</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="physical2Good" name="physical_2" value="Good" required>
                                    <label class="form-check-label" for="physical2Good">Good</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="physical2NotGood" name="physical_2" value="Not Good" required>
                                    <label class="form-check-label" for="physical2NotGood">Not Good</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Check if power and data cables are arranged neatly and orderly</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="physical3Good" name="physical_3" value="Good" required>
                                    <label class="form-check-label" for="physical3Good">Good</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="physical3NotGood" name="physical_3" value="Not Good" required>
                                    <label class="form-check-label" for="physical3NotGood">Not Good</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label required">Check for signs of wear on connector and wires</label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="physical4Good" name="physical_4" value="Good" required>
                                    <label class="form-check-label" for="physical4Good">Good</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" class="form-check-input" id="physical4NotGood" name="physical_4" value="Not Good" required>
                                    <label class="form-check-label" for="physical4NotGood">Not Good</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Environmental Monitoring Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-wind"></i> Environmental Monitoring</h5>

                        <div class="mb-3">
                            <label for="airflow" class="form-label required">Acceptable room temperature (at least 23°C)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="airflow" name="airflow"
                                       placeholder="Enter temperature" step="0.1" min="0" max="100" required>
                                <span class="input-group-text">°C</span>
                            </div>
                            <small class="text-muted">Recommended: ≥ 23°C</small>
                        </div>
                    </div>

                    <!-- Power Backup Section -->
                    <div class="form-section">
                        <h5><i class="bx bx-battery"></i> Power Backup</h5>

                        <div class="mb-3">
                            <label for="powerBackup" class="form-label required">Check UPS load (not more than 75% load)</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="powerBackup" name="power_backup"
                                       placeholder="Enter UPS load" step="0.1" min="0" max="100" required>
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="text-muted">Recommended: ≤ 75%</small>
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