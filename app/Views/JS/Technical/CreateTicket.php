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
    const requestorSelect = document.getElementById('requestorName');
    const positionInput = document.getElementById('position');
    const divisionInput = document.getElementById('division');

    // Load tickets on page load
    loadTickets();

    // Handle requestor selection to auto-fill position and division
    requestorSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (this.value) {
            positionInput.value = selectedOption.getAttribute('data-position') || '';
            divisionInput.value = selectedOption.getAttribute('data-division') || '';
        } else {
            positionInput.value = '';
            divisionInput.value = '';
        }
    });

    // Show/hide property search section based on category
    categorySelect.addEventListener('change', function() {
        const selectedCategory = this.value.toUpperCase();

        // Show property search for hardware categories (merged Hardware/Laptop and Printers/Scanners)
        if (selectedCategory.includes('HARDWARE') || selectedCategory.includes('LAPTOP') ||
            selectedCategory.includes('PRINTERS') || selectedCategory.includes('SCANNERS') ||
            selectedCategory.includes('NETWORK')) {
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

                assetSearchMessage.textContent = '✓ Asset found and details populated';
                assetSearchMessage.className = 'form-text text-success';
            } else {
                assetSearchMessage.textContent = '✗ ' + (data.message || 'Asset not found');
                assetSearchMessage.className = 'form-text text-danger';
                propertyNumberInput.value = '';
                categoryDetailsTextarea.readOnly = false;
                categoryDetailsTextarea.style.backgroundColor = '';
                categoryDetailsTextarea.style.cursor = '';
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
            const response = await fetch('<?= base_url('technical/submitTicket') ?>', {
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
            const response = await fetch('<?= base_url('technical/getCreatedTickets') ?>');
            const data = await response.json();

            if (data.success) {
                const tbody = document.querySelector('#ticketsTable tbody');
                tbody.innerHTML = '';

                if (data.tickets.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="9" class="text-center empty-state">No tickets found</td></tr>';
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

        const ticketYear = new Date(ticket.date_reported).getFullYear();
        const ticketIdFormatted = 'TSR-' + ticketYear + '-' + String(ticket.ticket_id).padStart(6, '0');

        const statusBadge = getStatusBadge(ticket.status);
        const categoryBadgeClass = getCategoryBadgeClass(ticket.category_name);

        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${ticketIdFormatted}</td>
            <td>${escapeHtml(ticket.requestor_name)}</td>
            <td>${escapeHtml(ticket.position)}</td>
            <td>${escapeHtml(ticket.division)}</td>
            <td>
                <div class="category-details">
                    <div class="category-details-line">
                        <span class="badge ${categoryBadgeClass}">${escapeHtml(ticket.category_name)}</span>
                    </div>
                    ${ticket.property_number ? `<div class="category-details-line mt-1"><small>Property: ${escapeHtml(ticket.property_number)}</small></div>` : ''}
                </div>
            </td>
            <td>
                <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${escapeHtml(ticket.problem_description)}">
                    ${escapeHtml(ticket.problem_description)}
                </div>
            </td>
            <td>${formatDate(ticket.date_reported)}</td>
            <td>${statusBadge}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="viewTicket(${ticket.ticket_id})">
                    <i class="bx bx-show"></i> View
                </button>
            </td>
        `;

        tbody.appendChild(row);
    }

    function getStatusBadge(status) {
        const statusMap = {
            'OPEN': '<span class="badge bg-info">OPEN</span>',
            'ON-GOING': '<span class="badge bg-warning">ON-GOING</span>',
            'ESCALATED': '<span class="badge bg-danger">ESCALATED</span>',
            'CLOSED': '<span class="badge bg-success">CLOSED</span>'
        };
        return statusMap[status] || '<span class="badge bg-secondary">' + status + '</span>';
    }

    function getCategoryBadgeClass(category) {
        const categoryMap = {
            'Hardware': 'badge-hardware',
            'Software': 'badge-software',
            'Network': 'badge-network',
            'Connectivity': 'badge-connectivity',
            'Application': 'badge-application'
        };
        return categoryMap[category] || 'badge-others';
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return date.toLocaleDateString('en-US', options);
    }

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});

function viewTicket(ticketId) {
    window.location.href = `<?= base_url('AllTickets') ?>`;
}
</script>