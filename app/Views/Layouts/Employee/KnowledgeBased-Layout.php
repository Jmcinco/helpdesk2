<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HELPDESK SYSTEM - Knowledge Base</title>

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

        /* Knowledge Base Specific Styles - Clean Version */
        .kb-header-clean {
            background: #ffffff;
            padding: 3rem 0 2rem 0;
            margin: -2rem -2rem 2rem -2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .kb-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .kb-subtitle {
            font-size: 1rem;
            color: #718096;
            margin-bottom: 0;
        }

        /* Category Navigation Styles */
        .category-nav-container {
            background: #ffffff;
            border-bottom: 2px solid #e2e8f0;
            margin: 0 -2rem;
            padding: 0 2rem;
        }

        .category-nav {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 0;
        }

        .category-nav-loading {
            padding: 1rem 1.5rem;
            color: #718096;
            display: flex;
            align-items: center;
        }

        .category-nav-item {
            position: relative;
        }

        .category-nav-link {
            display: block;
            padding: 1rem 1.5rem;
            color: #4a5568;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
        }

        .category-nav-link:hover {
            color: #1a202c;
            background: #f7fafc;
        }

        .category-nav-item.active .category-nav-link {
            color: #1a202c;
            border-bottom-color: #1a202c;
            font-weight: 600;
        }

        /* Articles Accordion Container */
        .articles-accordion-container {
            background: #ffffff;
            min-height: 300px;
        }

        .accordion-item-clean {
            border: 1px solid #e2e8f0;
            border-radius: 0;
            margin-bottom: 0;
            border-bottom: none;
        }

        .accordion-item-clean:first-child {
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }

        .accordion-item-clean:last-child {
            border-bottom: 1px solid #e2e8f0;
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
        }

        .accordion-header-clean {
            margin-bottom: 0;
        }

        .accordion-button-clean {
            width: 100%;
            padding: 1.25rem 1.5rem;
            background: #ffffff;
            border: none;
            text-align: left;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            color: #2d3748;
        }

        /* Remove Bootstrap's default accordion arrow */
        .accordion-button-clean::after {
            display: none;
        }

        .accordion-button-clean:hover {
            background: #f7fafc;
        }

        .accordion-button-clean:focus {
            outline: none;
            box-shadow: none;
        }

        .accordion-button-clean.collapsed .accordion-icon-clean {
            transform: rotate(0deg);
        }

        .accordion-button-clean:not(.collapsed) .accordion-icon-clean {
            transform: rotate(180deg);
        }

        .accordion-button-clean:not(.collapsed) {
            background: #ffffff;
            color: #1a202c;
        }

        .article-header-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .article-question {
            font-size: 1rem;
            font-weight: 500;
            color: #2d3748;
            line-height: 1.5;
        }

        .article-meta-small {
            font-size: 0.75rem;
            color: #a0aec0;
        }

        .article-meta-small i {
            font-size: 0.875rem;
        }

        .accordion-icon-clean {
            font-size: 1.25rem;
            color: #a0aec0;
            transition: transform 0.2s ease;
            margin-left: 1rem;
        }

        .accordion-collapse {
            border-top: 1px solid #e2e8f0;
        }

        .accordion-body-clean {
            padding: 2rem 1.5rem;
            background: #f7fafc;
        }

        .article-content-full {
            color: #2d3748;
            line-height: 1.8;
            font-size: 0.95rem;
        }

        .article-content-full h1,
        .article-content-full h2,
        .article-content-full h3,
        .article-content-full h4,
        .article-content-full h5,
        .article-content-full h6 {
            color: #1a202c;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .article-content-full p {
            margin-bottom: 1rem;
        }

        .article-content-full ul,
        .article-content-full ol {
            margin-bottom: 1rem;
            padding-left: 1.5rem;
        }

        .article-content-full li {
            margin-bottom: 0.5rem;
        }

        .article-content-full code {
            background: #edf2f7;
            padding: 0.2rem 0.4rem;
            border-radius: 3px;
            font-size: 0.875rem;
            color: #e53e3e;
        }

        .article-content-full pre {
            background: #2d3748;
            color: #e2e8f0;
            padding: 1rem;
            border-radius: 5px;
            overflow-x: auto;
            margin-bottom: 1rem;
        }

        .article-content-full pre code {
            background: transparent;
            color: inherit;
            padding: 0;
        }

        .article-content-full img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin: 1rem 0;
        }

        .article-content-full blockquote {
            border-left: 4px solid #e2e8f0;
            padding-left: 1rem;
            margin: 1rem 0;
            color: #718096;
            font-style: italic;
        }



        .badge-new {
            background: #10b981;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-popular {
            background: #f59e0b;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Chatbot Styles */
        .chatbot-container {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1001;
        }

        .chatbot-toggle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--bg-white);
            color: var(--text-primary);
            border: 2px solid var(--gray-border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .chatbot-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
            background: var(--gray-light);
        }

        .chatbot-toggle .badge-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .chatbot-window {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 380px;
            height: 550px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }

        .chatbot-window.active {
            display: flex;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chatbot-header {
            background: var(--bg-white);
            color: var(--text-primary);
            padding: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid var(--gray-border);
        }

        .chatbot-header-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .chatbot-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gray-light);
            border: 2px solid var(--gray-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
            font-size: 1.5rem;
        }

        .chatbot-status {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .chatbot-close {
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.3s ease;
        }

        .chatbot-close:hover {
            background: var(--gray-light);
        }

        .chatbot-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1.25rem;
            background: #f8f9fa;
        }

        .chat-message {
            margin-bottom: 1rem;
            display: flex;
            gap: 0.75rem;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chat-message.bot {
            flex-direction: row;
        }

        .chat-message.user {
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }

        .message-avatar.bot {
            background: var(--gray-light);
            border: 2px solid var(--gray-border);
            color: var(--text-primary);
        }

        .message-avatar.user {
            background: var(--bg-white);
            border: 2px solid var(--gray-border);
            color: var(--text-primary);
        }

        .message-content {
            max-width: 70%;
        }

        .message-bubble {
            padding: 0.75rem 1rem;
            border-radius: 15px;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .chat-message.bot .message-bubble {
            background: var(--bg-white);
            color: var(--text-primary);
            border: 1px solid var(--gray-border);
            border-bottom-left-radius: 5px;
        }

        .chat-message.user .message-bubble {
            background: var(--bg-white);
            color: var(--text-primary);
            border: 1px solid var(--gray-border);
            border-bottom-right-radius: 5px;
        }

        .message-time {
            font-size: 0.7rem;
            color: #6c757d;
            margin-top: 0.25rem;
            padding: 0 0.5rem;
        }

        .chat-message.user .message-time {
            text-align: right;
        }

        .typing-indicator {
            display: flex;
            gap: 0.25rem;
            padding: 0.75rem 1rem;
            background: white;
            border-radius: 15px;
            width: fit-content;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #6c757d;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
            }
            30% {
                transform: translateY(-10px);
            }
        }

        .chatbot-input-area {
            padding: 1rem;
            background: white;
            border-top: 1px solid #e5e7eb;
        }

        .chatbot-quick-replies {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
        }

        .quick-reply-btn {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            border: 1px solid var(--gray-border);
            background: var(--bg-white);
            color: var(--text-primary);
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-reply-btn:hover {
            background: var(--gray-light);
            border-color: var(--text-primary);
        }

        .chatbot-input-wrapper {
            display: flex;
            gap: 0.5rem;
        }

        .chatbot-input {
            flex: 1;
            border: 1px solid #e5e7eb;
            border-radius: 25px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .chatbot-input:focus {
            border-color: var(--text-primary);
        }

        .chatbot-send {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--bg-white);
            color: var(--text-primary);
            border: 2px solid var(--gray-border);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .chatbot-send:hover {
            transform: scale(1.1);
            background: var(--gray-light);
            border-color: var(--text-primary);
        }

        .chatbot-send:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .chatbot-end-btn {
            background: var(--bg-white);
            color: var(--text-primary);
            border: 1px solid var(--gray-border);
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .chatbot-end-btn:hover {
            background: var(--gray-light);
            border-color: var(--text-primary);
        }

        .chatbot-end-btn i {
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .chatbot-window {
                width: calc(100vw - 20px);
                height: calc(100vh - 120px);
                right: 10px;
                bottom: 90px;
            }

            .chatbot-container {
                right: 15px;
                bottom: 15px;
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
                HELPDESK SYSTEM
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
                        <a href="<?= base_url('ClientFeedback') ?>">
                            <i class="bx bx-comment-detail"></i>
                            <span>Client Feedback</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('KnowledgeBasedDashboard') ?>" class="active">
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

    <!-- Chatbot Container -->
    <div class="chatbot-container">
        <!-- Chatbot Toggle Button -->
        <button class="chatbot-toggle" id="chatbotToggle">
            <i class="bx bx-message-dots"></i>
            <span class="badge-notification" id="chatNotification" style="display: none;">1</span>
        </button>

        <!-- Chatbot Window -->
        <div class="chatbot-window" id="chatbotWindow">
            <!-- Chatbot Header -->
            <div class="chatbot-header">
                <div class="chatbot-header-info">
                    <div class="chatbot-avatar">
                        <i class="bx bx-bot"></i>
                    </div>
                    <div>
                        <h6 class="mb-0" id="chatbotHeaderName">KB Assistant</h6>
                        <div class="chatbot-status">
                            <i class="bx bxs-circle" style="font-size: 0.5rem; color: #10b981;"></i>
                            Online
                        </div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <button class="chatbot-end-btn" id="chatbotEndBtn" style="display: none;">
                        <i class="bx bx-stop-circle"></i>
                        End Chat
                    </button>
                    <button class="chatbot-close" id="chatbotClose">
                        <i class="bx bx-x"></i>
                    </button>
                </div>
            </div>

            <!-- Chatbot Messages -->
            <div class="chatbot-messages" id="chatbotMessages">
                <!-- Welcome Message -->
                <div class="chat-message bot">
                    <div class="message-avatar bot">
                        <i class="bx bx-bot"></i>
                    </div>
                    <div class="message-content">
                        <div class="message-bubble">
                            👋 Hi! Welcome to Live Technical Support. Click below or type your message to connect with our support team (NMT, SDT, DMT).
                        </div>
                        <div class="message-time">Just now</div>
                    </div>
                </div>
            </div>

            <!-- Chatbot Input Area -->
            <div class="chatbot-input-area">
                <!-- Quick Replies -->
                <div class="chatbot-quick-replies" id="quickReplies">
                    <button class="quick-reply-btn" data-message="How do I create a ticket?">
                        Create Ticket
                    </button>
                    <button class="quick-reply-btn" data-message="How do I track my ticket?">
                        Track Ticket
                    </button>
                    <button class="quick-reply-btn" data-message="Reset password">
                        Reset Password
                    </button>
                </div>

                <!-- Input Wrapper -->
                <div class="chatbot-input-wrapper">
                    <input
                        type="text"
                        class="chatbot-input"
                        id="chatbotInput"
                        placeholder="Type your message..."
                        autocomplete="off"
                    >
                    <button class="chatbot-send" id="chatbotSend">
                        <i class="bx bx-send"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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

    // Live Chat Functionality
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotSend = document.getElementById('chatbotSend');
    const quickReplies = document.querySelectorAll('.quick-reply-btn');
    const chatNotification = document.getElementById('chatNotification');

    let currentSessionId = null;
    let pollInterval = null;
    let lastMessageTime = null;
    let unreadCount = 0;

    // Toggle chatbot window
    chatbotToggle.addEventListener('click', async () => {
        chatbotWindow.classList.toggle('active');
        chatNotification.style.display = 'none';

        // Reset unread count when opening
        if (chatbotWindow.classList.contains('active')) {
            unreadCount = 0;
            chatbotInput.focus();
            // Start or resume session
            if (!currentSessionId) {
                await startChatSession();
            }
        }
    });

    chatbotClose.addEventListener('click', () => {
        chatbotWindow.classList.remove('active');
    });

    // End conversation button
    const chatbotEndBtn = document.getElementById('chatbotEndBtn');
    chatbotEndBtn.addEventListener('click', async () => {
        if (!currentSessionId) return;

        if (confirm('Are you sure you want to end this conversation?')) {
            try {
                const response = await fetch('<?= base_url('chat/close') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        session_id: currentSessionId
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Stop polling
                    stopPolling();

                    // Clear session
                    currentSessionId = null;
                    lastMessageTime = null;
                    unreadCount = 0;

                    // Reset chatbot header to default
                    const headerName = document.getElementById('chatbotHeaderName');
                    headerName.textContent = 'KB Assistant';

                    // Hide end button
                    chatbotEndBtn.style.display = 'none';

                    // Clear messages
                    chatbotMessages.innerHTML = '';

                    // Add system message
                    addSystemMessage('Conversation ended. Thank you for contacting support!');

                    // Hide notification
                    chatNotification.style.display = 'none';
                } else {
                    alert('Failed to end conversation: ' + data.message);
                }
            } catch (error) {
                console.error('Error ending conversation:', error);
                alert('Failed to end conversation');
            }
        }
    });

    // Get current time
    function getCurrentTime() {
        const now = new Date();
        return now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
    }

    // Add message to chat
    function addMessage(message, isUser = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${isUser ? 'user' : 'bot'}`;

        messageDiv.innerHTML = `
            <div class="message-avatar ${isUser ? 'user' : 'bot'}">
                <i class="bx ${isUser ? 'bx-user' : 'bx-bot'}"></i>
            </div>
            <div class="message-content">
                <div class="message-bubble">
                    ${escapeHtml(message)}
                </div>
                <div class="message-time">${getCurrentTime()}</div>
            </div>
        `;

        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Add message from database
    function addMessageFromData(msgData, isCurrentUser) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${isCurrentUser ? 'user' : 'bot'}`;

        const time = new Date(msgData.created_at).toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit'
        });

        messageDiv.innerHTML = `
            <div class="message-avatar ${isCurrentUser ? 'user' : 'bot'}">
                <i class="bx ${isCurrentUser ? 'bx-user' : 'bx-bot'}"></i>
            </div>
            <div class="message-content">
                <div class="message-bubble">
                    ${escapeHtml(msgData.message)}
                </div>
                <div class="message-time">${time}</div>
            </div>
        `;

        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Add system message
    function addSystemMessage(message) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'chat-message bot';
        messageDiv.style.opacity = '0.7';

        messageDiv.innerHTML = `
            <div class="message-avatar bot">
                <i class="bx bx-info-circle"></i>
            </div>
            <div class="message-content">
                <div class="message-bubble">
                    ${escapeHtml(message)}
                </div>
                <div class="message-time">${getCurrentTime()}</div>
            </div>
        `;

        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Escape HTML to prevent XSS
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Show typing indicator
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'chat-message bot';
        typingDiv.id = 'typingIndicator';

        typingDiv.innerHTML = `
            <div class="message-avatar bot">
                <i class="bx bx-bot"></i>
            </div>
            <div class="message-content">
                <div class="typing-indicator">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>
        `;

        chatbotMessages.appendChild(typingDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Remove typing indicator
    function removeTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
    }

    // Start chat session
    async function startChatSession() {
        try {
            console.log('Starting chat session...');
            const response = await fetch('<?= base_url('chat/start') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({})
            });

            console.log('Start session response status:', response.status);
            const data = await response.json();
            console.log('Start session data:', data);

            if (data.success) {
                currentSessionId = data.session_id;
                // Initialize lastMessageTime to a past time to catch all messages
                lastMessageTime = '2000-01-01 00:00:00';

                console.log('Session started successfully. ID:', currentSessionId);

                // Show end conversation button
                chatbotEndBtn.style.display = 'flex';

                // Load existing messages
                await loadMessages();

                // Start polling for new messages
                startPolling();

                // Show connection status
                if (data.status === 'waiting') {
                    addSystemMessage('Connecting you to technical support...');
                } else if (data.status === 'active') {
                    addSystemMessage('Connected to technical support!');
                }
            } else {
                console.error('Failed to start session:', data.message);
                addSystemMessage('Failed to start session: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error starting chat:', error);
            addSystemMessage('Failed to connect to support: ' + error.message);
        }
    }

    // Load messages
    async function loadMessages() {
        if (!currentSessionId) {
            console.log('loadMessages: No session ID');
            return;
        }

        try {
            console.log('loadMessages: Fetching messages for session', currentSessionId);
            const response = await fetch(`<?= base_url('chat/messages') ?>/${currentSessionId}`);
            const data = await response.json();
            console.log('loadMessages: Response data:', data);

            if (data.success) {
                console.log('loadMessages: Found', data.messages.length, 'messages');

                // Update chatbot header with support staff name if session is active
                if (data.session && data.session.status === 'active' && data.session.support_firstName && data.session.support_lastName) {
                    const headerName = document.getElementById('chatbotHeaderName');
                    headerName.textContent = `${data.session.support_firstName} ${data.session.support_lastName}`;
                }

                // Clear existing messages except welcome
                const welcomeMsg = chatbotMessages.querySelector('.chat-message');
                chatbotMessages.innerHTML = '';
                if (welcomeMsg) {
                    chatbotMessages.appendChild(welcomeMsg);
                }

                // Sort messages by created_at to ensure correct order
                const sortedMessages = data.messages.sort((a, b) => {
                    return new Date(a.created_at) - new Date(b.created_at);
                });

                // Add loaded messages
                sortedMessages.forEach(msg => {
                    const isCurrentUser = msg.sender_id == <?= session()->get('user_id') ?>;
                    console.log('loadMessages: Adding message from sender', msg.sender_id, 'isCurrentUser:', isCurrentUser, 'message:', msg.message, 'created_at:', msg.created_at);
                    addMessageFromData(msg, isCurrentUser);
                });

                if (sortedMessages.length > 0) {
                    lastMessageTime = sortedMessages[sortedMessages.length - 1].created_at;
                    console.log('loadMessages: Set lastMessageTime to', lastMessageTime);
                }
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        }
    }

    // Poll for new messages
    async function pollNewMessages() {
        if (!currentSessionId || !lastMessageTime) {
            console.log('Polling skipped - Session ID:', currentSessionId, 'Last Message Time:', lastMessageTime);
            return;
        }

        try {
            console.log('Polling for new messages - Session:', currentSessionId, 'Since:', lastMessageTime);
            const response = await fetch('<?= base_url('chat/poll') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    session_id: currentSessionId,
                    since: lastMessageTime
                })
            });

            const data = await response.json();
            console.log('Poll response:', data);

            // Update chatbot header with support staff name if session is active
            if (data.session && data.session.status === 'active' && data.session.support_firstName && data.session.support_lastName) {
                const headerName = document.getElementById('chatbotHeaderName');
                headerName.textContent = `${data.session.support_firstName} ${data.session.support_lastName}`;
            }

            if (data.success && data.messages.length > 0) {
                console.log('Received', data.messages.length, 'new messages');
                data.messages.forEach(msg => {
                    const isCurrentUser = msg.sender_id == <?= session()->get('user_id') ?>;
                    console.log('Message from:', msg.sender_id, 'Current user:', <?= session()->get('user_id') ?>, 'Is current user:', isCurrentUser);
                    addMessageFromData(msg, isCurrentUser);

                    // Count unread messages from support
                    if (!isCurrentUser && !chatbotWindow.classList.contains('active')) {
                        unreadCount++;
                    }
                });

                lastMessageTime = data.messages[data.messages.length - 1].created_at;
                console.log('Updated lastMessageTime to:', lastMessageTime);

                // Show notification if window is closed
                if (!chatbotWindow.classList.contains('active') && unreadCount > 0) {
                    chatNotification.style.display = 'flex';
                    chatNotification.textContent = unreadCount;
                }
            } else {
                console.log('No new messages');
            }

            // Check session status
            if (data.session_status === 'closed') {
                stopPolling();
                addSystemMessage('Chat session has been closed.');
            }
        } catch (error) {
            console.error('Error polling messages:', error);
        }
    }

    // Start polling
    function startPolling() {
        if (pollInterval) return;
        pollInterval = setInterval(pollNewMessages, 2000); // Poll every 2 seconds
    }

    // Stop polling
    function stopPolling() {
        if (pollInterval) {
            clearInterval(pollInterval);
            pollInterval = null;
        }
    }

    // Send message to support
    async function sendMessage() {
        const message = chatbotInput.value.trim();

        console.log('Send message called:', message);

        if (message === '') {
            console.log('Empty message, returning');
            return;
        }

        // Disable send button
        chatbotSend.disabled = true;

        // Start session if not started
        if (!currentSessionId) {
            console.log('No session, starting new session...');
            await startChatSession();
            // Wait a bit for session to be created
            await new Promise(resolve => setTimeout(resolve, 500));
        }

        if (!currentSessionId) {
            console.error('Failed to create session');
            addSystemMessage('Failed to start chat session. Please try again.');
            chatbotSend.disabled = false;
            return;
        }

        console.log('Session ID:', currentSessionId);

        // Add user message immediately
        addMessage(message, true);
        chatbotInput.value = '';

        try {
            console.log('Sending message to server...');
            const response = await fetch('<?= base_url('chat/send') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    session_id: currentSessionId,
                    message: message
                })
            });

            console.log('Response status:', response.status);
            const data = await response.json();
            console.log('Server response:', data);

            if (!data.success) {
                addSystemMessage('Failed to send message: ' + (data.message || 'Unknown error'));
                console.error('Send failed:', data.message);
            }
        } catch (error) {
            console.error('Error sending message:', error);
            addSystemMessage('Failed to send message: ' + error.message);
        } finally {
            // Re-enable send button
            chatbotSend.disabled = false;
        }
    }

    // Send button click
    chatbotSend.addEventListener('click', async (e) => {
        e.preventDefault();
        await sendMessage();
    });

    // Enter key to send
    chatbotInput.addEventListener('keypress', async (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            await sendMessage();
        }
    });

    // Quick reply buttons
    quickReplies.forEach(btn => {
        btn.addEventListener('click', async () => {
            const message = btn.getAttribute('data-message');
            chatbotInput.value = message;

            // Start session if not started
            if (!currentSessionId) {
                await startChatSession();
            }

            sendMessage();
        });
    });

    // Check for active session on page load
    async function checkActiveSession() {
        try {
            const response = await fetch('<?= base_url('chat/active') ?>');
            const data = await response.json();

            if (data.success && data.session) {
                currentSessionId = data.session.session_id;

                // Show end conversation button
                chatbotEndBtn.style.display = 'flex';

                // Load existing messages to get the last message time
                const messagesResponse = await fetch(`<?= base_url('chat/messages') ?>/${currentSessionId}`);
                const messagesData = await messagesResponse.json();

                if (messagesData.success && messagesData.messages.length > 0) {
                    lastMessageTime = messagesData.messages[messagesData.messages.length - 1].created_at;
                } else {
                    lastMessageTime = '2000-01-01 00:00:00';
                }

                // Start polling for new messages
                startPolling();

                // Show notification badge
                chatNotification.style.display = 'flex';
                chatNotification.textContent = '!';
            }
        } catch (error) {
            console.error('Error checking active session:', error);
        }
    }

    // Check for active session on load
    checkActiveSession();

    // Clean up on page unload
    window.addEventListener('beforeunload', () => {
        stopPolling();
    });
</script>
<?= $this->renderSection('scripts') ?>

</html>