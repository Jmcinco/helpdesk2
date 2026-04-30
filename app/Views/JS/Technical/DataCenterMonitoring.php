<script>
    let monitoringRecords = [];
    let currentEditId = null;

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

    // Load monitoring records on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadMonitoringRecords();
        setupFormHandler();
    });

    async function loadMonitoringRecords() {
        try {
            const response = await fetch('<?= base_url('technical/getAllDataCenterRecords') ?>');
            const data = await response.json();

            if (data.success) {
                monitoringRecords = data.records || [];
                displayMonitoringRecords();
            } else {
                showError(data.message || 'Failed to load monitoring records');
            }
        } catch (error) {
            console.error('Error loading monitoring records:', error);
            showError('Failed to load monitoring records');
        }
    }

    function displayMonitoringRecords() {
        const tbody = document.getElementById('monitoringTableBody');

        if (!monitoringRecords || monitoringRecords.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="empty-state">
                        <i class="bx bx-info-circle"></i>
                        <p>No monitoring records found</p>
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';
        monitoringRecords.forEach((record) => {
            const accomplishedBy = record.firstName && record.lastName
                ? `${record.lastName}, ${record.firstName} ${record.middleInitial || ''}`
                : 'N/A';

            // Format date
            const formattedDate = record.monitoring_date
                ? new Date(record.monitoring_date).toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                  })
                : 'N/A';

            html += `
                <tr>
                    <td>${formattedDate}</td>
                    <td><strong>${escapeHtml(record.physical_1)}</strong></td>
                    <td><strong>${escapeHtml(record.physical_2)}</strong></td>
                    <td><strong>${escapeHtml(record.physical_3)}</strong></td>
                    <td><strong>${escapeHtml(record.physical_4)}</strong></td>
                    <td><strong>${escapeHtml(record.airflow)}°C</strong></td>
                    <td><strong>${escapeHtml(record.power_backup)}%</strong></td>
                    <td>${escapeHtml(accomplishedBy)}</td>
                    <td>${escapeHtml(record.remarks || '-')}</td>
                    <td>
                        <div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-sm btn-warning" onclick="editRecord(${record.dc_id})" title="Edit">
                                <i class="bx bx-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRecord(${record.dc_id})" title="Delete">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
    }

    function openMonitoringForm() {
        currentEditId = null;
        document.getElementById('monitoringModalTitle').textContent = 'Add Monitoring Record';
        document.getElementById('monitoringForm').reset();
        document.getElementById('recordId').value = '';

        // Set today's date as default
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('monitoringDate').value = today;

        const modal = new bootstrap.Modal(document.getElementById('monitoringModal'));
        modal.show();
    }

    async function editRecord(recordId) {
        const record = monitoringRecords.find(r => r.dc_id == recordId);
        if (!record) return;

        currentEditId = recordId;
        document.getElementById('monitoringModalTitle').textContent = 'Edit Monitoring Record';
        document.getElementById('recordId').value = record.dc_id;

        // Set date
        document.getElementById('monitoringDate').value = record.monitoring_date || new Date().toISOString().split('T')[0];

        // Set radio buttons
        document.querySelector(`input[name="physical_1"][value="${record.physical_1}"]`).checked = true;
        document.querySelector(`input[name="physical_2"][value="${record.physical_2}"]`).checked = true;
        document.querySelector(`input[name="physical_3"][value="${record.physical_3}"]`).checked = true;
        document.querySelector(`input[name="physical_4"][value="${record.physical_4}"]`).checked = true;

        // Set numeric inputs
        document.getElementById('airflow').value = record.airflow;
        document.getElementById('powerBackup').value = record.power_backup;
        document.getElementById('remarks').value = record.remarks || '';

        const modal = new bootstrap.Modal(document.getElementById('monitoringModal'));
        modal.show();
    }

    async function deleteRecord(recordId) {
        if (!confirm('Are you sure you want to delete this monitoring record?')) {
            return;
        }

        try {
            const response = await fetch(`<?= base_url('technical/deleteDataCenterRecord') ?>/${recordId}`, {
                method: 'DELETE'
            });

            const data = await response.json();

            if (data.success) {
                showSuccess('Monitoring record deleted successfully');
                await loadMonitoringRecords();
            } else {
                showError(data.message || 'Failed to delete monitoring record');
            }
        } catch (error) {
            console.error('Error deleting monitoring record:', error);
            showError('Failed to delete monitoring record');
        }
    }

    function setupFormHandler() {
        const form = document.getElementById('monitoringForm');
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(form);
            const recordId = document.getElementById('recordId').value;

            try {
                const url = recordId
                    ? '<?= base_url('technical/updateDataCenterRecord') ?>'
                    : '<?= base_url('technical/createDataCenterRecord') ?>';

                const response = await fetch(url, {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess(data.message);
                    const modal = bootstrap.Modal.getInstance(document.getElementById('monitoringModal'));
                    modal.hide();
                    form.reset();
                    await loadMonitoringRecords();
                } else {
                    showError(data.message || 'Failed to save monitoring record');
                }
            } catch (error) {
                console.error('Error saving monitoring record:', error);
                showError('Failed to save monitoring record');
            }
        });
    }

    function showSuccess(message) {
        alert(message);
    }

    function showError(message) {
        alert('Error: ' + message);
    }

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }
</script>