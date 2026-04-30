<script>
    let currentEditTicketId = null;

    async function loadEscalatedTickets() {
        const tbody = document.getElementById('ticketsTableBody');

        try {
            const response = await fetch('<?= base_url('head/getEscalatedTickets') ?>');
            const data = await response.json();

            if (data.success && data.tickets.length > 0) {
                tbody.innerHTML = data.tickets.map(ticket => {
                    const ticketDate  = new Date(ticket.date_accepted || ticket.date_reported);
                    const year        = ticketDate.getFullYear();
                    const ticketId    = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');
                    const dateAccepted = ticket.date_accepted
                        ? new Date(ticket.date_accepted).toLocaleDateString()
                        : 'N/A';
                    const escalatedBy = ticket.accepted_firstName && ticket.accepted_lastName
                        ? `${ticket.accepted_lastName}, ${ticket.accepted_firstName}`
                        : 'N/A';
                    const ticketStatus = ticket.status || 'ESCALATED';
                    const statusClass  = getStatusClass(ticketStatus);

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
                            <td><span class="status-badge ${statusClass}">${ticketStatus}</span></td>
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
        const statusMap = {
            'ESCALATED' : 'status-escalated',
            'RESOLVED'  : 'status-resolved',
            'CLOSED'    : 'status-closed',
            'ON-GOING'  : 'status-on-going',
        };
        return statusMap[status] || 'status-escalated';
    }

    async function viewTicket(ticketId) {
        currentEditTicketId = ticketId;

        const modal     = new bootstrap.Modal(document.getElementById('viewTicketModal'));
        const modalBody = document.getElementById('ticketDetailsBody');
        const printBtn  = document.getElementById('printTSRBtn');

        modalBody.innerHTML = `
            <div class="text-center py-5">
                <i class="bx bx-loader-alt bx-spin" style="font-size: 3rem;"></i>
                <p>Loading ticket details...</p>
            </div>
        `;

        printBtn.style.display = 'none';
        modal.show();

        try {
            const response = await fetch(`<?= base_url('head/getTicketDetails') ?>/${ticketId}`);
            const data     = await response.json();

            if (!data.success) {
                modalBody.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bx bx-error"></i> ${data.message || 'Failed to load ticket details'}
                    </div>`;
                return;
            }

            const ticket     = data.ticket;
            const resolution = data.resolution;

            const ticketDate        = new Date(ticket.date_reported);
            const year              = ticketDate.getFullYear();
            const ticketIdFormatted = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');
            const ticketStatus      = ticket.status || 'ESCALATED';
            const statusClass       = getStatusClass(ticketStatus);

            if (resolution) {
                printBtn.style.display = 'inline-block';
                printBtn.onclick = () => printTSRForm(ticket, resolution);
            }

            let resolutionHTML = '';

            if (ticketStatus === 'ESCALATED') {
                const existingActionTaken = resolution ? resolution.action_taken || '' : '';
                const currentStatus       = resolution ? resolution.status || ticketStatus : ticketStatus;

                resolutionHTML = `
                    <div class="col-12 mt-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="bx bx-edit text-primary"></i>
                            ${resolution ? 'Update Resolution' : 'Add Resolution'}
                        </h6>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="bx bx-info-circle"></i>
                            This ticket was escalated by <strong>CMT2</strong>.
                            As the Section Head, you may resolve or close it.
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="bx bx-info-circle"></i>
                            <strong>Date and Time Resolved</strong> will be automatically logged when you save.
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">
                            Action Taken <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="actionTakenInput" rows="5"
                            placeholder="Describe the action taken to resolve this ticket...">${existingActionTaken}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            Update Status <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="statusSelect">
                            <option value="RESOLVED" ${currentStatus === 'RESOLVED' ? 'selected' : ''}>RESOLVED</option>
                            <option value="CLOSED"   ${currentStatus === 'CLOSED'   ? 'selected' : ''}>CLOSED</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Source of Request</label>
                        <input type="text" class="form-control" value="System" disabled>
                        <small class="text-muted">Auto-detected</small>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-success"
                                onclick="saveResolution(${ticket.ticket_id})">
                            <i class="bx bx-save"></i>
                            ${resolution ? 'Update Resolution' : 'Save Resolution'}
                        </button>
                    </div>
                `;
            } else if (resolution) {
                const formattedResponseTime = ticket.date_accepted
                    ? new Date(ticket.date_accepted).toLocaleTimeString('en-US', {
                        hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true
                      })
                    : 'N/A';

                resolutionHTML = `
                    <div class="col-12 mt-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="bx bx-check-circle text-success"></i> Resolution Details
                        </h6>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Action Taken</label>
                        <div class="form-control bg-light"
                             style="min-height: 100px; white-space: pre-wrap;">
                            ${resolution.action_taken || 'N/A'}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Date and Time Resolved</label>
                        <p class="form-control-plaintext">
                            ${resolution.datetime_resolved
                                ? new Date(resolution.datetime_resolved).toLocaleString()
                                : 'N/A'}
                        </p>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Initial Response Time</label>
                        <p class="form-control-plaintext text-primary">
                            <i class="bx bx-time"></i> ${formattedResponseTime}
                        </p>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Source of Request</label>
                        <p class="form-control-plaintext">${resolution.source_of_request || 'N/A'}</p>
                    </div>
                `;
            } else {
                resolutionHTML = `
                    <div class="col-12 mt-4">
                        <div class="alert alert-warning">
                            <i class="bx bx-info-circle"></i> No resolution has been provided yet.
                        </div>
                    </div>
                `;
            }

            modalBody.innerHTML = `
                <div class="row g-4">
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="bx bx-info-circle"></i> Ticket Information
                        </h6>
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
                        <label class="form-label fw-bold">Date Reported</label>
                        <p class="form-control-plaintext">
                            ${ticket.date_reported
                                ? new Date(ticket.date_reported).toLocaleString() : 'N/A'}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Date Accepted</label>
                        <p class="form-control-plaintext">
                            ${ticket.date_accepted
                                ? new Date(ticket.date_accepted).toLocaleString() : 'N/A'}
                        </p>
                    </div>

                    <div class="col-12 mt-2">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="bx bx-user"></i> Requestor Information
                        </h6>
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
                        <p class="form-control-plaintext">${ticket.division || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Category</label>
                        <p class="form-control-plaintext">${ticket.category_name || 'N/A'}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Category Details</label>
                        <p class="form-control-plaintext" style="white-space: pre-line;">
                            ${ticket.category_details || 'N/A'}
                        </p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">
                            Problem Description
                            ${ticketStatus === 'ESCALATED'
                                ? `<button type="button" class="btn btn-sm btn-outline-primary ms-2"
                                        id="editProblemDescBtn"
                                        onclick="toggleEditProblemDescription()">
                                    <i class="bx bx-edit"></i> Edit
                                   </button>`
                                : ''}
                        </label>
                        <p class="form-control-plaintext" id="problemDescDisplay"
                           style="white-space: pre-line;">
                            ${ticket.problem_description || 'N/A'}
                        </p>
                        ${ticketStatus === 'ESCALATED' ? `
                        <div id="problemDescEdit" style="display: none;">
                            <textarea class="form-control" id="problemDescTextarea"
                                rows="5">${ticket.problem_description || ''}</textarea>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-success"
                                        onclick="saveProblemDescription()">
                                    <i class="bx bx-save"></i> Save
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary"
                                        onclick="cancelEditProblemDescription()">
                                    <i class="bx bx-x"></i> Cancel
                                </button>
                            </div>
                        </div>` : ''}
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Escalated By (CMT2)</label>
                        <p class="form-control-plaintext">
                            ${ticket.accepted_firstName && ticket.accepted_lastName
                                ? ticket.accepted_lastName + ', ' + ticket.accepted_firstName
                                : 'N/A'}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Property Number</label>
                        <p class="form-control-plaintext">${ticket.property_number || 'N/A'}</p>
                    </div>

                    ${resolutionHTML}
                </div>
            `;

        } catch (error) {
            console.error('Error:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bx bx-error"></i> Error loading ticket details
                </div>
            `;
        }
    }

    window.toggleEditProblemDescription = function() {
        document.getElementById('problemDescDisplay').style.display = 'none';
        document.getElementById('problemDescEdit').style.display    = 'block';
        document.getElementById('editProblemDescBtn').style.display = 'none';
    };

    window.cancelEditProblemDescription = function() {
        document.getElementById('problemDescDisplay').style.display  = 'block';
        document.getElementById('problemDescEdit').style.display     = 'none';
        document.getElementById('editProblemDescBtn').style.display  = 'inline-block';
    };

    window.saveProblemDescription = async function() {
        const newDescription = document.getElementById('problemDescTextarea').value.trim();

        if (!newDescription) {
            alert('Problem description cannot be empty');
            return;
        }

        if (!currentEditTicketId) {
            alert('Error: Ticket ID not found');
            return;
        }

        try {
            const response = await fetch('<?= base_url('head/updateProblemDescription') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    ticket_id:           currentEditTicketId,
                    problem_description: newDescription,
                }),
            });
            const data = await response.json();

            if (data.success) {
                document.getElementById('problemDescDisplay').textContent = newDescription;
                cancelEditProblemDescription();
                alert('Problem description updated successfully!');
                loadEscalatedTickets();
            } else {
                alert('Error: ' + (data.message || 'Failed to update problem description'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error updating. Please try again.');
        }
    };

    function printTSRForm(ticket, resolution) {
        window.open(
            '<?= base_url('head/printTSRForm') ?>/' + ticket.ticket_id,
            '_blank',
            'width=900,height=800'
        );
    }

    window.saveResolution = async function(ticketId) {
        const actionTaken = document.getElementById('actionTakenInput').value.trim();
        const status      = document.getElementById('statusSelect').value;

        if (!actionTaken) {
            alert('Please enter the action taken to resolve this ticket.');
            document.getElementById('actionTakenInput').focus();
            return;
        }

        if (!confirm(`Are you sure you want to save this resolution? Status will be set to ${status}.`)) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('ticket_id',        ticketId);
            formData.append('action_taken',     actionTaken);
            formData.append('status',           status);
            formData.append('source_of_request', 'System');

            const response = await fetch('<?= base_url('head/saveTicketSupport') ?>', {
                method: 'POST',
                body:   formData,
            });
            const data = await response.json();

            if (data.success) {
                alert('Resolution saved successfully!');
                bootstrap.Modal.getInstance(document.getElementById('viewTicketModal')).hide();
                loadEscalatedTickets();
            } else {
                alert('Error: ' + (data.message || 'Failed to save resolution'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error saving resolution. Please try again.');
        }
    };

    document.addEventListener('DOMContentLoaded', loadEscalatedTickets);
</script>