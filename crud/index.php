<?php

session_start();
include "db.php";

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;
$message = "";

if (isset($_POST['submit'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(name, email, password) VALUES(:name, :email, :password)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    if ($stmt->execute()) {
        $_SESSION['message'] = "User added successfully";
        header("Location: index.php");
        exit;
    } else {
        $message = "Something went wrong";
    }
}

$search = "";
if (isset($_GET['search'])) $search = trim($_GET['search']);

if (!empty($search)) {
    $sql = "SELECT * FROM users WHERE name LIKE :search OR email LIKE :search ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':search', "%$search%");
} else {
    $sql = "SELECT * FROM users ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $stmt = $conn->prepare($sql);
}
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!empty($search)) {
    $countSql = "SELECT COUNT(*) as total FROM users WHERE name LIKE :search OR email LIKE :search";
    $countStmt = $conn->prepare($countSql);
    $countStmt->bindValue(':search', "%$search%");
    $countStmt->execute();
} else {
    $countSql = "SELECT COUNT(*) as total FROM users";
    $countStmt = $conn->prepare($countSql);
    $countStmt->execute();
}

$totalUsers = $countStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$totalPages = ceil($totalUsers / $limit);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management — Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #f4f6fb;
            --sidebar-bg: #0f172a;
            --sidebar-w: 240px;
            --topbar-h: 64px;
            --white: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --primary: #4f46e5;
            --primary-light: #eef2ff;
            --primary-hover: #4338ca;
            --success: #10b981;
            --success-light: #ecfdf5;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --warning: #f59e0b;
            --warning-light: #fffbeb;
            --radius: 10px;
            --radius-sm: 6px;
            --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.08);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-brand-icon {
            width: 34px; height: 34px;
            background: var(--primary);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #fff;
            font-size: 16px;
            flex-shrink: 0;
        }

        .sidebar-brand-text {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            letter-spacing: -0.01em;
            line-height: 1.2;
        }

        .sidebar-brand-sub {
            font-size: 10.5px;
            color: rgba(255,255,255,0.35);
            font-weight: 400;
            letter-spacing: 0.04em;
        }

        .sidebar-section {
            padding: 20px 12px 8px;
            flex: 1;
        }

        .sidebar-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .sidebar-nav { list-style: none; }

        .sidebar-nav li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 7px;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .sidebar-nav li a i { font-size: 17px; }

        .sidebar-nav li a:hover {
            background: rgba(255,255,255,0.07);
            color: rgba(255,255,255,0.85);
        }

        .sidebar-nav li a.active {
            background: rgba(79,70,229,0.25);
            color: #a5b4fc;
            border: 1px solid rgba(79,70,229,0.3);
        }

        .sidebar-nav li a .nav-badge {
            margin-left: auto;
            background: var(--primary);
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 100px;
            line-height: 1.6;
        }

        .sidebar-footer {
            padding: 14px 12px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .sidebar-user:hover { background: rgba(255,255,255,0.07); }

        .sidebar-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }

        .sidebar-user-name {
            font-size: 13px; font-weight: 600;
            color: rgba(255,255,255,0.8);
            line-height: 1.2;
        }
        .sidebar-user-role {
            font-size: 11px;
            color: rgba(255,255,255,0.3);
        }

        /* ── MAIN ── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            height: var(--topbar-h);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-left { display: flex; align-items: center; gap: 8px; }

        .breadcrumb-item {
            font-size: 13px;
            color: var(--text-muted);
            display: flex; align-items: center; gap: 6px;
        }
        .breadcrumb-item.active { color: var(--text); font-weight: 500; }
        .breadcrumb-sep { color: var(--text-light); font-size: 12px; }

        .topbar-right { display: flex; align-items: center; gap: 8px; }

        .topbar-icon-btn {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: transparent;
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
            font-size: 17px;
            transition: all 0.2s;
            text-decoration: none;
            position: relative;
        }
        .topbar-icon-btn:hover {
            background: var(--bg);
            border-color: #c7d2e0;
            color: var(--text);
        }

        .notif-dot {
            position: absolute; top: 7px; right: 7px;
            width: 7px; height: 7px;
            background: var(--danger);
            border-radius: 50%;
            border: 1.5px solid var(--white);
        }

        .topbar-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color 0.2s;
        }
        .topbar-avatar:hover { border-color: var(--primary); }

        /* ── PAGE CONTENT ── */
        .page-content { padding: 28px; flex: 1; }

        /* ── STAT CARDS ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px 20px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .stat-icon {
            width: 40px; height: 40px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .stat-icon.blue { background: var(--primary-light); color: var(--primary); }
        .stat-icon.green { background: var(--success-light); color: var(--success); }
        .stat-icon.amber { background: var(--warning-light); color: var(--warning); }
        .stat-icon.red { background: var(--danger-light); color: var(--danger); }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .stat-sub {
            font-size: 11.5px;
            color: var(--text-light);
            margin-top: 4px;
        }

        /* ── PANEL ── */
        .panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .panel-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .panel-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .panel-title i { font-size: 18px; color: var(--primary); }

        .panel-title-sub {
            font-size: 12.5px;
            color: var(--text-muted);
            font-weight: 400;
            margin-top: 2px;
        }

        .panel-actions { display: flex; align-items: center; gap: 10px; }

        /* ── SEARCH BAR ── */
        .search-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-wrap i {
            position: absolute;
            left: 12px;
            font-size: 16px;
            color: var(--text-light);
            pointer-events: none;
        }

        .search-input {
            padding: 8px 12px 8px 36px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: var(--bg);
            outline: none;
            width: 240px;
            transition: all 0.2s;
        }

        .search-input:focus {
            border-color: var(--primary);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
            width: 280px;
        }

        /* ── BUTTONS ── */
        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 18px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .btn-primary-custom:hover {
            background: var(--primary-hover);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
            transform: translateY(-1px);
        }
        .btn-primary-custom i { font-size: 16px; }

        .btn-ghost-custom {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .btn-ghost-custom:hover {
            background: var(--bg);
            color: var(--text);
            border-color: #c7d2e0;
        }
        .btn-ghost-custom i { font-size: 15px; }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .data-table thead th {
            padding: 11px 18px;
            text-align: left;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--text-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .data-table thead th:first-child { padding-left: 22px; border-radius: 0; }
        .data-table thead th:last-child { padding-right: 22px; text-align: right; }

        .data-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody tr:last-child { border-bottom: none; }

        .data-table tbody td {
            padding: 14px 18px;
            color: var(--text);
            vertical-align: middle;
        }
        .data-table tbody td:first-child { padding-left: 22px; }
        .data-table tbody td:last-child { padding-right: 22px; }

        .td-id {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            font-family: 'Inter', monospace;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-initials {
            width: 34px; height: 34px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700;
            flex-shrink: 0;
            letter-spacing: 0.02em;
        }

        .user-name { font-weight: 500; font-size: 13.5px; }
        .user-username { font-size: 11.5px; color: var(--text-muted); }

        .email-cell {
            display: flex; align-items: center; gap: 6px;
            color: var(--text-muted); font-size: 13px;
        }
        .email-cell i { font-size: 14px; color: var(--text-light); }

        .status-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px;
            border-radius: 100px;
            font-size: 11.5px; font-weight: 600;
        }
        .status-badge.active { background: var(--success-light); color: #065f46; }
        .status-badge .badge-dot {
            width: 5px; height: 5px; border-radius: 50%; background: currentColor;
        }

        .action-cell {
            display: flex; align-items: center; justify-content: flex-end; gap: 6px;
        }

        .act-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12.5px; font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer; text-decoration: none;
            transition: all 0.18s; border: 1px solid transparent;
            white-space: nowrap;
        }
        .act-btn i { font-size: 14px; }
        .act-btn.edit {
            background: #fffbeb; color: #92400e;
            border-color: #fcd34d;
        }
        .act-btn.edit:hover { background: #fef3c7; color: #78350f; border-color: #f59e0b; }

        .act-btn.delete {
            background: var(--danger-light); color: #991b1b;
            border-color: #fca5a5;
        }
        .act-btn.delete:hover { background: #fee2e2; color: #7f1d1d; border-color: var(--danger); }

        .empty-state {
            text-align: center; padding: 60px 20px;
        }
        .empty-state i { font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 12px; }
        .empty-state p { color: var(--text-muted); font-size: 14px; }

        /* ── PANEL FOOTER / PAGINATION ── */
        .panel-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            background: #fafbfc;
            border-radius: 0 0 var(--radius) var(--radius);
        }

        .pagination-info {
            font-size: 13px; color: var(--text-muted);
        }
        .pagination-info span { font-weight: 600; color: var(--text); }

        .pg-list {
            display: flex; align-items: center; gap: 4px;
            list-style: none;
        }

        .pg-list li a, .pg-list li span {
            display: flex; align-items: center; justify-content: center;
            width: 34px; height: 34px;
            border-radius: 7px;
            font-size: 13px; font-weight: 500;
            text-decoration: none;
            transition: all 0.18s;
            border: 1px solid transparent;
            color: var(--text-muted);
        }

        .pg-list li a:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: #c7d2fe;
        }

        .pg-list li.active a, .pg-list li.active span {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            font-weight: 600;
        }

        /* ── ALERT ── */
        .alert-custom {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 18px;
            border-radius: var(--radius-sm);
            font-size: 13.5px; font-weight: 500;
            margin-bottom: 20px;
            border: 1px solid;
        }
        .alert-custom.success {
            background: var(--success-light);
            color: #065f46;
            border-color: #6ee7b7;
        }
        .alert-custom i { font-size: 18px; }

        .avatar-colors { --c1:#ede9fe;--c2:#6d28d9; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="ti ti-shield-check" aria-hidden="true"></i>
        </div>
        <div>
            <div class="sidebar-brand-text">AdminPanel</div>
            <div class="sidebar-brand-sub">v2.0 — Management Suite</div>
        </div>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-label">Main</div>
        <ul class="sidebar-nav">
            <li>
                <a href="#" class="active">
                    <i class="ti ti-users" aria-hidden="true"></i>
                    Users
                    <span class="nav-badge"><?= $totalUsers ?></span>
                </a>
            </li>
            <li><a href="#"><i class="ti ti-layout-dashboard" aria-hidden="true"></i> Dashboard</a></li>
            <li><a href="#"><i class="ti ti-chart-bar" aria-hidden="true"></i> Analytics</a></li>
            <li><a href="#"><i class="ti ti-lock" aria-hidden="true"></i> Roles</a></li>
        </ul>

        <div class="sidebar-label" style="margin-top:20px;">System</div>
        <ul class="sidebar-nav">
            <li><a href="#"><i class="ti ti-settings" aria-hidden="true"></i> Settings</a></li>
            <li><a href="#"><i class="ti ti-file-text" aria-hidden="true"></i> Logs</a></li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">AD</div>
            <div>
                <div class="sidebar-user-name">Admin</div>
                <div class="sidebar-user-role">Super Administrator</div>
            </div>
            <i class="ti ti-chevron-right" style="margin-left:auto;font-size:14px;color:rgba(255,255,255,0.25);" aria-hidden="true"></i>
        </div>
    </div>
</aside>

<!-- MAIN -->
<div class="main-wrap">

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <span class="breadcrumb-item">
                <i class="ti ti-home" style="font-size:15px;" aria-hidden="true"></i>
                Home
            </span>
            <span class="breadcrumb-sep">/</span>
            <span class="breadcrumb-item active">Users</span>
        </div>
        <div class="topbar-right">
            <a href="#" class="topbar-icon-btn" aria-label="Search">
                <i class="ti ti-search" aria-hidden="true"></i>
            </a>
            <a href="#" class="topbar-icon-btn" aria-label="Notifications">
                <i class="ti ti-bell" aria-hidden="true"></i>
                <span class="notif-dot"></span>
            </a>
            <div class="topbar-avatar" title="Admin profile">AD</div>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="page-content">

        <!-- ALERT -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert-custom success">
                <i class="ti ti-circle-check" aria-hidden="true"></i>
                <?= $_SESSION['message']; ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <!-- STAT CARDS -->
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="ti ti-users" aria-hidden="true"></i></div>
                <div>
                    <div class="stat-label">Total users</div>
                    <div class="stat-value"><?= $totalUsers ?></div>
                    <div class="stat-sub">Registered accounts</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="ti ti-user-check" aria-hidden="true"></i></div>
                <div>
                    <div class="stat-label">Showing now</div>
                    <div class="stat-value"><?= count($users) ?></div>
                    <div class="stat-sub">Page <?= $page ?> of <?= max(1, $totalPages) ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber"><i class="ti ti-layout-list" aria-hidden="true"></i></div>
                <div>
                    <div class="stat-label">Per page</div>
                    <div class="stat-value"><?= $limit ?></div>
                    <div class="stat-sub">Rows per view</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="ti ti-search" aria-hidden="true"></i></div>
                <div>
                    <div class="stat-label">Search</div>
                    <div class="stat-value"><?= !empty($search) ? 'On' : 'Off' ?></div>
                    <div class="stat-sub"><?= !empty($search) ? '"'.htmlspecialchars($search).'"' : 'No filter active' ?></div>
                </div>
            </div>
        </div>

        <!-- MAIN PANEL -->
        <div class="panel">
            <div class="panel-header">
                <div>
                    <div class="panel-title">
                        <i class="ti ti-users" aria-hidden="true"></i>
                        User management
                    </div>
                    <div class="panel-title-sub">Manage, search and control all registered users</div>
                </div>
                <div class="panel-actions">
                    <!-- SEARCH FORM -->
                    <form method="GET" style="display:flex;align-items:center;gap:8px;">
                        <div class="search-wrap">
                            <i class="ti ti-search" aria-hidden="true"></i>
                            <input type="text"
                                   name="search"
                                   class="search-input"
                                   placeholder="Search name or email..."
                                   value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <button type="submit" class="btn-primary-custom">
                            <i class="ti ti-search" aria-hidden="true"></i> Search
                        </button>
                        <?php if (!empty($search)): ?>
                            <a href="index.php" class="btn-ghost-custom">
                                <i class="ti ti-x" aria-hidden="true"></i> Clear
                            </a>
                        <?php endif; ?>
                    </form>

                    <a href="create.php" class="btn-primary-custom">
                        <i class="ti ti-plus" aria-hidden="true"></i> Add user
                    </a>
                </div>
            </div>

            <!-- TABLE -->
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $avatarPalette = [
                        ['#ede9fe','#6d28d9'],['#ecfdf5','#065f46'],
                        ['#fff7ed','#9a3412'],['#eff6ff','#1e40af'],
                        ['#fdf2f8','#9d174d'],['#f0fdf4','#166534'],
                    ];
                    ?>
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $i => $user):
                            $palette = $avatarPalette[$i % count($avatarPalette)];
                            $initials = strtoupper(substr($user['name'], 0, 1));
                            if (strpos($user['name'], ' ') !== false) {
                                $parts = explode(' ', $user['name']);
                                $initials = strtoupper(substr($parts[0],0,1).substr(end($parts),0,1));
                            }
                        ?>
                        <tr>
                            <td class="td-id">#<?= str_pad($user['id'], 4, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-initials"
                                         style="background:<?= $palette[0] ?>;color:<?= $palette[1] ?>">
                                        <?= $initials ?>
                                    </div>
                                    <div>
                                        <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
                                        <div class="user-username">@<?= strtolower(str_replace(' ','', $user['name'])) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="email-cell">
                                    <i class="ti ti-mail" aria-hidden="true"></i>
                                    <?= htmlspecialchars($user['email']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge active">
                                    <span class="badge-dot"></span> Active
                                </span>
                            </td>
                            <td>
                                <div class="action-cell">
                                    <a href="edit.php?id=<?= $user['id'] ?>" class="act-btn edit">
                                        <i class="ti ti-edit" aria-hidden="true"></i> Edit
                                    </a>
                                    <form action="delete.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                        <button type="submit" class="act-btn delete"
                                                onclick="return confirm('Delete <?= htmlspecialchars($user['name']) ?>? This cannot be undone.')">
                                            <i class="ti ti-trash" aria-hidden="true"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="ti ti-users-minus" aria-hidden="true"></i>
                                    <p><?= !empty($search) ? 'No users match "'.htmlspecialchars($search).'"' : 'No users found. Add one to get started.' ?></p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- FOOTER / PAGINATION -->
            <div class="panel-footer">
                <div class="pagination-info">
                    Showing
                    <span><?= $offset + 1 ?>–<?= min($offset + $limit, $totalUsers) ?></span>
                    of <span><?= $totalUsers ?></span> users
                </div>
                <nav aria-label="Pagination">
                    <ul class="pg-list">
                        <?php if ($page > 1): ?>
                            <li>
                                <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>" aria-label="Previous">
                                    <i class="ti ti-chevron-left" style="font-size:15px;" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="<?= ($page == $i) ? 'active' : '' ?>">
                                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li>
                                <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>" aria-label="Next">
                                    <i class="ti ti-chevron-right" style="font-size:15px;" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>