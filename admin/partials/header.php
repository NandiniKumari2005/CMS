<?php
require_once __DIR__ . '/../auth.php';
require_admin_login();

$pageTitle = $pageTitle ?? 'Admin Panel';
$activeMenu = $activeMenu ?? '';
$adminName = trim($_SESSION['admin_name'] ?? 'Admin');
$adminInitial = strtoupper(substr($adminName, 0, 1));
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle . ' - ' . APP_NAME); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html {
            scroll-behavior: smooth;
        }

        html[data-bs-theme="light"] {
            --admin-bg: #f8f9fa;
            --admin-surface: #ffffff;
            --admin-surface-alt: #f9fafb;
            --admin-sidebar-bg: #ffffff;
            --admin-sidebar-border: #e5e5e5;
            --admin-topbar-bg: #ffffff;
            --admin-topbar-border: #e5e5e5;
            --admin-text: #1f1f1f;
            --admin-text-secondary: #737373;
            --admin-border: #e5e5e5;
            --admin-primary: #16a34a;
            --admin-primary-hover: #15803d;
            --admin-accent: #eab308;
            --admin-accent-hover: #f59e0b;
        }

        html[data-bs-theme="dark"] {
            --admin-bg: #0a0a0a;
            --admin-surface: #1a1a1a;
            --admin-surface-alt: #020617;
            --admin-sidebar-bg: #0f0f0f;
            --admin-sidebar-border: #262626;
            --admin-topbar-bg: #0f0f0f;
            --admin-topbar-border: #262626;
            --admin-text: #e5e5e5;
            --admin-text-secondary: #a3a3a3;
            --admin-border: #262626;
            --admin-primary: #22c55e;
            --admin-primary-hover: #16a34a;
            --admin-accent: #fbbf24;
            --admin-accent-hover: #fb923c;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background-color: var(--admin-bg);
            color: var(--admin-text);
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
            background-color: var(--admin-bg);
        }

        .admin-sidebar {
            width: 260px;
            flex-shrink: 0;
            background-color: var(--admin-sidebar-bg);
            border-right: 1px solid var(--admin-sidebar-border);
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        }

        html[data-bs-theme="dark"] .admin-sidebar {
            box-shadow: none;
        }

        .admin-sidebar-header {
            padding: 1.5rem 1.5rem 1.25rem;
            border-bottom: 2px solid rgba(229, 231, 235, 0.8);
        }

        html[data-bs-theme="dark"] .admin-sidebar-header {
            border-bottom-color: #262626;
        }

        .admin-logo {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .admin-logo-icon {
            width: 44px;
            height: 44px;
            border-radius: 999px;
            background-image: linear-gradient(135deg, #16a34a, #eab308);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: 0 8px 22px rgba(22, 163, 74, 0.35);
            font-size: 1.25rem;
        }

        .admin-logo-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0a3d0a;
        }

        .admin-logo-subtitle {
            font-size: 0.8rem;
            color: #6b7280;
        }

        html[data-bs-theme="dark"] .admin-logo-title {
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .admin-logo-subtitle {
            color: #9ca3af;
        }

        .admin-sidebar-nav {
            padding: 0.75rem 0.75rem 1rem;
            flex: 1 1 auto;
            overflow-y: auto;
        }

        .admin-sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.65rem 0.9rem;
            margin: 0.15rem 0.5rem;
            border-radius: 8px;
            font-size: 0.95rem;
            text-decoration: none;
            color: #404040;
            transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, border-left-width 0.2s ease;
            border-left: 4px solid transparent;
        }

        .admin-sidebar-link i {
            font-size: 1rem;
            color: #737373;
            width: 20px;
            text-align: center;
        }

        html[data-bs-theme="dark"] .admin-sidebar-link {
            color: #d4d4d4;
        }

        html[data-bs-theme="dark"] .admin-sidebar-link i {
            color: #a3a3a3;
        }

        .admin-sidebar-link:hover {
            background-color: #f0fdf4;
            color: #0a3d0a;
        }

        .admin-sidebar-link:hover i {
            color: #16a34a;
        }

        html[data-bs-theme="dark"] .admin-sidebar-link:hover {
            background-color: #1a2e1a;
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .admin-sidebar-link:hover i {
            color: #22c55e;
        }

        .admin-sidebar-link.active {
            background-color: #16a34a;
            color: #ffffff;
            border-left-color: #eab308;
            box-shadow: 0 6px 18px rgba(22, 163, 74, 0.45);
        }

        .admin-sidebar-link.active i {
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .admin-sidebar-link.active {
            background-image: linear-gradient(135deg, #16a34a, #14b8a6);
            border-left-color: #fbbf24;
        }

        .admin-sidebar-footer {
            padding: 0.75rem 0.75rem 1.25rem;
            border-top: 1px solid rgba(229, 231, 235, 0.8);
        }

        html[data-bs-theme="dark"] .admin-sidebar-footer {
            border-top-color: #262626;
        }

        .admin-sidebar-link-logout {
            color: #b91c1c;
        }

        html[data-bs-theme="dark"] .admin-sidebar-link-logout {
            color: #fca5a5;
        }

        .admin-main {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            background-color: var(--admin-bg);
        }

        .admin-topbar {
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            background-color: var(--admin-topbar-bg);
            border-bottom: 1px solid var(--admin-topbar-border);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        html[data-bs-theme="dark"] .admin-topbar {
            box-shadow: none;
        }

        .admin-topbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .admin-page-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--admin-text);
        }

        .admin-topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .admin-search {
            display: none;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 8px;
            background-color: #f5f5f5;
            border: 1px solid #e5e5e5;
        }

        .admin-search input {
            border: 0;
            outline: 0;
            background: transparent;
            font-size: 0.9rem;
            color: #1f1f1f;
        }

        .admin-search input::placeholder {
            color: #737373;
        }

        .admin-search i {
            color: #16a34a;
            font-size: 0.95rem;
        }

        html[data-bs-theme="dark"] .admin-search {
            background-color: #1a1a1a;
            border-color: #333333;
        }

        html[data-bs-theme="dark"] .admin-search input {
            color: #e5e5e5;
        }

        html[data-bs-theme="dark"] .admin-search input::placeholder {
            color: #a3a3a3;
        }

        html[data-bs-theme="dark"] .admin-search i {
            color: #22c55e;
        }

        @media (min-width: 992px) {
            .admin-search {
                display: inline-flex;
                min-width: 260px;
            }
        }

        .admin-theme-toggle {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            border: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #f5f5f5;
            cursor: pointer;
            transition: transform 0.18s ease, background-color 0.18s ease;
        }

        .admin-theme-toggle i {
            font-size: 1rem;
        }

        .admin-theme-toggle .icon-sun {
            color: #16a34a;
        }

        .admin-theme-toggle .icon-moon {
            color: #fbbf24;
        }

        html[data-bs-theme="dark"] .admin-theme-toggle {
            background-color: #262626;
        }

        .admin-theme-toggle:hover {
            transform: scale(1.05);
        }

        html[data-bs-theme="light"] .icon-sun { display: inline-block; }
        html[data-bs-theme="light"] .icon-moon { display: none; }
        html[data-bs-theme="dark"] .icon-sun { display: none; }
        html[data-bs-theme="dark"] .icon-moon { display: inline-block; }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            background-image: linear-gradient(135deg, #16a34a, #eab308);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .admin-user-name {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--admin-text);
        }

        .admin-main-content {
            padding: 1.5rem 1.5rem 2rem;
            background-color: var(--admin-bg);
        }

        @media (min-width: 992px) {
            .admin-main-content {
                padding: 2rem 2rem 2.5rem;
            }
        }

        /* Sidebar toggle for mobile */
        .admin-sidebar-toggle {
            border: 0;
            background: transparent;
            padding: 0.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.25rem;
            color: var(--admin-text);
        }

        .admin-sidebar-toggle i {
            font-size: 1.1rem;
        }

        @media (min-width: 992px) {
            .admin-sidebar-toggle {
                display: none;
            }
        }

        @media (max-width: 991.98px) {
            .admin-layout {
                flex-direction: row;
            }

            .admin-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                z-index: 1040;
            }

            body.admin-sidebar-open .admin-sidebar {
                transform: translateX(0);
            }

            body.admin-sidebar-open::after {
                content: "";
                position: fixed;
                inset: 0;
                background-color: rgba(0, 0, 0, 0.45);
                z-index: 1030;
            }
        }

        /* Cards & dashboard stat cards */
        .card {
            background-color: var(--admin-surface);
            border-radius: 12px;
            border: 1px solid var(--admin-border);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        html[data-bs-theme="dark"] .card {
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.6);
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            border-bottom-color: rgba(226, 232, 240, 0.8);
        }

        html[data-bs-theme="dark"] .card-header {
            border-bottom-color: #262626;
        }

        .admin-stat-card {
            position: relative;
            padding: 1.5rem 1.5rem 1.4rem;
            border-radius: 12px;
            background-color: var(--admin-surface);
            border: 1px solid var(--admin-border);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .admin-stat-card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            border-top: 4px solid transparent;
        }

        .admin-stat-card--students::before { border-top-color: #16a34a; }
        .admin-stat-card--faculty::before { border-top-color: #eab308; }
        .admin-stat-card--courses::before { border-top-color: #14b8a6; }
        .admin-stat-card--departments::before { border-top-color: #f97316; }

        .admin-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .admin-stat-card--students .admin-stat-icon { background-color: #ecfdf5; color: #16a34a; }
        .admin-stat-card--faculty .admin-stat-icon { background-color: #fef9c3; color: #eab308; }
        .admin-stat-card--courses .admin-stat-icon { background-color: #e0f2fe; color: #0ea5e9; }
        .admin-stat-card--departments .admin-stat-icon { background-color: #fff7ed; color: #f97316; }

        html[data-bs-theme="dark"] .admin-stat-card--students .admin-stat-icon { background-color: rgba(22, 163, 74, 0.2); color: #4ade80; }
        html[data-bs-theme="dark"] .admin-stat-card--faculty .admin-stat-icon { background-color: rgba(234, 179, 8, 0.2); color: #fde047; }
        html[data-bs-theme="dark"] .admin-stat-card--courses .admin-stat-icon { background-color: rgba(56, 189, 248, 0.2); color: #7dd3fc; }
        html[data-bs-theme="dark"] .admin-stat-card--departments .admin-stat-icon { background-color: rgba(249, 115, 22, 0.2); color: #fdba74; }

        .admin-stat-number {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--admin-text);
        }

        html[data-bs-theme="dark"] .admin-stat-number {
            color: #ffffff;
        }

        .admin-stat-label {
            font-size: 0.9rem;
            color: var(--admin-text-secondary);
        }

        .admin-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.16);
        }

        /* Tables */
        .table {
            color: var(--admin-text);
        }

        .table thead {
            background-color: #f0fdf4;
        }

        .table thead th {
            border-bottom: 2px solid #16a34a;
            font-size: 0.9rem;
            font-weight: 600;
            color: #0a3d0a;
        }

        .table tbody td {
            font-size: 0.9rem;
            border-bottom-color: #f5f5f5;
        }

        .table tbody tr:hover {
            background-color: #f0fdf4;
        }

        html[data-bs-theme="dark"] .table thead {
            background-image: linear-gradient(135deg, #0f2f0f, #1a1a1a);
        }

        html[data-bs-theme="dark"] .table thead th {
            border-bottom-color: #22c55e;
            color: #22c55e;
        }

        html[data-bs-theme="dark"] .table tbody td {
            border-bottom-color: #262626;
            color: #e5e5e5;
        }

        html[data-bs-theme="dark"] .table tbody tr:hover {
            background-color: #1a2e1a;
        }

        /* Forms */
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #0a3d0a;
        }

        html[data-bs-theme="dark"] .form-label {
            color: #ffffff;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            background-color: #f9fef9;
            border: 1px solid #dcfce7;
            color: #1a1a1a;
            font-size: 0.95rem;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff;
            border-color: #16a34a;
            box-shadow: 0 0 0 1px rgba(22, 163, 74, 0.45);
            color: #111827;
        }

        html[data-bs-theme="dark"] .form-control,
        html[data-bs-theme="dark"] .form-select {
            background-color: #0f0f0f;
            border-color: #333333;
            color: #e5e5e5;
        }

        html[data-bs-theme="dark"] .form-control:focus,
        html[data-bs-theme="dark"] .form-select:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.6);
        }

        /* Buttons */
        .btn-primary {
            background-color: #16a34a;
            border-color: #16a34a;
            border-radius: 8px;
            min-height: 40px;
            font-weight: 600;
            font-size: 0.95rem;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(22, 163, 74, 0.35);
            transform: translateY(0);
            transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }

        .btn-primary:hover {
            background-color: #15803d;
            border-color: #15803d;
            transform: translateY(-1px) scale(1.02);
            box-shadow: 0 10px 22px rgba(22, 163, 74, 0.45);
        }

        .btn-primary:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 4px 10px rgba(22, 163, 74, 0.4);
        }

        html[data-bs-theme="dark"] .btn-primary {
            background-image: linear-gradient(135deg, #16a34a, #14b8a6);
            border-color: transparent;
        }

        .btn-secondary {
            background-color: #f5f5f5;
            border-color: #d4d4d4;
            border-radius: 8px;
            color: #737373;
            font-weight: 500;
        }

        .btn-secondary:hover {
            background-color: #e5e5e5;
            border-color: #d4d4d4;
        }

        html[data-bs-theme="dark"] .btn-secondary {
            background-color: #262626;
            border-color: #404040;
            color: #e5e5e5;
        }

        .btn-success,
        .admin-btn-edit {
            background-color: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
            border-radius: 6px;
            min-height: 28px;
            font-size: 0.85rem;
        }

        .btn-success:hover,
        .admin-btn-edit:hover {
            background-color: #15803d;
            border-color: #15803d;
        }

        .btn-danger,
        .admin-btn-delete {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
            border-radius: 6px;
            min-height: 28px;
            font-size: 0.85rem;
        }

        .btn-danger:hover,
        .admin-btn-delete:hover {
            background-color: #b91c1c;
            border-color: #b91c1c;
        }

        .btn-warning,
        .admin-btn-view {
            background-color: #eab308;
            border-color: #eab308;
            color: #1a1a1a;
            border-radius: 6px;
            min-height: 28px;
            font-size: 0.85rem;
        }

        .btn-warning:hover,
        .admin-btn-view:hover {
            background-color: #facc15;
            border-color: #facc15;
        }

        html[data-bs-theme="dark"] .btn-warning,
        html[data-bs-theme="dark"] .admin-btn-view {
            color: #111827;
        }

        /* Alerts */
        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
        }

        .alert-success {
            background-color: #dcfce7;
            border-color: #16a34a;
            color: #065f46;
        }

        html[data-bs-theme="dark"] .alert-success {
            background-color: #1a2e1a;
            border-color: #22c55e;
            color: #bbf7d0;
        }

        .alert-danger {
            background-color: #fee2e2;
            border-color: #dc2626;
            color: #7f1d1d;
        }

        html[data-bs-theme="dark"] .alert-danger {
            background-color: #581c1c;
            border-color: #f87171;
            color: #fee2e2;
        }

        .alert-warning {
            background-color: #fef3c7;
            border-color: #eab308;
            color: #854d0e;
        }

        .alert-info {
            background-color: #dbeafe;
            border-color: #3b82f6;
            color: #1d4ed8;
        }

        html[data-bs-theme="dark"] .alert-info {
            background-color: #1e3a8a;
            border-color: #60a5fa;
            color: #dbeafe;
        }

        /* Modals */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            background-color: #ffffff;
        }

        .modal-header {
            background-color: #f0fdf4;
            border-bottom: 2px solid #16a34a;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #0a3d0a;
        }

        .modal-footer {
            border-top: 1px solid #e5e5e5;
        }

        html[data-bs-theme="dark"] .modal-content {
            background-color: #1a1a1a;
            border: 1px solid #333333;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.7);
        }

        html[data-bs-theme="dark"] .modal-header {
            background-image: linear-gradient(135deg, #0f2f0f, #1a1a1a);
            border-bottom-color: #22c55e;
        }

        html[data-bs-theme="dark"] .modal-title {
            color: #ffffff;
        }

        html[data-bs-theme="dark"] .modal-footer {
            border-top-color: #262626;
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-header">
            <div class="admin-logo">
                <div class="admin-logo-icon"><i class="fas fa-graduation-cap"></i></div>
                <div class="d-flex flex-column">
                    <span class="admin-logo-title">UIT Admin</span>
                    <span class="admin-logo-subtitle">Administration Panel</span>
                </div>
            </div>
        </div>
        <nav class="admin-sidebar-nav">
            <a class="admin-sidebar-link<?php echo $activeMenu === 'dashboard' ? ' active' : ''; ?>" href="index.php">
                <i class="fas fa-chart-line"></i><span>Dashboard</span>
            </a>
            <a class="admin-sidebar-link<?php echo $activeMenu === 'departments' ? ' active' : ''; ?>" href="departments.php">
                <i class="fas fa-building"></i><span>Departments</span>
            </a>
            <a class="admin-sidebar-link<?php echo $activeMenu === 'courses' ? ' active' : ''; ?>" href="courses.php">
                <i class="fas fa-book"></i><span>Courses</span>
            </a>
            <a class="admin-sidebar-link<?php echo $activeMenu === 'students' ? ' active' : ''; ?>" href="students.php">
                <i class="fas fa-user-graduate"></i><span>Students</span>
            </a>
            <a class="admin-sidebar-link<?php echo $activeMenu === 'faculty' ? ' active' : ''; ?>" href="faculty.php">
                <i class="fas fa-chalkboard-teacher"></i><span>Faculty</span>
            </a>
            <a class="admin-sidebar-link<?php echo $activeMenu === 'notices' ? ' active' : ''; ?>" href="notices.php">
                <i class="fas fa-bullhorn"></i><span>Notices</span>
            </a>
            <a class="admin-sidebar-link<?php echo $activeMenu === 'documents' ? ' active' : ''; ?>" href="documents.php">
                <i class="fas fa-folder"></i><span>Documents</span>
            </a>
            <a class="admin-sidebar-link<?php echo $activeMenu === 'reports' ? ' active' : ''; ?>" href="reports.php">
                <i class="fas fa-chart-bar"></i><span>Reports</span>
            </a>
        </nav>
        <div class="admin-sidebar-footer">
            <a class="admin-sidebar-link admin-sidebar-link-logout" href="logout.php">
                <i class="fas fa-sign-out-alt"></i><span>Logout</span>
            </a>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button class="admin-sidebar-toggle d-lg-none" type="button" id="adminSidebarToggle" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="admin-page-title"><?php echo htmlspecialchars($pageTitle); ?></div>
            </div>
            <div class="admin-topbar-right">
                <div class="admin-search">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search..." aria-label="Search">
                </div>
                <button class="admin-theme-toggle" type="button" id="themeToggle" aria-label="Toggle theme">
                    <i class="fas fa-sun icon-sun"></i>
                    <i class="fas fa-moon icon-moon"></i>
                </button>
                <div class="admin-user">
                    <div class="admin-user-avatar"><?php echo htmlspecialchars($adminInitial); ?></div>
                    <div class="admin-user-name"><?php echo htmlspecialchars($adminName); ?></div>
                </div>
            </div>
        </header>
        <main class="admin-main-content">
