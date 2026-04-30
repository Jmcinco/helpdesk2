<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('createTicketForm');
    const modal = new bootstrap.Modal(document.getElementById('createTicketModal'));
    const categorySelect = document.getElementById('category');
    const propertySearchSection = document.getElementById('propertySearchSection');
    const assetSearchInput = document.getElementById('assetSearch');
    const propertyNumberInput = document.getElementById('propertyNumber');
    const searchAssetBtn = document.getElementById('searchAssetBtn');
    const categoryDetailsTextarea = document.getElementById('categoryDetails');
    const assetSearchMessage = document.getElementById('assetSearchMessage');

    categorySelect.addEventListener('change', function() {
        const selectedCategory = this.value.toUpperCase();

        // Show property search for hardware categories (merged Hardware/Laptop and Printers/Scanners)
        if (selectedCategory.includes('HARDWARE') || selectedCategory.includes('LAPTOP') ||
            selectedCategory.includes('PRINTERS') || selectedCategory.includes('SCANNERS')) {
            propertySearchSection.style.display = 'block';
            assetSearchInput.value = '';
            propertyNumberInput.value = '';
            assetSearchMessage.textContent = '';
            categoryDetailsTextarea.readOnly = false;
            categoryDetailsTextarea.value = '';
            categoryDetailsTextarea.style.backgroundColor = '';
            categoryDetailsTextarea.style.cursor = '';
        } else {
            propertySearchSection.style.display = 'none';
            assetSearchInput.value = '';
            propertyNumberInput.value = '';
            assetSearchMessage.textContent = '';
            categoryDetailsTextarea.readOnly = false;
            categoryDetailsTextarea.value = '';
            categoryDetailsTextarea.style.backgroundColor = '';
            categoryDetailsTextarea.style.cursor = '';
        }
    });

    searchAssetBtn.addEventListener('click', async function() {
        const searchValue = assetSearchInput.value.trim();

        if (!searchValue) {
            assetSearchMessage.textContent = 'Please enter a property number or serial number';
            assetSearchMessage.className = 'form-text text-danger';
            return;
        }

        searchAssetBtn.disabled = true;
        searchAssetBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Searching...';
        assetSearchMessage.textContent = 'Searching...';
        assetSearchMessage.className = 'form-text text-muted';

        try {
            const selectedCategory = categorySelect.value;
            const response = await fetch(`<?= base_url('searchAsset') ?>?search_value=${encodeURIComponent(searchValue)}&selected_category=${encodeURIComponent(selectedCategory)}`);
            const data = await response.json();

            if (data.success) {
                // Store the property number in the hidden field
                propertyNumberInput.value = data.data.property_number;

                // Display asset information
                let assetInfo = `Property Number: ${data.data.property_number}\n`;
                assetInfo += `Serial Number: ${data.data.serial_number || 'N/A'}`;

                categoryDetailsTextarea.value = assetInfo;
                categoryDetailsTextarea.readOnly = true;
                categoryDetailsTextarea.style.backgroundColor = '#f8f9fa';
                categoryDetailsTextarea.style.cursor = 'not-allowed';

                let searchType = data.search_type === 'serial' ? 'serial number' : 'property number';
                assetSearchMessage.textContent = `✓ Asset found by ${searchType} and details auto-filled (read-only)`;
                assetSearchMessage.className = 'form-text text-success';
            } else {
                propertyNumberInput.value = '';
                categoryDetailsTextarea.readOnly = false;
                categoryDetailsTextarea.value = '';
                categoryDetailsTextarea.style.backgroundColor = '';
                categoryDetailsTextarea.style.cursor = '';
                categoryDetailsTextarea.focus();

                assetSearchMessage.textContent = data.message || '⚠ Asset not found in your division. Please enter details manually.';
                assetSearchMessage.className = 'form-text text-warning';
            }
        } catch (error) {
            console.error('Error searching asset:', error);
            assetSearchMessage.textContent = '✗ Error searching asset. Please try again.';
            assetSearchMessage.className = 'form-text text-danger';
            propertyNumberInput.value = '';
            categoryDetailsTextarea.readOnly = false;
            categoryDetailsTextarea.style.backgroundColor = '';
            categoryDetailsTextarea.style.cursor = '';
        } finally {
            searchAssetBtn.disabled = false;
            searchAssetBtn.innerHTML = '<i class="bx bx-search"></i> Search';
        }
    });

    assetSearchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchAssetBtn.click();
        }
    });

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(form);

        try {
            const response = await fetch('<?= base_url('submitTicket') ?>', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                form.reset();
                modal.hide();
                alert('Ticket created successfully!');

                loadTickets();
            } else {
                alert('Error: ' + data.message);
            }
        } catch (error) {
            console.error('Error submitting ticket:', error);
            alert('Failed to create ticket. Please try again.');
        }
    });

    async function loadTickets() {
        try {
            const response = await fetch('<?= base_url('getMyTickets') ?>');
            const data = await response.json();

            if (data.success) {
                const tbody = document.querySelector('#ticketsTable tbody');
                tbody.innerHTML = '';

                if (data.tickets.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="8" class="text-center empty-state">No tickets found</td></tr>';
                } else {
                    data.tickets.forEach(ticket => {
                        addTicketToTable(ticket);
                    });
                }
            }
        } catch (error) {
            console.error('Error loading tickets:', error);
        }
    }

    function addTicketToTable(ticket) {
        const tbody = document.querySelector('#ticketsTable tbody');

        const emptyState = tbody.querySelector('.empty-state');
        if (emptyState) {
            emptyState.parentElement.remove();
        }

        const ticketDate = new Date(ticket.date_reported);
        const year = ticketDate.getFullYear();
        const ticketId = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');
        const dateReported = ticketDate.toLocaleDateString();

        const statusBadges = {
            'OPEN': '<span class="badge bg-warning">Open</span>',
            'ON-GOING': '<span class="badge bg-primary">On-Going</span>',
            'CLOSED': '<span class="badge bg-success">Closed</span>',
            'ESCALATED': '<span class="badge bg-danger">Escalated</span>',
            'COMPLETED': '<span class="badge bg-info">Completed</span>',
            'RESOLVED': '<span class="badge bg-success">Resolved</span>'
        };

        const ticketStatus = ticket.status || 'OPEN';
        const statusBadge = statusBadges[ticketStatus] || `<span class="badge bg-secondary">${ticketStatus}</span>`;

        let actionButton = '';
        if (ticketStatus === 'CLOSED') {
            actionButton = `
                <button class="btn btn-primary btn-sm" onclick="viewTicket(${ticket.ticket_id})">
                    <i class="bx bx-show"></i> View
                </button>
            `;
        }

        let categoryDisplay = '';
        let displayLines = [];

        const nonPropertyCategories = ['SOFTWARE', 'NETWORK / CONNECTIVITY', 'APPLICATION SYSTEM'];

        if (ticket.category_name) {
            displayLines.push(`<div class="category-details-line">Category: ${ticket.category_name}</div>`);
        }

        if (nonPropertyCategories.includes(ticket.category_name)) {
            if (ticket.problem_description) {
                displayLines.push(`<div class="category-details-line">Problem Description: ${ticket.problem_description}</div>`);
            }
        } else {
            if (ticket.property_number) {
                displayLines.push(`<div class="category-details-line">${ticket.property_number}</div>`);
            }

            if (ticket.category_details && ticket.category_details.trim() !== '') {
                displayLines.push(`<div class="category-details-line">.....</div>`);
            }
        }

        categoryDisplay = displayLines.length > 0 ? displayLines.join('') : 'N/A';

        const row = document.createElement('tr');
        row.innerHTML = `
            <td><strong>${ticketId}</strong></td>
            <td>${ticket.requestor_name || 'N/A'}</td>
            <td>${ticket.position || 'N/A'}</td>
            <td>${ticket.division || 'N/A'}</td>
            <td><div class="category-details">${categoryDisplay}</div></td>
            <td>${ticket.problem_description || 'N/A'}</td>
            <td>${dateReported}</td>
            <td>${statusBadge}</td>
            <td>${actionButton}</td>
        `;

        tbody.appendChild(row);
    }

    loadTickets();
});


async function viewTicket(ticketId) {
        const modal = new bootstrap.Modal(document.getElementById('viewTicketModal'));
        const modalBody = document.getElementById('ticketDetailsBody');
        const printBtn = document.getElementById('printTSRBtn');

        modalBody.innerHTML = `
            <div class="text-center py-5">
                <i class="bx bx-loader-alt bx-spin" style="font-size: 3rem;"></i>
                <p>Loading ticket details...</p>
            </div>
        `;

        printBtn.style.display = 'none';
        modal.show();

        try {
            const response = await fetch(`<?= base_url('employee/getTicketDetails') ?>/${ticketId}`);
            const data = await response.json();

            if (data.success) {
                const ticket = data.ticket;
                const resolution = data.resolution;

                const ticketDate = new Date(ticket.date_reported);
                const year = ticketDate.getFullYear();
                const ticketIdFormatted = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');

                const dateReported = ticket.date_reported
                    ? new Date(ticket.date_reported).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: true
                    })
                    : 'N/A';

                const dateAccepted = ticket.date_accepted
                    ? new Date(ticket.date_accepted).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })
                    : 'Not accepted yet';

                let resolutionHTML = '';

                if (resolution) {
                    printBtn.style.display = 'inline-block';
                    printBtn.onclick = () => printTSRForm(ticket, resolution);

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

                    const formattedDateTimeResolved = resolution.datetime_resolved
                        ? new Date(resolution.datetime_resolved).toLocaleDateString('en-US', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit'
                        })
                        : 'N/A';

resolutionHTML = `
    <div class="col-12 mt-4">
        <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-check-circle text-success"></i> Resolution Details</h6>
    </div>
    <div class="col-12">
        <label class="form-label fw-bold">Action Taken</label>
        <div class="form-control bg-light" style="min-height: 100px; white-space: pre-wrap;">${resolution.action_taken || 'N/A'}</div>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold">Date and Time Resolved</label>
        <p class="form-control-plaintext">${formattedDateTimeResolved}</p>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold">Initial Response Time</label>
        <p class="form-control-plaintext text-primary"><i class="bx bx-time"></i> ${formattedResponseTime}</p>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold">Source of Request</label>
        <p class="form-control-plaintext">${resolution.source_of_request || 'N/A'}</p>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold">Resolved By</label>
        <p class="form-control-plaintext">${ticket.resolved_by_name || 'N/A'}</p>
    </div>
    <div class="col-12">
        <div class="alert alert-success">
            <i class="bx bx-check-circle"></i> This ticket has been resolved and closed.
        </div>
    </div>
`;
                } else {
                    resolutionHTML = `
                        <div class="col-12 mt-4">
                            <div class="alert alert-info">
                                <i class="bx bx-info-circle"></i> Resolution details are not yet available for this ticket.
                            </div>
                        </div>
                    `;
                }

                const acceptedByName = ticket.accepted_firstName && ticket.accepted_lastName
                    ? `${ticket.accepted_lastName}, ${ticket.accepted_firstName}`
                    : 'N/A';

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
                                <span class="badge bg-success">${ticket.status || 'CLOSED'}</span>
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
                            <label class="form-label fw-bold">Category</label>
                            <p class="form-control-plaintext">${ticket.category_name || 'N/A'}</p>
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
                            <p class="form-control-plaintext">${dateReported}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date Accepted</label>
                            <p class="form-control-plaintext">${dateAccepted}</p>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Accepted By</label>
                            <p class="form-control-plaintext">${acceptedByName}</p>
                        </div>

                        ${resolutionHTML}
                    </div>
                `;
            } else {
                modalBody.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bx bx-error-circle"></i> ${data.message || 'Failed to load ticket details'}
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error loading ticket details:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bx bx-error-circle"></i> An error occurred while loading ticket details
                </div>
            `;
        }
    }

function printTSRForm(ticket, resolution) {
    window.open('<?= base_url('employee/printTSRForm') ?>/' + ticket.ticket_id, '_blank', 'width=900,height=800');
}
</script>