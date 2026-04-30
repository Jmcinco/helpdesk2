<?= $this->extend('Layouts/Technical/DataManagement-Layout') ?>

<?= $this->section('styles') ?>
<style>
    .page-header {
        background: #fff;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .management-card {
        background: #fff;
        border: 0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        height: 100%;
    }

    .management-card .card-body {
        padding: 1.5rem;
    }

    .management-card h5 {
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .management-card p {
        color: #6c757d;
        min-height: 48px;
    }

    .custom-fields-table th,
    .hardware-types-table th {
        white-space: nowrap;
    }

    .badge-soft {
        background: #f1f3f5;
        color: #495057;
        border: 1px solid #dee2e6;
        font-weight: 500;
    }

    .section-card {
        border: 1px solid #dee2e6;
        border-radius: 10px;
    }

    .section-card .card-header {
        background: #f8f9fa;
        font-weight: 600;
    }

    .multi-select-note {
        font-size: 0.875rem;
        color: #6c757d;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2><i class="bx bx-data"></i> Data Management</h2>
                <p class="text-muted mb-0">Manage ICT data references, hardware types, and dynamic asset custom fields.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-4">
            <div class="card management-card">
                <div class="card-body">
                    <h5><i class="bx bx-desktop"></i> ICT Assets</h5>
                    <p>Create, update, and manage ICT asset inventory records.</p>
                    <a href="<?= base_url('ICTAssetsCreation') ?>" class="btn btn-dark">
                        Open ICT Assets
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card management-card">
                <div class="card-body">
                    <h5><i class="bx bx-cog"></i> Default Fields</h5>
                    <p>Configure default ICT asset fields (Property Number, Serial Number, Status, End User).</p>
                    <button type="button" class="btn btn-dark" onclick="openDefaultFieldsModal()">
                        Manage Default Fields
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card management-card">
                <div class="card-body">
                    <h5><i class="bx bx-list-plus"></i> Asset Custom Fields</h5>
                    <p>Manage dynamic custom fields including lookup fields and hardware-based field visibility.</p>
                    <button type="button" class="btn btn-dark" onclick="openCustomFieldsModal()">
                        Manage Custom Fields
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card management-card">
                <div class="card-body">
                    <h5><i class="bx bx-chip"></i> Hardware Types</h5>
                    <p>Manage the list of hardware types used by ICT assets and custom-field applicability.</p>
                    <button type="button" class="btn btn-dark" onclick="openHardwareTypesModal()">
                        Manage Hardware Types
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card management-card">
                <div class="card-body">
                    <h5><i class="bx bx-server"></i> Data Center Monitoring</h5>
                    <p>Monitor and record data center physical infrastructure, airflow, and power backup status.</p>
                    <a href="<?= base_url('DataCenterMonitoring') ?>" class="btn btn-dark">
                        Open Data Center Monitoring
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DEFAULT FIELDS MODAL -->
<div class="modal fade" id="defaultFieldsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: #000; color: #fff;">
                <h5 class="modal-title"><i class="bx bx-cog"></i> Default Fields Configuration</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="bx bx-info-circle"></i>
                    <strong>Configure Default Fields:</strong>
                    <ul class="mb-0 mt-2">
                        <li><strong>Enabled:</strong> Field will be visible in ICT Assets Creation forms.</li>
                        <li><strong>Disabled:</strong> Field will be hidden from ICT Assets Creation forms.</li>
                        <li><strong>Immutable:</strong> Field can be set during creation but cannot be edited afterward.</li>
                    </ul>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead style="background: #000; color: #fff;">
                            <tr>
                                <th>Field Name</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Immutable</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="defaultFieldsTableBody">
                            <tr>
                                <td colspan="4" class="text-center text-muted">Loading default fields...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- CUSTOM FIELDS MODAL -->
<div class="modal fade" id="customFieldsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asset Custom Fields Management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Custom Fields List</h6>
                    <button type="button" class="btn btn-primary btn-sm" onclick="openFieldForm()">
                        <i class="bx bx-plus"></i> Add Field
                    </button>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-hover custom-fields-table">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Field Name</th>
                                <th>Label</th>
                                <th>Category</th>
                                <th>Type</th>
                                <th>Options / Lookup</th>
                                <th>Applies To Hardware</th>
                                <th>Required</th>
                                <th>Active</th>
                                <th>Sort Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="customFieldsTableBody">
                            <tr>
                                <td colspan="11" class="text-center text-muted">Loading custom fields...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card section-card mb-3" id="fieldScopeCard" style="display:none;">
                    <div class="card-header">Field Scope</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="customFieldCategory" class="form-label">Select Category</label>
                                <select class="form-select" id="customFieldCategory" onchange="handleCustomFieldCategoryChange()">
                                    <option value="">Select Category</option>
                                </select>
                            </div>

                            <div class="col-md-6" id="customFieldHardwareTypeWrapper" style="display:none;">
                                <label for="customFieldHardwareType" class="form-label">Select Hardware Type</label>
                                <select class="form-select" id="customFieldHardwareType" onchange="handleCustomFieldScopeReady()">
                                    <option value="">Select Hardware Type</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Default ICT Asset Fields Configuration -->
                <div class="card section-card mb-3" id="defaultFieldsConfigCard" style="display:none;">
                    <div class="card-header">
                        <strong>Default ICT Asset Fields Configuration</strong>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">
                            Configure visibility and editability of default asset fields for the selected category and hardware type.
                        </p>
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Field Label</th>
                                    <th class="text-center" style="width: 120px;">Enabled</th>
                                    <th class="text-center" style="width: 120px;">Immutable</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Property Number</td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="cfm_property_enabled" checked>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="cfm_property_immutable">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Serial Number</td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="cfm_serial_enabled" checked>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="cfm_serial_immutable">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="cfm_status_enabled" checked>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="cfm_status_immutable">
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>End User</td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="cfm_enduser_enabled" checked>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" id="cfm_enduser_immutable">
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="text-end">
                            <button type="button" class="btn btn-dark btn-sm" onclick="saveDefaultFieldsConfiguration()">
                                <i class="bx bx-save"></i> Save Default Fields Configuration
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card section-card" id="customFieldFormCard" style="display:none;">
                    <div class="card-header">
                        <span id="customFieldFormTitle">Add Custom Field</span>
                    </div>
                    <div class="card-body">
                        <form id="customFieldForm">
                            <input type="hidden" id="fieldId" name="field_id">
                            <input type="hidden" id="selectedCategoryIdForField" name="category_id">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="fieldName" class="form-label">Field Name</label>
                                    <input type="text" class="form-control" id="fieldName" name="field_name" placeholder="e.g. ip_address" required>
                                    <small class="text-muted">Use lowercase letters, numbers, and underscores only.</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="fieldLabel" class="form-label">Field Label</label>
                                    <input type="text" class="form-control" id="fieldLabel" name="field_label" placeholder="e.g. IP Address" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="fieldType" class="form-label">Field Type</label>
                                    <select class="form-select" id="fieldType" name="field_type" required onchange="toggleFieldOptions()">
                                        <option value="">Select Type</option>
                                        <option value="text">Text</option>
                                        <option value="number">Number</option>
                                        <option value="date">Date</option>
                                        <option value="textarea">Textarea</option>
                                        <option value="select">Select</option>
                                        <option value="checkbox">Checkbox</option>
                                        <option value="lookup">Lookup</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="sortOrder" class="form-label">Sort Order</label>
                                    <input type="number" class="form-control" id="sortOrder" name="sort_order" value="0">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label d-block">Required</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="isRequired" name="is_required" value="1">
                                        <label class="form-check-label" for="isRequired">Yes</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label d-block">Active</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="isActive" name="is_active" value="1" checked>
                                        <label class="form-check-label" for="isActive">Yes</label>
                                    </div>
                                </div>

                                <div class="col-12" id="fieldOptionsGroup" style="display:none;">
                                    <label for="fieldOptions" class="form-label">Field Options</label>
                                    <textarea class="form-control" id="fieldOptions" name="field_options" rows="3" placeholder="Comma separated values, e.g. Good,Needs Repair,Unserviceable"></textarea>
                                </div>

                                <div class="col-12" id="lookupOptionsGroup" style="display:none;">
                                    <label for="lookupTable" class="form-label">Lookup Table</label>
                                    <select class="form-select mb-3" id="lookupTable" name="lookup_table" onchange="handleLookupTableChange()">
                                        <option value="">Select Lookup Table</option>
                                        <option value="tblhardware_type">Hardware Types</option>
                                        <option value="tbloperating_system">Operating Systems</option>
                                        <option value="tblbrand">Brands</option>
                                    </select>

                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label for="lookupValueColumn" class="form-label">Value Column</label>
                                            <input type="text" class="form-control" id="lookupValueColumn" name="lookup_value_column" readonly>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="lookupLabelColumn" class="form-label">Label Column</label>
                                            <input type="text" class="form-control" id="lookupLabelColumn" name="lookup_label_column" readonly>
                                        </div>

                                        <div class="col-md-3">
                                            <label for="lookupUiType" class="form-label">Lookup Type</label>
                                            <select class="form-select" id="lookupUiType" name="lookup_ui_type">
                                                <option value="">Select Lookup Type</option>
                                                <option value="dropdown">Dropdown</option>
                                                <option value="select">Select</option>
                                                <option value="search">Search</option>
                                            </select>
                                        </div>
                                    </div>

                                    <small class="text-muted d-block mt-2">
                                        Lookup fields load options directly from the selected table.
                                    </small>
                                </div>
                            </div>

                            <div class="mt-3 d-flex gap-2">
                                <button type="button" class="btn btn-primary" onclick="saveCustomField()">
                                    <i class="bx bx-save"></i> Save
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="closeFieldForm()">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- HARDWARE TYPES MODAL -->
<div class="modal fade" id="hardwareTypesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hardware Types Management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Hardware Types List</h6>
                    <button type="button" class="btn btn-primary btn-sm" onclick="openHardwareTypeForm()">
                        <i class="bx bx-plus"></i> Add Hardware Type
                    </button>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-hover hardware-types-table">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Hardware Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="hardwareTypesTableBody">
                            <tr>
                                <td colspan="3" class="text-center text-muted">Loading hardware types...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card section-card" id="hardwareTypeFormCard" style="display:none;">
                    <div class="card-header">
                        <span id="hardwareTypeFormTitle">Add Hardware Type</span>
                    </div>
                    <div class="card-body">
                        <form id="hardwareTypeForm">
                            <input type="hidden" id="hardwareTypeId" name="hardware_id">

                            <div class="mb-3">
                                <label for="hardwareTypeName" class="form-label">Hardware Type Name</label>
                                <input type="text" class="form-control" id="hardwareTypeName" name="hardware_type" placeholder="e.g. Desktop, Laptop, Tablet" required>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary" onclick="saveHardwareType()">
                                    <i class="bx bx-save"></i> Save
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="closeHardwareTypeForm()">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>