<script>
let monitoringRecords = [];
let currentEditId = null;

document.addEventListener('DOMContentLoaded', function () {
    loadNetworkSwitches();
    loadMonitoringRecords();
    setupFormHandler();
});

async function loadNetworkSwitches() {
    try {
        const response = await fetch('<?= base_url('technical/getNetworkSwitchAssets') ?>');
        const data = await response.json();

        const select = document.getElementById('networkSwitch');
        select.innerHTML = '<option value="">Select Network Switch</option>';

        if (data.success && data.assets && data.assets.length > 0) {
            data.assets.forEach(asset => {
                const option = document.createElement('option');
                option.value = asset.asset_id;
                option.textContent = asset.switch_name || `Asset #${asset.asset_id}`;
                select.appendChild(option);
            });
        } else {
            select.innerHTML = '<option value="">No Network Switches found</option>';
        }
    } catch (error) {
        console.error('Error loading network switches:', error);
    }
}

async function loadMonitoringRecords() {
    try {
        const response = await fetch('<?= base_url('technical/getAllNetworkSwitchRecords') ?>');
        const data = await response.json();

        // Keep in sync for editRecord lookup
        monitoringRecords = data.records || [];

        const tbody = document.getElementById('monitoringTableBody');

        if (!data.success || monitoringRecords.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-state">
                        <i class="bx bx-info-circle"></i>
                        <p>No network switch monitoring records found</p>
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = monitoringRecords.map(record => {
            const accomplishedBy = record.accomplished_by_name || 'N/A';
            const formattedDate = record.monitoring_date
                ? new Date(record.monitoring_date).toLocaleDateString('en-US', {
                    year: 'numeric', month: 'short', day: 'numeric'
                  })
                : 'N/A';

            return `
                <tr>
                    <td>${formattedDate}</td>
                    <td>${escapeHtml(record.switch_name || record.network_switch || '-')}</td>
                    <td>${escapeHtml(record.accessibility1 || '-')}</td>
                    <td>${escapeHtml(record.accessibility2 || '-')}</td>
                    <td>${escapeHtml(record.backup || '-')}</td>
                    <td>${escapeHtml(accomplishedBy)}</td>
                    <td>${escapeHtml(record.remarks || '-')}</td>
                    <td>
                        <div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-sm btn-warning" onclick="editRecord(${record.switch_id})" title="Edit">
                                <i class="bx bx-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteRecord(${record.switch_id})" title="Delete">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

    } catch (error) {
        console.error('Error loading records:', error);
    }
}

function openMonitoringForm() {
    document.getElementById('monitoringForm').reset();
    document.getElementById('recordId').value = '';
    document.getElementById('monitoringModalTitle').textContent = 'Add Network Switch Monitoring Record';
    document.getElementById('monitoringDate').value = new Date().toISOString().split('T')[0];

    loadNetworkSwitches();

    new bootstrap.Modal(document.getElementById('monitoringModal')).show();
}

// Single, clean editRecord — no duplicate
async function editRecord(recordId) {
    try {
        // Use cached monitoringRecords first, fallback to fetch
        let record = monitoringRecords.find(r => r.switch_id == recordId);

        if (!record) {
            const response = await fetch('<?= base_url('technical/getAllNetworkSwitchRecords') ?>');
            const data = await response.json();
            monitoringRecords = data.records || [];
            record = monitoringRecords.find(r => r.switch_id == recordId);
        }

        if (!record) {
            alert('Record not found');
            return;
        }

        currentEditId = recordId;
        document.getElementById('monitoringModalTitle').textContent = 'Edit Network Switch Monitoring Record';
        document.getElementById('recordId').value = record.switch_id;
        document.getElementById('monitoringDate').value = record.monitoring_date;

        // Load switches first, then set the correct asset_id as value
        await loadNetworkSwitches();
        document.getElementById('networkSwitch').value = record.network_switch;

        // Set radio buttons safely
        const a1 = document.querySelector(`input[name="accessibility1"][value="${record.accessibility1}"]`);
        const a2 = document.querySelector(`input[name="accessibility2"][value="${record.accessibility2}"]`);
        const bk = document.querySelector(`input[name="backup"][value="${record.backup}"]`);
        if (a1) a1.checked = true;
        if (a2) a2.checked = true;
        if (bk) bk.checked = true;

        document.getElementById('remarks').value = record.remarks || '';

        new bootstrap.Modal(document.getElementById('monitoringModal')).show();

    } catch (error) {
        console.error('Error loading record for edit:', error);
        alert('Failed to load record for editing');
    }
}

async function deleteRecord(recordId) {
    if (!confirm('Are you sure you want to delete this network switch monitoring record?')) return;

    try {
        const response = await fetch(`<?= base_url('technical/deleteNetworkSwitchRecord') ?>/${recordId}`, {
            method: 'DELETE'
        });
        const data = await response.json();

        if (data.success) {
            alert(data.message);
            await loadMonitoringRecords();
        } else {
            alert('Error: ' + (data.message || 'Failed to delete record'));
        }
    } catch (error) {
        console.error('Error deleting record:', error);
        alert('Failed to delete record');
    }
}

function setupFormHandler() {
    const form = document.getElementById('monitoringForm');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const recordId = document.getElementById('recordId').value;

        const url = recordId
            ? '<?= base_url('technical/updateNetworkSwitchRecord') ?>'
            : '<?= base_url('technical/createNetworkSwitchRecord') ?>';

        try {
            const response = await fetch(url, { method: 'POST', body: formData });
            const data = await response.json();

            if (data.success) {
                alert(data.message);
                bootstrap.Modal.getInstance(document.getElementById('monitoringModal')).hide();
                form.reset();
                await loadMonitoringRecords();
            } else {
                alert('Error: ' + (data.message || 'Failed to save record'));
            }
        } catch (error) {
            console.error('Error saving record:', error);
            alert('Failed to save record');
        }
    });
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
</script>