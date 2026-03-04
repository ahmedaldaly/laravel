<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Digital Dashboard - Developer Admin Panel</title>
    @php
        $user = auth()->user();
        $faviconPath = $user && $user->favicon ? asset('storage/' . $user->favicon) : null;
    @endphp
    @if($faviconPath)
        <link rel="icon" type="image/png" href="{{ $faviconPath }}">
    @else
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ccircle cx='32' cy='32' r='30' fill='%234f46e5'/%3E%3Ctext x='32' y='40' text-anchor='middle' font-size='28' fill='%23ffffff' font-family='Arial, Helvetica, Inter, sans-serif'%3EDP%3C/text%3E%3C/svg%3E">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* ============================================
           DESIGN SYSTEM - STRICT COLOR PALETTE
           ============================================ */
        :root {
            /* Brand Colors */
            --primary: #4f46e5;
            --secondary: #06b6d4;
            --success: #16a34a;
            --warning: #f59e0b;
            --danger: #dc2626;

            /* Backgrounds */
            --bg-main: #f8fafc;
            --bg-card: #ffffff;

            /* Borders */
            --border-color: #e5e7eb;

            /* Text */
            --text-primary: #111827;
            --text-muted: #6b7280;

            /* Shadows */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.08);

            /* Spacing */
            --spacing-xs: 0.5rem;
            --spacing-sm: 0.75rem;
            --spacing-md: 1rem;
            --spacing-lg: 1.5rem;
            --spacing-xl: 2rem;

            /* Border Radius */
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 20px;
        }

        /* ============================================
           RESET & BASE STYLES
           ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ============================================
           LAYOUT STRUCTURE
           ============================================ */
        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* ============================================
           SIDEBAR NAVIGATION
           ============================================ */
        .sidebar {
            width: 280px;
            background: var(--bg-card);
            border-right: 1px solid var(--border-color);
            padding: var(--spacing-xl);
            display: flex;
            flex-direction: column;
            gap: var(--spacing-xl);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
            padding-bottom: var(--spacing-lg);
            border-bottom: 1px solid var(--border-color);
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .logo-text {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--text-primary);
        }

        .nav-section {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-xs);
        }

        .nav-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            padding: var(--spacing-sm) var(--spacing-md);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
            padding: var(--spacing-md);
            border-radius: var(--radius-sm);
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .nav-item:hover {
            background: rgba(79, 70, 229, 0.05);
            color: var(--primary);
        }

        .nav-item.active {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
            font-weight: 600;
        }

        .nav-item i {
            width: 20px;
            font-size: 1.125rem;
        }

        /* ============================================
           MAIN CONTENT AREA
           ============================================ */
        .main-content {
            flex: 1;
            margin-left: 280px;
            display: flex;
            flex-direction: column;
        }

        /* ============================================
           TOP NAVBAR
           ============================================ */
        .navbar {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            padding: var(--spacing-lg) var(--spacing-xl);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-left h1 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        .navbar-left p {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: var(--spacing-lg);
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: var(--spacing-sm) var(--spacing-md) var(--spacing-sm) 2.75rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            background: var(--bg-main);
            color: var(--text-primary);
            font-size: 0.875rem;
            width: 300px;
            transition: all 0.2s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .search-box i {
            position: absolute;
            left: var(--spacing-md);
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .icon-btn {
            width: 40px;
            height: 40px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            background: var(--bg-card);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .icon-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(79, 70, 229, 0.05);
        }

        .icon-btn .badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--danger);
            color: white;
            font-size: 0.625rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 10px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* ============================================
           CONTENT AREA
           ============================================ */
        .content {
            padding: var(--spacing-xl);
        }

        /* ============================================
           STATISTICS CARDS
           ============================================ */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xl);
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: var(--spacing-lg);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: var(--spacing-md);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-icon.primary {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
        }

        .stat-icon.success {
            background: rgba(22, 163, 74, 0.1);
            color: var(--success);
        }

        .stat-icon.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .stat-icon.secondary {
            background: rgba(6, 182, 212, 0.1);
            color: var(--secondary);
        }

        .stat-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: var(--spacing-xs);
            counter-reset: num var(--num);
        }

        .stat-change {
            font-size: 0.875rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .stat-change.positive {
            color: var(--success);
        }

        .stat-change.negative {
            color: var(--danger);
        }

        /* ============================================
           CONTENT GRID
           ============================================ */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xl);
        }

        .card-full-width {
            grid-column: 1 / -1;
        }

        /* ============================================
           CARD COMPONENT
           ============================================ */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .card-header {
            padding: var(--spacing-lg);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .card-action {
            font-size: 0.875rem;
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .card-action:hover {
            color: var(--secondary);
        }

        .card-body {
            padding: var(--spacing-lg);
        }

        /* ============================================
           DATA TABLE
           ============================================ */
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .data-table thead th {
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--border-color);
        }

        .data-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .data-table tbody tr:hover {
            background: rgba(79, 70, 229, 0.02);
        }

        .data-table tbody td {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--border-color);
            font-size: 0.875rem;
        }

        .project-name {
            font-weight: 600;
            color: var(--text-primary);
        }

        .project-tech {
            color: var(--text-muted);
            font-size: 0.8125rem;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .status-badge.published {
            background: rgba(22, 163, 74, 0.1);
            color: var(--success);
        }

        .status-badge.draft {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .status-badge.archived {
            background: rgba(107, 114, 128, 0.1);
            color: var(--text-muted);
        }

        .status-badge.planning {
            background: rgba(6, 182, 212, 0.1);
            color: var(--secondary);
        }

        .status-badge.in_progress {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .status-badge.completed {
            background: rgba(22, 163, 74, 0.1);
            color: var(--success);
        }

        .status-badge.on_hold {
            background: rgba(220, 38, 38, 0.1);
            color: var(--danger);
        }

        /* ============================================
           ACTIVITY LIST
           ============================================ */
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-md);
        }

        .activity-item {
            display: flex;
            gap: var(--spacing-md);
            padding: var(--spacing-md);
            border-radius: var(--radius-sm);
            transition: background-color 0.2s ease;
        }

        .activity-item:hover {
            background: rgba(79, 70, 229, 0.02);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.875rem;
        }

        .activity-icon.primary {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
        }

        .activity-icon.success {
            background: rgba(22, 163, 74, 0.1);
            color: var(--success);
        }

        .activity-icon.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* ============================================
           CHART CONTAINER
           ============================================ */
        .chart-container {
            position: relative;
            height: 300px;
        }

        /* ============================================
           BUTTONS
           ============================================ */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--spacing-xs);
            padding: var(--spacing-sm) var(--spacing-lg);
            border-radius: var(--radius-sm);
            font-weight: 600;
            font-size: 0.875rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .btn-secondary {
            background: var(--bg-main);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: var(--bg-card);
            border-color: var(--primary);
        }

        .btn-danger {
            background: rgba(220, 38, 38, 0.1);
            color: var(--danger);
            border: 1px solid rgba(220, 38, 38, 0.2);
        }

        .btn-danger:hover {
            background: var(--danger);
            color: white;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        /* ============================================
           FORMS
           ============================================ */
        .form-group {
            margin-bottom: var(--spacing-lg);
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: var(--spacing-xs);
        }

        .form-control {
            width: 100%;
            padding: var(--spacing-sm) var(--spacing-md);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            background: var(--bg-main);
            color: var(--text-primary);
            font-size: 0.875rem;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-text {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        /* ============================================
           ANIMATIONS
           ============================================ */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes countUp {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        /* ============================================
           RESPONSIVE DESIGN
           ============================================ */
        @media (max-width: 1200px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ============================================
           GRID UTILITIES
           ============================================ */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-md);
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--spacing-md);
        }

        .grid-main-sidebar {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: var(--spacing-lg);
        }

        /* Bootstrap-like Utilities for compatibility */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 calc(var(--spacing-md) * -1);
        }

        [class*="col-"] {
            padding: 0 var(--spacing-md);
        }

        @media (min-width: 992px) {
            .col-lg-8 { width: 66.666%; }
            .col-lg-4 { width: 33.333%; }
        }

        @media (min-width: 768px) {
            .col-md-6 { width: 50%; }
            .col-md-4 { width: 33.333%; }
        }

        .d-flex { display: flex; }
        .justify-content-between { justify-content: space-between; }
        .justify-content-end { justify-content: flex-end; }
        .justify-content-center { justify-content: center; }
        .align-items-center { align-items: center; }
        .align-items-start { align-items: flex-start; }

        .flex-column { flex-direction: column; }
        .gap-2 { gap: 0.5rem; }

        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; }
        .me-2 { margin-inline-end: 0.5rem; }
        .ms-2 { margin-inline-start: 0.5rem; }
        .py-3 { padding-top: 1rem; padding-bottom: 1rem; }
        .p-3 { padding: 1rem; }

        .w-100 { width: 100%; }
        .h-100 { height: 100%; }

        .text-danger { color: var(--danger); }
        .text-success { color: var(--success); }
        .text-warning { color: var(--warning); }
        .text-primary { color: var(--primary); }
        .text-muted { color: var(--text-muted); }
        .text-center { text-align: center; }
        .text-end { text-align: end; }

        .bg-light { background-color: #f9fafb; }
        .bg-white { background-color: #ffffff; }
        .rounded { border-radius: var(--radius-sm); }
        .rounded-circle { border-radius: 50%; }
        .shadow { box-shadow: var(--shadow-md); }
        .border { border: 1px solid var(--border-color); }
        .border-bottom { border-bottom: 1px solid var(--border-color); }

        .d-none { display: none; }
        .d-inline { display: inline-block; }
        .d-block { display: block; }

        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                padding: 0;
                overflow: hidden;
            }

            .main-content {
                margin-left: 0;
            }

            .grid-2, .grid-3, .grid-main-sidebar {
                grid-template-columns: 1fr;
            }

            .row {
                flex-direction: column;
            }

            [class*="col-"] {
                width: 100%;
            }

            .navbar {
                padding: var(--spacing-md);
            }

            .search-box input {
                width: 200px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Dropdown Styles */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            left: auto;
            background-color: var(--bg-card);
            min-width: 250px;
            box-shadow: var(--shadow-lg);
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-color);
            z-index: 1000;
            overflow: hidden;
            margin-top: var(--spacing-sm);
        }

        .dropdown:hover .dropdown-content, .dropdown.active .dropdown-content {
            display: block;
        }

        /* Notification Items */
        .notification-item {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--border-color);
            display: block;
            text-decoration: none;
            color: var(--text-primary);
            transition: background-color 0.2s;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background-color: var(--bg-main);
        }

        .notification-title {
            font-weight: 600;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .notification-meta {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .dropdown-header {
            padding: var(--spacing-md);
            background-color: var(--bg-main);
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .dropdown-footer {
            padding: var(--spacing-sm);
            text-align: center;
            background-color: var(--bg-main);
            border-top: 1px solid var(--border-color);
        }

        .dropdown-footer a {
            font-size: 0.875rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="dashboard">
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">TD</div>
            <div class="logo-text">To Digital</div>
        </div>

        <nav class="nav-section">
            <div class="nav-label">الرئيسية</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>لوحة التحكم</span>
            </a>
            <a href="{{ route('admin.projects.index') }}" class="nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <i class="fas fa-folder"></i>
                <span>المشاريع</span>
            </a>
        </nav>

        <nav class="nav-section">
            <div class="nav-label">المحتوى</div>
            <a href="{{ route('admin.contacts.index') }}" class="nav-item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i>
                <span>الرسائل</span>
            </a>
        </nav>

        <nav class="nav-section" style="margin-top: auto;">
             <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-item" style="width: 100%; border: none; background: transparent; text-align: left; font-family: inherit;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Navbar -->
        <header class="navbar">
            <div class="navbar-left">
                <h1>@yield('header', 'لوحة التحكم')</h1>
                <p>@yield('subheader', 'مرحباً بك، ' . (auth()->user()->name ?? 'المستخدم'))</p>
            </div>

            <div class="navbar-right">
                @yield('navbar-actions')

                @if(View::hasSection('navbar-actions'))
                    <div style="width: 1px; height: 24px; background: var(--border-color); margin: 0 8px;"></div>
                @endif


                <!-- Notifications -->
                <div class="dropdown" id="notificationDropdown">
                    <button class="icon-btn" onclick="toggleDropdown('notificationDropdown')">
                        <i class="fas fa-bell"></i>
                        @if(isset($unreadCount) && $unreadCount > 0)
                            <span class="badge">{{ $unreadCount }}</span>
                        @endif
                    </button>
                    <div class="dropdown-content">
                        <div class="dropdown-header">
                            الإشعارات ({{ $unreadCount ?? 0 }})
                        </div>
                        @if(isset($latestNotifications))
                            @forelse($latestNotifications as $notification)
                                <a href="{{ route('admin.contacts.show', $notification->id) }}" class="notification-item">
                                    <div class="notification-title">{{ $notification->name }}</div>
                                    <div class="notification-meta">{{ Str::limit($notification->subject, 30) }}</div>
                                    <div class="notification-meta" style="margin-top: 2px;">
                                        <i class="far fa-clock"></i> {{ $notification->created_at->diffForHumans() }}
                                    </div>
                                </a>
                            @empty
                                <div class="notification-item" style="text-align: center; color: var(--text-muted);">
                                    لا توجد إشعارات جديدة
                                </div>
                            @endforelse
                        @endif
                        <div class="dropdown-footer">
                            <a href="{{ route('admin.contacts.index') }}">عرض كل الرسائل</a>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <!-- Page Content -->
        <div class="content">
            @if(session('notification'))
                @php $notification = session('notification'); @endphp
                <div class="alert animate-fade-in" style="margin-bottom: var(--spacing-lg); padding: var(--spacing-md); border-radius: var(--radius-sm); background: var(--bg-card); border: 1px solid var(--border-color); border-right: 4px solid var(--{{ $notification['type'] == 'error' ? 'danger' : ($notification['type'] == 'success' ? 'success' : ($notification['type'] == 'warning' ? 'warning' : 'primary')) }}); box-shadow: var(--shadow-sm); display: flex; align-items: flex-start; gap: var(--spacing-md);">
                    <div class="alert-icon" style="color: var(--{{ $notification['type'] == 'error' ? 'danger' : ($notification['type'] == 'success' ? 'success' : ($notification['type'] == 'warning' ? 'warning' : 'primary')) }}); font-size: 1.25rem;">
                        @if($notification['type'] == 'success') <i class="fas fa-check-circle"></i>
                        @elseif($notification['type'] == 'error') <i class="fas fa-exclamation-circle"></i>
                        @elseif($notification['type'] == 'warning') <i class="fas fa-exclamation-triangle"></i>
                        @else <i class="fas fa-info-circle"></i>
                        @endif
                    </div>
                    <div class="alert-content" style="flex: 1;">
                        @if(isset($notification['title']) && $notification['title'])
                            <h4 style="margin-bottom: 4px; font-size: 1rem; font-weight: 600;">{{ $notification['title'] }}</h4>
                        @endif
                        <p style="color: var(--text-primary); font-size: 0.95rem; margin: 0;">{{ $notification['message'] }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; color: var(--text-muted);">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert animate-fade-in" style="margin-bottom: var(--spacing-lg); padding: var(--spacing-md); border-radius: var(--radius-sm); background: var(--bg-card); border: 1px solid var(--border-color); border-right: 4px solid var(--danger); box-shadow: var(--shadow-sm); display: flex; align-items: flex-start; gap: var(--spacing-md);">
                    <div class="alert-icon" style="color: var(--danger); font-size: 1.25rem;">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="alert-content" style="flex: 1;">
                        <h4 style="margin-bottom: 4px; font-size: 1rem; font-weight: 600;">خطأ في البيانات المدخلة</h4>
                        <ul style="color: var(--text-primary); font-size: 0.95rem; margin: 0; padding-right: 1.2rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; color: var(--text-muted);">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
    <script>
        function toggleDropdown(id) {
            const dropdown = document.getElementById(id);
            const content = dropdown.querySelector('.dropdown-content');

            // Close all other dropdowns
            const allDropdowns = document.querySelectorAll('.dropdown');
            allDropdowns.forEach(d => {
                if (d.id !== id) {
                    d.classList.remove('active');
                }
            });

            dropdown.classList.toggle('active');
        }

        // Close dropdowns when clicking outside
        window.onclick = function(event) {
            if (!event.target.closest('.dropdown')) {
                const dropdowns = document.getElementsByClassName('dropdown');
                for (let i = 0; i < dropdowns.length; i++) {
                    dropdowns[i].classList.remove('active');
                }
            }
        }
    </script>
</body>
</html>
