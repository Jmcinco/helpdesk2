<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && sidebar && sidebarOverlay) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        sidebarOverlay.addEventListener('click', function () {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
    }

    let assetCustomFields = [];
    let hardwareTypesList = [];
    let categoriesList = [];
    let defaultFieldsConfigs = [];

    // ========================
    // DEFAULT FIELDS (removed old modal - now managed per category/hardware in Custom Fields Modal)
    // ========================

    // ========================
    // CUSTOM FIELDS MODAL
    // ========================

    async function openCustomFieldsModal() {
        closeFieldForm();

        const modalElement = document.getElementById('customFieldsModal');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();

        await Promise.all([
            loadCategoriesForCustomFields(),
            loadHardwareTypesForCustomFields(),
            loadHardwareTypes()
        ]);

        await loadAssetCustomFields();
    }

    async function loadAssetCustomFields() {
        try {
            const response = await fetch('<?= base_url('admin/getAssetCustomFields') ?>');
            const data = await response.json();

            const tbody = document.getElementById('customFieldsTableBody');
            if (!tbody) return;

            if (!data.success) {
                tbody.innerHTML = '<tr><td colspan="11" class="text-center text-danger">Failed to load custom fields.</td></tr>';
                return;
            }

            assetCustomFields = data.fields || [];

            if (assetCustomFields.length === 0) {
                tbody.innerHTML = '<tr><td colspan="11" class="text-center text-muted">No custom fields found.</td></tr>';
                return;
            }

            let html = '';

            assetCustomFields.forEach(field => {
                let optionsDisplay = '-';

                if (field.field_type === 'lookup') {
                    optionsDisplay = `
                        <span class="badge badge-soft">${escapeHtml(field.lookup_table || '')}</span>
                        <div class="small text-muted mt-1">
                            ${escapeHtml(field.lookup_value_column || '')}
                            ${field.lookup_label_column ? ' / ' + escapeHtml(field.lookup_label_column) : ''}
                        </div>
                        <div class="small text-primary mt-1">
                            UI: ${escapeHtml(field.lookup_ui_type || 'dropdown')}
                        </div>
                    `;
                } else if (field.field_options) {
                    optionsDisplay = escapeHtml(field.field_options);
                }

                const categoryDisplay = field.category_name ? escapeHtml(field.category_name) : 'N/A';
                let appliesToDisplay = 'All';

                if (field.hardware_type_filter && hardwareTypesList.length > 0) {
                    const ids = field.hardware_type_filter.split(',').map(v => v.trim());
                    const names = hardwareTypesList
                        .filter(h => ids.includes(String(h.hardware_id)))
                        .map(h => h.hardware_type);

                    if (names.length > 0) {
                        appliesToDisplay = escapeHtml(names.join(', '));
                    }
                }

                html += `
                    <tr>
                        <td>${field.field_id}</td>
                        <td>${escapeHtml(field.field_name)}</td>
                        <td>${escapeHtml(field.field_label)}</td>
                        <td>${categoryDisplay}</td>
                        <td>${escapeHtml(field.field_type)}</td>
                        <td>${optionsDisplay}</td>
                        <td>${appliesToDisplay}</td>
                        <td>${parseInt(field.is_required) === 1 ? 'Yes' : 'No'}</td>
                        <td>${parseInt(field.is_active) === 1 ? 'Yes' : 'No'}</td>
                        <td>${field.sort_order ?? 0}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-warning me-1" onclick="editCustomField(${field.field_id})">
                                <i class="bx bx-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteCustomField(${field.field_id})">
                                <i class="bx bx-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        } catch (error) {
            console.error('Error loading custom fields:', error);

            const tbody = document.getElementById('customFieldsTableBody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="11" class="text-center text-danger">Failed to load custom fields.</td></tr>';
            }
        }
    }

async function loadCategoriesForCustomFields() {
    try {
        const response = await fetch('<?= base_url('admin/getAssetCategories') ?>');
        const data = await response.json();

        const select = document.getElementById('customFieldCategory');
        if (!select) return;

        if (!data.success) {
            select.innerHTML = '<option value="">Failed to load categories</option>';
            return;
        }

        categoriesList = data.categories || [];
        select.innerHTML = '<option value="">Select Category</option>';

        const excludedCategories = [
            'APPLICATION SYSTEM',
            'SOFTWARE',
            'NETWORK / CONNECTIVITY',
            'OTHERS'
        ];

        categoriesList.forEach(item => {
            const categoryName = (item.category_name || '').toUpperCase();

            if (excludedCategories.includes(categoryName)) {
                return;
            }

            const option = document.createElement('option');
            option.value = item.cat_id;
            option.textContent = item.category_name;
            option.dataset.categoryName = item.category_name;

            select.appendChild(option);
        });
    } catch (error) {
        console.error('Error loading categories for custom fields:', error);
    }
}

    async function loadHardwareTypesForCustomFields() {
        try {
            const response = await fetch('<?= base_url('admin/getHardwareTypes') ?>');
            const data = await response.json();

            const select = document.getElementById('customFieldHardwareType');
            if (!select) return;

            if (!data.success) {
                select.innerHTML = '<option value="">Failed to load hardware types</option>';
                return;
            }

            hardwareTypesList = data.hardwareTypes || [];
            select.innerHTML = '<option value="">Select Hardware Type</option>';

            hardwareTypesList.forEach(item => {
                const option = document.createElement('option');
                option.value = item.hardware_id;
                option.textContent = item.hardware_type;
                select.appendChild(option);
            });
        } catch (error) {
            console.error('Error loading hardware types for custom fields:', error);
        }
    }

    function openFieldForm() {
        document.getElementById('fieldScopeCard').style.display = 'block';
        document.getElementById('customFieldFormCard').style.display = 'none';
        document.getElementById('customFieldFormTitle').textContent = 'Add Custom Fields';

        document.getElementById('customFieldCategory').value = '';
        document.getElementById('customFieldHardwareType').value = '';
        document.getElementById('customFieldHardwareTypeWrapper').style.display = 'none';

        // Clear the forms container
        document.getElementById('customFieldFormsContainer').innerHTML = '';

        // Show "Add More" button and reset save button text
        const addMoreButton = document.querySelector('#customFieldFormCard .btn-success');
        const saveButton = document.querySelector('#customFieldFormCard .btn-primary');
        if (addMoreButton) addMoreButton.style.display = 'inline-block';
        if (saveButton) saveButton.innerHTML = '<i class="bx bx-save"></i> Save All';
    }

    function closeFieldForm() {
        document.getElementById('fieldScopeCard').style.display = 'none';
        document.getElementById('customFieldFormCard').style.display = 'none';
        document.getElementById('customFieldFormsContainer').innerHTML = '';
    }

    function addMoreCustomFieldForm() {
        const container = document.getElementById('customFieldFormsContainer');
        const template = document.getElementById('customFieldFormTemplate');
        const clone = template.content.cloneNode(true);

        container.appendChild(clone);
    }

    function removeCustomFieldForm(button) {
        const formItem = button.closest('.custom-field-form-item');
        formItem.remove();
    }

    function toggleFieldOptionsForForm(selectElement) {
        const formItem = selectElement.closest('.custom-field-form-item');
        const fieldType = selectElement.value;
        const optionsGroup = formItem.querySelector('.field-options-group');
        const lookupGroup = formItem.querySelector('.lookup-options-group');

        if (fieldType === 'select' || fieldType === 'checkbox') {
            optionsGroup.style.display = 'block';
            lookupGroup.style.display = 'none';
        } else if (fieldType === 'lookup') {
            optionsGroup.style.display = 'none';
            lookupGroup.style.display = 'block';
        } else {
            optionsGroup.style.display = 'none';
            lookupGroup.style.display = 'none';
        }
    }

    function handleLookupTableChangeForForm(selectElement) {
        const formItem = selectElement.closest('.custom-field-form-item');
        const lookupTable = selectElement.value;
        const valueColumn = formItem.querySelector('.field-lookup-value');
        const labelColumn = formItem.querySelector('.field-lookup-label');

        if (lookupTable === 'tblhardware_type') {
            valueColumn.value = 'hardware_id';
            labelColumn.value = 'hardware_type';
        } else if (lookupTable === 'tbloperating_system') {
            valueColumn.value = 'os_id';
            labelColumn.value = 'os_name';
        } else if (lookupTable === 'tblbrand') {
            valueColumn.value = 'brand_id';
            labelColumn.value = 'brand_name';
        } else {
            valueColumn.value = '';
            labelColumn.value = '';
        }
    }

    async function handleCustomFieldCategoryChange() {
        const categorySelect = document.getElementById('customFieldCategory');
        const selectedCategoryId = categorySelect.value;
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const categoryName = selectedOption ? (selectedOption.dataset.categoryName || '').toUpperCase() : '';

        document.getElementById('customFieldFormCard').style.display = 'none';
        document.getElementById('defaultFieldsCard').style.display = 'none';
        document.getElementById('customFieldHardwareType').value = '';

        if (!selectedCategoryId) {
            document.getElementById('customFieldHardwareTypeWrapper').style.display = 'none';
            return;
        }

        if (categoryName.includes('HARDWARE')) {
            document.getElementById('customFieldHardwareTypeWrapper').style.display = 'block';

            if (hardwareTypesList.length === 0) {
                await loadHardwareTypesForCustomFields();
            }
        } else {
            document.getElementById('customFieldHardwareTypeWrapper').style.display = 'none';
            handleCustomFieldScopeReady();
        }
    }

    function handleCustomFieldScopeReady() {
        const categoryId = document.getElementById('customFieldCategory').value;
        const hardwareTypeId = document.getElementById('customFieldHardwareType').value;
        const categorySelect = document.getElementById('customFieldCategory');
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const categoryName = selectedOption ? (selectedOption.dataset.categoryName || '').toUpperCase() : '';

        if (!categoryId) {
            document.getElementById('customFieldFormCard').style.display = 'none';
            document.getElementById('defaultFieldsCard').style.display = 'none';
            return;
        }

        if (categoryName.includes('HARDWARE') && !hardwareTypeId) {
            document.getElementById('customFieldFormCard').style.display = 'none';
            document.getElementById('defaultFieldsCard').style.display = 'none';
            return;
        }

        // Show default fields configuration section
        document.getElementById('defaultFieldsCard').style.display = 'block';
        document.getElementById('customFieldFormCard').style.display = 'block';

        // Load existing default field configuration for this category/hardware type
        loadDefaultFieldsConfig(categoryId, hardwareTypeId);

        // Add the first custom field form automatically
        document.getElementById('customFieldFormsContainer').innerHTML = '';
        addMoreCustomFieldForm();
    }

    async function saveAllCustomFields() {
        const categoryId = document.getElementById('customFieldCategory').value;
        const hardwareTypeId = document.getElementById('customFieldHardwareType').value;
        const categorySelect = document.getElementById('customFieldCategory');
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const categoryName = selectedOption ? (selectedOption.dataset.categoryName || '').toUpperCase() : '';

        if (!categoryId) {
            alert('Please select a category first.');
            return;
        }

        if (categoryName.includes('HARDWARE') && !hardwareTypeId) {
            alert('Please select a hardware type first.');
            return;
        }

        const forms = document.querySelectorAll('.custom-field-form');

        if (forms.length === 0) {
            alert('Please add at least one custom field.');
            return;
        }

        let successCount = 0;
        let errorCount = 0;
        const errors = [];

        for (let i = 0; i < forms.length; i++) {
            const form = forms[i];

            if (!form.checkValidity()) {
                form.reportValidity();
                errorCount++;
                errors.push(`Form ${i + 1}: Please fill in all required fields`);
                continue;
            }

            const formData = new FormData(form);
            formData.set('category_id', categoryId);

            if (categoryName.includes('HARDWARE') && hardwareTypeId) {
                formData.append('apply_hardware_ids[]', hardwareTypeId);
            }

            const fieldType = form.querySelector('.field-type').value;

            if (!form.querySelector('.field-required').checked) {
                formData.delete('is_required');
            }

            if (!form.querySelector('.field-active').checked) {
                formData.delete('is_active');
            }
            if (!form.querySelector('.field-immutable').checked) {
                formData.delete('is_immutable');
            }

            if (fieldType !== 'select' && fieldType !== 'checkbox') {
                formData.delete('field_options');
            }

            if (fieldType !== 'lookup') {
                formData.delete('lookup_table');
                formData.delete('lookup_value_column');
                formData.delete('lookup_label_column');
                formData.delete('lookup_ui_type');
            }

            if (fieldType === 'lookup') {
                const lookupTable = form.querySelector('.field-lookup-table').value;
                const lookupValueColumn = form.querySelector('.field-lookup-value').value;
                const lookupLabelColumn = form.querySelector('.field-lookup-label').value;
                const lookupUiType = form.querySelector('.field-lookup-ui').value;

                if (!lookupTable || !lookupValueColumn || !lookupLabelColumn || !lookupUiType) {
                    errorCount++;
                    errors.push(`Form ${i + 1}: Please complete all lookup settings`);
                    continue;
                }
            }

            try {
                // Check if this is an edit (has field_id hidden input)
                const fieldIdInput = form.querySelector('input[name="field_id"]');
                const isEdit = fieldIdInput && fieldIdInput.value;

                const url = isEdit
                    ? '<?= base_url('admin/updateAssetCustomField') ?>'
                    : '<?= base_url('admin/createAssetCustomField') ?>';

                const response = await fetch(url, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    successCount++;
                } else {
                    errorCount++;
                    errors.push(`Form ${i + 1}: ${data.message || 'Failed to save'}`);
                }
            } catch (error) {
                console.error('Error saving custom field:', error);
                errorCount++;
                errors.push(`Form ${i + 1}: Network error`);
            }
        }

        // Show result summary
        let message = `Saved ${successCount} custom field(s) successfully.`;
        if (errorCount > 0) {
            message += `\n${errorCount} field(s) failed:\n${errors.join('\n')}`;
        }

        alert(message);

        if (successCount > 0) {
            await loadHardwareTypes();
            await loadHardwareTypesForCustomFields();
            await loadAssetCustomFields();
            closeFieldForm();
        }
    }

    async function editCustomField(fieldId) {
        const field = assetCustomFields.find(f => f.field_id == fieldId);
        if (!field) {
            console.error('Field not found:', fieldId);
            alert('Field not found. Please refresh the page and try again.');
            return;
        }

        // Show the scope card and form card
        document.getElementById('fieldScopeCard').style.display = 'block';
        document.getElementById('customFieldFormCard').style.display = 'block';
        document.getElementById('customFieldFormTitle').textContent = 'Edit Custom Field';

        // Set category
        document.getElementById('customFieldCategory').value = field.category_id || '';

        const selectedCategory = categoriesList.find(c => c.cat_id == field.category_id);
        const categoryName = selectedCategory ? String(selectedCategory.category_name).toUpperCase() : '';

        // Handle hardware type if needed
        if (categoryName.includes('HARDWARE')) {
            document.getElementById('customFieldHardwareTypeWrapper').style.display = 'block';

            if (hardwareTypesList.length === 0) {
                await loadHardwareTypesForCustomFields();
            }

            const hardwareIds = (field.hardware_type_filter || '')
                .split(',')
                .map(v => v.trim())
                .filter(Boolean);

            document.getElementById('customFieldHardwareType').value = hardwareIds.length > 0 ? hardwareIds[0] : '';
        } else {
            document.getElementById('customFieldHardwareTypeWrapper').style.display = 'none';
            document.getElementById('customFieldHardwareType').value = '';
        }

        // Load default fields config
        await loadDefaultFieldsConfig(field.category_id, document.getElementById('customFieldHardwareType').value);
        document.getElementById('defaultFieldsCard').style.display = 'block';

        // Clear the container and add one form with the field data
        const container = document.getElementById('customFieldFormsContainer');
        container.innerHTML = '';

        // Add a single form for editing
        const template = document.getElementById('customFieldFormTemplate');
        const clone = template.content.cloneNode(true);

        const formItem = clone.querySelector('.custom-field-form-item');
        const form = clone.querySelector('.custom-field-form');

        // Hide the remove button for edit mode
        const removeButton = clone.querySelector('.btn-danger');
        removeButton.style.display = 'none';

        // Add hidden field ID
        const fieldIdInput = document.createElement('input');
        fieldIdInput.type = 'hidden';
        fieldIdInput.name = 'field_id';
        fieldIdInput.value = field.field_id;
        form.appendChild(fieldIdInput);

        container.appendChild(clone);

        // Now populate the form fields
        const addedForm = container.querySelector('.custom-field-form');
        addedForm.querySelector('.field-name').value = field.field_name || '';
        addedForm.querySelector('.field-label').value = field.field_label || '';
        addedForm.querySelector('.field-type').value = field.field_type || '';
        addedForm.querySelector('.field-sort-order').value = field.sort_order || 0;
        addedForm.querySelector('.field-required').checked = parseInt(field.is_required) === 1;
        addedForm.querySelector('.field-immutable').checked = parseInt(field.is_immutable) === 1;
        addedForm.querySelector('.field-active').checked = parseInt(field.is_active) === 1;
        addedForm.querySelector('.field-options').value = field.field_options || '';

        addedForm.querySelector('.field-lookup-table').value = field.lookup_table || '';
        addedForm.querySelector('.field-lookup-value').value = field.lookup_value_column || '';
        addedForm.querySelector('.field-lookup-label').value = field.lookup_label_column || '';
        addedForm.querySelector('.field-lookup-ui').value = field.lookup_ui_type || '';

        // Trigger field type change to show/hide options
        const fieldTypeSelect = addedForm.querySelector('.field-type');
        toggleFieldOptionsForForm(fieldTypeSelect);

        // Update button text
        const saveButton = document.querySelector('#customFieldFormCard .btn-primary');
        saveButton.innerHTML = '<i class="bx bx-save"></i> Update Field';

        // Hide "Add More" button in edit mode
        document.querySelector('#customFieldFormCard .btn-success').style.display = 'none';

        // Scroll to the form within the modal
        setTimeout(() => {
            const modalBody = document.querySelector('#customFieldsModal .modal-body');
            const formCard = document.getElementById('fieldScopeCard');
            if (modalBody && formCard) {
                const formPosition = formCard.offsetTop - modalBody.offsetTop;
                modalBody.scrollTo({ top: formPosition - 20, behavior: 'smooth' });
            }
        }, 100);
    }

    function toggleFieldOptions() {
        const fieldType = document.getElementById('fieldType').value;
        const fieldOptionsGroup = document.getElementById('fieldOptionsGroup');
        const lookupOptionsGroup = document.getElementById('lookupOptionsGroup');

        fieldOptionsGroup.style.display = (fieldType === 'select' || fieldType === 'checkbox') ? 'block' : 'none';
        lookupOptionsGroup.style.display = (fieldType === 'lookup') ? 'block' : 'none';

        if (fieldType !== 'lookup') {
            document.getElementById('lookupTable').value = '';
            document.getElementById('lookupValueColumn').value = '';
            document.getElementById('lookupLabelColumn').value = '';
            document.getElementById('lookupUiType').value = '';
        }

        if (fieldType !== 'select' && fieldType !== 'checkbox') {
            document.getElementById('fieldOptions').value = fieldType === 'lookup'
                ? document.getElementById('fieldOptions').value
                : '';
        }
    }

    function handleLookupTableChange() {
        const lookupTable = document.getElementById('lookupTable').value;
        const valueColumn = document.getElementById('lookupValueColumn');
        const labelColumn = document.getElementById('lookupLabelColumn');

        if (lookupTable === 'tblhardware_type') {
            valueColumn.value = 'hardware_id';
            labelColumn.value = 'hardware_type';
        } else if (lookupTable === 'tbloperating_system') {
            valueColumn.value = 'os_id';
            labelColumn.value = 'os_name';
        } else if (lookupTable === 'tblbrand') {
            valueColumn.value = 'brand_id';
            labelColumn.value = 'brand_name';
        } else {
            valueColumn.value = '';
            labelColumn.value = '';
        }
    }

    async function saveCustomField(addMore = false) {
        const form = document.getElementById('customFieldForm');

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const categoryId = document.getElementById('selectedCategoryIdForField').value;
        const hardwareTypeDropdown = document.getElementById('customFieldHardwareType');
        const hardwareTypeId = hardwareTypeDropdown.value;
        const categorySelect = document.getElementById('customFieldCategory');
        const selectedOption = categorySelect.options[categorySelect.selectedIndex];
        const categoryName = selectedOption ? (selectedOption.dataset.categoryName || '').toUpperCase() : '';

        if (!categoryId) {
            alert('Please select a category first.');
            return;
        }

        if (categoryName.includes('HARDWARE') && !hardwareTypeId) {
            alert('Please select a hardware type first.');
            return;
        }

        const formData = new FormData(form);
        const fieldId = document.getElementById('fieldId').value;
        const fieldType = document.getElementById('fieldType').value;

        formData.set('category_id', categoryId);

        if (categoryName.includes('HARDWARE') && hardwareTypeId) {
            formData.append('apply_hardware_ids[]', hardwareTypeId);
        }

        if (!document.getElementById('isRequired').checked) {
            formData.delete('is_required');
        }

        if (!document.getElementById('isActive').checked) {
            formData.delete('is_active');
        }

        if (fieldType !== 'select' && fieldType !== 'checkbox') {
            formData.delete('field_options');
        }

        if (fieldType !== 'lookup') {
            formData.delete('lookup_table');
            formData.delete('lookup_value_column');
            formData.delete('lookup_label_column');
            formData.delete('lookup_ui_type');
        }

        if (fieldType === 'lookup') {
            const lookupTable = document.getElementById('lookupTable').value;
            const lookupValueColumn = document.getElementById('lookupValueColumn').value;
            const lookupLabelColumn = document.getElementById('lookupLabelColumn').value;
            const lookupUiType = document.getElementById('lookupUiType').value;

            if (!lookupTable || !lookupValueColumn || !lookupLabelColumn || !lookupUiType) {
                alert('Please complete all lookup settings.');
                return;
            }
        }

        const url = fieldId
            ? '<?= base_url('admin/updateAssetCustomField') ?>'
            : '<?= base_url('admin/createAssetCustomField') ?>';

        console.log('Saving custom field with data:', {
            category_id: categoryId,
            hardware_type_id: hardwareTypeId,
            field_name: formData.get('field_name'),
            field_label: formData.get('field_label'),
            field_type: fieldType
        });

        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            console.log('Save response:', data);

            if (data.success) {
                alert(data.message);

                // Reload the custom fields list
                await loadHardwareTypes();
                await loadHardwareTypesForCustomFields();
                await loadAssetCustomFields();

                if (addMore) {
                    // Keep the form open but reset it for adding another field
                    resetCustomFieldForm();
                } else {
                    // Close the form completely
                    closeFieldForm();
                }
            } else {
                alert(data.message || 'Failed to save custom field');
            }
        } catch (error) {
            console.error('Error saving custom field:', error);
            alert('Failed to save custom field');
        }
    }

    function resetCustomFieldForm() {
        // Keep category and hardware type selections
        const categoryId = document.getElementById('selectedCategoryIdForField').value;
        const hardwareTypeId = document.getElementById('customFieldHardwareType').value;

        // Reset form fields but keep scope
        document.getElementById('fieldId').value = '';
        document.getElementById('fieldName').value = '';
        document.getElementById('fieldLabel').value = '';
        document.getElementById('fieldType').value = '';
        document.getElementById('fieldOptions').value = '';
        document.getElementById('sortOrder').value = 0;
        document.getElementById('isRequired').checked = false;
        document.getElementById('isActive').checked = true;
        document.getElementById('lookupTable').value = '';
        document.getElementById('lookupValueColumn').value = '';
        document.getElementById('lookupLabelColumn').value = '';
        document.getElementById('lookupUiType').value = '';

        // Update form title
        document.getElementById('customFieldFormTitle').textContent = 'Add Custom Field';

        // Reset field options visibility
        toggleFieldOptions();

        // Focus on field name input
        document.getElementById('fieldName').focus();
    }

    async function deleteCustomField(fieldId) {
        if (!confirm('Are you sure you want to delete this custom field?')) {
            return;
        }

        try {
            const response = await fetch(`<?= base_url('admin/deleteAssetCustomField') ?>/${fieldId}`, {
                method: 'DELETE'
            });

            const data = await response.json();

            if (data.success) {
                alert(data.message);
                await loadAssetCustomFields();
            } else {
                alert(data.message || 'Failed to delete custom field');
            }
        } catch (error) {
            console.error('Error deleting custom field:', error);
            alert('Failed to delete custom field');
        }
    }

    function openHardwareTypesModal() {
        loadHardwareTypes();
        closeHardwareTypeForm();

        const modalElement = document.getElementById('hardwareTypesModal');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    }

    async function loadHardwareTypes() {
        try {
            const response = await fetch('<?= base_url('admin/getHardwareTypes') ?>');
            const data = await response.json();

            const tbody = document.getElementById('hardwareTypesTableBody');
            if (!tbody) return;

            if (!data.success) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center text-danger">Failed to load hardware types.</td></tr>';
                return;
            }

            hardwareTypesList = data.hardwareTypes || [];

            if (hardwareTypesList.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">No hardware types found.</td></tr>';
                return;
            }

            const sortedTypes = [...hardwareTypesList].sort((a, b) => parseInt(a.hardware_id) - parseInt(b.hardware_id));

            let html = '';

sortedTypes.forEach(item => {
    html += `
        <tr>
            <td>${item.hardware_id}</td>
            <td>${escapeHtml(item.hardware_type)}</td>
            <td>
                <button type="button" class="btn btn-sm btn-warning me-1" onclick="editHardwareType(${item.hardware_id})">
                    <i class="bx bx-edit"></i>
                </button>
                <button type="button" class="btn btn-sm btn-danger" onclick="deleteHardwareType(${item.hardware_id})">
                    <i class="bx bx-trash"></i>
                </button>
            </td>
        </tr>
    `;
});

            tbody.innerHTML = html;
        } catch (error) {
            console.error('Error loading hardware types:', error);

            const tbody = document.getElementById('hardwareTypesTableBody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center text-danger">Failed to load hardware types.</td></tr>';
            }
        }
    }

    function openHardwareTypeForm() {
        document.getElementById('hardwareTypeFormCard').style.display = 'block';
        document.getElementById('hardwareTypeFormTitle').textContent = 'Add Hardware Type';
        document.getElementById('hardwareTypeForm').reset();
        document.getElementById('hardwareTypeId').value = '';
    }

    function closeHardwareTypeForm() {
        document.getElementById('hardwareTypeFormCard').style.display = 'none';
        document.getElementById('hardwareTypeForm').reset();
        document.getElementById('hardwareTypeId').value = '';
    }

    function editHardwareType(hardwareId) {
        const item = hardwareTypesList.find(h => h.hardware_id == hardwareId);
        if (!item) return;

        document.getElementById('hardwareTypeFormCard').style.display = 'block';
        document.getElementById('hardwareTypeFormTitle').textContent = 'Edit Hardware Type';
        document.getElementById('hardwareTypeId').value = item.hardware_id;
        document.getElementById('hardwareTypeName').value = item.hardware_type || '';
    }

    async function saveHardwareType() {
        const form = document.getElementById('hardwareTypeForm');

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        const hardwareId = document.getElementById('hardwareTypeId').value;

        const url = hardwareId
            ? '<?= base_url('admin/updateHardwareType') ?>'
            : '<?= base_url('admin/createHardwareType') ?>';

        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                alert(data.message);
                closeHardwareTypeForm();
                await loadHardwareTypes();
                await loadHardwareTypesForCustomFields();
                await loadAssetCustomFields();
            } else {
                alert(data.message || 'Failed to save hardware type');
            }
        } catch (error) {
            console.error('Error saving hardware type:', error);
            alert('Failed to save hardware type');
        }
    }

    async function deleteHardwareType(hardwareId) {
        if (!confirm('Are you sure you want to delete this hardware type?')) {
            return;
        }

        try {
            const response = await fetch(`<?= base_url('admin/deleteHardwareType') ?>/${hardwareId}`, {
                method: 'DELETE'
            });

            const data = await response.json();

            if (data.success) {
                alert(data.message);
                await loadHardwareTypes();
                await loadHardwareTypesForCustomFields();
                await loadAssetCustomFields();
            } else {
                alert(data.message || 'Failed to delete hardware type');
            }
        } catch (error) {
            console.error('Error deleting hardware type:', error);
            alert('Failed to delete hardware type');
        }
    }

    function escapeHtml(text) {
        if (text === null || text === undefined) {
            return '';
        }

        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // ===========================
    // DEFAULT FIELDS CONFIGURATION
    // ===========================

    async function loadDefaultFieldsConfig(categoryId, hardwareTypeId) {
        try {
            if (!categoryId) {
                resetDefaultFieldsConfig();
                return;
            }

            let url = '<?= base_url('admin/getDefaultFieldsConfig') ?>?category_id=' + categoryId;
            if (hardwareTypeId) {
                url += '&hardware_type_id=' + hardwareTypeId;
            }

            const response = await fetch(url);
            const data = await response.json();

            if (data.success && data.configs) {
                // Load configuration for each field
                const fields = ['property_number', 'serial_number', 'status', 'end_user'];
                fields.forEach(fieldName => {
                    const configItem = data.configs.find(c => c.field_name === fieldName);
                    if (configItem) {
                        document.getElementById(`default_${fieldName}_enabled`).checked = configItem.is_enabled == 1;
                        document.getElementById(`default_${fieldName}_immutable`).checked = configItem.is_immutable == 1;
                    } else {
                        // Default values
                        document.getElementById(`default_${fieldName}_enabled`).checked = true;
                        document.getElementById(`default_${fieldName}_immutable`).checked = false;
                    }
                });
            } else {
                // Reset to defaults if no configuration found
                resetDefaultFieldsConfig();
            }
        } catch (error) {
            console.error('Error loading default fields config:', error);
            resetDefaultFieldsConfig();
        }
    }

    function resetDefaultFieldsConfig() {
        const fields = ['property_number', 'serial_number', 'status', 'end_user'];
        fields.forEach(fieldName => {
            document.getElementById(`default_${fieldName}_enabled`).checked = true;
            document.getElementById(`default_${fieldName}_immutable`).checked = false;
        });
    }

    async function saveDefaultFieldsConfig() {
        const categoryId = document.getElementById('customFieldCategory').value;
        const hardwareTypeId = document.getElementById('customFieldHardwareType').value;

        if (!categoryId) {
            alert('Please select a category first');
            return;
        }

        const fields = ['property_number', 'serial_number', 'status', 'end_user'];
        let successCount = 0;
        let errorCount = 0;

        for (const fieldName of fields) {
            try {
                const formData = new FormData();
                formData.append('category_id', categoryId);
                if (hardwareTypeId) {
                    formData.append('hardware_type_id', hardwareTypeId);
                }
                formData.append('field_name', fieldName);
                formData.append('is_enabled', document.getElementById(`default_${fieldName}_enabled`).checked ? '1' : '0');
                formData.append('is_immutable', document.getElementById(`default_${fieldName}_immutable`).checked ? '1' : '0');

                const response = await fetch('<?= base_url('admin/updateDefaultFieldConfig') ?>', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    successCount++;
                } else {
                    errorCount++;
                    console.error(`Failed to update ${fieldName}:`, data.message);
                }
            } catch (error) {
                errorCount++;
                console.error(`Error updating ${fieldName}:`, error);
            }
        }

        if (errorCount === 0) {
            alert('Default fields configuration saved successfully!');
        } else {
            alert(`Configuration saved with errors. ${successCount} succeeded, ${errorCount} failed.`);
        }
    }
</script>