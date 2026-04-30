<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SERVICE DESK SYSTEM - Client Feedback</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
    /* Feedback Form Modal Styles */
    #feedbackModal .modal-body {
      max-height: 70vh;
      overflow-y: auto;
    }

    #feedbackModal .header-title {
      text-align: center;
      font-weight: bold;
      font-size: 1.25rem;
      margin-bottom: 1rem;
      color: #333;
    }

    #feedbackModal .intro-text {
      font-size: 0.9rem;
      margin-bottom: 1.5rem;
      text-align: justify;
      color: #666;
      background-color: #f8f9fa;
      padding: 1rem;
      border-radius: 0.25rem;
      border-left: 4px solid #0d6efd;
    }

    #feedbackModal .section-label {
      font-weight: 600;
      margin-right: 10px;
      color: #333;
    }

    #feedbackModal .instruction-text {
      font-weight: 600;
      font-size: 0.9rem;
      margin-top: 1.5rem;
      margin-bottom: 1rem;
      padding: 0.75rem;
      background-color: #fff3cd;
      border-left: 4px solid #ffc107;
      border-radius: 0.25rem;
    }

    #feedbackModal .table {
      font-size: 0.875rem;
    }

    #feedbackModal .table th {
      text-align: center;
      vertical-align: middle;
      padding: 0.75rem;
      background-color: #f8f9fa;
      font-weight: 600;
    }

    #feedbackModal .table td {
      padding: 0.75rem;
      vertical-align: middle;
    }

    #feedbackModal .question-col {
      width: 40%;
    }

    #feedbackModal input[type="text"] {
      border: 1px solid #ced4da;
      border-radius: 0.25rem;
      font-size: 0.9rem;
      padding: 0.375rem 0.75rem;
    }

    #feedbackModal input[type="text"]:focus {
      border-color: #86b7fe;
      outline: 0;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    #feedbackModal input[readonly] {
      background-color: #e9ecef;
      cursor: not-allowed;
    }

    #feedbackModal .form-control {
      font-size: 0.9rem;
    }

    #feedbackModal .footer-section {
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 2px solid #dee2e6;
    }

    #feedbackModal .thank-you {
      text-align: center;
      font-weight: bold;
      font-size: 1.1rem;
      margin-bottom: 1rem;
      color: #198754;
    }

    #feedbackModal .contact-info {
      text-align: center;
      font-size: 0.9rem;
      line-height: 1.6;
      color: #666;
    }

    #feedbackModal .contact-info a {
      color: #0d6efd;
      text-decoration: none;
    }

    #feedbackModal .contact-info a:hover {
      text-decoration: underline;
    }

    #feedbackModal .document-code {
      text-align: right;
      font-size: 0.85rem;
      margin-top: 1rem;
      color: #6c757d;
    }

    #feedbackModal .form-check-input {
      cursor: pointer;
    }

    #feedbackModal .form-check-label {
      cursor: pointer;
    }

    #feedbackModal .gap-3 {
      gap: 1rem !important;
    }

    #feedbackModal .section-label.d-block {
      display: block !important;
    }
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
            background: rgba(255, 255, 255, 0.1);
        }

        .profile-logout-row a:hover {
            background: rgba(255, 255, 255, 0.2);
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
                        <a href="<?= base_url('EmployeeDashboard') ?>">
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
                        <a href="<?= base_url('ClientFeedback') ?>" class="active">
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
</script>
<?= $this->renderSection('scripts') ?>

</html>