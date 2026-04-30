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
            const response = await fetch('<?= base_url('technical/getAllNetworkServerRecords') ?>');
            const data = await response.json();

            if (data.success) {
                monitoringRecords = data.records || [];
                displayMonitoringRecords();
            } else {
                showError(data.message || 'Failed to load network server monitoring records');
            }
        } catch (error) {
            console.error('Error loading network server monitoring records:', error);
            showError('Failed to load network server monitoring records');
        }
    }

    function displayMonitoringRecords() {
        const tbody = document.getElementById('monitoringTableBody');

        if (!monitoringRecords || monitoringRecords.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="empty-state">
                        <i class="bx bx-info-circle"></i>
                        <p>No network server monitoring records found</p>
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
                    <td>${escapeHtml(record.network_server || '-')}</td>
                    <td>${escapeHtml(record.monitoring1 || '-')}</td>
                    <td>${escapeHtml(record.monitoring2 || '-')}</td>
                    <td>${escapeHtml(accomplishedBy)}</td>
                    <td>${escapeHtml(record.remarks || '-')}</td>
                    <td>
                        <div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-sm btn-warning" onclick="editRecord(${record.network_id})" title="Edit">
                                <i class="bx bx-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRecord(${record.network_id})" title="Delete">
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
        document.getElementById('monitoringModalTitle').textContent = 'Add Network Server Monitoring Record';
        document.getElementById('monitoringForm').reset();
        document.getElementById('recordId').value = '';

        // Set default date to today
        document.getElementById('monitoringDate').valueAsDate = new Date();

        const modal = new bootstrap.Modal(document.getElementById('monitoringModal'));
        modal.show();
    }

    function editRecord(recordId) {
        const record = monitoringRecords.find(r => r.network_id == recordId);
        if (!record) {
            showError('Record not found');
            return;
        }

        currentEditId = recordId;
        document.getElementById('monitoringModalTitle').textContent = 'Edit Network Server Monitoring Record';
        document.getElementById('recordId').value = recordId;
        document.getElementById('monitoringDate').value = record.monitoring_date;
        document.getElementById('networkServer').value = record.network_server || '';

        // Set monitoring1
        if (record.monitoring1 === 'Updated') {
            document.getElementById('monitoring1Updated').checked = true;
        } else {
            document.getElementById('monitoring1Outdated').checked = true;
        }

        // Set monitoring2
        if (record.monitoring2 === 'No need to backup') {
            document.getElementById('monitoring2NoNeed').checked = true;
        } else {
            document.getElementById('monitoring2NeedsBackup').checked = true;
        }

        document.getElementById('remarks').value = record.remarks || '';

        const modal = new bootstrap.Modal(document.getElementById('monitoringModal'));
        modal.show();
    }

    async function deleteRecord(recordId) {
        if (!confirm('Are you sure you want to delete this network server monitoring record?')) {
            return;
        }

        try {
            const response = await fetch(`<?= base_url('technical/deleteNetworkServerRecord') ?>/${recordId}`, {
                method: 'DELETE'
            });

            const data = await response.json();

            if (data.success) {
                showSuccess(data.message);
                await loadMonitoringRecords();
            } else {
                showError(data.message || 'Failed to delete record');
            }
        } catch (error) {
            console.error('Error deleting record:', error);
            showError('Failed to delete network server monitoring record');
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
                    ? '<?= base_url('technical/updateNetworkServerRecord') ?>'
                    : '<?= base_url('technical/createNetworkServerRecord') ?>';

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
                    showError(data.message || 'Failed to save network server monitoring record');
                }
            } catch (error) {
                console.error('Error saving network server monitoring record:', error);
                showError('Failed to save network server monitoring record');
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
        if (!text) return '';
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