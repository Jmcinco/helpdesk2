<script>
    function formatDateTime(dateString) {
        if (!dateString) return 'N/A';

        const date = new Date(dateString);
        const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };

        return date.toLocaleString('en-US', options);
    }

    async function loadMyTickets() {
        try {
            const response = await fetch('<?= base_url('technical/getMyTickets') ?>');
            const data = await response.json();

            const tbody = document.getElementById('ticketsTableBody');

            if (data.success && data.tickets.length > 0) {
                tbody.innerHTML = data.tickets.map(ticket => {
                    // Format ticket ID as TSR-YEAR-NUMBER
                    const ticketDate = new Date(ticket.date_accepted || ticket.date_reported);
                    const year = ticketDate.getFullYear();
                    const ticketId = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');
                    const dateAccepted = ticket.date_accepted ? new Date(ticket.date_accepted).toLocaleDateString() : 'N/A';

                    // Status is now always set by the backend
                    const ticketStatus = ticket.status;
                    const statusClass = getStatusClass(ticketStatus);

                    return `
                        <tr>
                            <td><strong>${ticketId}</strong></td>
                            <td>${ticket.requestor_name || 'N/A'}</td>
                            <td>${ticket.position || 'N/A'}</td>
                            <td title="${ticket.division_name || ticket.division || 'N/A'}">${ticket.div_code || 'N/A'}</td>
                            <td class="category-details-cell" title="${ticket.category_details || 'N/A'}">${ticket.category_details || 'N/A'}</td>
                            <td class="problem-description-cell" title="${ticket.problem_description || 'N/A'}">${ticket.problem_description || 'N/A'}</td>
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
                        <td colspan="9" class="empty-state">
                            <i class="bx bx-folder-open"></i>
                            <p>You haven't accepted any tickets yet</p>
                        </td>
                    </tr>
                `;
            }
        } catch (error) {
            console.error('Error loading tickets:', error);
            document.getElementById('ticketsTableBody').innerHTML = `
                <tr>
                    <td colspan="9" class="empty-state">
                        <i class="bx bx-error"></i>
                        <p>Error loading tickets. Please refresh the page.</p>
                    </td>
                </tr>
            `;
        }
    }

    function getStatusClass(status) {
        const statusMap = {
            'OPEN': 'status-open',
            'ON-GOING': 'status-on-going',
            'RESOLVED': 'status-resolved',
            'CLOSED': 'status-closed',
            'ESCALATED': 'status-escalated'
        };
        return statusMap[status] || 'status-open';
    }

    function formatResponseTime(timeString) {
        if (!timeString || timeString === '00:00:00' || timeString === '0000-00-00 00:00:00') {
            return 'N/A';
        }

        // Parse time string (format: HH:MM:SS or HHH:MM:SS for longer durations)
        const timeParts = timeString.split(':');
        if (timeParts.length !== 3) {
            return timeString; // Return as-is if format is unexpected
        }

        const totalHours = parseInt(timeParts[0]);
        const minutes = parseInt(timeParts[1]);
        const seconds = parseInt(timeParts[2]);

        // Convert to days, hours, minutes
        const days = Math.floor(totalHours / 24);
        const hours = totalHours % 24;

        // Build human-readable string
        let result = [];

        if (days > 0) {
            result.push(`${days} day${days > 1 ? 's' : ''}`);
        }
        if (hours > 0) {
            result.push(`${hours} hour${hours > 1 ? 's' : ''}`);
        }
        if (minutes > 0) {
            result.push(`${minutes} minute${minutes > 1 ? 's' : ''}`);
        }

        // If less than 1 minute, show seconds
        if (result.length === 0) {
            result.push(`${seconds} second${seconds !== 1 ? 's' : ''}`);
        }

        return result.join(', ');
    }

    async function viewTicket(ticketId) {
        const modal = new bootstrap.Modal(document.getElementById('viewTicketModal'));
        const modalBody = document.getElementById('ticketDetailsBody');
        const saveBtn = document.getElementById('saveResolutionBtn');
        const printBtn = document.getElementById('printTSRBtn');

        // Store ticket ID for editing
        currentEditTicketId = ticketId;

        modalBody.innerHTML = `
            <div class="text-center py-5">
                <i class="bx bx-loader-alt bx-spin" style="font-size: 3rem;"></i>
                <p>Loading ticket details...</p>
            </div>
        `;

        saveBtn.style.display = 'none';
        printBtn.style.display = 'none';
        modal.show();

        try {
            const response = await fetch(`<?= base_url('getTicketDetails') ?>/${ticketId}`);
            const data = await response.json();

            if (data.success) {
                const ticket = data.ticket;
                const resolution = data.resolution;

                // Store ticket data globally for editing
                currentTicketData = ticket;

                // Format ticket ID as TSR-YEAR-NUMBER
                const ticketDate = new Date(ticket.date_reported);
                const year = ticketDate.getFullYear();
                const ticketIdFormatted = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');

                // Use the actual ticket status from the database
                let ticketStatus = ticket.status || 'ON-GOING';
                const statusClass = getStatusClass(ticketStatus);

                // Show save button only if resolution doesn't exist
                // Show print button only if resolution exists
                if (!resolution) {
                    saveBtn.style.display = 'inline-block';
                    printBtn.style.display = 'none';
                } else {
                    saveBtn.style.display = 'none';
                    printBtn.style.display = 'inline-block';
                    // Store ticket data for printing
                    printBtn.onclick = () => printTSRForm(ticket, resolution);
                }

                // Build resolution section HTML
                let resolutionHTML = '';

                if (resolution) {
                    // Format Initial Response Time with full date/time (matching Date Accepted format)
                    const formattedResponseTime = ticket.date_accepted
                        ? new Date(ticket.date_accepted).toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        })
                        : 'N/A';

                    // Display saved resolution (read-only)
                    resolutionHTML = `
                        <div class="col-12 mt-4">
                            <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-check-circle text-success"></i> Resolution Details (Saved)</h6>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Action Taken</label>
                            <div class="form-control bg-light" style="min-height: 100px; white-space: pre-wrap;">${resolution.action_taken || 'N/A'}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date and Time Resolved</label>
                            <p class="form-control-plaintext">${resolution.datetime_resolved ? new Date(resolution.datetime_resolved).toLocaleDateString('en-US', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit'
                            }) : 'N/A'}</p>
                        </div>
<div class="col-md-4">
    <label class="form-label fw-bold">Date and Time Resolved</label>
    <p class="form-control-plaintext">${resolution.datetime_resolved ? new Date(resolution.datetime_resolved).toLocaleDateString('en-US', {
        year: 'numeric', month: 'long', day: 'numeric',
        hour: '2-digit', minute: '2-digit', second: '2-digit'
    }) : 'N/A'}</p>
</div>
<div class="col-md-4">
    <label class="form-label fw-bold">Initial Response Time</label>
    <p class="form-control-plaintext text-primary"><i class="bx bx-time"></i> ${formattedResponseTime}</p>
</div>
<div class="col-md-4">
    <label class="form-label fw-bold">Source of Request</label>
    <p class="form-control-plaintext">${resolution.source_of_request || 'N/A'}</p>
</div>
<div class="col-md-6">
    <label class="form-label fw-bold">Accepted By</label>
    <p class="form-control-plaintext">${ticket.accepted_by_name || 'N/A'}</p>
</div>
<div class="col-md-6">
    <label class="form-label fw-bold">Resolved By</label>
    <p class="form-control-plaintext">${ticket.resolved_by_name || 'N/A'}</p>
</div>
                    `;
                } else {
                    // Display editable form
                    resolutionHTML = `
                        <div class="col-12 mt-4">
                            <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-edit"></i> Resolution Details</h6>
                        </div>
                        <div class="col-12">
                            <label for="actionTaken" class="form-label fw-bold">Action Taken <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="actionTaken" rows="4" placeholder="Describe the actions taken to resolve this ticket..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="ticketStatus" class="form-label fw-bold">Update Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="ticketStatus">
                                <option value="RESOLVED">RESOLVED</option>
                                <option value="CLOSED" selected>CLOSED</option>
                                <option value="ESCALATED">ESCALATED</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Source of Request</label>
                            <input type="text" class="form-control" value="System" disabled>
                            <small class="text-muted">Auto-detected</small>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="bx bx-info-circle"></i>
                                <strong>ESCALATED:</strong> Makes this ticket available to all Technical team members to pick up and resolve.<br>
                                <strong>Date and Time Resolved</strong> will be automatically logged when you save as RESOLVED or CLOSED.
                            </div>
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
                            <p class="form-control-plaintext">${ticket.division || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">
                                Category
                                ${!resolution ? `<button type="button" class="btn btn-sm btn-outline-primary ms-2" id="editCategoryBtn" onclick="toggleEditCategory()">
                                    <i class="bx bx-edit"></i> Edit
                                </button>` : ''}
                            </label>
                            <p class="form-control-plaintext" id="categoryDisplay">${ticket.category_name || 'N/A'}</p>
                            ${!resolution ? `<div id="categoryEdit" style="display: none;">
                                <select class="form-select" id="categorySelect">
                                    <option value="">Loading categories...</option>
                                </select>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-success" onclick="saveCategory()">
                                        <i class="bx bx-save"></i> Save
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="cancelEditCategory()">
                                        <i class="bx bx-x"></i> Cancel
                                    </button>
                                </div>
                            </div>` : ''}
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Category Details</label>
                            <p class="form-control-plaintext" style="white-space: pre-line;">${ticket.category_details || 'N/A'}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Problem Description</label>
                            <p class="form-control-plaintext" style="white-space: pre-line;">${ticket.problem_description || 'N/A'}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date Reported</label>
                            <p class="form-control-plaintext">${formatDateTime(ticket.date_reported)}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date Accepted</label>
                            <p class="form-control-plaintext">${ticket.date_accepted ? new Date(ticket.date_accepted).toLocaleDateString('en-US', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            }) : 'Not accepted yet'}</p>
                        </div>

                        <!-- Resolution Section (Dynamic) -->
                        ${resolutionHTML}
                    </div>
                `;

                // Store ticket ID for saving (only if no resolution exists)
                if (!resolution) {
                    saveBtn.onclick = () => saveTicketResolution(ticketId);
                }
            } else {
                modalBody.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bx bx-error"></i> ${data.message || 'Failed to load ticket details'}
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bx bx-error"></i> Error loading ticket details
                </div>
            `;
        }
    }

    async function saveTicketResolution(ticketId) {
        const actionTaken = document.getElementById('actionTaken').value.trim();
        const ticketStatus = document.getElementById('ticketStatus').value;

        if (!actionTaken) {
            alert('Please enter the action taken to resolve this ticket.');
            document.getElementById('actionTaken').focus();
            return;
        }

        if (!confirm(`Are you sure you want to save this ticket resolution? The ticket status will be updated to ${ticketStatus}.`)) {
            return;
        }

        const saveBtn = document.getElementById('saveResolutionBtn');
        const originalBtnText = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Saving...';

        try {
            const formData = new FormData();
            formData.append('ticket_id', ticketId);
            formData.append('action_taken', actionTaken);
            formData.append('status', ticketStatus);

            const response = await fetch('<?= base_url('technical/saveTicketSupport') ?>', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                alert('Ticket resolution saved successfully!');

                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('viewTicketModal'));
                modal.hide();

                loadMyTickets();
            } else {
                alert('Error: ' + (data.message || 'Failed to save ticket resolution'));
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalBtnText;
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error saving ticket resolution. Please try again.');
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalBtnText;
        }
    }

    function printTSRForm(ticket, resolution) {
        window.open('<?= base_url('technical/printTSRForm') ?>/' + ticket.ticket_id, '_blank', 'width=900,height=800');
    }

    let currentEditTicketId = null;
    let currentTicketData = null;

    window.toggleEditProblemDescription = function() {
        const displayDiv = document.getElementById('problemDescDisplay');
        const editDiv = document.getElementById('problemDescEdit');
        const editBtn = document.getElementById('editProblemDescBtn');

        displayDiv.style.display = 'none';
        editDiv.style.display = 'block';
        editBtn.style.display = 'none';
    }

    // Cancel edit mode
    window.cancelEditProblemDescription = function() {
        const displayDiv = document.getElementById('problemDescDisplay');
        const editDiv = document.getElementById('problemDescEdit');
        const editBtn = document.getElementById('editProblemDescBtn');

        displayDiv.style.display = 'block';
        editDiv.style.display = 'none';
        editBtn.style.display = 'inline-block';
    }

    // Save category details
    window.saveProblemDescription = async function() {
        const textarea = document.getElementById('problemDescTextarea');
        const newDescription = textarea.value.trim();

        if (!newDescription) {
            alert('Category details cannot be empty');
            return;
        }

        if (!currentEditTicketId) {
            alert('Error: Ticket ID not found');
            return;
        }

        try {
            const response = await fetch('<?= base_url('technical/updateProblemDescription') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    ticket_id: currentEditTicketId,
                    category_details: newDescription
                })
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById('problemDescDisplay').textContent = newDescription;

                cancelEditProblemDescription();

                alert('Category details updated successfully!');

                loadMyTickets();
            } else {
                alert('Error: ' + (data.message || 'Failed to update category details'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error updating category details. Please try again.');
        }
    }

    // Load categories for dropdown
    let allCategories = [];
    async function loadCategories() {
        try {
            const response = await fetch('<?= base_url('technical/getAssetCategories') ?>');
            const data = await response.json();

            if (data.success) {
                allCategories = data.categories || [];
            }
        } catch (error) {
            console.error('Error loading categories:', error);
        }
    }

    // Toggle edit mode for category
    window.toggleEditCategory = async function() {
        const displayDiv = document.getElementById('categoryDisplay');
        const editDiv = document.getElementById('categoryEdit');
        const editBtn = document.getElementById('editCategoryBtn');
        const selectElement = document.getElementById('categorySelect');

        // Load categories if not already loaded
        if (allCategories.length === 0) {
            await loadCategories();
        }

        // Populate dropdown
        selectElement.innerHTML = '<option value="">Select Category</option>';
        allCategories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat.cat_id;
            option.textContent = cat.category_name;
            selectElement.appendChild(option);
        });

        // Set current category as selected
        if (currentTicketData && currentTicketData.cat_id) {
            selectElement.value = currentTicketData.cat_id;
        }

        displayDiv.style.display = 'none';
        editDiv.style.display = 'block';
        editBtn.style.display = 'none';
    }

    // Cancel editing category
    window.cancelEditCategory = function() {
        const displayDiv = document.getElementById('categoryDisplay');
        const editDiv = document.getElementById('categoryEdit');
        const editBtn = document.getElementById('editCategoryBtn');

        displayDiv.style.display = 'block';
        editDiv.style.display = 'none';
        editBtn.style.display = 'inline-block';
    }

    // Save category
    window.saveCategory = async function() {
        const selectElement = document.getElementById('categorySelect');
        const newCategoryId = selectElement.value;

        if (!newCategoryId) {
            alert('Please select a category');
            return;
        }

        if (!currentEditTicketId) {
            alert('Error: Ticket ID not found');
            return;
        }

        try {
            const response = await fetch('<?= base_url('technical/updateTicketCategory') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    ticket_id: currentEditTicketId,
                    cat_id: newCategoryId
                })
            });

            const data = await response.json();

            if (data.success) {
                const selectedOption = selectElement.options[selectElement.selectedIndex];
                document.getElementById('categoryDisplay').textContent = selectedOption.textContent;

                cancelEditCategory();

                alert('Category updated successfully!');

                loadMyTickets();
            } else {
                alert('Error: ' + (data.message || 'Failed to update category'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error updating category. Please try again.');
        }
    }

    document.addEventListener('DOMContentLoaded', loadMyTickets);
</script>