<script>
    let currentEditTicketId = null;

    async function loadEscalatedTickets() {
        const tbody = document.getElementById('ticketsTableBody');

        try {
            const response = await fetch('<?= base_url('technical/getEscalatedTickets') ?>');
            const data = await response.json();

            if (data.success && data.tickets.length > 0) {
                tbody.innerHTML = data.tickets.map(ticket => {
                    const ticketDate = new Date(ticket.date_accepted || ticket.date_reported);
                    const year = ticketDate.getFullYear();
                    const ticketId = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');
                    const dateAccepted = ticket.date_accepted
                        ? new Date(ticket.date_accepted).toLocaleDateString()
                        : 'N/A';
                    const escalatedBy = ticket.accepted_firstName && ticket.accepted_lastName
                        ? `${ticket.accepted_lastName}, ${ticket.accepted_firstName}`
                        : 'N/A';
                    const statusClass = getStatusClass(ticket.status || 'ESCALATED');

                    return `
                        <tr>
                            <td><strong>${ticketId}</strong></td>
                            <td>${ticket.requestor_name || 'N/A'}</td>
                            <td>${ticket.position || 'N/A'}</td>
                            <td title="${ticket.division_name || ticket.division || 'N/A'}">${ticket.div_code || 'N/A'}</td>
                            <td class="category-details-cell" title="${ticket.category_details || 'N/A'}">${ticket.category_details || 'N/A'}</td>
                            <td class="problem-description-cell" title="${ticket.problem_description || 'N/A'}">${ticket.problem_description || 'N/A'}</td>
                            <td>${escalatedBy}</td>
                            <td>${dateAccepted}</td>
                            <td><span class="status-badge ${statusClass}">${ticket.status || 'ESCALATED'}</span></td>
                            <td>
                                <button class="btn btn-primary btn-sm btn-view" onclick="viewTicket(${ticket.ticket_id})">
                                    <i class="bx bx-show"></i> View
                                </button>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="10" class="empty-state">
                            <i class="bx bx-info-circle"></i>
                            <p>No escalated tickets found</p>
                        </td>
                    </tr>
                `;
            }
        } catch (error) {
            console.error('Error loading tickets:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="empty-state">
                        <i class="bx bx-error"></i>
                        <p>Error loading tickets. Please try again.</p>
                    </td>
                </tr>
            `;
        }
    }

    function getStatusClass(status) {
        const map = {
            'ESCALATED' : 'status-escalated',
            'ON-GOING'  : 'status-on-going',
            'RESOLVED'  : 'status-resolved',
            'CLOSED'    : 'status-closed',
        };
        return map[status] || 'status-escalated';
    }

    async function viewTicket(ticketId) {
        currentEditTicketId = ticketId;

        const modal     = new bootstrap.Modal(document.getElementById('viewTicketModal'));
        const modalBody = document.getElementById('ticketDetailsBody');
        const printBtn  = document.getElementById('printTSRBtn');

        modalBody.innerHTML = `
            <div class="text-center py-5">
                <i class="bx bx-loader-alt bx-spin" style="font-size:3rem;"></i>
                <p>Loading ticket details...</p>
            </div>`;

        printBtn.style.display = 'none';
        modal.show();

        try {
            const response = await fetch(`<?= base_url('getTicketDetails') ?>/${ticketId}`);
            const data     = await response.json();

            if (!data.success) {
                modalBody.innerHTML = `<div class="alert alert-danger"><i class="bx bx-error"></i> ${data.message || 'Failed to load ticket details'}</div>`;
                return;
            }

            const ticket     = data.ticket;
            const resolution = data.resolution;

            const ticketDate        = new Date(ticket.date_reported);
            const year              = ticketDate.getFullYear();
            const ticketIdFormatted = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');
            const ticketStatus      = ticket.status || 'ESCALATED';
            const statusClass       = getStatusClass(ticketStatus);

            if (resolution && resolution.status === 'CLOSED') {
                printBtn.style.display = 'inline-block';
                printBtn.onclick = () => window.open(`<?= base_url('technical/printTSRForm') ?>/${ticket.ticket_id}`, '_blank', 'width=900,height=800');
            }

            // For Technical users - they can now resolve escalated tickets
            let resolutionHTML = '';
            if (resolution && (resolution.status === 'RESOLVED' || resolution.status === 'CLOSED')) {
                // Ticket already resolved/closed - show read-only details
                resolutionHTML = `
                    <div class="col-12 mt-4">
                        <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-wrench"></i> Resolution Details</h6>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Action Taken</label>
                        <p class="form-control-plaintext">${resolution.action_taken || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Resolution Status</label>
                        <p class="form-control-plaintext"><span class="status-badge ${statusClass}">${resolution.status || ticketStatus}</span></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Date Resolved</label>
                        <p class="form-control-plaintext">${resolution.datetime_resolved ? new Date(resolution.datetime_resolved).toLocaleString() : 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Response Time</label>
                        <p class="form-control-plaintext">${resolution.response_time || 'N/A'}</p>
                    </div>
                `;
            } else {
                // Ticket is still ESCALATED - allow Technical users to resolve it
                const existingActionTaken = resolution?.action_taken || '';
                const currentStatus = resolution?.status || 'ESCALATED';

                resolutionHTML = `
                    <div class="col-12 mt-4">
                        <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-wrench"></i> Resolution Section</h6>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="bx bx-info-circle"></i> <strong>You can:</strong> Accept this escalated ticket and resolve it, close it, or keep it escalated for CMT2/Head.
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="actionTakenInput" class="form-label fw-bold">
                            Action Taken <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="actionTakenInput" rows="4"
                                  placeholder="Describe the action taken...">${existingActionTaken}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Update Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="statusSelect">
                            <option value="RESOLVED" ${currentStatus === 'RESOLVED' ? 'selected' : ''}>RESOLVED</option>
                            <option value="CLOSED" ${currentStatus === 'CLOSED' ? 'selected' : ''}>CLOSED</option>
                            <option value="ESCALATED" ${currentStatus === 'ESCALATED' ? 'selected' : ''}>KEEP ESCALATED</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Source of Request</label>
                        <input type="text" class="form-control" value="System" disabled>
                        <small class="text-muted">Auto-detected</small>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="bx bx-info-circle"></i>
                            <strong>KEEP ESCALATED:</strong> Leaves ticket in escalated status for CMT2/Head or other Technical users.<br>
                            <strong>RESOLVED/CLOSED:</strong> Marks ticket as complete.
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-success" onclick="saveResolution(${ticket.ticket_id})">
                            <i class="bx bx-save"></i> Save Resolution
                        </button>
                    </div>
                `;
            }

            modalBody.innerHTML = `
                <div class="row g-4">
                    <!-- Ticket Information Section -->
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-info-circle"></i> Ticket Information</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ticket ID</label>
                        <p class="form-control-plaintext">${ticketIdFormatted}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <p class="form-control-plaintext">
                            <span class="status-badge ${statusClass}">${ticketStatus}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Requestor Name</label>
                        <p class="form-control-plaintext">${ticket.requestor_name || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Position</label>
                        <p class="form-control-plaintext">${ticket.position || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Division/Region</label>
                        <p class="form-control-plaintext">${ticket.division_name || ticket.division || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Date Reported</label>
                        <p class="form-control-plaintext">${new Date(ticket.date_reported).toLocaleString()}</p>
                    </div>

                    <!-- Problem Details Section -->
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-file-blank"></i> Problem Details</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Category</label>
                        <p class="form-control-plaintext">${ticket.category_name || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Property Number</label>
                        <p class="form-control-plaintext">${ticket.property_number || 'N/A'}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Category Details</label>
                        <p class="form-control-plaintext">${ticket.category_details || 'N/A'}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Problem Description</label>
                        <p class="form-control-plaintext">${ticket.problem_description || 'N/A'}</p>
                    </div>

                    ${resolutionHTML}
                </div>
            `;

        } catch (error) {
            console.error('Error:', error);
            modalBody.innerHTML = `<div class="alert alert-danger"><i class="bx bx-error"></i> Error loading ticket details</div>`;
        }
    }

    window.saveResolution = async function(ticketId) {
        const actionTaken = document.getElementById('actionTakenInput').value.trim();
        const status = document.getElementById('statusSelect').value;

        if (!actionTaken) {
            alert('Please enter the action taken.');
            document.getElementById('actionTakenInput').focus();
            return;
        }

        let confirmMessage = '';
        if (status === 'ESCALATED') {
            confirmMessage = 'Keep this ticket escalated and available for CMT2/Head or other Technical users?';
        } else {
            confirmMessage = `Save this resolution with status ${status}?`;
        }

        if (!confirm(confirmMessage)) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('action_taken', actionTaken);
            formData.append('status', status);

            const response = await fetch('<?= base_url('technical/saveEscalatedTicketSupport') ?>', {
                method: 'POST',
                body: formData,
            });
            const data = await response.json();

            if (data.success) {
                let successMessage = 'Resolution saved successfully!';
                if (status === 'ESCALATED') {
                    successMessage = 'Ticket kept in escalated status!';
                }
                alert(successMessage);
                bootstrap.Modal.getInstance(document.getElementById('viewTicketModal')).hide();
                loadEscalatedTickets();
            } else {
                alert('Error: ' + (data.message || 'Failed to save'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error saving. Please try again.');
        }
    };

    // Load tickets on page load
    document.addEventListener('DOMContentLoaded', loadEscalatedTickets);
</script>
