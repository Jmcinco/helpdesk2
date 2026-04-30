<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HELPDESK SYSTEM - Head Dashboard</title>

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
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            color: var(--text-primary);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 0;
            font-size: 0.95rem;
        }

        .sidebar-menu a:hover {
            background: var(--gray-light);
            color: var(--text-primary);
        }

        .sidebar-menu a.active {
            background: var(--gray-light);
            color: var(--text-primary);
            font-weight: 600;
            border-left: 4px solid var(--text-primary);
        }

        .sidebar-menu a i {
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
        }

        .profile-logout-row {
            display: flex;
            gap: 0.5rem;
            padding: 0 1.25rem;
        }

        .profile-logout-row a {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem;
            background: var(--gray-light);
            color: var(--text-primary);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }

        .profile-logout-row a:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }

        .profile-logout-row a i {
            font-size: 1.125rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 2rem;
            transition: margin-left 0.3s ease;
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
            }

            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                display: none;
            }

            .sidebar-overlay.active {
                display: block;
            }
        }
    </style>
</head>

<body>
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
                <p class="profile-role"><?= esc(session()->get('roleDisplayName') ?? 'Head') ?></p>
                <p class="profile-location"><?= esc(session()->get('divisionName') ?? 'N/A') ?></p>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="sidebar-menu-top">
                <ul>
                    <li>
                        <a href="<?= base_url('HeadDashboard') ?>">
                            <i class="bx bx-home-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('head/AllTickets') ?>" class="active">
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
                        <a href="<?= base_url('EscalatedTickets') ?>">
                            <i class="bx bx-error-circle"></i>
                            <span>Escalated Tickets</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('CreateTicket') ?>">
                            <i class="bx bx-plus-circle"></i>
                            <span>Create Ticket</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('KnowledgeBasedDashboard') ?>">
                            <i class="bx bx-book-open"></i>
                            <span>Knowledge Base</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('KnowledgeBasedApproval') ?>">
                            <i class="bx bx-check-shield"></i>
                            <span>Knowledge Based Approval</span>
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

    <!-- Main Content -->
    <main class="main-content">
        <?= $this->renderSection('content') ?>
    </main>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sidebar Toggle for Mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
    }
</script>
<?= $this->renderSection('scripts') ?>

</html>

