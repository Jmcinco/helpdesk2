<script>
let allAssets = [];
let filteredAssets = [];
let categories = [];
let brands = [];
let operatingSystems = [];
let hardwareTypes = [];
let customFields = [];
let defaultFieldsConfig = {};
let isSettingUpEdit = false;
let currentEditId = null;
let searchTimeout = null;
let selectedHardwareTypeFilter = '';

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
            populateHardwareTypeFilter();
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

async function loadCustomFields(values = {}, isEditMode = false) {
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
            renderCustomFields(customFields, values, isEditMode);
        } else {
            console.warn('Failed to load custom fields:', data.message);
            renderCustomFields([], {});
        }
    } catch (error) {
        console.error('Error loading custom fields:', error);
        renderCustomFields([], {});
    }
}

async function loadAndApplyDefaultFieldsConfig() {
    try {
        const categoryId = document.getElementById('categorySelect').value;
        const hardwareTypeId = document.getElementById('hardwareTypeSelect').value;

        console.log('loadAndApplyDefaultFieldsConfig called - Category:', categoryId, 'Hardware:', hardwareTypeId);

        if (!categoryId) {
            defaultFieldsConfig = {
                property_number: { enabled: false, immutable: false },
                serial_number:   { enabled: false, immutable: false },
                status:          { enabled: false, immutable: false },
                end_user:        { enabled: false, immutable: false }
            };
            applyDefaultFieldsVisibility();
            return;
        }

        const url = new URL('<?= base_url('technical/getDefaultFieldsConfig') ?>');
        url.searchParams.set('category_id', categoryId);
        if (hardwareTypeId) {
            url.searchParams.set('hardware_type_id', hardwareTypeId);
        }

        console.log('Fetching config from:', url.toString());

        const response = await fetch(url.toString());

        const contentType = response.headers.get('content-type') || '';
        if (!contentType.includes('application/json')) {
            const raw = await response.text();
            console.error('Non-JSON response from server:', raw.substring(0, 300));
            throw new Error('Server returned non-JSON. Check getDefaultFieldsConfig controller.');
        }

        const data = await response.json();
        console.log('Config response:', data);

        if (data.success && data.configs && data.configs.length > 0) {
            defaultFieldsConfig = {};
            data.configs.forEach(config => {
                defaultFieldsConfig[config.field_name] = {
                    enabled:   parseInt(config.is_enabled)   === 1,
                    immutable: parseInt(config.is_immutable) === 1
                };
            });
            console.log('Loaded config from DB:', defaultFieldsConfig);
        } else {
            console.log('No configs in DB for this scope — using show-all defaults');
            defaultFieldsConfig = {
                property_number: { enabled: true, immutable: false },
                serial_number:   { enabled: true, immutable: false },
                status:          { enabled: true, immutable: false },
                end_user:        { enabled: true, immutable: false }
            };
        }

        applyDefaultFieldsVisibility();

    } catch (error) {
        console.error('Error loading default fields config:', error);

        if (!defaultFieldsConfig || Object.keys(defaultFieldsConfig).length === 0) {
            defaultFieldsConfig = {
                property_number: { enabled: true, immutable: false },
                serial_number:   { enabled: true, immutable: false },
                status:          { enabled: true, immutable: false },
                end_user:        { enabled: true, immutable: false }
            };
        }
        applyDefaultFieldsVisibility();
    }
}

function applyDefaultFieldsVisibility() {
    const propertySerialRow = document.getElementById('propertySerialRow');
    const statusEndUserRow  = document.getElementById('statusEndUserRow');

    if (!propertySerialRow || !statusEndUserRow) {
        console.warn('Rows not found in DOM');
        return;
    }

    const cfg = {
        property: defaultFieldsConfig.property_number || { enabled: true, immutable: false },
        serial:   defaultFieldsConfig.serial_number   || { enabled: true, immutable: false },
        status:   defaultFieldsConfig.status          || { enabled: true, immutable: false },
        endUser:  defaultFieldsConfig.end_user        || { enabled: true, immutable: false },
    };

    console.log('Applying visibility with config:', cfg);

    function applyField(colId, inputId, enabled, isRequired = true) {
        const col   = document.getElementById(colId);
        const input = document.getElementById(inputId);

        if (!col || !input) {
            console.warn(`Missing col #${colId} or input #${inputId}`);
            return;
        }

        col.style.display = enabled ? '' : 'none';

        if (enabled) {
            if (isRequired) input.setAttribute('required', 'required');
        } else {
            input.removeAttribute('required');
            input.value = ''; 
        }
    }

    applyField('propertyNumberCol', 'propertyNumberInput', cfg.property.enabled, true);
    applyField('serialNumberCol',   'serialNumberInput',   cfg.serial.enabled,   true);
    applyField('statusCol',         'statusSelect',        cfg.status.enabled,   true);
    applyField('endUserCol',        'endUserSearch',       cfg.endUser.enabled,  false);

    if (!cfg.endUser.enabled) {
        const endUserId = document.getElementById('endUserId');
        if (endUserId) endUserId.value = '';
        const badge = document.getElementById('selectedUserBadge');
        if (badge) badge.innerHTML = '';
    }

    propertySerialRow.style.display = (cfg.property.enabled || cfg.serial.enabled) ? 'flex' : 'none';
    statusEndUserRow.style.display  = (cfg.status.enabled   || cfg.endUser.enabled) ? 'flex'  : 'none';

    console.log('Done — property:', cfg.property.enabled, '| serial:', cfg.serial.enabled,
                '| status:', cfg.status.enabled, '| endUser:', cfg.endUser.enabled);
}

function applyDefaultFieldsImmutability(isEditMode) {
    const propertyNumberInput = document.getElementById('propertyNumberInput');
    const serialNumberInput   = document.getElementById('serialNumberInput');
    const statusSelect        = document.getElementById('statusSelect');
    const endUserSearch       = document.getElementById('endUserSearch');

    function setImmutable(el, immutable) {
        if (!el) return;
        if (immutable) {
            el.setAttribute('readonly', 'readonly');
            el.classList.add('field-immutable');
        } else {
            el.removeAttribute('readonly');
            el.classList.remove('field-immutable');
        }
    }

    function setImmutableSelect(el, immutable) {
        if (!el) return;
        if (immutable) {
            el.setAttribute('disabled', 'disabled');
            el.classList.add('field-immutable');
        } else {
            el.removeAttribute('disabled');
            el.classList.remove('field-immutable');
        }
    }

    if (!isEditMode) {
        [propertyNumberInput, serialNumberInput, endUserSearch].forEach(el => {
            if (el) { el.removeAttribute('readonly'); el.classList.remove('field-immutable'); }
        });
        if (statusSelect) { statusSelect.removeAttribute('disabled'); statusSelect.classList.remove('field-immutable'); }
        return;
    }

    const propertyConfig = defaultFieldsConfig.property_number || { enabled: true, immutable: false };
    const serialConfig   = defaultFieldsConfig.serial_number   || { enabled: true, immutable: false };
    const statusConfig   = defaultFieldsConfig.status          || { enabled: true, immutable: false };
    const endUserConfig  = defaultFieldsConfig.end_user        || { enabled: true, immutable: false };

    setImmutable(propertyNumberInput, propertyConfig.immutable);
    setImmutable(serialNumberInput,   serialConfig.immutable);
    setImmutableSelect(statusSelect,  statusConfig.immutable);
    setImmutable(endUserSearch,       endUserConfig.immutable);
}


function renderCustomFields(fields, values = {}, isEditMode = false) {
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
        const isImmutable = isEditMode && parseInt(field.is_immutable) === 1;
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
               class="form-control ${isImmutable ? 'field-immutable' : ''}"
               name="${fieldName}"
               value="${escapeHtml(savedValue)}"
               ${isRequired ? 'required' : ''}
               ${isImmutable ? 'readonly' : ''}>
    `;
    break;

case 'number':
    html += `
        <input type="number"
               class="form-control ${isImmutable ? 'field-immutable' : ''}"
               name="${fieldName}"
               value="${escapeHtml(savedValue)}"
               ${isRequired ? 'required' : ''}
               ${isImmutable ? 'readonly' : ''}>
    `;
    break;
 case 'date':
    html += `
        <input type="date"
               class="form-control ${isImmutable ? 'field-immutable' : ''}"
               name="${fieldName}"
               value="${escapeHtml(savedValue)}"
               ${isRequired ? 'required' : ''}
               ${isImmutable ? 'readonly' : ''}>
    `;
    break;

 case 'textarea':
    html += `
        <textarea class="form-control ${isImmutable ? 'field-immutable' : ''}"
                  rows="3"
                  name="${fieldName}"
                  ${isRequired ? 'required' : ''}
                  ${isImmutable ? 'readonly' : ''}>${escapeHtml(savedValue)}</textarea>
    `;
    break;
                
                case 'select':
    html += `<select class="form-select ${isImmutable ? 'field-immutable' : ''}" name="${fieldName}" ${isRequired ? 'required' : ''} ${isImmutable ? 'disabled' : ''}>`;
                html += `<option value="">Select</option>`;

                (field.field_options || '').split(',').forEach(option => {
                    option = option.trim();
                    if (!option) return;

                    const selected = String(savedValue) === option ? 'selected' : '';
                    html += `<option value="${escapeHtml(option)}" ${selected}>${escapeHtml(option)}</option>`;
                });

                html += `</select>`;
                if (isImmutable) {
                    html += `<input type="hidden" name="${fieldName}" value="${escapeHtml(savedValue)}">`;
                }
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
                                   ${checked}
                                   ${isImmutable ? 'disabled' : ''}>
                            <label class="form-check-label">${escapeHtml(option)}</label>
                        </div>
                    `;
                });
                if (isImmutable) {
                    checkedValues.forEach(val => {
                        html += `<input type="hidden" name="${fieldName}[]" value="${escapeHtml(val)}">`;
                    });
                }
                break;

case 'lookup':
    const lookupUiType = String(field.lookup_ui_type || 'dropdown').toLowerCase();

    if (lookupUiType === 'search') {
        html += `
            <div class="lookup-search-container position-relative">
                <input type="text"
                       class="form-control ${isImmutable ? 'field-immutable' : ''}"
                       id="lookup-search-input-${field.field_id}"
                       placeholder="Type to search..."
                       ${isImmutable ? 'readonly' : ''}
                       autocomplete="off">
                <input type="hidden"
                       name="${fieldName}"
                       id="lookup-hidden-${field.field_id}"
                       value="${escapeHtml(savedValue)}"
                       ${isRequired ? 'required' : ''}>
                <div class="lookup-search-results" id="lookup-results-${field.field_id}"></div>
                <div id="lookup-selected-${field.field_id}"></div>
            </div>
        `;
    } else {
        html += `
            <select class="form-select ${isImmutable ? 'field-immutable' : ''}"
                    name="${fieldName}"
                    id="lookup-field-${field.field_id}"
                    ${isRequired ? 'required' : ''}
                    ${isImmutable ? 'disabled' : ''}>
                <option value="">Loading...</option>
            </select>
        `;
        if (isImmutable) {
            html += `<input type="hidden" name="${fieldName}" value="${escapeHtml(savedValue)}">`;
        }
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

function populateHardwareTypeFilter() {
    const filterSelect = document.getElementById('hardwareTypeFilter');
    if (!filterSelect) return;

    filterSelect.innerHTML = '<option value="">All Hardware Types</option>';

    hardwareTypes.forEach(type => {
        const option = document.createElement('option');
        option.value = type.hardware_id;
        option.textContent = type.hardware_type;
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

async function handleCategoryChange() {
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
        if (!isSettingUpEdit) renderCustomFields([], {});
        return;
    }

    const selectedCategory = categories.find(c => c.cat_id == selectedCategoryId);
    const categoryName = selectedCategory ? String(selectedCategory.category_name).toUpperCase() : '';

    if (categoryName.includes('HARDWARE')) {
        hardwareTypeField.style.display = 'block';
        hardwareTypeSelect.setAttribute('required', 'required');
        propertySerialRow.style.display = 'none';
        statusEndUserRow.style.display = 'none';

        if (!isSettingUpEdit) renderCustomFields([], {});
    } else {
        hardwareTypeField.style.display = 'none';
        hardwareTypeSelect.value = '';
        hardwareTypeSelect.removeAttribute('required');
        await loadAndApplyDefaultFieldsConfig();

        if (!isSettingUpEdit) loadCustomFields();
    }
}

async function handleHardwareTypeChange() {
    const selectedTypeId = document.getElementById('hardwareTypeSelect').value;
    const propertySerialRow = document.getElementById('propertySerialRow');
    const statusEndUserRow = document.getElementById('statusEndUserRow');

    if (selectedTypeId) {
        await loadAndApplyDefaultFieldsConfig();
        loadBrands(selectedTypeId);
        if (!isSettingUpEdit) loadCustomFields();
    } else {
        propertySerialRow.style.display = 'none';
        statusEndUserRow.style.display = 'none';
        loadBrands();
        if (!isSettingUpEdit) renderCustomFields([], {});
    }
}

function displayAssets() {
    const tbody = document.getElementById('assetsTableBody');
    const assetsToDisplay = selectedHardwareTypeFilter ? filteredAssets : allAssets;

    if (!assetsToDisplay || assetsToDisplay.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="empty-state">
                    <i class="bx bx-info-circle"></i>
                    <p>${selectedHardwareTypeFilter ? 'No assets found for this hardware type' : 'No assets found'}</p>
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
                            <i class="bx bx-show"></i>
                        </button>
                        <button class="btn btn-sm btn-warning btn-action" onclick="editAsset(${asset.asset_id})">
                            <i class="bx bx-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger btn-action" onclick="deleteAsset(${asset.asset_id})">
                            <i class="bx bx-trash"></i>
                        </button>
                        ${renderChecklistButton(asset)}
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

function renderChecklistButton(asset) {
    const allowedHardwareTypes = ['Desktop', 'Laptop', 'Tablet / Ipad', 'Printer', 'Scanner'];
    const hardwareType = asset.hardware_type || '';

    if (!allowedHardwareTypes.includes(hardwareType)) {
        return ''; 
    }

    const hasChecklist = asset.latest_checklist_id !== null && asset.latest_checklist_id !== undefined;
    const isSubmitted = asset.checklist_submission_id !== null && asset.checklist_submission_id !== undefined;

    if (hasChecklist && isSubmitted) {
        return `
            <button class="btn btn-sm btn-action"
                style="background:#3b82f6;border:1px solid #3b82f6;color:#fff;"
                onclick="viewSubmittedCpmChecklist(${asset.latest_checklist_id}, '${jsEscape(asset.submission_file_path || '')}')"
                title="View Submitted Checklist">
                <i class="bx bx-file-find"></i>
            </button>
        `;
    } else if (hasChecklist) {
        const isSigned = asset.technical_signed_date !== null && asset.technical_signed_date !== undefined;

        if (isSigned) {
            return `
                <button class="btn btn-sm btn-action"
                    style="background:#10b981;border:1px solid #10b981;color:#fff;"
                    onclick="viewSignedChecklist(${asset.latest_checklist_id})"
                    title="View Signed Checklist">
                    <i class="bx bx-check-circle"></i>
                </button>
            `;
        } else {
            return `
                <button class="btn btn-sm btn-action"
                    style="background:#f59e0b;border:1px solid #f59e0b;color:#fff;"
                    onclick="openSignChecklistModal(${asset.latest_checklist_id})"
                    title="View & Sign Checklist">
                    <i class="bx bx-edit"></i>
                </button>
            `;
        }
    } else {

    return `
            <button class="btn btn-sm btn-action"
                style="background:#fff;border:1px solid #1a202c;color:#1a202c;"
                onclick="openCpmModal(${asset.asset_id}, '${jsEscape(asset.category_name || '')}', '${jsEscape(asset.property_number || '')}')"
                title="Create Checklist">
                <i class="bx bx-check-square"></i>
            </button>
        `;
    }
}
function populateCategoryFilter() {
    const filterSelect = document.getElementById('categoryFilter');
    if (!filterSelect) return;

    filterSelect.innerHTML = '<option value="">All Categories</option>';

    categories.forEach(category => {
        const option = document.createElement('option');
        option.value = category.cat_id;
        option.textContent = category.category_name;
        filterSelect.appendChild(option);
    });
}

async function openCpmModal(assetId, categoryName, propertyNumber) {
    const modal = document.getElementById('cpmModal');
    const catUpper = String(categoryName).toUpperCase();

    document.getElementById('cpmForm').reset();

    document.getElementById('cpm_asset_id').value = assetId;

    const computerPropertyField = document.getElementById('cpm_computer_property');
    if (computerPropertyField) {
        computerPropertyField.value = propertyNumber || '';
    }

    const inspectionDateField = document.getElementById('cpm_inspection_date');
    if (inspectionDateField) {
        inspectionDateField.value = new Date().toISOString().split('T')[0];
    }

    new bootstrap.Modal(modal).show();
}

async function saveCpmChecklist() {
    const form = document.getElementById('cpmForm');
    if (!form.checkValidity()) { form.reportValidity(); return; }

    const formData = new FormData(form);
    try {
        const response = await fetch('<?= base_url('technical/saveCpmChecklist') ?>', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        if (data.success) {
            showCpmSuccessMessage(data.message, data.checklist_id);
            bootstrap.Modal.getInstance(document.getElementById('cpmModal')).hide();
        } else {
            alert('Error: ' + (data.message || 'Failed to save checklist'));
        }
    } catch (error) {
        alert('Failed to save checklist');
    }
}

function showCpmSuccessMessage(message, checklistId) {
    const modalHtml = `
        <div class="modal fade" id="cpmSuccessModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">
                            <i class="bx bx-check-circle"></i> Checklist Created
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <i class="bx bx-check-circle text-success" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">Checklist Saved Successfully!</h5>
                        <p class="text-muted mb-0">Checklist ID: ${checklistId}</p>
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="bx bx-info-circle"></i>
                            Please view and sign the checklist to send notification to the employee.
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="openSignChecklistModal(${checklistId})">
                            <i class="bx bx-edit"></i> View & Sign Checklist
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    const existing = document.getElementById('cpmSuccessModal');
    if (existing) existing.remove();

    document.body.insertAdjacentHTML('beforeend', modalHtml);

    const modal = new bootstrap.Modal(document.getElementById('cpmSuccessModal'));
    modal.show();

    loadAssets();

    document.getElementById('cpmSuccessModal').addEventListener('hidden.bs.modal', function() {
        this.remove();
    });
}

function printCpmChecklist(checklistId) {
    const printUrl = `<?= base_url('technical/printCpmChecklist') ?>/${checklistId}`;
    window.open(printUrl, '_blank');
}

function viewSignedChecklist(checklistId) {
    const viewUrl = `<?= base_url('technical/viewSignedCpmChecklist') ?>/${checklistId}`;
    window.open(viewUrl, '_blank');
}

let currentSignChecklistId = null;
let checklistPdfDoc = null;
let checklistSignatureData = null;
let checklistSignatureRotation = 0;
let checklistSignatureWidth = 150;
let checklistSignatureOpacity = 100;
let checklistSignaturePosition = { x: 50, y: 50 };
let isChecklistDragging = false;
let isChecklistResizing = false;
let checklistDragOffset = { x: 0, y: 0 };
let isChecklistSignatureAttached = false;

async function openSignChecklistModal(checklistId) {
    currentSignChecklistId = checklistId;

    const successModal = bootstrap.Modal.getInstance(document.getElementById('cpmSuccessModal'));
    if (successModal) successModal.hide();

    const modalHtml = `
        <div class="modal fade" id="signChecklistModal" tabindex="-1">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Sign CPM Checklist</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="signChecklistForm" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="hidden" id="sign_checklist_id" name="checklist_id">

                            <div id="checklistPreviewContainer" class="mb-3">
                                <label class="form-label fw-semibold">Preview CPM Checklist and Attach Signature</label>
                                <div class="border rounded p-2" style="background-color: #f8f9fa;">
                                    <div id="checklistCanvasContainer" style="position: relative; background: white; max-height: 600px; overflow: auto; display: flex; justify-content: center;">
                                        <canvas id="checklistCanvas" style="display: block; max-width: 100%; height: auto;"></canvas>
                                        <div id="checklistSignatureOverlay" style="display: none; position: absolute; cursor: move; border: 2px dashed #007bff; z-index: 10;">
                                            <img id="checklistSignatureImage" src="" alt="Signature" style="width: 100%; height: 100%; pointer-events: none;">
                                            <div class="resize-handle" style="position: absolute; bottom: -5px; right: -5px; width: 10px; height: 10px; background: #007bff; cursor: se-resize; border-radius: 50%;"></div>
                                        </div>
                                    </div>
                                    <div class="mt-2 text-muted small">
                                        <i class="bx bx-info-circle"></i> Upload a signature to place it on the checklist. Drag to move, use handles to resize.
                                    </div>
                                </div>
                            </div>

                            <div id="checklistSignatureContainer" class="mb-3">
                                <label class="form-label fw-semibold">
                                    Upload Your Signature <span class="text-danger">*</span>
                                </label>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-8">
                                        <input type="file" id="checklistSignatureInput" class="form-control" accept="image/*" required>
                                        <small class="text-muted">Upload an image of your signature (PNG, JPG, etc.)</small>
                                    </div>
                                    <div class="col-md-4" id="checklistSignatureControls" style="display: none;">
                                        <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeChecklistSignature()">
                                            <i class="bx bx-trash"></i> Remove Signature
                                        </button>
                                    </div>
                                </div>

                                <div id="checklistSignatureEditor" style="display: none;" class="mt-3">
                                    <div class="border rounded p-3" style="background-color: white;">
                                        <h6 class="mb-3">Adjust Signature</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label small">Rotate</label>
                                                <input type="range" class="form-range" id="checklistRotateSlider" min="0" max="360" value="0">
                                                <div class="text-center small"><span id="checklistRotateValue">0</span>°</div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small">Width</label>
                                                <input type="range" class="form-range" id="checklistWidthSlider" min="50" max="400" value="150">
                                                <div class="text-center small"><span id="checklistWidthValue">150</span>px</div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small">Opacity</label>
                                                <input type="range" class="form-range" id="checklistOpacitySlider" min="0" max="100" value="100">
                                                <div class="text-center small"><span id="checklistOpacityValue">100</span>%</div>
                                            </div>
                                        </div>
                                        <div class="mt-3 d-flex gap-2 flex-wrap">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetChecklistSignaturePosition()">
                                                <i class="bx bx-reset"></i> Reset Position
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="centerChecklistSignature()">
                                                <i class="bx bx-bullseye"></i> Center
                                            </button>
                                            <button type="button" class="btn btn-sm btn-success" id="attachSignatureBtn" onclick="attachSignatureToChecklist()">
                                                <i class="bx bx-check"></i> Attach Signature to Checklist
                                            </button>
                                        </div>
                                        <div id="signatureAttachedNotice" class="alert alert-success mt-3" style="display: none;">
                                            <i class="bx bx-check-circle"></i> Signature attached! You can now submit the form.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Remarks (Optional)</label>
                                <textarea class="form-control" name="remarks" rows="3" placeholder="Add any remarks or comments..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-send"></i> Sign & Send to Employee
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    `;

    const existing = document.getElementById('signChecklistModal');
    if (existing) existing.remove();

    document.body.insertAdjacentHTML('beforeend', modalHtml);

    const modal = new bootstrap.Modal(document.getElementById('signChecklistModal'));

    document.getElementById('sign_checklist_id').value = checklistId;

    initializeChecklistSigningListeners();

    modal.show();

    await loadChecklistOnCanvas(checklistId);
}

function viewSubmittedCpmChecklist(checklistId, filePath) {
    if (!filePath) {
        alert('Submitted file not found');
        return;
    }
    const fileUrl = `<?= base_url('writable/uploads/cpm_submissions/') ?>${filePath}`;
    window.open(fileUrl, '_blank');
}

function filterAssetsByHardwareType() {
    selectedHardwareTypeFilter = document.getElementById('hardwareTypeFilter').value;

    filteredAssets = selectedHardwareTypeFilter === ''
        ? allAssets
        : allAssets.filter(asset => asset.hardware_id == selectedHardwareTypeFilter);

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

    applyDefaultFieldsImmutability(false);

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
        isSettingUpEdit = true; 

        document.getElementById('assetModalTitle').textContent = 'Edit ICT Asset';
        document.getElementById('assetId').value = asset.asset_id;
        document.getElementById('preselectedCategory').value = '';

        document.getElementById('categoryField').style.display = 'block';
        document.getElementById('categorySelect').setAttribute('required', 'required');
        document.getElementById('categorySelect').value = asset.category_id || '';

        document.getElementById('propertyNumberInput').value = asset.property_number || '';
        document.getElementById('serialNumberInput').value = asset.serial_number || '';
        document.getElementById('statusSelect').value = asset.status || '';

        if (asset.hardware_id) {
            document.getElementById('hardwareTypeSelect').value = asset.hardware_id;
        }

        await handleCategoryChange();

        if (asset.hardware_id) {
            await handleHardwareTypeChange();
        }

        isSettingUpEdit = false;

        if (asset.end_user && asset.end_user_name) {
            document.getElementById('endUserId').value = asset.end_user;
            showSelectedUser({
                user_id: asset.end_user,
                name: asset.end_user_name,
                email: asset.end_user_email || '',
                division: asset.end_user_division || ''
            });
        } else {
            document.getElementById('endUserId').value = '';
            document.getElementById('selectedUserBadge').innerHTML = '';
        }

        await loadCustomFields(customValues, true);

        applyDefaultFieldsImmutability(true);

        new bootstrap.Modal(document.getElementById('assetModal')).show();
    } catch (error) {
        isSettingUpEdit = false; 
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

function initializeChecklistSigningListeners() {
    const sigInput = document.getElementById('checklistSignatureInput');
    if (sigInput) {
        sigInput.addEventListener('change', handleChecklistSignatureUpload);
    }

    initializeChecklistSignatureControls();

    initializeChecklistDragAndDrop();

    document.getElementById('signChecklistForm').addEventListener('submit', handleChecklistSignSubmit);
}

async function loadChecklistOnCanvas(checklistId) {
    const canvas = document.getElementById('checklistCanvas');
    const ctx = canvas.getContext('2d');
    const container = document.getElementById('checklistCanvasContainer');

    // Hide canvas (will be rendered in background for PDF only)
    canvas.style.display = 'none';

    // Clean up old elements
    container.querySelectorAll('.checklist-preview-iframe, .checklist-error-box, .checklist-loader')
             .forEach(el => el.remove());

    Object.assign(container.style, {
        display: 'block',
        position: 'relative',
        maxHeight: '600px',
        overflow: 'auto',
        background: '#fff',
        minHeight: '200px',
    });

    // Create loader
    const loader = document.createElement('div');
    loader.className = 'checklist-loader';
    loader.style.cssText = `
        display:flex; align-items:center; justify-content:center;
        min-height:200px; width:100%; font-size:14px; color:#666;
        flex-direction:column; gap:12px;
    `;
    loader.innerHTML = `
        <div style="width:40px;height:40px;border:3px solid #e2e8f0;
                    border-top-color:#3b82f6;border-radius:50%;
                    animation:cpm-spin .8s linear infinite;"></div>
        <span>Loading checklist preview…</span>
        <style>@keyframes cpm-spin{to{transform:rotate(360deg)}}</style>
    `;
    container.appendChild(loader);

    // Create preview iframe (visible to user)
    const previewIframe = document.createElement('iframe');
    previewIframe.className = 'checklist-preview-iframe';
    Object.assign(previewIframe.style, {
        display: 'none',
        width: '100%',
        height: '200px',
        border: 'none',
        background: '#fff',
        overflow: 'hidden',
    });
    container.appendChild(previewIframe);

    const checklistUrl = `<?= base_url('technical/printCpmChecklist') ?>/${checklistId}`;

    return new Promise((resolve, reject) => {
        let loadTimeout;

        previewIframe.onload = async function() {
            try {
                if (loadTimeout) clearTimeout(loadTimeout);

                const iframeWin = previewIframe.contentWindow;
                const iframeDoc = previewIframe.contentDocument || iframeWin.document;

                // Wait for content to render
                await new Promise(r => setTimeout(r, 1500));

                // Hide print button
                const printBtn = iframeDoc.querySelector('.print-button-container');
                if (printBtn) printBtn.style.display = 'none';

                // Style adjustments for better display
                Object.assign(iframeDoc.body.style, {
                    display: 'block',
                    padding: '0',
                    margin: '0',
                    background: '#fff',
                    minHeight: 'auto',
                });

                const wrapper = iframeDoc.querySelector('.form-wrapper');
                if (wrapper) {
                    Object.assign(wrapper.style, {
                        maxWidth: '100%',
                        width: '100%',
                        boxShadow: 'none',
                        border: 'none',
                        padding: '20px 24px',
                        margin: '0',
                    });
                }

                await new Promise(r => setTimeout(r, 300));

                // Resize iframe to content height
                previewIframe.style.height = 'auto';
                const contentH = Math.max(
                    iframeDoc.body.scrollHeight,
                    iframeDoc.documentElement.scrollHeight,
                    500
                );
                previewIframe.style.height = contentH + 'px';

                // Hide loader, show iframe
                loader.style.display = 'none';
                previewIframe.style.display = 'block';

                // Don't render canvas here - will do it at submission time with signature
                resolve();

            } catch (err) {
                console.error('Error loading checklist:', err);
                loader.style.display = 'none';
                _showChecklistError(container, err.message);
                reject(err);
            }
        };

        previewIframe.onerror = function() {
            if (loadTimeout) clearTimeout(loadTimeout);
            loader.style.display = 'none';
            _showChecklistError(container, 'Failed to load checklist');
            reject(new Error('Failed to load checklist'));
        };

        loadTimeout = setTimeout(() => {
            loader.style.display = 'none';
            _showChecklistError(container, 'Checklist loading timed out');
            reject(new Error('Timeout'));
        }, 25000);

        previewIframe.src = checklistUrl;
    });
}

function _showChecklistError(container, message) {
    const box = document.createElement('div');
    box.className = 'checklist-error-box';
    box.style.cssText = `
        padding:32px; text-align:center; color:#dc3545;
        font-size:14px; border:1px solid #f5c6cb;
        background:#fff5f5; border-radius:6px; margin:8px;
    `;
    box.innerHTML = `
        <strong>⚠ Error loading checklist</strong><br>
        <span style="color:#666;font-size:12px;">${message}</span>
    `;
    container.appendChild(box);
}

function initializeChecklistSignatureControls() {
    const rotateSlider = document.getElementById('checklistRotateSlider');
    const widthSlider = document.getElementById('checklistWidthSlider');
    const opacitySlider = document.getElementById('checklistOpacitySlider');

    if (rotateSlider) {
        rotateSlider.addEventListener('input', function() {
            checklistSignatureRotation = this.value;
            document.getElementById('checklistRotateValue').textContent = this.value;
            updateChecklistSignatureOverlay();
        });
    }

    if (widthSlider) {
        widthSlider.addEventListener('input', function() {
            checklistSignatureWidth = this.value;
            document.getElementById('checklistWidthValue').textContent = this.value;
            updateChecklistSignatureOverlay();
        });
    }

    if (opacitySlider) {
        opacitySlider.addEventListener('input', function() {
            checklistSignatureOpacity = this.value;
            document.getElementById('checklistOpacityValue').textContent = this.value;
            updateChecklistSignatureOverlay();
        });
    }
}

function handleChecklistSignatureUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
        alert('Please upload a valid image file');
        event.target.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        checklistSignatureData = e.target.result;

        const overlay = document.getElementById('checklistSignatureOverlay');
        const signatureImg = document.getElementById('checklistSignatureImage');
        const editor = document.getElementById('checklistSignatureEditor');
        const controls = document.getElementById('checklistSignatureControls');

        if (overlay && signatureImg && editor) {
            signatureImg.src = checklistSignatureData;
            overlay.style.display = 'block';
            editor.style.display = 'block';
            if (controls) controls.style.display = 'block';

            checklistSignatureRotation = 0;
            checklistSignatureWidth = 150;
            checklistSignatureOpacity = 100;
            checklistSignaturePosition = { x: 50, y: 50 };

            document.getElementById('checklistRotateSlider').value = 0;
            document.getElementById('checklistWidthSlider').value = 150;
            document.getElementById('checklistOpacitySlider').value = 100;
            document.getElementById('checklistRotateValue').textContent = '0';
            document.getElementById('checklistWidthValue').textContent = '150';
            document.getElementById('checklistOpacityValue').textContent = '100';

            updateChecklistSignatureOverlay();
        }
    };
    reader.readAsDataURL(file);
}

function updateChecklistSignatureOverlay() {
    const overlay = document.getElementById('checklistSignatureOverlay');
    if (!overlay) return;

    // Direct positioning - signature position is in iframe pixel coordinates
    overlay.style.left = checklistSignaturePosition.x + 'px';
    overlay.style.top = checklistSignaturePosition.y + 'px';
    overlay.style.width = checklistSignatureWidth + 'px';
    overlay.style.opacity = checklistSignatureOpacity / 100;
    overlay.style.transform = `rotate(${checklistSignatureRotation}deg)`;
}

function initializeChecklistDragAndDrop() {
    const overlay = document.getElementById('checklistSignatureOverlay');
    if (!overlay) return;

    overlay.addEventListener('mousedown', function(e) {
        // Prevent interaction if signature is attached
        if (isChecklistSignatureAttached) {
            return;
        }

        if (e.target.classList.contains('resize-handle')) {
            isChecklistResizing = true;
        } else {
            isChecklistDragging = true;
            const rect = overlay.getBoundingClientRect();
            checklistDragOffset.x = e.clientX - rect.left;
            checklistDragOffset.y = e.clientY - rect.top;
        }
        e.preventDefault();
    });

    document.addEventListener('mousemove', function(e) {
        if (isChecklistSignatureAttached) {
            return;
        }

        if (isChecklistDragging) {
            const container = document.getElementById('checklistCanvasContainer');
            const iframe = container.querySelector('.checklist-preview-iframe');

            if (!iframe) return;

            const iframeRect = iframe.getBoundingClientRect();

            // Calculate position relative to iframe
            checklistSignaturePosition.x = e.clientX - iframeRect.left - checklistDragOffset.x;
            checklistSignaturePosition.y = e.clientY - iframeRect.top - checklistDragOffset.y;

            updateChecklistSignatureOverlay();
        } else if (isChecklistResizing) {
            const overlay = document.getElementById('checklistSignatureOverlay');
            const rect = overlay.getBoundingClientRect();

            const newWidth = e.clientX - rect.left;
            if (newWidth > 50 && newWidth < 400) {
                checklistSignatureWidth = newWidth;
                document.getElementById('checklistWidthSlider').value = newWidth;
                document.getElementById('checklistWidthValue').textContent = newWidth;
                updateChecklistSignatureOverlay();
            }
        }
    });

    document.addEventListener('mouseup', function() {
        isChecklistDragging = false;
        isChecklistResizing = false;
    });
}

function resetChecklistSignaturePosition() {
    checklistSignaturePosition = { x: 50, y: 50 };
    checklistSignatureRotation = 0;
    checklistSignatureWidth = 150;
    checklistSignatureOpacity = 100;

    document.getElementById('checklistRotateSlider').value = 0;
    document.getElementById('checklistWidthSlider').value = 150;
    document.getElementById('checklistOpacitySlider').value = 100;
    document.getElementById('checklistRotateValue').textContent = '0';
    document.getElementById('checklistWidthValue').textContent = '150';
    document.getElementById('checklistOpacityValue').textContent = '100';

    updateChecklistSignatureOverlay();
}

function centerChecklistSignature() {
    const container = document.getElementById('checklistCanvasContainer');
    const iframe = container.querySelector('.checklist-preview-iframe');

    if (iframe) {
        const iframeRect = iframe.getBoundingClientRect();
        checklistSignaturePosition.x = (iframeRect.width - checklistSignatureWidth) / 2;
        checklistSignaturePosition.y = (iframeRect.height - checklistSignatureWidth) / 2;
        updateChecklistSignatureOverlay();
    }
}

function attachSignatureToChecklist() {
    if (!checklistSignatureData) {
        alert('Please upload a signature first');
        return;
    }

    // Lock the signature in place
    isChecklistSignatureAttached = true;

    // Disable all controls
    const rotateSlider = document.getElementById('checklistRotateSlider');
    const widthSlider = document.getElementById('checklistWidthSlider');
    const opacitySlider = document.getElementById('checklistOpacitySlider');
    const attachBtn = document.getElementById('attachSignatureBtn');

    if (rotateSlider) rotateSlider.disabled = true;
    if (widthSlider) widthSlider.disabled = true;
    if (opacitySlider) opacitySlider.disabled = true;
    if (attachBtn) attachBtn.disabled = true;

    // Disable drag and drop
    const overlay = document.getElementById('checklistSignatureOverlay');
    if (overlay) {
        overlay.style.cursor = 'default';
        overlay.style.border = '2px solid #28a745'; // Green border to show it's locked

        // Remove resize handle
        const resizeHandle = overlay.querySelector('.resize-handle');
        if (resizeHandle) resizeHandle.style.display = 'none';
    }

    const resetBtn = overlay?.parentElement?.querySelector('button[onclick="resetChecklistSignaturePosition()"]');
    const centerBtn = overlay?.parentElement?.querySelector('button[onclick="centerChecklistSignature()"]');
    if (resetBtn) resetBtn.disabled = true;
    if (centerBtn) centerBtn.disabled = true;

    const notice = document.getElementById('signatureAttachedNotice');
    if (notice) notice.style.display = 'block';

    if (attachBtn) attachBtn.style.display = 'none';
}

function removeChecklistSignature() {
    checklistSignatureData = null;
    isChecklistSignatureAttached = false;

    const overlay = document.getElementById('checklistSignatureOverlay');
    const editor = document.getElementById('checklistSignatureEditor');
    const controls = document.getElementById('checklistSignatureControls');
    const signatureInput = document.getElementById('checklistSignatureInput');

    if (overlay) overlay.style.display = 'none';
    if (editor) editor.style.display = 'none';
    if (controls) controls.style.display = 'none';
    if (signatureInput) signatureInput.value = '';

    const notice = document.getElementById('signatureAttachedNotice');
    if (notice) notice.style.display = 'none';
}

async function handleChecklistSignSubmit(e) {
    e.preventDefault();

    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');

    if (!currentSignChecklistId) {
        alert('Checklist not loaded. Please try again.');
        return;
    }

    if (!checklistSignatureData) {
        alert('Please upload your signature');
        return;
    }

    if (!isChecklistSignatureAttached) {
        alert('Please click "Attach Signature to Checklist" button to finalize the signature position before submitting.');
        return;
    }

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';

    try {
        const signedPdfBlob = await generateChecklistSignedPdf();

        const formData = new FormData();
        formData.append('checklist_id', currentSignChecklistId);
        formData.append('checklist_file', signedPdfBlob, 'signed_checklist.pdf');
        formData.append('signature_data', checklistSignatureData);
        formData.append('remarks', form.querySelector('textarea[name="remarks"]').value || '');

        const response = await fetch('<?= base_url('technical/submitSignedCpmChecklist') ?>', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('signChecklistModal')).hide();

            currentSignChecklistId = null;
            checklistSignatureData = null;
            document.getElementById('signChecklistModal').remove();
        } else {
            alert('Error: ' + (data.message || 'Failed to submit signed checklist'));
        }
    } catch (error) {
        console.error('Error submitting signed checklist:', error);
        alert('Failed to submit signed checklist: ' + error.message);
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bx bx-send"></i> Sign & Send to Employee';
    }
}

async function generateChecklistSignedPdf() {
    try {
        const container = document.getElementById('checklistCanvasContainer');
        const iframe = container.querySelector('.checklist-preview-iframe');

        if (!iframe) {
            throw new Error('Checklist preview not loaded');
        }

        const iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
        const iframeWin = iframe.contentWindow;

        // Get the actual wrapper width before adding signature
        const wrapper = iframeDoc.querySelector('.form-wrapper') || iframeDoc.body;
        if (!wrapper) {
            throw new Error('Could not find checklist content');
        }

        // Get wrapper's actual rendered width
        const wrapperRect = wrapper.getBoundingClientRect();
        const actualWidth = wrapperRect.width || 800;

        console.log('Wrapper actual width:', actualWidth);
        console.log('Iframe inner width:', iframeWin.innerWidth);

        // Temporarily make signature visible in iframe document for capture
        let signatureElement = null;
        if (checklistSignatureData && isChecklistSignatureAttached) {
            // Create a temporary signature element in the iframe
            signatureElement = iframeDoc.createElement('div');
            signatureElement.style.position = 'absolute';
            signatureElement.style.left = checklistSignaturePosition.x + 'px';
            signatureElement.style.top = checklistSignaturePosition.y + 'px';
            signatureElement.style.width = checklistSignatureWidth + 'px';
            signatureElement.style.opacity = checklistSignatureOpacity / 100;
            signatureElement.style.transform = `rotate(${checklistSignatureRotation}deg)`;
            signatureElement.style.transformOrigin = 'top left';
            signatureElement.style.zIndex = '1000';
            signatureElement.style.pointerEvents = 'none';

            const img = iframeDoc.createElement('img');
            img.src = checklistSignatureData;
            img.style.width = '100%';
            img.style.height = 'auto';
            img.style.display = 'block';

            signatureElement.appendChild(img);
            wrapper.appendChild(signatureElement);
        }

        // Wait a moment for signature to be added
        await new Promise(r => setTimeout(r, 100));

        // Capture the iframe content with signature using html2canvas
        // Use the iframe's actual inner width to prevent compression
        const canvas = await html2canvas(wrapper, {
            scale: 2,
            useCORS: true,
            logging: true,
            allowTaint: true,
            backgroundColor: '#ffffff',
            windowWidth: iframeWin.innerWidth,  // Use iframe's actual width
            windowHeight: iframeDoc.documentElement.scrollHeight
        });

        console.log('Canvas generated:', canvas.width, 'x', canvas.height);

        // Remove temporary signature element
        if (signatureElement && signatureElement.parentNode) {
            signatureElement.parentNode.removeChild(signatureElement);
        }

        // Convert canvas to PDF
        const imgData = canvas.toDataURL('image/png');
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: canvas.width > canvas.height ? 'landscape' : 'portrait',
            unit: 'px',
            format: [canvas.width, canvas.height]
        });

        pdf.addImage(imgData, 'PNG', 0, 0, canvas.width, canvas.height);
        return pdf.output('blob');

    } catch (error) {
        console.error('Error generating PDF:', error);
        throw error;
    }
}
</script>