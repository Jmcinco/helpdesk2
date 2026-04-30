<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HELPDESK SYSTEM - Employee Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --text-primary: #000000;
            --bg-white: #ffffff;
            --gray-light: #f5f5f5;
            --gray-border: #e0e0e0;
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--gray-light);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-white);
            color: var(--text-primary);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--gray-border);
            background: var(--bg-white);
        }

        .sidebar-header h1 {
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-primary);
            margin: 0;
        }

        .sidebar-header .bx-headphone-mic {
            font-size: 1.75rem;
            color: var(--text-primary);
        }

        /* Profile Section */
        .sidebar-profile {
            padding: 1.5rem 1.25rem;
            background: var(--gray-light);
            border-bottom: 1px solid var(--gray-border);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .profile-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--bg-white);
            border: 2px solid var(--gray-border);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .profile-avatar i {
            font-size: 1.75rem;
            color: var(--text-primary);
        }

        .profile-info {
            flex: 1;
            min-width: 0;
        }

        .profile-name {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .profile-role {
            font-size: 0.875rem;
            color: #666666;
            margin: 0.125rem 0 0 0;
        }

        .profile-location {
            font-size: 0.75rem;
            color: #999999;
            margin: 0.125rem 0 0 0;
        }

        .sidebar-menu {
            flex: 1;
            padding: 1.5rem 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .sidebar-menu-top {
            flex: 1;
        }

        .sidebar-menu-bottom {
            margin-top: auto;
            border-top: 1px solid var(--gray-border);
            padding-top: 1rem;
        }

        .sidebar-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.875rem 1.5rem;
            color: var(--text-primary);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .sidebar-menu a:hover {
            background: var(--gray-light);
            color: var(--text-primary);
            padding-left: 2rem;
        }

        .sidebar-menu a.active {
            background: var(--gray-light);
            color: var(--text-primary);
            border-left: 4px solid var(--text-primary);
            font-weight: 600;
        }

        .sidebar-menu i {
            font-size: 1.25rem;
        }

        /* Profile and Logout Row */
        .profile-logout-row {
            display: flex;
            gap: 0.5rem;
            padding: 0 1rem;
        }

        .profile-logout-row a {
            flex: 1;
            justify-content: center;
            padding: 0.875rem 1rem;
            border-radius: 8px;
            background: var(--gray-light);
            border: 1px solid var(--gray-border);
        }

        .profile-logout-row a:hover {
            background: var(--gray-border);
            padding-left: 1rem;
        }

        .profile-logout-row a span {
            display: none;
        }

        .profile-logout-row a i {
            font-size: 1.5rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 2rem;
            transition: margin-left 0.3s ease;
        }

        /* Mobile Toggle Button */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: var(--bg-white);
            color: var(--text-primary);
            border: 1px solid var(--gray-border);
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .sidebar-toggle i {
            font-size: 1.5rem;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
                padding-top: 4rem;
            }

            .sidebar-toggle {
                display: block;
            }

            .sidebar-header h1 {
                font-size: 1.1rem;
            }

            .sidebar-header .bx-headphone-mic {
                font-size: 1.5rem;
            }

            .profile-name {
                font-size: 0.9rem;
            }

            .profile-avatar {
                width: 45px;
                height: 45px;
            }

            .profile-avatar i {
                font-size: 1.5rem;
            }
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Notification Bell Styles */
        .notification-bell {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1001;
            cursor: pointer;
            background: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            transition: all 0.3s ease;
        }

        .notification-bell:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .notification-bell i {
            font-size: 1.5rem;
            color: var(--text-primary);
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .notification-badge.active {
            display: flex;
        }

        /* Notification Dropdown */
        .notification-dropdown {
            position: fixed;
            top: 80px;
            right: 20px;
            width: 350px;
            max-height: 400px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            display: none;
            flex-direction: column;
            z-index: 1000;
            overflow: hidden;
        }

        .notification-dropdown.active {
            display: flex;
        }

        .notification-header {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-header h6 {
            margin: 0;
            font-weight: 600;
        }

        .mark-all-read {
            font-size: 0.8rem;
            color: #007bff;
            cursor: pointer;
            text-decoration: none;
        }

        .mark-all-read:hover {
            text-decoration: underline;
        }

        .notification-list {
            overflow-y: auto;
            max-height: 300px;
        }

        .notification-item {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-border);
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .notification-item:hover {
            background: var(--gray-light);
        }

        .notification-item.unread {
            background: #f0f8ff;
        }

        .notification-item p {
            margin: 0;
            font-size: 0.9rem;
        }

        .notification-time {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }

        .notification-empty {
            padding: 2rem;
            text-align: center;
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .notification-bell {
                top: 15px;
                right: 70px;
                width: 45px;
                height: 45px;
            }

            .notification-dropdown {
                right: 10px;
                width: calc(100vw - 20px);
                max-width: 350px;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <!-- Mobile Toggle Button -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="bx bx-menu"></i>
    </button>

    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h1>
                <i class="bx bx-headphone"></i>
                ICT SERVICE DESK
            </h1>
        </div>

        <!-- Profile Section -->
        <div class="sidebar-profile">
            <div class="profile-avatar">
                <i class="bx bx-user"></i>
            </div>
            <div class="profile-info">
                <p class="profile-name"><?= esc(session()->get('name') ?? 'User Name') ?></p>
                <p class="profile-role"><?= esc(session()->get('roleDisplayName') ?? 'Employee') ?></p>
                <p class="profile-location"><?= esc(session()->get('divisionName') ?? 'N/A') ?></p>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="sidebar-menu-top">
                <ul>
                    <li>
                        <a href="<?= base_url('EmployeeDashboard') ?>" class="active">
                            <i class="bx bx-home-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('CreateTicket') ?>">
                            <i class="bx bx-plus-circle"></i>
                            <span>Create Ticket</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('ClientFeedback') ?>">
                            <i class="bx bx-comment-detail"></i>
                            <span>Client Feedback</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('KnowledgeBasedDashboard') ?>">
                            <i class="bx bx-book-open"></i>
                            <span>Knowledge Base</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('employee/cpmSubmission') ?>">
                            <i class="bx bx-check-square"></i>
                            <span>CPM Submission</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="sidebar-menu-bottom">
                <div class="profile-logout-row">
                    <a href="<?= base_url('profile') ?>" title="Profile">
                        <i class="bx bx-user"></i>
                        <span>Profile</span>
                    </a>
                    <a href="<?= base_url('googleLogout') ?>" title="Logout">
                        <i class="bx bx-log-out"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </nav>
    </aside>

    <!-- Notification Bell -->
    <div class="notification-bell" id="notificationBell">
        <i class="bx bx-bell"></i>
        <span class="notification-badge" id="notificationBadge">0</span>
    </div>

    <!-- Notification Dropdown -->
    <div class="notification-dropdown" id="notificationDropdown">
        <div class="notification-header">
            <h6>Notifications</h6>
            <a href="#" class="mark-all-read" id="markAllRead">Mark all as read</a>
        </div>
        <div class="notification-list" id="notificationList">
            <div class="notification-empty">
                <i class="bx bx-bell-off" style="font-size: 2rem; opacity: 0.3;"></i>
                <p>No notifications</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <?= $this->renderSection('content') ?>
    </main>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('js/session-manager.js') ?>"></script>
<script>
    // Sidebar Toggle for Mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('active');
        sidebarOverlay.classList.toggle('active');
    });

    sidebarOverlay.addEventListener('click', () => {
        sidebar.classList.remove('active');
        sidebarOverlay.classList.remove('active');
    });

    // Notification System
    const notificationBell = document.getElementById('notificationBell');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationBadge = document.getElementById('notificationBadge');
    const notificationList = document.getElementById('notificationList');
    const markAllReadBtn = document.getElementById('markAllRead');

    let notificationPollInterval = null;

    // Toggle notification dropdown
    notificationBell.addEventListener('click', (e) => {
        e.stopPropagation();
        notificationDropdown.classList.toggle('active');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!notificationDropdown.contains(e.target) && !notificationBell.contains(e.target)) {
            notificationDropdown.classList.remove('active');
        }
    });

    // Mark all as read
    markAllReadBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        try {
            const response = await fetch('<?= base_url('markAllNotificationsRead') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();
            if (data.success) {
                loadNotifications();
            }
        } catch (error) {
            console.error('Error marking all as read:', error);
        }
    });

    // Load notifications
    async function loadNotifications() {
        try {
            const response = await fetch('<?= base_url('getNotifications') ?>');
            const data = await response.json();

            if (data.success) {
                const notifications = data.notifications;
                const unreadCount = data.unread_count;

                // Update badge
                if (unreadCount > 0) {
                    notificationBadge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                    notificationBadge.classList.add('active');
                } else {
                    notificationBadge.classList.remove('active');
                }

                // Update notification list
                if (notifications.length === 0) {
                    notificationList.innerHTML = `
                        <div class="notification-empty">
                            <i class="bx bx-bell-off" style="font-size: 2rem; opacity: 0.3;"></i>
                            <p>No notifications</p>
                        </div>
                    `;
                } else {
                    notificationList.innerHTML = notifications.map(notif => {
                        const time = new Date(notif.created_at).toLocaleString('en-US', {
                            month: 'short',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });

                        return `
                            <div class="notification-item ${notif.is_read == 0 ? 'unread' : ''}"
                                 data-id="${notif.notification_id}"
                                 onclick="markNotificationRead(${notif.notification_id})">
                                <p>${notif.message}</p>
                                <p class="notification-time">${time}</p>
                            </div>
                        `;
                    }).join('');
                }
            }
        } catch (error) {
            console.error('Error loading notifications:', error);
        }
    }

    // Mark single notification as read
    window.markNotificationRead = async function(notificationId) {
        try {
            const response = await fetch(`<?= base_url('markNotificationRead') ?>/${notificationId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();
            if (data.success) {
                loadNotifications();
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    };

    // Start polling for notifications
    function startNotificationPolling() {
        loadNotifications(); // Load immediately
        notificationPollInterval = setInterval(loadNotifications, 5000); // Poll every 5 seconds
    }

    // Stop polling
    function stopNotificationPolling() {
        if (notificationPollInterval) {
            clearInterval(notificationPollInterval);
            notificationPollInterval = null;
        }
    }

    // Start polling when page loads
    startNotificationPolling();

    // Stop polling when page unloads
    window.addEventListener('beforeunload', stopNotificationPolling);
</script>
<?= $this->renderSection('scripts') ?>

</html>