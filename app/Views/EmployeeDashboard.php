<?= $this->extend('Layouts/Employee/EmployeeDashboard-Layout') ?>
<?= $this->section('content') ?>

<style>
    .dashboard-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: transform 0.2s, box-shadow 0.2s;
        height: 100%;
    }

    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .stat-card {
        padding: 1.5rem;
        border-left: 4px solid;
    }

    .stat-card.open {
        border-left-color: #3b82f6;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    }

    .stat-card.ongoing {
        border-left-color: #f59e0b;
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    }

    .stat-card.closed {
        border-left-color: #10b981;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    }

    .stat-card.total-assets {
        border-left-color: #8b5cf6;
        background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
    }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.3;
    }

    .assets-table {
        font-size: 0.875rem;
    }

    .assets-table th {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 1rem 0.75rem;
    }

    .assets-table td {
        padding: 0.875rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .assets-table tr:hover {
        background: #f8fafc;
    }

    .badge-status {
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-maintenance {
        background: #fef3c7;
        color: #92400e;
    }

    .page-header {
        margin-bottom: 2rem;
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

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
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
</style>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Welcome back, <?= session()->get('name') ?>!</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card open">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Open Tickets</p>
                        <h2 class="stat-number"><?= $openTickets ?? 0 ?></h2>
                    </div>
                    <i class="bx bx-folder-open stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card ongoing">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">On-Going Tickets</p>
                        <h2 class="stat-number"><?= $ongoingTickets ?? 0 ?></h2>
                    </div>
                    <i class="bx bx-time-five stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card closed">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Closed Tickets</p>
                        <h2 class="stat-number"><?= $closedTickets ?? 0 ?></h2>
                    </div>
                    <i class="bx bx-check-circle stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card total-assets">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">My ICT Assets</p>
                        <h2 class="stat-number"><?= $totalAssets ?? 0 ?></h2>
                    </div>
                    <i class="bx bx-devices stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- ICT Assets Section -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card" style="padding: 0;">
                <div style="padding: 1.5rem 1.5rem 1rem;">
                    <h3 class="section-title mb-0">My ICT Assets</h3>
                </div>

                <div class="table-responsive">
                    <table class="table assets-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 20%;">Property Number</th>
                                <th style="width: 20%;">Serial Number</th>
                                <th style="width: 25%;">Category</th>
                                <th style="width: 20%;">Hardware Type</th>
                                <th style="width: 10%;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($assets)): ?>
                                <?php foreach ($assets as $index => $asset): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <strong><?= esc($asset['property_number'] ?? 'N/A') ?></strong>
                                        </td>
                                        <td><?= esc($asset['serial_number'] ?? 'N/A') ?></td>
                                        <td><?= esc($asset['category_name'] ?? 'N/A') ?></td>
                                        <td><?= esc($asset['hardware_type'] ?? 'N/A') ?></td>
                                        <td>
                                            <?php
                                            $status = strtolower($asset['status'] ?? 'active');
                                            $badgeClass = 'badge-active';
                                            if ($status === 'inactive') {
                                                $badgeClass = 'badge-inactive';
                                            } elseif ($status === 'maintenance') {
                                                $badgeClass = 'badge-maintenance';
                                            }
                                            ?>
                                            <span class="badge-status <?= $badgeClass ?>">
                                                <?= ucfirst($asset['status'] ?? 'Active') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="bx bx-package"></i>
                                        <p class="mb-0">No ICT assets assigned to you yet</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // You can add any dashboard-specific JavaScript here
    console.log('Employee Dashboard loaded');
</script>
<?= $this->endSection() ?>