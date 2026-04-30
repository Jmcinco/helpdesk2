<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewTicketModal = new bootstrap.Modal(document.getElementById('viewTicketModal'));
    let allTickets = [];

    async function loadAllTickets() {
        try {
            const response = await fetch('<?= base_url('getAllTickets') ?>');
            const data = await response.json();

            if (data.success) {
                allTickets = data.tickets;
                displayTickets(allTickets);
            }
        } catch (error) {
            console.error('Error loading tickets:', error);
            const tbody = document.querySelector('#ticketsTable tbody');
            tbody.innerHTML = '<tr><td colspan="9" class="text-center empty-state"><i class="bx bx-error"></i><p>Error loading tickets. Please refresh the page.</p></td></tr>';
        }
    }

    function displayTickets(tickets) {
        const tbody = document.querySelector('#ticketsTable tbody');
        tbody.innerHTML = '';

        if (tickets.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center empty-state"><i class="bx bx-inbox"></i><p>No tickets found.</p></td></tr>';
        } else {
            tickets.forEach(ticket => {
                addTicketToTable(ticket);
            });
        }
    }

    function applyFilter() {
        const statusFilter = document.getElementById('filterStatus').value;

        let filteredTickets = allTickets;

        if (statusFilter) {
            filteredTickets = allTickets.filter(ticket => ticket.status === statusFilter);
        }

        displayTickets(filteredTickets);
    }

    function resetFilter() {
        document.getElementById('filterStatus').value = '';
        displayTickets(allTickets);
    }

    document.getElementById('applyFilterBtn').addEventListener('click', applyFilter);
    document.getElementById('resetFilterBtn').addEventListener('click', resetFilter);

    function addTicketToTable(ticket) {
        const tbody = document.querySelector('#ticketsTable tbody');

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
            <td>
                <button class="btn btn-sm btn-primary btn-view" onclick="viewTicket(${ticket.ticket_id})">
                    <i class="bx bx-show"></i> View
                </button>
            </td>
        `;

        tbody.appendChild(row);
    }

    let currentTicketId = null;

    window.viewTicket = async function(ticketId) {
        currentTicketId = ticketId;
        const modalContent = document.getElementById('ticketDetailsContent');
        const acceptBtn = document.getElementById('acceptTicketBtn');

        modalContent.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `;

        acceptBtn.style.display = 'none';
        viewTicketModal.show();

        try {
            const response = await fetch(`<?= base_url('getTicketDetails') ?>/${ticketId}`);
            const data = await response.json();

            if (data.success) {
                const ticket = data.ticket;
                const ticketDate = new Date(ticket.date_reported);
                const year = ticketDate.getFullYear();
                const ticketIdFormatted = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');
                const dateReported = ticketDate.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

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

                modalContent.innerHTML = `
                    <div class="ticket-details">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Ticket ID</h6>
                                <p class="mb-0"><strong>${ticketIdFormatted}</strong></p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Status</h6>
                                <p class="mb-0">${statusBadge}</p>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2"><i class="bx bx-user"></i> Requestor Information</h6>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1"><small class="text-muted">Name</small></p>
                                <p class="mb-0">${ticket.requestor_name || 'N/A'}</p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1"><small class="text-muted">Position</small></p>
                                <p class="mb-0">${ticket.position || 'N/A'}</p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1"><small class="text-muted">Division/Region</small></p>
                                <p class="mb-0">${ticket.division || 'N/A'}</p>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2"><i class="bx bx-category"></i> Ticket Information</h6>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><small class="text-muted">Category</small></p>
                                <p class="mb-0">${ticket.category_name || 'N/A'}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><small class="text-muted">Date Reported</small></p>
                                <p class="mb-0">${dateReported}</p>
                            </div>
                        </div>

                        ${ticket.property_number ? `
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <p class="mb-1"><small class="text-muted">Property Number</small></p>
                                <p class="mb-0">${ticket.property_number}</p>
                            </div>
                        </div>
                        ` : ''}

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <p class="mb-1"><small class="text-muted">Category Details</small></p>
                                <p class="mb-0">${ticket.category_details || 'N/A'}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <p class="mb-1"><small class="text-muted">Problem Description</small></p>
                                <p class="mb-0">${ticket.problem_description || 'N/A'}</p>
                            </div>
                        </div>

                        ${ticket.accepted_by ? `
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2"><i class="bx bx-user-check"></i> Acceptance Information</h6>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><small class="text-muted">Accepted By</small></p>
                                <p class="mb-0">${ticket.accepted_lastName}, ${ticket.accepted_firstName}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><small class="text-muted">Date Accepted</small></p>
                                <p class="mb-0">${ticket.date_accepted ? new Date(ticket.date_accepted).toLocaleDateString('en-US', {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit'
                                }) : 'N/A'}</p>
                            </div>
                        </div>
                        ` : ''}
${ticket.status === 'CLOSED' && ticket.datetime_resolved ? `
<hr>
<div class="row mb-3">
    <div class="col-md-12">
        <h6 class="text-muted mb-2"><i class="bx bx-check-circle"></i> Resolution Information</h6>
    </div>
    <div class="col-md-6">
        <p class="mb-1"><small class="text-muted">Date and Time Resolved</small></p>
        <p class="mb-0">${new Date(ticket.datetime_resolved).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        })}</p>
    </div>
    <div class="col-md-6">
        <p class="mb-1"><small class="text-muted">Resolved By</small></p>
        <p class="mb-0">${ticket.resolved_by_name || 'N/A'}</p>
    </div>
    <div class="col-md-12 mt-3">
        <p class="mb-1"><small class="text-muted">Action Taken</small></p>
        <p class="mb-0">${ticket.action_taken || 'N/A'}</p>
    </div>
</div>
` : ''}

                        ${ticket.status === 'ESCALATED' && (ticket.action_taken || ticket.datetime_resolved || ticket.resolved_by_name) ? `
                        <hr>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h6 class="text-muted mb-2"><i class="bx bx-error-alt"></i> Escalation Information</h6>
                            </div>
                            ${ticket.resolved_by_name ? `
                            <div class="col-md-6">
                                <p class="mb-1"><small class="text-muted">Resolved By (Head)</small></p>
                                <p class="mb-0"><strong>${ticket.resolved_by_name}</strong></p>
                            </div>
                            ` : ''}
                            ${ticket.datetime_resolved ? `
                            <div class="col-md-6">
                                <p class="mb-1"><small class="text-muted">Date and Time Escalated</small></p>
                                <p class="mb-0">${new Date(ticket.datetime_resolved).toLocaleDateString('en-US', {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    second: '2-digit'
                                })}</p>
                            </div>
                            ` : ''}
                            ${ticket.accepted_firstName && ticket.accepted_lastName ? `
                            <div class="col-md-6">
                                <p class="mb-1"><small class="text-muted">Escalated To</small></p>
                                <p class="mb-0">Technical Head</p>
                            </div>
                            ` : ''}
                            ${ticket.action_taken ? `
                            <div class="col-md-12 mt-3">
                                <p class="mb-1"><small class="text-muted">Reason for Escalation</small></p>
                                <p class="mb-0">${ticket.action_taken}</p>
                            </div>
                            ` : ''}
                        </div>
                        ` : ''}
                    </div>
                `;

                const acceptBtn = document.getElementById('acceptTicketBtn');
                if (!ticket.accepted_by && ticket.status === 'OPEN') {
                    acceptBtn.style.display = 'inline-block';
                } else {
                    acceptBtn.style.display = 'none';
                }
            } else {
                modalContent.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bx bx-error"></i> ${data.message || 'Failed to load ticket details'}
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error loading ticket details:', error);
            modalContent.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bx bx-error"></i> Error loading ticket details. Please try again.
                </div>
            `;
        }
    };

    document.getElementById('acceptTicketBtn').addEventListener('click', async function() {
        if (!currentTicketId) return;

        if (!confirm('Are you sure you want to accept this ticket?')) {
            return;
        }

        const acceptBtn = this;
        acceptBtn.disabled = true;
        acceptBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Accepting...';

        try {
            const response = await fetch(`<?= base_url('acceptTicket') ?>/${currentTicketId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {
                alert('Ticket accepted successfully!');
                viewTicketModal.hide();
                loadAllTickets();
            } else {
                alert(data.message || 'Failed to accept ticket');
                acceptBtn.disabled = false;
                acceptBtn.innerHTML = '<i class="bx bx-check"></i> Accept Ticket';
            }
        } catch (error) {
            console.error('Error accepting ticket:', error);
            alert('Error accepting ticket. Please try again.');
            acceptBtn.disabled = false;
            acceptBtn.innerHTML = '<i class="bx bx-check"></i> Accept Ticket';
        }
    });

    loadAllTickets();
});
</script>