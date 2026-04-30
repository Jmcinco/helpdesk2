<?= $this->extend('Layouts/Admin/DataManagement-Layout') ?>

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
        <div class="col-md-6">
            <div class="card management-card">
                <div class="card-body">
                    <h5><i class="bx bx-list-plus"></i> Asset Custom Fields & Default Fields</h5>
                    <p>Manage custom fields and configure default field visibility per category/hardware type.</p>
                    <button type="button" class="btn btn-dark" onclick="openCustomFieldsModal()">
                        Manage Fields Configuration
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6">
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

                <!-- Default Fields Configuration -->
                <div class="card section-card mb-3" id="defaultFieldsCard" style="display:none;">
                    <div class="card-header">Default ICT Asset Fields Configuration</div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">Configure visibility and editability of default asset fields for the selected category and hardware type.</p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Field Label</th>
                                        <th style="width: 100px;" class="text-center">Enabled</th>
                                        <th style="width: 100px;" class="text-center">Immutable</th>
                                    </tr>
                                </thead>
                                <tbody id="defaultFieldsTableBody">
                                    <tr>
                                        <td>Property Number</td>
                                        <td class="text-center">
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" id="default_property_number_enabled" checked>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" id="default_property_number_immutable">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Serial Number</td>
                                        <td class="text-center">
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" id="default_serial_number_enabled" checked>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" id="default_serial_number_immutable">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td class="text-center">
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" id="default_status_enabled" checked>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" id="default_status_immutable">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>End User</td>
                                        <td class="text-center">
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" id="default_end_user_enabled" checked>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" id="default_end_user_immutable">
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <button type="button" class="btn btn-primary" onclick="saveDefaultFieldsConfig()">
                                <i class="bx bx-save"></i> Save Default Fields Configuration
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card section-card" id="customFieldFormCard" style="display:none;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span id="customFieldFormTitle">Add Custom Fields</span>
                        <button type="button" class="btn btn-sm btn-success" onclick="addMoreCustomFieldForm()">
                            <i class="bx bx-plus"></i> Add More
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="customFieldFormsContainer"></div>

                        <div class="mt-3 d-flex gap-2">
                            <button type="button" class="btn btn-primary" onclick="saveAllCustomFields()">
                                <i class="bx bx-save"></i> Save All
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="closeFieldForm()">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Hidden Template for Custom Field Form -->
                <template id="customFieldFormTemplate">
                    <div class="custom-field-form-item border rounded p-3 mb-3 position-relative" style="background-color: #f8f9fa;">
                        <button type="button" class="btn btn-sm btn-danger position-absolute" style="top: 10px; right: 10px; z-index: 10;" onclick="removeCustomFieldForm(this)" title="Remove this field">
                            <i class="bx bx-trash"></i> Remove
                        </button>
                        <form class="custom-field-form">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Field Name</label>
                                    <input type="text" class="form-control field-name" name="field_name" placeholder="e.g. ip_address" required>
                                    <small class="text-muted">Use lowercase letters, numbers, and underscores only.</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Field Label</label>
                                    <input type="text" class="form-control field-label" name="field_label" placeholder="e.g. IP Address" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Field Type</label>
                                    <select class="form-select field-type" name="field_type" required onchange="toggleFieldOptionsForForm(this)">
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
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-control field-sort-order" name="sort_order" value="0">
                                </div>

 <div class="col-md-2">
                                    <label class="form-label d-block">Required</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input field-required" type="checkbox" name="is_required" value="1">
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label d-block">Immutable</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input field-immutable" type="checkbox" name="is_immutable" value="1">
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label d-block">Active</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input field-active" type="checkbox" name="is_active" value="1" checked>
                                        <label class="form-check-label">Yes</label>
                                    </div>
                                </div>

                                <div class="col-12 field-options-group" style="display:none;">
                                    <label class="form-label">Field Options</label>
                                    <textarea class="form-control field-options" name="field_options" rows="3" placeholder="Comma separated values, e.g. Good,Needs Repair,Unserviceable"></textarea>
                                </div>

                                <div class="col-12 lookup-options-group" style="display:none;">
                                    <label class="form-label">Lookup Table</label>
                                    <select class="form-select field-lookup-table mb-3" name="lookup_table" onchange="handleLookupTableChangeForForm(this)">
                                        <option value="">Select Lookup Table</option>
                                        <option value="tblhardware_type">Hardware Types</option>
                                        <option value="tbloperating_system">Operating Systems</option>
                                        <option value="tblbrand">Brands</option>
                                    </select>

                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">Value Column</label>
                                            <input type="text" class="form-control field-lookup-value" name="lookup_value_column" readonly>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Label Column</label>
                                            <input type="text" class="form-control field-lookup-label" name="lookup_label_column" readonly>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Lookup Type</label>
                                            <select class="form-select field-lookup-ui" name="lookup_ui_type">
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
                        </form>
                    </div>
                </template>
            </div>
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
                        <i class="bx bx-plus"></i> Add Equipment Type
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