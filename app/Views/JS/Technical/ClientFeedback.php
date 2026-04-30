<script>
let allFeedbacks = [];
let filteredFeedbacks = [];
let currentPage = 1;
const itemsPerPage = 10;

document.addEventListener('DOMContentLoaded', function() {
    loadFeedbacks();

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        filteredFeedbacks = allFeedbacks.filter(feedback => {
            return feedback.ticket_id_formatted.toLowerCase().includes(searchTerm) ||
                   feedback.employee_name.toLowerCase().includes(searchTerm) ||
                   feedback.tech_name.toLowerCase().includes(searchTerm) ||
                   (feedback.problem_description && feedback.problem_description.toLowerCase().includes(searchTerm));
        });
        currentPage = 1;
        displayFeedbacks();
    });
});

async function loadFeedbacks() {
    try {
        const response = await fetch('<?= base_url('technical/getAllFeedbacks') ?>');
        const data = await response.json();

        if (data.success) {
            allFeedbacks = data.feedbacks || [];
            filteredFeedbacks = allFeedbacks;
            document.getElementById('totalFeedbacksCount').textContent = allFeedbacks.length;
            displayFeedbacks();
        } else {
            showError('Failed to load feedbacks');
        }
    } catch (error) {
        console.error('Error loading feedbacks:', error);
        showError('Error loading feedbacks. Please try again.');
    }
}

function displayFeedbacks() {
    const tbody = document.getElementById('feedbacksTableBody');
    const feedbacksToDisplay = filteredFeedbacks;

    if (!feedbacksToDisplay || feedbacksToDisplay.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="empty-state">
                    <i class='bx bx-info-circle'></i>
                    <p class="mb-0">No feedback forms found</p>
                </td>
            </tr>
        `;
        document.getElementById('paginationInfo').textContent = 'Showing 0 of 0 items';
        document.getElementById('pagination').innerHTML = '';
        return;
    }

    const totalPages = Math.ceil(feedbacksToDisplay.length / itemsPerPage);
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = Math.min(startIndex + itemsPerPage, feedbacksToDisplay.length);
    const pageData = feedbacksToDisplay.slice(startIndex, endIndex);

    let html = '';
    pageData.forEach((feedback, index) => {
        html += `
            <tr>
                <td>${startIndex + index + 1}</td>
                <td><strong>${feedback.ticket_id_formatted}</strong></td>
                <td>${feedback.employee_name || 'N/A'}</td>
                <td>
                    <span class="text-truncate d-inline-block" style="max-width: 200px;" title="${feedback.problem_description || 'N/A'}">
                        ${feedback.problem_description ? feedback.problem_description.substring(0, 50) + '...' : 'N/A'}
                    </span>
                </td>
                <td>${feedback.tech_name || 'N/A'}</td>
                <td>${feedback.created_at ? new Date(feedback.created_at).toLocaleDateString() : 'N/A'}</td>
                <td>
                    <button class="btn btn-sm btn-primary btn-action" onclick="viewFeedbackDetails(${feedback.feedback_id})">
                        <i class='bx bx-show'></i>
                    </button>
                    <button class="btn btn-sm btn-info btn-action" onclick="printFeedback(${feedback.ticket_id})">
                        <i class='bx bx-printer'></i>
                    </button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;

    document.getElementById('paginationInfo').textContent =
        `Showing ${startIndex + 1}-${endIndex} of ${feedbacksToDisplay.length} items`;

    renderPagination(totalPages);
}

function renderPagination(totalPages) {
    const pagination = document.getElementById('pagination');
    let html = '';

    // Previous button
    html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage(${currentPage - 1}); return false;">Previous</a>
    </li>`;

    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
            html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
            </li>`;
        } else if (i === currentPage - 3 || i === currentPage + 3) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }

    // Next button
    html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="changePage(${currentPage + 1}); return false;">Next</a>
    </li>`;

    pagination.innerHTML = html;
}

function changePage(page) {
    const totalPages = Math.ceil(filteredFeedbacks.length / itemsPerPage);
    if (page < 1 || page > totalPages) return;
    currentPage = page;
    displayFeedbacks();
}

function viewFeedbackDetails(feedbackId) {
    const feedback = allFeedbacks.find(f => parseInt(f.feedback_id) === parseInt(feedbackId));

    if (!feedback) {
        alert('Feedback not found. Please try again.');
        console.log('Looking for feedback_id:', feedbackId);
        console.log('Available feedbacks:', allFeedbacks);
        return;
    }

    // Create a modal to display all feedback details
    const sqdLabels = {
        '1': 'Strongly Disagree',
        '2': 'Disagree',
        '3': 'Neither Agree nor Disagree',
        '4': 'Agree',
        '5': 'Strongly Agree',
        '6': 'N/A'
    };

    const ccLabels = {
        'helped_very_much': 'Helped very much',
        'did_not_help': 'Did not help',
        'somewhat_helped': 'Somewhat helped',
        'na': 'N/A'
    };

    const piaLabels = {
        'yes': 'Yes',
        'no': 'No',
        'maybe': 'Maybe',
        'na': 'N/A'
    };

    const modalHtml = `
        <div class="modal fade" id="feedbackDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class='bx bx-clipboard'></i> Feedback Details - ${feedback.ticket_id_formatted}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                        <!-- Client Information -->
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class='bx bx-user'></i> Client Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <strong>Employee:</strong> ${feedback.employee_name || 'N/A'}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Closed By:</strong> ${feedback.tech_name || 'N/A'}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Client Type:</strong> ${feedback.client_type || 'N/A'}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Gender:</strong> ${feedback.gender || 'N/A'}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Age Range:</strong> ${feedback.age_range || 'N/A'}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Transaction Date:</strong> ${feedback.transaction_date || 'N/A'}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>PIA Office:</strong> ${feedback.pia_office || 'N/A'}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Service Availed:</strong> ${feedback.service_availed || 'N/A'}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Citizen's Charter (CC) -->
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class='bx bx-file-blank'></i> Citizen's Charter</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <strong>CC1:</strong> I know what a CC is and I saw this office's CC.
                                    <br><span class="badge bg-info">${ccLabels[feedback.cc1] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>CC2:</strong> I used the CC as my guide while receiving the service in this office.
                                    <br><span class="badge bg-info">${ccLabels[feedback.cc2] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>CC3:</strong> The CC helped me during my transaction.
                                    <br><span class="badge bg-info">${ccLabels[feedback.cc3] || 'N/A'}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Service Quality Dimensions (SQD) -->
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class='bx bx-star'></i> Service Quality Dimensions</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <strong>SQD0:</strong> I am satisfied with the service that I availed.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd0] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>SQD1:</strong> I spent a reasonable amount of time for my transaction.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd1] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>SQD2:</strong> The office followed the transaction's requirements and steps based on the information provided.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd2] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>SQD3:</strong> The steps (including payment) I needed to do for my transaction were easy and simple.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd3] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>SQD4:</strong> I easily found information about my transaction from the office or its website.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd4] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>SQD5:</strong> I paid a reasonable amount of fees for my transaction.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd5] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>SQD6:</strong> I feel the office was fair and my transaction was secure.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd6] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>SQD7:</strong> The office's support staff was courteous, helpful, and quick to respond.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd7] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>SQD8:</strong> I got what I needed from the government office.
                                    <br><span class="badge bg-secondary">${sqdLabels[feedback.sqd8] || 'N/A'}</span>
                                </div>
                            </div>
                        </div>

                        <!-- PIA Questions -->
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class='bx bx-help-circle'></i> Additional Questions</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <strong>PIA1:</strong> Are you going to suggest this service to someone?
                                    <br><span class="badge bg-success">${piaLabels[feedback.pia1] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>PIA2:</strong> Would you recommend PIA to another colleague or agency/person?
                                    <br><span class="badge bg-success">${piaLabels[feedback.pia2] || 'N/A'}</span>
                                </div>
                                <div class="mb-2">
                                    <strong>PIA3:</strong> Do you have any comments or suggestions to improve our services?
                                    <br><div class="alert alert-light mt-2" style="white-space: pre-wrap;">${feedback.pia3 || 'No comments provided'}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Submission Info -->
                        <div class="alert alert-info mb-0">
                            <i class='bx bx-time'></i> <strong>Submitted on:</strong> ${feedback.created_at ? new Date(feedback.created_at).toLocaleString() : 'N/A'}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class='bx bx-x'></i> Close
                        </button>
                        <button type="button" class="btn btn-primary" onclick="printFeedback(${feedback.ticket_id})">
                            <i class='bx bx-printer'></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Remove existing modal if any
    const existing = document.getElementById('feedbackDetailsModal');
    if (existing) existing.remove();

    // Add modal to DOM
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('feedbackDetailsModal'));
    modal.show();
}

function printFeedback(ticketId) {
    window.open('<?= base_url('employee/printFeedback') ?>/' + ticketId, '_blank');
}

function showError(message) {
    const tbody = document.getElementById('feedbacksTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="8" class="empty-state">
                <i class='bx bx-error-circle' style="color: #dc2626;"></i>
                <p class="mb-0" style="color: #dc2626;">${message}</p>
            </td>
        </tr>
    `;
}
</script>
