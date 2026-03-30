<script>
document.addEventListener('DOMContentLoaded', function() {
    loadClosedTickets();

    // Submit feedback button
    document.getElementById('submitFeedbackBtn').addEventListener('click', submitFeedback);

    // Add event listeners for CC1 radio buttons
    const cc1Radios = document.querySelectorAll('input[name="cc1"]');
    cc1Radios.forEach(radio => {
        radio.addEventListener('change', handleCC1Change);
    });
});

/**
 * Handle CC1 radio button changes
 * If option 4 is selected, disable CC2 and CC3 and select N/A
 */
function handleCC1Change(event) {
    const selectedValue = event.target.value;
    const cc2Radios = document.querySelectorAll('input[name="cc2"]');
    const cc3Radios = document.querySelectorAll('input[name="cc3"]');

    if (selectedValue === '4') {
        // Option 4: "I do not know what a CC is, and I did not see one in this office"
        // Disable CC2 and CC3, and select N/A (value 5 for CC2, value 4 for CC3)

        // Disable and select N/A for CC2
        cc2Radios.forEach(radio => {
            radio.disabled = true;
            if (radio.value === '5') { // N/A option
                radio.checked = true;
            } else {
                radio.checked = false;
            }
        });

        // Disable and select N/A for CC3
        cc3Radios.forEach(radio => {
            radio.disabled = true;
            if (radio.value === '4') { // N/A option
                radio.checked = true;
            } else {
                radio.checked = false;
            }
        });

        // Add visual indication that these sections are disabled
        const cc2Parent = document.querySelector('input[name="cc2"]')?.closest('.mb-3');
        const cc3Parent = document.querySelector('input[name="cc3"]')?.closest('.mb-3');
        if (cc2Parent) cc2Parent.style.opacity = '0.6';
        if (cc3Parent) cc3Parent.style.opacity = '0.6';

    } else {
        // Options 1-3: Enable CC2 and CC3
        cc2Radios.forEach(radio => {
            radio.disabled = false;
        });

        cc3Radios.forEach(radio => {
            radio.disabled = false;
        });

        // Remove visual indication
        const cc2Parent = document.querySelector('input[name="cc2"]')?.closest('.mb-3');
        const cc3Parent = document.querySelector('input[name="cc3"]')?.closest('.mb-3');
        if (cc2Parent) cc2Parent.style.opacity = '1';
        if (cc3Parent) cc3Parent.style.opacity = '1';
    }
}

// Store tickets data globally to access ticket information when opening feedback form
let ticketsData = [];

function loadClosedTickets() {
    fetch('<?= base_url('employee/getClosedTickets') ?>')
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('#closedTicketsTable tbody');
            tbody.innerHTML = '';

            if (data.success && data.tickets.length > 0) {
                // Store tickets data globally
                ticketsData = data.tickets;

                data.tickets.forEach(ticket => {
                    const ticketDate = new Date(ticket.date_reported);
                    const year = ticketDate.getFullYear();
                    const ticketId = 'TSR-' + year + '-' + String(ticket.ticket_id).padStart(6, '0');

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td><strong>${ticketId}</strong></td>
                        <td>${ticket.category_name || 'N/A'}</td>
                        <td>${ticket.problem_description ? ticket.problem_description.substring(0, 50) + '...' : 'N/A'}</td>
                        <td>${ticket.datetime_resolved ? new Date(ticket.datetime_resolved).toLocaleDateString() : 'N/A'}</td>
                        <td>
                            ${ticket.has_feedback ?
                                '<span class="badge badge-success">Submitted</span>' :
                                '<span class="badge badge-warning">Pending</span>'}
                        </td>
                        <td>
                            ${!ticket.has_feedback ?
                                `<button class="btn btn-sm btn-primary" onclick="openFeedbackForm(${ticket.ticket_id})">
                                    <i class="bx bx-comment-add"></i> Give Feedback
                                </button>` :
                                `<button class="btn btn-sm btn-success" onclick="viewFeedback(${ticket.ticket_id})">
                                    <i class="bx bx-show"></i> View Feedback
                                </button>`}
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center">
                            <i class="bx bx-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-2">No closed tickets found</p>
                        </td>
                    </tr>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading closed tickets:', error);
            const tbody = document.querySelector('#closedTicketsTable tbody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger">
                        <i class="bx bx-error"></i> Error loading tickets
                    </td>
                </tr>
            `;
        });
}

function openFeedbackForm(ticketId) {
    // Reset the form first
    document.getElementById('feedbackForm').reset();

    // Set the ticket ID after reset
    document.getElementById('ticket_id').value = ticketId;

    // Reset CC2 and CC3 to enabled state
    const cc2Radios = document.querySelectorAll('input[name="cc2"]');
    const cc3Radios = document.querySelectorAll('input[name="cc3"]');

    cc2Radios.forEach(radio => radio.disabled = false);
    cc3Radios.forEach(radio => radio.disabled = false);

    // Remove visual indication
    const cc2Parent = document.querySelector('input[name="cc2"]')?.closest('.mb-3');
    const cc3Parent = document.querySelector('input[name="cc3"]')?.closest('.mb-3');
    if (cc2Parent) cc2Parent.style.opacity = '1';
    if (cc3Parent) cc3Parent.style.opacity = '1';

    // Find the ticket data and auto-fill PIA Office field AFTER reset
    // Convert ticketId to number to ensure proper comparison
    const numericTicketId = parseInt(ticketId);
    const ticket = ticketsData.find(t => parseInt(t.ticket_id) === numericTicketId);

    if (ticket && ticket.accepted_name) {
        const piaOfficeInput = document.querySelector('input[name="pia_office"]');
        if (piaOfficeInput) {
            piaOfficeInput.value = `PIA - MISD : ${ticket.accepted_name}`;
        }
    }

    const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
    modal.show();
}

function submitFeedback() {
    const form = document.getElementById('feedbackForm');
    const formData = new FormData(form);

    // Validate required fields
    const requiredFields = ['client_type', 'gender', 'age', 'pia_office', 'date', 'service_availed'];
    let isValid = true;

    requiredFields.forEach(field => {
        const inputs = form.querySelectorAll(`[name="${field}"]`);
        let hasValue = false;

        inputs.forEach(input => {
            if ((input.type === 'checkbox' || input.type === 'radio') && input.checked) {
                hasValue = true;
            } else if ((input.type === 'text' || input.type === 'date') && input.value.trim() !== '') {
                hasValue = true;
            }
        });

        if (!hasValue) {
            isValid = false;
        }
    });

    if (!isValid) {
        alert('Please fill in all required fields');
        return;
    }

    // Collect form data
    const feedbackData = {
        ticket_id: formData.get('ticket_id'),
        client_type: getCheckedValue('client_type'),
        gender: getCheckedValue('gender'),
        age_range: getCheckedValue('age'),
        pia_office: formData.get('pia_office'),
        transaction_date: formData.get('date'),
        service_availed: formData.get('service_availed'),
        cc1: getCheckedValue('cc1'),
        cc2: getCheckedValue('cc2'),
        cc3: getCheckedValue('cc3'),
        sqd0: getCheckedValue('sqd0'),
        sqd1: getCheckedValue('sqd1'),
        sqd2: getCheckedValue('sqd2'),
        sqd3: getCheckedValue('sqd3'),
        sqd4: getCheckedValue('sqd4'),
        sqd5: getCheckedValue('sqd5'),
        sqd6: getCheckedValue('sqd6'),
        sqd7: getCheckedValue('sqd7'),
        sqd8: getCheckedValue('sqd8'),
        pia1: getCheckedValue('pia1'),
        pia2: getCheckedValue('pia2'),
        pia3: formData.get('pia3') || ''
    };

    // Submit feedback
    fetch('<?= base_url('employee/submitFeedback') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(feedbackData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Thank you for your feedback!');
            bootstrap.Modal.getInstance(document.getElementById('feedbackModal')).hide();
            loadClosedTickets(); // Reload the table
        } else {
            alert('Error submitting feedback: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error submitting feedback. Please try again.');
    });
}

function getCheckedValue(name) {
    const checked = document.querySelector(`input[name="${name}"]:checked`);
    return checked ? checked.value : null;
}

function viewFeedback(ticketId) {
    const modal = new bootstrap.Modal(document.getElementById('viewFeedbackModal'));
    modal.show();

    // Fetch feedback data
    fetch(`<?= base_url('employee/getFeedback') ?>/${ticketId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.feedback) {
                displayFeedback(data.feedback);
            } else {
                document.getElementById('viewFeedbackContent').innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bx bx-error"></i> No feedback found for this ticket.
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('viewFeedbackContent').innerHTML = `
                <div class="alert alert-danger">
                    <i class="bx bx-error"></i> Error loading feedback. Please try again.
                </div>
            `;
        });
}

function displayFeedback(feedback) {
    const clientTypeLabels = {
        'citizen': 'Citizen',
        'business': 'Business',
        'govt_pia': 'Government (PIA employee)',
        'govt_non_pia': 'Government (non-PIA employee)'
    };

    const genderLabels = {
        'male': 'Male',
        'female': 'Female',
        'lgbtqia': 'LGBTQIA+',
        'prefer_not': 'Prefer not to say/No answer'
    };

    const cc1Labels = {
        '1': 'I know what a CC is, and I saw this office\'s CC.',
        '2': 'I know what a CC is, but I did NOT see this office\'s CC.',
        '3': 'I learned of the CC only when I saw this office\'s CC.',
        '4': 'I do not know what a CC is, and I did not see one in this office.'
    };

    const cc2Labels = {
        '1': 'Easy to see',
        '2': 'Somewhat easy to see',
        '3': 'Difficult to see',
        '4': 'Not visible at all',
        '5': 'N/A'
    };

    const cc3Labels = {
        '1': 'Helped very much',
        '2': 'Somewhat helped',
        '3': 'Did not help',
        '4': 'N/A'
    };

    const sqdLabels = {
        '1': 'Strongly Disagree',
        '2': 'Disagree',
        '3': 'Neither Agree nor Disagree',
        '4': 'Agree',
        '5': 'Strongly Agree',
        'na': 'N/A'
    };

    const yesNoLabels = {
        'yes': 'Yes',
        'no': 'No',
        'maybe': 'Maybe',
        'na': 'N/A (for PIA employee)'
    };

    const html = `
        <div class="row g-4">
            <!-- Demographics Section -->
            <div class="col-12">
                <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-user"></i> Demographics</h6>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Client Type</label>
                <p class="form-control-plaintext">${clientTypeLabels[feedback.client_type] || 'N/A'}</p>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Gender</label>
                <p class="form-control-plaintext">${genderLabels[feedback.gender] || 'N/A'}</p>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Age</label>
                <p class="form-control-plaintext">${feedback.age_range || 'N/A'} years old</p>
            </div>

            <!-- Transaction Details Section -->
            <div class="col-12 mt-4">
                <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-file"></i> Transaction Details</h6>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">PIA Office</label>
                <p class="form-control-plaintext">${feedback.pia_office || 'N/A'}</p>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Date</label>
                <p class="form-control-plaintext">${feedback.transaction_date ? new Date(feedback.transaction_date).toLocaleDateString() : 'N/A'}</p>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Service Availed</label>
                <p class="form-control-plaintext">${feedback.service_availed || 'N/A'}</p>
            </div>

            <!-- Citizen's Charter Section -->
            <div class="col-12 mt-4">
                <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-book"></i> Citizen's Charter (CC)</h6>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">CC1. Awareness of CC</label>
                <p class="form-control-plaintext">${cc1Labels[feedback.cc1] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">CC2. CC Visibility</label>
                <p class="form-control-plaintext">${cc2Labels[feedback.cc2] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">CC3. CC Helpfulness</label>
                <p class="form-control-plaintext">${cc3Labels[feedback.cc3] || 'N/A'}</p>
            </div>

            <!-- Service Quality Dimensions Section -->
            <div class="col-12 mt-4">
                <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-star"></i> Service Quality Dimensions</h6>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD0. I am satisfied with the service that I availed.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd0] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD1. I spent a reasonable amount of time for my transaction.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd1] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD2. The office followed the transaction's requirements and steps based on the information provided.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd2] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD3. The steps (including payment) I needed to do for my transaction were easy and simple.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd3] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD4. I easily found information about my transaction from the office or its website.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd4] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD5. I paid a reasonable amount of fees for my transaction.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd5] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD6. I feel the office was fair and my transaction was secure.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd6] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD7. The office's support staff was courteous, helpful, and quick to respond.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd7] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">SQD8. I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.</label>
                <p class="form-control-plaintext">${sqdLabels[feedback.sqd8] || 'N/A'}</p>
            </div>

            <!-- Additional Questions Section -->
            <div class="col-12 mt-4">
                <h6 class="border-bottom pb-2 mb-3"><i class="bx bx-question-mark"></i> Additional Questions</h6>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">PIA1. Are you going to engage the service of PIA again?</label>
                <p class="form-control-plaintext">${yesNoLabels[feedback.pia1] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">PIA2. Would you recommend PIA to another colleague or agency/organization?</label>
                <p class="form-control-plaintext">${yesNoLabels[feedback.pia2] || 'N/A'}</p>
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">PIA3. How could we further improve our service?</label>
                <div class="form-control bg-light" style="min-height: 100px; white-space: pre-wrap;">${feedback.pia3 || 'No response provided'}</div>
            </div>

            <!-- Submission Info -->
            <div class="col-12 mt-4">
                <div class="alert alert-info">
                    <i class="bx bx-time"></i> Submitted on: ${feedback.created_at ? new Date(feedback.created_at).toLocaleString() : 'N/A'}
                </div>
            </div>
        </div>
    `;

    document.getElementById('viewFeedbackContent').innerHTML = html;
}
</script>