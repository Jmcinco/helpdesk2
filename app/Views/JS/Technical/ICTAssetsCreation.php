<script>
let allAssets = [];
let filteredAssets = [];
let categories = [];
let brands = [];
let operatingSystems = [];
let hardwareTypes = [];
let customFields = [];
let currentEditId = null;
let searchTimeout = null;
let selectedCategoryFilter = '';

const ITEMS_PER_PAGE = 10;
let currentPage = 1;

document.addEventListener('DOMContentLoaded', function () {
    loadCategories();
    loadBrands();
    loadOperatingSystems();
    loadHardwareTypes();
    loadAssets();

    document.getElementById('categorySelect').addEventListener('change', handleCategoryChange);
    document.getElementById('hardwareTypeSelect').addEventListener('change', handleHardwareTypeChange);

    setupEndUserSearch();
});

async function loadCategories() {
    try {
        const response = await fetch('<?= base_url('technical/getAssetCategories') ?>');
        const data = await response.json();

        if (data.success) {
            categories = data.categories || [];
            populateCategoryDropdown();
            populateCategoryFilter();
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

async function loadBrands(hardwareId = null) {
    try {
        let url = '<?= base_url('technical/getBrands') ?>';
        if (hardwareId) {
            url += `?hardware_id=${hardwareId}`;
        }

        const response = await fetch(url);
        const data = await response.json();

        if (data.success) {
            brands = data.brands || [];
        }
    } catch (error) {
        console.error('Error loading brands:', error);
    }
}

async function loadOperatingSystems() {
    try {
        const response = await fetch('<?= base_url('technical/getOperatingSystems') ?>');
        const data = await response.json();

        if (data.success) {
            operatingSystems = data.operatingSystems || [];
        }
    } catch (error) {
        console.error('Error loading operating systems:', error);
    }
}

async function loadHardwareTypes() {
    try {
        const response = await fetch('<?= base_url('technical/getHardwareTypes') ?>');
        const data = await response.json();

        if (data.success) {
            hardwareTypes = data.hardwareTypes || [];
            populateHardwareTypeDropdown();
        }
    } catch (error) {
        console.error('Error loading hardware types:', error);
    }
}

async function loadAssets() {
    try {
        const response = await fetch('<?= base_url('technical/getAllAssets') ?>');
        const data = await response.json();

        if (data.success) {
            allAssets = data.assets || [];
            filteredAssets = allAssets;
            displayAssets();
        }
    } catch (error) {
        console.error('Error loading assets:', error);
        document.getElementById('assetsTableBody').innerHTML = `
            <tr>
                <td colspan="8" class="empty-state">
                    <i class="bx bx-info-circle"></i>
                    <p>Failed to load assets</p>
                </td>
            </tr>
        `;
    }
}

async function loadCustomFields(values = {}) {
    try {
        const categoryId = document.getElementById('categorySelect').value || '';
        const hardwareId = document.getElementById('hardwareTypeSelect').value || '';

        console.log('Loading custom fields for category:', categoryId, 'hardware:', hardwareId);

        if (!categoryId) {
            renderCustomFields([], {});
            return;
        }

        let url = '<?= base_url('technical/getAssetCustomFields') ?>';
        const params = new URLSearchParams();

        params.append('category_id', categoryId);
        if (hardwareId) {
            params.append('hardware_id', hardwareId);
        }

        url += '?' + params.toString();
        console.log('Fetching custom fields from:', url);

        const response = await fetch(url);
        const data = await response.json();

        console.log('Custom fields response:', data);

        if (data.success) {
            customFields = data.fields || [];
            console.log('Rendering', customFields.length, 'custom fields');
            renderCustomFields(customFields, values);
        } else {
            console.warn('Failed to load custom fields:', data.message);
            renderCustomFields([], {});
        }
    } catch (error) {
        console.error('Error loading custom fields:', error);
        renderCustomFields([], {});
    }
}

function renderCustomFields(fields, values = {}) {
    const card = document.getElementById('customFieldsCard');
    const container = document.getElementById('customFieldsContainer');

    if (!fields || fields.length === 0) {
        card.style.display = 'none';
        container.innerHTML = '<div class="col-12 text-muted">No custom fields available.</div>';
        return;
    }

    card.style.display = 'block';
    container.innerHTML = '';

    fields.forEach(field => {
        const fieldId = field.field_id;
        const fieldName = `custom_fields[${fieldId}]`;
        const savedValue = values[fieldId] ?? '';
        const isRequired = parseInt(field.is_required) === 1;
        const fieldType = String(field.field_type || '').toLowerCase();

        let html = `
            <div class="col-md-6 mb-3">
                <label class="form-label">
                    ${escapeHtml(field.field_label)}
                    ${isRequired ? '<span class="text-danger">*</span>' : ''}
                </label>
        `;

        switch (fieldType) {
            case 'text':
                html += `
                    <input type="text"
                           class="form-control"
                           name="${fieldName}"
                           value="${escapeHtml(savedValue)}"
                           ${isRequired ? 'required' : ''}>
                `;
                break;

            case 'number':
                html += `
                    <input type="number"
                           class="form-control"
                           name="${fieldName}"
                           value="${escapeHtml(savedValue)}"
                           ${isRequired ? 'required' : ''}>
                `;
                break;

            case 'date':
                html += `
                    <input type="date"
                           class="form-control"
                           name="${fieldName}"
                           value="${escapeHtml(savedValue)}"
                           ${isRequired ? 'required' : ''}>
                `;
                break;

            case 'textarea':
                html += `
                    <textarea class="form-control"
                              rows="3"
                              name="${fieldName}"
                              ${isRequired ? 'required' : ''}>${escapeHtml(savedValue)}</textarea>
                `;
                break;

            case 'select':
                html += `<select class="form-select" name="${fieldName}" ${isRequired ? 'required' : ''}>`;
                html += `<option value="">Select</option>`;

                (field.field_options || '').split(',').forEach(option => {
                    option = option.trim();
                    if (!option) return;

                    const selected = String(savedValue) === option ? 'selected' : '';
                    html += `<option value="${escapeHtml(option)}" ${selected}>${escapeHtml(option)}</option>`;
                });

                html += `</select>`;
                break;

            case 'checkbox':
                const checkedValues = savedValue ? String(savedValue).split(',').map(v => v.trim()) : [];

                (field.field_options || '').split(',').forEach(option => {
                    option = option.trim();
                    if (!option) return;

                    const checked = checkedValues.includes(option) ? 'checked' : '';
                    html += `
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="${fieldName}[]"
                                   value="${escapeHtml(option)}"
                                   ${checked}>
                            <label class="form-check-label">${escapeHtml(option)}</label>
                        </div>
                    `;
                });
                break;

            case 'lookup':
                const lookupUiType = String(field.lookup_ui_type || 'dropdown').toLowerCase();

                if (lookupUiType === 'search') {
                    html += `
                        <div class="lookup-search-container">
                            <input type="text"
                                   class="form-control lookup-search-input"
                                   id="lookup-search-input-${fieldId}"
                                   placeholder="Search ${escapeHtml(field.field_label)}..."
                                   autocomplete="off"
                                   ${isRequired ? 'required' : ''}>
                            <input type="hidden"
                                   name="${fieldName}"
                                   id="lookup-hidden-${fieldId}"
                                   value="${escapeHtml(savedValue)}">
                            <div class="lookup-search-results" id="lookup-results-${fieldId}"></div>
                        </div>
                        <div id="lookup-selected-${fieldId}"></div>
                        <div class="lookup-help-text">Type to search and select one option.</div>
                    `;
                } else {
                    html += `
                        <select class="form-select"
                                name="${fieldName}"
                                id="lookup-field-${fieldId}"
                                ${isRequired ? 'required' : ''}>
                            <option value="">Loading...</option>
                        </select>
                    `;
                }
                break;

            default:
                html += `
                    <input type="text"
                           class="form-control"
                           name="${fieldName}"
                           value="${escapeHtml(savedValue)}"
                           ${isRequired ? 'required' : ''}>
                `;
                break;
        }

        html += `</div>`;
        container.insertAdjacentHTML('beforeend', html);

        if (fieldType === 'lookup') {
            const lookupUiType = String(field.lookup_ui_type || 'dropdown').toLowerCase();
            if (lookupUiType === 'search') {
                initializeLookupSearchField(field, savedValue);
            } else {
                loadLookupOptions(field, savedValue);
            }
        }
    });
}

async function loadLookupOptions(field, savedValue = '') {
    try {
        const response = await fetch(`<?= base_url('technical/getCustomFieldLookupOptions') ?>/${field.field_id}`);
        const data = await response.json();

        const select = document.getElementById(`lookup-field-${field.field_id}`);
        if (!select) return;

        if (!data.success) {
            select.innerHTML = '<option value="">Failed to load options</option>';
            return;
        }

        let html = '<option value="">Select</option>';

        (data.options || []).forEach(option => {
            const selected = String(savedValue) === String(option.value) ? 'selected' : '';
            html += `<option value="${escapeHtml(option.value)}" ${selected}>${escapeHtml(option.label)}</option>`;
        });

        select.innerHTML = html;
    } catch (error) {
        console.error('Error loading lookup options:', error);

        const select = document.getElementById(`lookup-field-${field.field_id}`);
        if (select) {
            select.innerHTML = '<option value="">Failed to load options</option>';
        }
    }
}

async function initializeLookupSearchField(field, savedValue = '') {
    try {
        const response = await fetch(`<?= base_url('technical/getCustomFieldLookupOptions') ?>/${field.field_id}`);
        const data = await response.json();

        const input = document.getElementById(`lookup-search-input-${field.field_id}`);
        const hidden = document.getElementById(`lookup-hidden-${field.field_id}`);
        const results = document.getElementById(`lookup-results-${field.field_id}`);
        const selectedBox = document.getElementById(`lookup-selected-${field.field_id}`);

        if (!input || !hidden || !results || !selectedBox) return;

        if (!data.success) {
            results.innerHTML = `<div class="lookup-search-item text-muted">Failed to load options</div>`;
            return;
        }

        const options = data.options || [];
        field._lookupOptions = options;

        if (savedValue !== null && savedValue !== undefined && String(savedValue) !== '') {
            const matched = options.find(opt => String(opt.value) === String(savedValue));
            if (matched) {
                hidden.value = matched.value;
                input.value = matched.label;
                renderSelectedLookup(field.field_id, matched);
            }
        }

        input.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();

            if (!keyword) {
                hidden.value = '';
                selectedBox.innerHTML = '';
                results.classList.remove('show');
                results.innerHTML = '';
                return;
            }

            const filtered = options.filter(opt =>
                String(opt.label).toLowerCase().includes(keyword) ||
                String(opt.value).toLowerCase().includes(keyword)
            );

            if (filtered.length === 0) {
                results.innerHTML = `<div class="lookup-search-item text-muted">No results found</div>`;
                results.classList.add('show');
                return;
            }

            results.innerHTML = filtered.map(opt => `
                <div class="lookup-search-item"
                     onclick="selectLookupSearchOption(${field.field_id}, '${jsEscape(opt.value)}', '${jsEscape(opt.label)}')">
                    <div class="lookup-option-label">${escapeHtml(opt.label)}</div>
                    <div class="lookup-option-value">${escapeHtml(opt.value)}</div>
                </div>
            `).join('');

            results.classList.add('show');
        });
    } catch (error) {
        console.error('Error initializing lookup search field:', error);
    }
}

function selectLookupSearchOption(fieldId, value, label) {
    const input = document.getElementById(`lookup-search-input-${fieldId}`);
    const hidden = document.getElementById(`lookup-hidden-${fieldId}`);
    const results = document.getElementById(`lookup-results-${fieldId}`);

    if (!input || !hidden || !results) return;

    input.value = label;
    hidden.value = value;
    results.classList.remove('show');

    renderSelectedLookup(fieldId, { value, label });
}

function renderSelectedLookup(fieldId, option) {
    const selectedBox = document.getElementById(`lookup-selected-${fieldId}`);
    if (!selectedBox) return;

    selectedBox.innerHTML = `
        <div class="selected-lookup-badge">
            <div>
                <strong>${escapeHtml(option.label)}</strong>
                <br>
                <small class="text-muted">${escapeHtml(option.value)}</small>
            </div>
            <span class="remove-lookup" onclick="removeSelectedLookup(${fieldId})">×</span>
        </div>
    `;
}

function removeSelectedLookup(fieldId) {
    const input = document.getElementById(`lookup-search-input-${fieldId}`);
    const hidden = document.getElementById(`lookup-hidden-${fieldId}`);
    const selectedBox = document.getElementById(`lookup-selected-${fieldId}`);
    const results = document.getElementById(`lookup-results-${fieldId}`);

    if (input) input.value = '';
    if (hidden) hidden.value = '';
    if (selectedBox) selectedBox.innerHTML = '';
    if (results) {
        results.classList.remove('show');
        results.innerHTML = '';
    }
}

function populateCategoryDropdown() {
    const select = document.getElementById('categorySelect');
    select.innerHTML = '<option value="">Select Category</option>';

    const excludedCategories = ['APPLICATION SYSTEM', 'SOFTWARE', 'NETWORK / CONNECTIVITY', 'OTHERS'];

    categories.forEach(category => {
        if (excludedCategories.includes(String(category.category_name).toUpperCase())) return;

        const option = document.createElement('option');
        option.value = category.cat_id;
        option.textContent = category.category_name;
        select.appendChild(option);
    });
}

function populateCategoryFilter() {
    const filterSelect = document.getElementById('categoryFilter');
    filterSelect.innerHTML = '<option value="">All Categories</option>';

    const excludedCategories = ['APPLICATION SYSTEM', 'SOFTWARE', 'NETWORK / CONNECTIVITY'];

    categories.forEach(category => {
        if (excludedCategories.includes(String(category.category_name).toUpperCase())) return;

        const option = document.createElement('option');
        option.value = category.cat_id;
        option.textContent = category.category_name;
        filterSelect.appendChild(option);
    });
}

function populateHardwareTypeDropdown() {
    const select = document.getElementById('hardwareTypeSelect');
    select.innerHTML = '<option value="">Select Type</option>';

    hardwareTypes.forEach(type => {
        const option = document.createElement('option');
        option.value = type.hardware_id;
        option.textContent = type.hardware_type;
        select.appendChild(option);
    });
}

function handleCategoryChange() {
    const selectedCategoryId = document.getElementById('categorySelect').value;
    const hardwareTypeField = document.getElementById('hardwareTypeField');
    const hardwareTypeSelect = document.getElementById('hardwareTypeSelect');
    const propertySerialRow = document.getElementById('propertySerialRow');
    const statusEndUserRow = document.getElementById('statusEndUserRow');

    if (!selectedCategoryId) {
        hardwareTypeField.style.display = 'none';
        hardwareTypeSelect.value = '';
        hardwareTypeSelect.removeAttribute('required');

        propertySerialRow.style.display = 'none';
        statusEndUserRow.style.display = 'none';

        document.getElementById('propertyNumberInput').removeAttribute('required');
        document.getElementById('serialNumberInput').removeAttribute('required');
        document.getElementById('statusSelect').removeAttribute('required');

        renderCustomFields([], {});
        return;
    }

    const selectedCategory = categories.find(c => c.cat_id == selectedCategoryId);
    const categoryName = selectedCategory ? String(selectedCategory.category_name).toUpperCase() : '';

    propertySerialRow.style.display = 'flex';
    statusEndUserRow.style.display = 'flex';

    document.getElementById('propertyNumberInput').setAttribute('required', 'required');
    document.getElementById('serialNumberInput').setAttribute('required', 'required');
    document.getElementById('statusSelect').setAttribute('required', 'required');

    if (categoryName.includes('HARDWARE')) {
        hardwareTypeField.style.display = 'block';
        hardwareTypeSelect.setAttribute('required', 'required');
        // Don't load custom fields yet - wait for hardware type selection
        renderCustomFields([], {});
    } else {
        hardwareTypeField.style.display = 'none';
        hardwareTypeSelect.value = '';
        hardwareTypeSelect.removeAttribute('required');
        // For non-hardware categories, load custom fields immediately
        loadCustomFields();
    }
}

function handleHardwareTypeChange() {
    const selectedTypeId = document.getElementById('hardwareTypeSelect').value;

    if (selectedTypeId) {
        loadBrands(selectedTypeId);
        loadCustomFields();
    } else {
        loadBrands();
        renderCustomFields([], {});
    }
}

function displayAssets() {
    const tbody = document.getElementById('assetsTableBody');
    const assetsToDisplay = selectedCategoryFilter ? filteredAssets : allAssets;

    if (!assetsToDisplay || assetsToDisplay.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="empty-state">
                    <i class="bx bx-info-circle"></i>
                    <p>${selectedCategoryFilter ? 'No assets found for this category' : 'No assets found'}</p>
                </td>
            </tr>
        `;
        document.getElementById('paginationInfo').textContent = 'Showing 0 of 0 items';
        document.getElementById('pagination').innerHTML = '';
        return;
    }

    const totalPages = Math.ceil(assetsToDisplay.length / ITEMS_PER_PAGE);
    const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
    const endIndex = startIndex + ITEMS_PER_PAGE;
    const paginatedAssets = assetsToDisplay.slice(startIndex, endIndex);

    let html = '';
    paginatedAssets.forEach(asset => {
        html += `
            <tr>
                <td>${asset.asset_id}</td>
                <td>${escapeHtml(asset.category_name || 'N/A')}</td>
                <td>${escapeHtml(asset.hardware_type || 'N/A')}</td>
                <td>${escapeHtml(asset.property_number || 'N/A')}</td>
                <td>${escapeHtml(asset.serial_number || 'N/A')}</td>
                <td><span class="badge ${getStatusClass(asset.status)}">${escapeHtml(asset.status || 'N/A')}</span></td>
                <td>${escapeHtml(asset.end_user_name || 'Not Assigned')}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-sm btn-info btn-action" onclick="viewAsset(${asset.asset_id})">
                            <i class="bx bx-show"></i> View
                        </button>
                        <button class="btn btn-sm btn-warning btn-action" onclick="editAsset(${asset.asset_id})">
                            <i class="bx bx-edit"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger btn-action" onclick="deleteAsset(${asset.asset_id})">
                            <i class="bx bx-trash"></i> Delete
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;

    document.getElementById('paginationInfo').textContent =
        `Showing ${startIndex + 1}-${Math.min(endIndex, assetsToDisplay.length)} of ${assetsToDisplay.length} items`;

    renderPagination('pagination', currentPage, totalPages, (page) => {
        currentPage = page;
        displayAssets();
    });
}

function filterAssetsByCategory() {
    selectedCategoryFilter = document.getElementById('categoryFilter').value;

    filteredAssets = selectedCategoryFilter === ''
        ? allAssets
        : allAssets.filter(asset => asset.category_id == selectedCategoryFilter);

    currentPage = 1;
    displayAssets();
}

function renderPagination(paginationId, currentPage, totalPages, onPageChange) {
    const container = document.getElementById(paginationId);

    if (totalPages <= 1) {
        container.innerHTML = '';
        return;
    }

    let html = `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="event.preventDefault(); ${currentPage > 1 ? `(${onPageChange})(${currentPage - 1})` : ''}">
                <i class="bx bx-chevron-left"></i>
            </a>
        </li>
    `;

    for (let i = 1; i <= totalPages; i++) {
        html += `
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="event.preventDefault(); (${onPageChange})(${i})">${i}</a>
            </li>
        `;
    }

    html += `
        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="event.preventDefault(); ${currentPage < totalPages ? `(${onPageChange})(${currentPage + 1})` : ''}">
                <i class="bx bx-chevron-right"></i>
            </a>
        </li>
    `;

    container.innerHTML = html;
}

function getStatusClass(status) {
    switch (status) {
        case 'Good Condition': return 'bg-success';
        case 'Needing Repair': return 'bg-warning';
        case 'Unserviceable': return 'bg-danger';
        case 'Obsolete': return 'bg-secondary';
        case 'Not used since purchase / delivery': return 'bg-info';
        default: return 'bg-secondary';
    }
}

function exportToCSV() {
    if (allAssets.length === 0) {
        alert('No data to export');
        return;
    }

    const headers = ['ID', 'Category', 'Hardware Type', 'Property Number', 'Serial Number', 'Status', 'End User'];
    const filename = 'ICT_Assets_' + new Date().toISOString().slice(0, 10) + '.csv';

    let csvContent = '\uFEFF';
    csvContent += headers.map(h => `"${h}"`).join(',') + '\r\n';

    allAssets.forEach(asset => {
        const row = [
            asset.asset_id || '',
            asset.category_name || '',
            asset.hardware_type || '',
            asset.property_number || '',
            asset.serial_number || '',
            asset.status || '',
            asset.end_user_name || 'Not Assigned'
        ];
        csvContent += row.map(cell => `"${String(cell).replace(/"/g, '""')}"`).join(',') + '\r\n';
    });

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function openCreateModal() {
    currentEditId = null;

    document.getElementById('assetModalTitle').textContent = 'Create ICT Asset';
    document.getElementById('assetForm').reset();
    document.getElementById('assetId').value = '';
    document.getElementById('preselectedCategory').value = '';

    document.getElementById('endUserId').value = '';
    document.getElementById('selectedUserBadge').innerHTML = '';

    document.getElementById('categoryField').style.display = 'block';
    document.getElementById('categorySelect').setAttribute('required', 'required');
    document.getElementById('hardwareTypeField').style.display = 'none';
    document.getElementById('propertySerialRow').style.display = 'none';
    document.getElementById('statusEndUserRow').style.display = 'none';

    document.getElementById('propertyNumberInput').removeAttribute('required');
    document.getElementById('serialNumberInput').removeAttribute('required');
    document.getElementById('statusSelect').removeAttribute('required');

    renderCustomFields([], {});
    new bootstrap.Modal(document.getElementById('assetModal')).show();
}

async function editAsset(assetId) {
    try {
        const response = await fetch(`<?= base_url('technical/getAssetDetails') ?>/${assetId}`);
        const data = await response.json();

        if (!data.success) {
            alert(data.message || 'Failed to load asset details');
            return;
        }

        const asset = data.asset;
        const customValues = data.custom_values || data.customValues || {};

        currentEditId = assetId;
        document.getElementById('assetModalTitle').textContent = 'Edit ICT Asset';
        document.getElementById('assetId').value = asset.asset_id;
        document.getElementById('preselectedCategory').value = '';

        document.getElementById('categoryField').style.display = 'block';
        document.getElementById('categorySelect').setAttribute('required', 'required');
        document.getElementById('categorySelect').value = asset.category_id || '';

        document.getElementById('propertyNumberInput').value = asset.property_number || '';
        document.getElementById('serialNumberInput').value = asset.serial_number || '';
        document.getElementById('statusSelect').value = asset.status || '';

        handleCategoryChange();

        if (asset.hardware_id) {
            document.getElementById('hardwareTypeSelect').value = asset.hardware_id;
        }

        if (asset.end_user && asset.end_user_name) {
            const user = {
                user_id: asset.end_user,
                name: asset.end_user_name,
                email: asset.end_user_email || '',
                division: asset.end_user_division || ''
            };

            document.getElementById('endUserId').value = asset.end_user;
            showSelectedUser(user);
        } else {
            document.getElementById('endUserId').value = '';
            document.getElementById('selectedUserBadge').innerHTML = '';
        }

        await loadCustomFields(customValues);

        new bootstrap.Modal(document.getElementById('assetModal')).show();
    } catch (error) {
        console.error('Error loading asset details:', error);
        alert('Failed to load asset details');
    }
}

async function viewAsset(assetId) {
    try {
        const response = await fetch(`<?= base_url('technical/getAssetDetails') ?>/${assetId}`);
        const data = await response.json();

        if (!data.success) {
            alert(data.message || 'Failed to load asset details');
            return;
        }

        const asset = data.asset;
        const customValues = data.custom_values || data.customValues || {};

        const categoryId = asset.category_id || '';
        const hardwareId = asset.hardware_id || '';

        let fields = [];
        try {
            let url = '<?= base_url('technical/getAssetCustomFields') ?>';
            const params = new URLSearchParams();

            if (categoryId) params.append('category_id', categoryId);
            if (hardwareId) params.append('hardware_id', hardwareId);

            if (params.toString()) {
                url += '?' + params.toString();
            }

            const fieldsResponse = await fetch(url);
            const fieldsData = await fieldsResponse.json();
            if (fieldsData.success) {
                fields = fieldsData.fields || [];
            }
        } catch (e) {
            console.error('Failed to load custom fields for view:', e);
        }

        let customFieldsHtml = '';

        for (const field of fields) {
            const value = customValues[field.field_id];
            if (value === undefined || value === null || value === '') continue;

            let displayValue = escapeHtml(value);

            if (String(field.field_type).toLowerCase() === 'lookup') {
                displayValue = await resolveLookupLabel(field, value);
                displayValue = escapeHtml(displayValue);
            }

            customFieldsHtml += `
                <div class="mb-3">
                    <strong>${escapeHtml(field.field_label)}:</strong> ${displayValue}
                </div>
            `;
        }

        document.getElementById('viewAssetBody').innerHTML = `
            <div class="mb-3"><strong>Asset ID:</strong> ${asset.asset_id}</div>
            <div class="mb-3"><strong>Category:</strong> ${escapeHtml(asset.category_name || 'N/A')}</div>
            <div class="mb-3"><strong>Hardware Type:</strong> ${escapeHtml(asset.hardware_type || 'N/A')}</div>
            <div class="mb-3"><strong>Property Number:</strong> ${escapeHtml(asset.property_number || 'N/A')}</div>
            <div class="mb-3"><strong>Serial Number:</strong> ${escapeHtml(asset.serial_number || 'N/A')}</div>
            <div class="mb-3"><strong>Status:</strong> <span class="badge ${getStatusClass(asset.status)}">${escapeHtml(asset.status || 'N/A')}</span></div>
            <div class="mb-3">
                <strong>End User:</strong> ${escapeHtml(asset.end_user_name || 'Not Assigned')}
                ${asset.end_user_email ? `<br><small class="text-muted">${escapeHtml(asset.end_user_email)}</small>` : ''}
                ${asset.end_user_division ? `<br><small class="text-muted">${escapeHtml(asset.end_user_division)}</small>` : ''}
            </div>
            ${customFieldsHtml ? `<hr><h6 class="text-muted">Specification / Additional Custom Fields</h6>${customFieldsHtml}` : ''}
        `;

        new bootstrap.Modal(document.getElementById('viewAssetModal')).show();
    } catch (error) {
        console.error('Error viewing asset:', error);
        alert('Failed to load asset details');
    }
}

async function resolveLookupLabel(field, savedValue) {
    try {
        const response = await fetch(`<?= base_url('technical/getCustomFieldLookupOptions') ?>/${field.field_id}`);
        const data = await response.json();

        if (!data.success) {
            return savedValue;
        }

        const match = (data.options || []).find(option => String(option.value) === String(savedValue));
        return match ? match.label : savedValue;
    } catch (error) {
        console.error('Error resolving lookup label:', error);
        return savedValue;
    }
}

async function saveAsset() {
    const form = document.getElementById('assetForm');

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const formData = new FormData(form);

    const categoryField = document.getElementById('categoryField');
    if (categoryField.style.display === 'none') {
        const preselectedCategory = document.getElementById('preselectedCategory').value;
        if (preselectedCategory) {
            formData.set('category_id', preselectedCategory);
        }
    }

    const endUserId = document.getElementById('endUserId').value;
    if (endUserId) {
        formData.set('end_user', endUserId);
    }

    const assetId = document.getElementById('assetId').value;
    const url = assetId
        ? '<?= base_url('technical/updateAsset') ?>'
        : '<?= base_url('technical/createAsset') ?>';

    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('assetModal')).hide();
            loadAssets();
        } else {
            alert('Error: ' + (data.message || 'Failed to save asset'));
        }
    } catch (error) {
        console.error('Error saving asset:', error);
        alert('Failed to save asset');
    }
}

async function deleteAsset(assetId) {
    if (!confirm('Are you sure you want to delete this asset?')) return;

    try {
        const response = await fetch(`<?= base_url('technical/deleteAsset') ?>/${assetId}`, {
            method: 'DELETE'
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            loadAssets();
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Error deleting asset:', error);
        alert('Failed to delete asset');
    }
}

function setupEndUserSearch() {
    const input = document.getElementById('endUserSearch');

    input.addEventListener('input', function (e) {
        const searchTerm = e.target.value.trim();

        if (searchTimeout) clearTimeout(searchTimeout);

        if (searchTerm.length < 2) {
            hideUserSearchResults('userSearchResults');
            return;
        }

        searchTimeout = setTimeout(() => searchUsers(searchTerm), 300);
    });
}

async function searchUsers(searchTerm) {
    try {
        const response = await fetch(`<?= base_url('technical/searchUsers') ?>?search=${encodeURIComponent(searchTerm)}`);
        const data = await response.json();

        if (data.success && data.users.length > 0) {
            displayUserSearchResults(data.users);
        } else {
            showNoUsersFound();
        }
    } catch (error) {
        console.error('Error searching users:', error);
    }
}

function displayUserSearchResults(users) {
    const resultsDiv = document.getElementById('userSearchResults');
    let html = '';

    users.forEach(user => {
        const fullName = `${user.firstName} ${user.middleInitial || ''} ${user.lastName}`.replace(/\s+/g, ' ').trim();

        html += `
            <div class="user-search-item" onclick="selectUser(${user.user_id}, '${jsEscape(fullName)}', '${jsEscape(user.emailAddress || '')}', '${jsEscape(user.division || '')}')">
                <div class="user-name">${escapeHtml(fullName)}</div>
                <div class="user-details">
                    ${escapeHtml(user.emailAddress || '')}
                    ${user.division ? ` • ${escapeHtml(user.division)}` : ''}
                    ${user.position ? ` • ${escapeHtml(user.position)}` : ''}
                </div>
            </div>
        `;
    });

    resultsDiv.innerHTML = html;
    resultsDiv.classList.add('show');
}

function showNoUsersFound() {
    const resultsDiv = document.getElementById('userSearchResults');
    resultsDiv.innerHTML = `<div class="user-search-item text-muted text-center">No users found</div>`;
    resultsDiv.classList.add('show');
}

function hideUserSearchResults(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('show');
}

function selectUser(userId, name, email, division) {
    document.getElementById('endUserId').value = userId;
    document.getElementById('endUserSearch').value = '';
    hideUserSearchResults('userSearchResults');
    showSelectedUser({ user_id: userId, name, email, division });
}

function showSelectedUser(user) {
    document.getElementById('selectedUserBadge').innerHTML = `
        <div class="selected-user-badge">
            <div>
                <strong>${escapeHtml(user.name)}</strong>
                ${user.email ? `<br><small class="text-muted">${escapeHtml(user.email)}</small>` : ''}
                ${user.division ? `<br><small class="text-muted">${escapeHtml(user.division)}</small>` : ''}
            </div>
            <span class="remove-user" onclick="removeSelectedUser()">×</span>
        </div>
    `;
}

function removeSelectedUser() {
    document.getElementById('endUserId').value = '';
    document.getElementById('selectedUserBadge').innerHTML = '';
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function jsEscape(text) {
    return String(text ?? '')
        .replace(/\\/g, '\\\\')
        .replace(/'/g, "\\'");
}

document.addEventListener('click', function (e) {
    if (!e.target.closest('.user-search-container')) {
        hideUserSearchResults('userSearchResults');
    }

    if (!e.target.closest('.lookup-search-container')) {
        document.querySelectorAll('.lookup-search-results').forEach(el => {
            el.classList.remove('show');
        });
    }
});
</script>