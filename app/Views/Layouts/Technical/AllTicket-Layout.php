<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HELPDESK SYSTEM - Employee Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

        /* Dropdown Styles */
        .menu-dropdown {
            position: relative;
        }
        .menu-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
}
.menu-toggle .bx-chevron-down {
    transition: transform 0.3s ease;
    font-size: 1.25rem;
}
.menu-toggle.open .bx-chevron-down {
    transform: rotate(180deg);
}

        .dropdown-menu-custom {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: var(--gray-light);
        }

        .dropdown-menu-custom.open {
            max-height: 500px;
        }

        .dropdown-menu-custom a {
            padding-left: 3.5rem;
            font-size: 0.9rem;
        }

        .dropdown-menu-custom a:hover {
            padding-left: 4rem;
        }

        .dropdown-menu-custom a.active {
            border-left: 4px solid var(--text-primary);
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
        .notification-container {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1002;
        }

        .notification-bell {
            position: relative;
            background: var(--bg-white);
            border: 1px solid var(--gray-border);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .notification-bell:hover {
            background: var(--gray-light);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .notification-bell i {
            font-size: 1.5rem;
            color: var(--text-primary);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            border: 2px solid var(--bg-white);
        }

        .notification-badge.active {
            display: flex;
        }

        .notification-dropdown {
            position: absolute;
            top: 60px;
            right: 0;
            width: 350px;
            max-height: 500px;
            background: var(--bg-white);
            border: 1px solid var(--gray-border);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        .notification-dropdown.active {
            display: flex;
        }

        .notification-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--gray-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--gray-light);
        }

        .notification-header h3 {
            font-size: 1rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-primary);
        }

        .mark-all-read {
            font-size: 0.85rem;
            color: #0d6efd;
            cursor: pointer;
            text-decoration: none;
            transition: color 0.2s;
        }

        .mark-all-read:hover {
            color: #0a58ca;
            text-decoration: underline;
        }

        .notification-list {
            overflow-y: auto;
            max-height: 400px;
        }

        .notification-item {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--gray-border);
            cursor: pointer;
            transition: background 0.2s;
        }

        .notification-item:hover {
            background: var(--gray-light);
        }

        .notification-item.unread {
            background: #e7f3ff;
        }

        .notification-item.unread:hover {
            background: #d0e7ff;
        }

        .notification-message {
            font-size: 0.9rem;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .notification-time {
            font-size: 0.75rem;
            color: #6c757d;
        }

        .notification-empty {
            padding: 2rem;
            text-align: center;
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .notification-container {
                top: 1rem;
                right: 4rem;
            }

            .notification-dropdown {
                width: 300px;
                right: -120px;
            }

            .notification-bell {
                width: 45px;
                height: 45px;
            }

            .notification-bell i {
                font-size: 1.25rem;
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

    <!-- Notification Bell -->
    <div class="notification-container">
        <div class="notification-bell" id="notificationBell">
            <i class="bx bx-bell"></i>
            <span class="notification-badge" id="notificationBadge">0</span>
        </div>
        <div class="notification-dropdown" id="notificationDropdown">
            <div class="notification-header">
                <h3>Notifications</h3>
                <a href="#" class="mark-all-read" id="markAllRead">Mark all as read</a>
            </div>
            <div class="notification-list" id="notificationList">
                <div class="notification-empty">No notifications</div>
            </div>
        </div>
    </div>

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
                        <a href="<?= base_url('TechnicalTeamDashboard') ?>">
                            <i class="bx bx-home-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('AllTickets') ?>">
                            <i class="bx bx-list-ul"></i>
                            <span>All Tickets</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('MyTickets') ?>">
                            <i class="bx bx-file"></i>
                            <span>My Tickets</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('technical/escalatedTickets') ?>">
                            <i class="bx bx-error-circle"></i>
                            <span>Escalated Tickets</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('KnowledgeBasedCreation') ?>">
                            <i class="bx bx-book-open"></i>
                            <span>Knowledge Based Creation</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('TechnicalCreateTicket') ?>">
                            <i class="bx bx-plus-circle"></i>
                            <span>Create Ticket</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('ICTAssetsCreation') ?>">
                            <i class="bx bx-desktop"></i>
                            <span>ICT Assets</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('technical/clientFeedback') ?>">
                            <i class="bx bx-clipboard"></i>
                            <span>Client Feedback</span>
                        </a>
                    </li>
                    <li class="menu-dropdown">
                        <a class="menu-toggle" onclick="toggleMonitoringDropdown(event)">
                            <i class="bx bx-desktop"></i>
                            <span>Monitoring</span>
                            <i class="bx bx-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu-custom">
                            <li>
                                <a href="<?= base_url('DataCenterMonitoring') ?>">
                                    <i class="bx bx-server"></i>
                                    <span>Data Center Monitoring</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('FirewallMonitoring') ?>">
                                    <i class="bx bx-shield-alt-2"></i>
                                    <span>Firewall Monitoring</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('ApplicationServerMonitoring') ?>">
                                    <i class="bx bx-chip"></i>
                                    <span>Application Server Monitoring</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('NetworkServerMonitoring') ?>">
                                    <i class="bx bx-network-chart"></i>
                                    <span>Network Server Monitoring</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= base_url('NetworkSwitchMonitoring') ?>">
                                    <i class="bx bx-sitemap"></i>
                                    <span>Network Switch Monitoring</span>
                                </a>
                            </li>
                        </ul>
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

    <!-- Main Content -->
    <main class="main-content">
        <?= $this->renderSection('content') ?>
    </main>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>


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

    // Toggle notification dropdown
    notificationBell.addEventListener('click', (e) => {
        e.stopPropagation();
        notificationDropdown.classList.toggle('active');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!notificationBell.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.classList.remove('active');
        }
    });


    async function fetchNotifications() {
        try {
            const response = await fetch('<?= base_url('technical/getNotifications') ?>');
            const data = await response.json();

            if (data.success) {
                updateNotificationUI(data.notifications, data.unread_count);
            }
        } catch (error) {
            console.error('Error fetching notifications:', error);
        }
    }

    // Update notification UI
    function updateNotificationUI(notifications, unreadCount) {
        // Update badge
        if (unreadCount > 0) {
            notificationBadge.textContent = unreadCount;
            notificationBadge.classList.add('active');
        } else {
            notificationBadge.classList.remove('active');
        }

        // Update notification list
        if (notifications.length === 0) {
            notificationList.innerHTML = '<div class="notification-empty">No notifications</div>';
            return;
        }

        notificationList.innerHTML = notifications.map(notification => {
            const isUnread = notification.is_read == 0;
            const timeAgo = getTimeAgo(notification.created_at);

            return `
                <div class="notification-item ${isUnread ? 'unread' : ''}"
                     data-notification-id="${notification.notification_id}"
                     onclick="markNotificationAsRead(${notification.notification_id})">
                    <div class="notification-message">${notification.message}</div>
                    <div class="notification-time">${timeAgo}</div>
                </div>
            `;
        }).join('');
    }

    async function markNotificationAsRead(notificationId) {
        try {
            const response = await fetch(`<?= base_url('technical/markNotificationRead') ?>/${notificationId}`, {
                method: 'POST'
            });
            const data = await response.json();

            if (data.success) {
                fetchNotifications();
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    }

    // Mark all notifications as read
    markAllReadBtn.addEventListener('click', async (e) => {
        e.preventDefault();
        e.stopPropagation();

        try {
            const response = await fetch('<?= base_url('technical/markAllNotificationsRead') ?>', {
                method: 'POST'
            });
            const data = await response.json();

            if (data.success) {
                fetchNotifications();
            }
        } catch (error) {
            console.error('Error marking all notifications as read:', error);
        }
    });

    // Helper function to calculate time ago
    function getTimeAgo(timestamp) {
        const now = new Date();
        const notificationTime = new Date(timestamp);
        const diffInSeconds = Math.floor((now - notificationTime) / 1000);

        if (diffInSeconds < 60) return 'Just now';
        if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
        if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
        if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)} days ago`;
        return notificationTime.toLocaleDateString();
    }

    // Poll for notifications every 5 seconds
    fetchNotifications();
    setInterval(fetchNotifications, 5000);

    // Toggle Monitoring Dropdown
    function toggleMonitoringDropdown(event) {
        event.preventDefault();
        const toggle = event.currentTarget;
        const menu = toggle.nextElementSibling;

        toggle.classList.toggle('open');
        menu.classList.toggle('open');
    }
</script>
<?= $this->renderSection('scripts') ?>


</html>