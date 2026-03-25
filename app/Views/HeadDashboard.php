<?= $this->extend('Layouts/Head/HeadDashboard-Layout') ?>

<?= $this->section('styles') ?>
<style>
.hover-bg-light:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
}

.kpi-card {
    border-left: 4px solid #0d6efd;
}

.date-filter-btn {
    margin-right: 0.5rem;
    margin-bottom: 0.5rem;
}

.date-filter-btn.active {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

.custom-date-range {
    display: none;
    margin-top: 1rem;
}

.custom-date-range.show {
    display: block;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-2">Head Dashboard</h2>
            <p class="text-muted">Monitor team performance and ticket statistics</p>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bx bx-filter text-primary"></i> Date Range Filter</h6>
                    <div class="d-flex flex-wrap align-items-center">
                        <button class="btn btn-outline-primary date-filter-btn active" data-filter="last7days">Last 7 Days</button>
                        <button class="btn btn-outline-primary date-filter-btn" data-filter="last15days">Last 15 Days</button>
                        <button class="btn btn-outline-primary date-filter-btn" data-filter="last30days">Last 30 Days</button>
                        <button class="btn btn-outline-primary date-filter-btn" data-filter="currentMonth">Current Month</button>
                        <button class="btn btn-outline-primary date-filter-btn" data-filter="thisYear">This Year</button>
                        <button class="btn btn-outline-primary date-filter-btn" data-filter="custom">Custom Range</button>
                    </div>
                    <div class="custom-date-range" id="customDateRange">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="startDate">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" id="endDate">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <button class="btn btn-primary d-block" onclick="applyCustomDateRange()">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Tickets Created (Line Graph) -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bx bx-line-chart text-primary"></i> Total Tickets Created</h5>
                </div>
                <div class="card-body">
                    <canvas id="totalTicketsChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Average Resolution Time KPI -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm kpi-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 text-info rounded p-3">
                                <i class="bx bx-time fs-1"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h6 class="mb-1 text-muted">Average Resolution Time</h6>
                            <h2 class="mb-0" id="avgResolutionTime">--</h2>
                            <small class="text-muted" id="avgResolutionSubtext">Based on selected date range</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tickets by Category and Department -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bx bx-category text-primary"></i> Tickets by Category</h5>
                </div>
                <div class="card-body">
                    <canvas id="ticketsByCategoryChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bx bx-building text-primary"></i> Tickets by Department</h5>
                </div>
                <div class="card-body">
                    <canvas id="ticketsByDepartmentChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tickets Handled by Tech Support -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bx bx-user-check text-primary"></i> Tickets Handled by Tech Support</h5>
                </div>
                <div class="card-body">
                    <canvas id="ticketsByTechnicianChart" style="max-height: 400px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat Sessions -->
    <div class="row">
        <!-- Waiting Sessions -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bx bx-time-five text-warning"></i> Waiting Sessions</h5>
                </div>
                <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                    <div id="waitingSessions">
                        <div class="text-center py-5 text-muted">
                            <i class="bx bx-message-dots fs-1"></i>
                            <p class="mb-0 mt-2">No waiting sessions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Sessions -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bx bx-message-dots text-success"></i> My Active Chats</h5>
                </div>
                <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                    <div id="activeSessions">
                        <div class="text-center py-5 text-muted">
                            <i class="bx bx-chat fs-1"></i>
                            <p class="mb-0 mt-2">No active chats</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chat Modal -->
<div class="modal fade" id="chatModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title mb-0" id="chatModalTitle">Chat with Employee</h5>
                    <small id="chatModalSubtitle"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="chatModalMessages" style="height: 400px; overflow-y: auto; padding: 1.5rem; background: #f8f9fa;">
                    <!-- Messages will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <div class="input-group">
                    <input type="text" class="form-control" id="chatModalInput" placeholder="Type your message...">
                    <button class="btn btn-primary" id="chatModalSend">
                        <i class="bx bx-send"></i> Send
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chat variables
let currentChatSessionId = null;
let chatPollInterval = null;
let sessionsPollInterval = null;

// Chart instances
let totalTicketsChart = null;
let ticketsByCategoryChart = null;
let ticketsByDepartmentChart = null;
let ticketsByTechnicianChart = null;

// Current date filter
let currentDateFilter = 'last7days';
let customStartDate = null;
let customEndDate = null;

// Load data on page load
document.addEventListener('DOMContentLoaded', function() {
    setupDateFilters();
    loadDashboardData();
    loadSessions();
    // Poll for new sessions every 5 seconds
    sessionsPollInterval = setInterval(loadSessions, 5000);
});

// Setup date filter buttons
function setupDateFilters() {
    const filterButtons = document.querySelectorAll('.date-filter-btn');
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');

            if (filter === 'custom') {
                document.getElementById('customDateRange').classList.add('show');
            } else {
                document.getElementById('customDateRange').classList.remove('show');
                currentDateFilter = filter;
                customStartDate = null;
                customEndDate = null;
                loadDashboardData();
            }
        });
    });
}

// Apply custom date range
function applyCustomDateRange() {
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;

    if (!startDate || !endDate) {
        alert('Please select both start and end dates');
        return;
    }

    if (new Date(startDate) > new Date(endDate)) {
        alert('Start date must be before end date');
        return;
    }

    currentDateFilter = 'custom';
    customStartDate = startDate;
    customEndDate = endDate;
    loadDashboardData();
}

// Load all dashboard data
async function loadDashboardData() {
    try {
        const params = new URLSearchParams({
            filter: currentDateFilter,
            start_date: customStartDate || '',
            end_date: customEndDate || ''
        });

        console.log('Loading dashboard data with params:', params.toString());
        const response = await fetch(`<?= base_url('head/getDashboardStats') ?>?${params}`);
        console.log('Response status:', response.status);
        const data = await response.json();
        console.log('Dashboard data:', data);

        if (data.success) {
            renderTotalTicketsChart(data.total_tickets);
            renderAverageResolutionTime(data.avg_resolution_time);
            renderTicketsByCategoryChart(data.tickets_by_category);
            renderTicketsByDepartmentChart(data.tickets_by_department);
            renderTicketsByTechnicianChart(data.tickets_by_technician);
        } else {
            console.error('Dashboard data fetch failed:', data);
        }
    } catch (error) {
        console.error('Error loading dashboard data:', error);
    }
}

// Render Total Tickets Created (Line Chart)
function renderTotalTicketsChart(data) {
    const ctx = document.getElementById('totalTicketsChart').getContext('2d');

    // Destroy existing chart if it exists
    if (totalTicketsChart) {
        totalTicketsChart.destroy();
    }

    totalTicketsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels || [],
            datasets: [{
                label: 'Tickets Created',
                data: data.values || [],
                borderColor: 'rgba(13, 110, 253, 1)',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0
                    }
                }
            }
        }
    });
}

// Render Average Resolution Time
function renderAverageResolutionTime(avgTime) {
    const avgResolutionTimeEl = document.getElementById('avgResolutionTime');

    if (avgTime && avgTime.hours !== undefined) {
        const hours = Math.floor(avgTime.hours);
        const minutes = Math.floor((avgTime.hours - hours) * 60);
        avgResolutionTimeEl.textContent = `${hours}h ${minutes}m`;
    } else {
        avgResolutionTimeEl.textContent = 'No data';
    }
}

// Render Tickets by Category (Horizontal Bar Chart)
function renderTicketsByCategoryChart(data) {
    const ctx = document.getElementById('ticketsByCategoryChart').getContext('2d');

    // Destroy existing chart if it exists
    if (ticketsByCategoryChart) {
        ticketsByCategoryChart.destroy();
    }

    ticketsByCategoryChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.labels || [],
            datasets: [{
                label: 'Number of Tickets',
                data: data.values || [],
                backgroundColor: 'rgba(75, 192, 192, 0.8)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y', // This makes it horizontal
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0
                    }
                }
            }
        }
    });
}

// Render Tickets by Department (Vertical Bar Chart)
function renderTicketsByDepartmentChart(data) {
    const ctx = document.getElementById('ticketsByDepartmentChart').getContext('2d');

    // Destroy existing chart if it exists
    if (ticketsByDepartmentChart) {
        ticketsByDepartmentChart.destroy();
    }

    ticketsByDepartmentChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.labels || [],
            datasets: [{
                label: 'Number of Tickets',
                data: data.values || [],
                backgroundColor: 'rgba(153, 102, 255, 0.8)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0
                    }
                }
            }
        }
    });
}

// Render Tickets by Technician (Vertical Bar Chart, sorted descending)
function renderTicketsByTechnicianChart(data) {
    const ctx = document.getElementById('ticketsByTechnicianChart').getContext('2d');

    // Destroy existing chart if it exists
    if (ticketsByTechnicianChart) {
        ticketsByTechnicianChart.destroy();
    }

    ticketsByTechnicianChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.labels || [],
            datasets: [{
                label: 'Tickets Handled',
                data: data.values || [],
                backgroundColor: 'rgba(255, 159, 64, 0.8)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0
                    }
                }
            }
        }
    });
}

// Load all sessions
async function loadSessions() {
    try {
        const response = await fetch('<?= base_url('chat/support/sessions') ?>');
        const data = await response.json();

        if (data.success) {
            renderWaitingSessions(data.waiting_sessions);
            renderActiveSessions(data.active_sessions);
        }
    } catch (error) {
        console.error('Error loading sessions:', error);
    }
}

// Render waiting sessions
function renderWaitingSessions(sessions) {
    const container = document.getElementById('waitingSessions');

    if (sessions.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5 text-muted">
                <i class="bx bx-message-dots fs-1"></i>
                <p class="mb-0 mt-2">No waiting sessions</p>
            </div>
        `;
        return;
    }

    container.innerHTML = sessions.map(session => `
        <div class="border-bottom p-3 hover-bg-light" style="cursor: pointer;">
            <div class="d-flex align-items-center justify-content-between">
                <div class="flex-grow-1">
                    <h6 class="mb-1">${session.firstName} ${session.lastName}</h6>
                    <small class="text-muted">${session.emailAddress}</small>
                    <div class="mt-1">
                        <small class="text-muted">
                            <i class="bx bx-time-five"></i> ${formatTime(session.created_at)}
                        </small>
                    </div>
                </div>
                <button class="btn btn-sm btn-primary" onclick="acceptSession(${session.session_id})">
                    <i class="bx bx-check"></i> Accept
                </button>
            </div>
        </div>
    `).join('');
}

// Render active sessions
function renderActiveSessions(sessions) {
    const container = document.getElementById('activeSessions');

    if (sessions.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5 text-muted">
                <i class="bx bx-chat fs-1"></i>
                <p class="mb-0 mt-2">No active chats</p>
            </div>
        `;
        return;
    }

    container.innerHTML = sessions.map(session => `
        <div class="border-bottom p-3 hover-bg-light">
            <div class="d-flex align-items-center justify-content-between">
                <div class="flex-grow-1" style="cursor: pointer;" onclick="openChat(${session.session_id}, '${session.firstName} ${session.lastName}', '${session.emailAddress}')">
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="mb-0">${session.firstName} ${session.lastName}</h6>
                        ${session.unread_count > 0 ? `<span class="badge bg-danger">${session.unread_count}</span>` : ''}
                    </div>
                    <small class="text-muted">${session.emailAddress}</small>
                    <div class="mt-1">
                        <small class="text-muted">
                            <i class="bx bx-time-five"></i> Last updated: ${formatTime(session.updated_at)}
                        </small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-danger" onclick="event.stopPropagation(); endChat(${session.session_id});" title="End Chat">
                        <i class="bx bx-stop-circle"></i> End Chat
                    </button>
                    <i class="bx bx-chevron-right fs-4 text-muted" style="cursor: pointer;" onclick="openChat(${session.session_id}, '${session.firstName} ${session.lastName}', '${session.emailAddress}')"></i>
                </div>
            </div>
        </div>
    `).join('');
}

// Accept session
async function acceptSession(sessionId) {
    try {
        const response = await fetch('<?= base_url('chat/support/accept') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ session_id: sessionId })
        });

        const data = await response.json();

        if (data.success) {
            loadSessions();
            // Auto-open the chat
            setTimeout(() => {
                const activeSession = document.querySelector(`[onclick*="openChat(${sessionId}"]`);
                if (activeSession) {
                    activeSession.click();
                }
            }, 500);
        } else {
            alert('Failed to accept session: ' + data.message);
        }
    } catch (error) {
        console.error('Error accepting session:', error);
        alert('Failed to accept session');
    }
}

// End chat session
async function endChat(sessionId) {
    if (!confirm('Are you sure you want to end this conversation?')) {
        return;
    }

    try {
        const response = await fetch('<?= base_url('chat/close') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ session_id: sessionId })
        });

        const data = await response.json();

        if (data.success) {
            // Close modal if this chat is currently open
            if (currentChatSessionId === sessionId) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('chatModal'));
                if (modal) {
                    modal.hide();
                }
                currentChatSessionId = null;
            }

            // Reload sessions to update the list
            loadSessions();

            // Show success message
            alert('Chat session ended successfully');
        } else {
            alert('Failed to end chat: ' + data.message);
        }
    } catch (error) {
        console.error('Error ending chat:', error);
        alert('Failed to end chat');
    }
}

// Format time
function formatTime(timestamp) {
    const date = new Date(timestamp);
    const now = new Date();
    const diff = now - date;
    const minutes = Math.floor(diff / 60000);

    if (minutes < 1) return 'Just now';
    if (minutes < 60) return `${minutes} min ago`;

    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours} hour${hours > 1 ? 's' : ''} ago`;

    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

// Open chat modal
async function openChat(sessionId, employeeName, employeeEmail) {
    currentChatSessionId = sessionId;

    document.getElementById('chatModalTitle').textContent = `Chat with ${employeeName}`;
    document.getElementById('chatModalSubtitle').textContent = employeeEmail;

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('chatModal'));
    modal.show();

    // Load messages
    await loadChatMessages();

    // Start polling for new messages
    if (chatPollInterval) {
        clearInterval(chatPollInterval);
    }
    chatPollInterval = setInterval(loadChatMessages, 2000);

    // Stop polling when modal is closed
    document.getElementById('chatModal').addEventListener('hidden.bs.modal', function() {
        if (chatPollInterval) {
            clearInterval(chatPollInterval);
            chatPollInterval = null;
        }
        currentChatSessionId = null;
    });
}

// Load chat messages
async function loadChatMessages() {
    if (!currentChatSessionId) return;

    try {
        const response = await fetch(`<?= base_url('chat/messages') ?>/${currentChatSessionId}`);
        const data = await response.json();

        if (data.success) {
            renderChatMessages(data.messages);
        }
    } catch (error) {
        console.error('Error loading messages:', error);
    }
}

// Render chat messages
function renderChatMessages(messages) {
    const container = document.getElementById('chatModalMessages');
    const currentUserId = <?= session()->get('user_id') ?>;

    if (messages.length === 0) {
        container.innerHTML = `
            <div class="text-center text-muted">
                <i class="bx bx-message-dots fs-1"></i>
                <p class="mb-0 mt-2">No messages yet</p>
            </div>
        `;
        return;
    }

    container.innerHTML = messages.map(msg => {
        const isSupport = msg.sender_id == currentUserId;
        const time = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        return `
            <div class="mb-3 d-flex ${isSupport ? 'justify-content-end' : 'justify-content-start'}">
                <div style="max-width: 70%;">
                    <div class="mb-1">
                        <small class="text-muted">${msg.firstName} ${msg.lastName} • ${time}</small>
                    </div>
                    <div class="p-3 rounded ${isSupport ? 'bg-primary text-white' : 'bg-white border'}">
                        ${escapeHtml(msg.message)}
                    </div>
                </div>
            </div>
        `;
    }).join('');

    // Scroll to bottom
    container.scrollTop = container.scrollHeight;
}

// Send message
document.addEventListener('DOMContentLoaded', function() {
    const sendBtn = document.getElementById('chatModalSend');
    const input = document.getElementById('chatModalInput');

    sendBtn.addEventListener('click', sendChatMessage);
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendChatMessage();
        }
    });
});

async function sendChatMessage() {
    const input = document.getElementById('chatModalInput');
    const message = input.value.trim();

    if (!message || !currentChatSessionId) return;

    try {
        const response = await fetch('<?= base_url('chat/send') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                session_id: currentChatSessionId,
                message: message
            })
        });

        const data = await response.json();

        if (data.success) {
            input.value = '';
            await loadChatMessages();
        } else {
            alert('Failed to send message: ' + data.message);
        }
    } catch (error) {
        console.error('Error sending message:', error);
        alert('Failed to send message');
    }
}

// Escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
<?= $this->endSection() ?>
