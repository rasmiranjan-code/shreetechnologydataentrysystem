<?php
// ============================================================
//  config/layout.php  —  Shared header/sidebar/footer partials
// ============================================================

function renderHead($title = 'Shree Technology') {
    $base = BASE_URL;
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>{$title} — Shree Technology</title>
<link rel="stylesheet" href="{$base}/assets/css/style.css"/>
</head>
<body>
HTML;
}

function renderTopbar() {
    $user   = currentUser();
    $name   = e($user['name']);
    $role   = e($user['role']);
    $initials = strtoupper(substr($user['name'], 0, 1) . (strpos($user['name'], ' ') !== false ? substr($user['name'], strpos($user['name'],' ')+1, 1) : ''));
    $base   = BASE_URL;
    echo <<<HTML
<div class="topbar">
  <div class="d-flex align-center gap-2">
    <button onclick="toggleSidebar()" style="border:none;background:none;cursor:pointer;font-size:20px;color:#555;padding:4px 8px;">&#9776;</button>
    <div class="topbar-logo">SHREE<span>TECHNOLOGY</span></div>
  </div>
  <div class="topbar-right">
    <div class="topbar-user">
      <div class="topbar-avatar">{$initials}</div>
      <span class="topbar-user-name">{$name}</span>
      <span class="topbar-role-badge role-{$role}">{$role}</span>
    </div>
    <a href="{$base}/logout.php" class="btn btn-light btn-sm">&#x2192; Logout</a>
  </div>
</div>
HTML;
}

function renderSidebar() {
    $user = currentUser();
    $role = $user['role'];
    $base = BASE_URL;

    // Detect active page
    $current = basename($_SERVER['PHP_SELF']);

    echo '<div class="sidebar" id="sidebar">';

    if ($role === 'admin') {
        echo <<<HTML
        <div class="sidebar-section-label">Main</div>
        <a class="nav-item {$GLOBALS['_active']('dashboard.php','admin')}" href="{$base}/admin/dashboard.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> Dashboard
        </a>
        <div class="sidebar-section-label">Management</div>
        <a class="nav-item {$GLOBALS['_active']('users.php','admin')}" href="{$base}/admin/users.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg> Users
        </a>
        <a class="nav-item {$GLOBALS['_active']('applications.php','admin')}" href="{$base}/admin/applications.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg> Applications
        </a>
        <a class="nav-item {$GLOBALS['_active']('clients.php','admin')}" href="{$base}/admin/clients.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z"/></svg> Clients
        </a>
        <a class="nav-item {$GLOBALS['_active']('import.php','admin')}" href="{$base}/admin/import.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg> Import Apps
        </a>
HTML;
    } elseif ($role === 'employee') {
        echo <<<HTML
        <div class="sidebar-section-label">Main</div>
        <a class="nav-item {$GLOBALS['_active']('dashboard.php','employee')}" href="{$base}/employee/dashboard.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> Dashboard
        </a>
        <div class="sidebar-section-label">Work</div>
        <a class="nav-item {$GLOBALS['_active']('application.php','employee')}" href="{$base}/employee/application.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"/></svg> Create Order
        </a>
        <a class="nav-item {$GLOBALS['_active']('my_applications.php','employee')}" href="{$base}/employee/my_applications.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg> All Orders
        </a>
HTML;
    } elseif ($role === 'client') {
        echo <<<HTML
        <div class="sidebar-section-label">Main</div>
        <a class="nav-item {$GLOBALS['_active']('dashboard.php','client')}" href="{$base}/client/dashboard.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> Dashboard
        </a>
        <a class="nav-item {$GLOBALS['_active']('my_data.php','client')}" href="{$base}/client/my_data.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg> My Applications
        </a>
HTML;
    }

    echo <<<HTML
    <div class="sidebar-section-label">Account</div>
    <a class="nav-item" href="{$base}/logout.php">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg> Log Off
    </a>
  </div>
HTML;
}

// Helper: active class
$GLOBALS['_active'] = function($page, $folder) {
    $current = basename($_SERVER['PHP_SELF']);
    $dir = basename(dirname($_SERVER['PHP_SELF']));
    return ($current === $page && $dir === $folder) ? 'active' : '';
};

function renderFooter() {
    echo '<footer class="app-footer">
        &copy; ' . date('Y') . ' Shree Technology. All Rights Reserved. Brought to you by Shree Technologies Pvt. Ltd.
        <a href="#">Privacy Policy</a> <a href="#">Terms of Use</a>
    </footer>';
}

function renderScripts() {
    $base = BASE_URL;
    echo '<script src="' . $base . '/assets/js/main.js"></script>' . "\n";
    echo '</body></html>';
}
