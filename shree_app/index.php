<?php
session_start();

if (isset($_SESSION['user_id'])) {

    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($_SESSION['role'] === 'employee') {
        header("Location: employee/dashboard.php");
    } elseif ($_SESSION['role'] === 'client') {
        header("Location: client/dashboard.php");
    }

    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Shree Technology — Data Entry System</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<!-- Font Awesome for Premium Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
/* ════════════════════════════════════════════
   SHREE TECHNOLOGY — COMPLETE UI SYSTEM
   Theme: White + Purple-Pink
   ════════════════════════════════════════════ */
:root {
  --primary:#4f46e5; --sec:#6366f1;
  --grad:linear-gradient(135deg,#4f46e5,#6366f1);
  --dark-bg:#0f172a;
  --sidebar-w:248px; --topbar-h:60px;
  --white:#fff; --light:#f7f4ff; --light2:#f2f0f8;
  --border:#e4dff0; --text:#1a1a2e; --muted:#888;
  --success:#28a745; --danger:#dc3545; --warn:#f59e0b; --info:#0ea5e9;
  --radius:10px; --radius-sm:6px;
  --shadow:0 2px 16px rgba(155,48,194,.1);
  --shadow-lg:0 8px 40px rgba(0,0,0,.18);
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:var(--light2);color:var(--text);font-size:14px;line-height:1.6;}
a{color:var(--primary);text-decoration:none;}

/* ── PAGE SYSTEM ── */
.screen{display:none;}
.screen.active{display:block;}

/* ══ LOGIN ══════════════════════════════════ */
#loginScreen {
  min-height: 100vh;
  background: #f8fafc;
  background: radial-gradient(circle at 0% 0%, #0672ff 0%, transparent 50%),
              radial-gradient(circle at 100% 100%, #025eff 0%, transparent 50%);
  display: flex; align-items: center; justify-content: center; padding: 20px;
  position: relative;
  overflow: hidden;
}
#loginScreen::before {
  content: ''; position: absolute; width: 600px; height: 600px;
  background: rgba(79, 70, 229, 0.07); filter: blur(100px);
  top: -200px; right: -100px; border-radius: 50%; z-index: 0;
}
.login-card{display:flex;width:980px;max-width:100%;min-height:520px;border-radius:14px;overflow:hidden;box-shadow:var(--shadow-lg);}
.login-left{flex:1;background:#fff;padding:48px 40px;display:flex;flex-direction:column;justify-content:space-between;}
.login-tagline{color:var(--primary);font-size:20px;font-weight:700;text-align:center;margin-bottom:28px;}
.feat-row{display:flex;align-items:center;gap:14px;margin-bottom:18px;}
.feat-circle{width:40px;height:40px;min-width:40px;border-radius:8px;background:#f1f5f9;color:var(--primary);font-size:16px;font-weight:700;display:flex;align-items:center;justify-content:center;}
.feat-text{font-size:13px;font-weight:600;color:#333;line-height:1.5;}
.brand-text{text-align:center;font-size:18px;font-weight:700;color:#2d2d2d;margin-top:24px;}
.brand-text span{background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.login-right{width:420px;min-width:320px;background:var(--grad);padding:48px 40px;display:flex;flex-direction:column;justify-content:center;}
.login-title{color:#fff;font-size:26px;font-weight:700;text-align:center;letter-spacing:3px;margin-bottom:32px;}
.login-label{color:#fff;font-size:13px;font-weight:600;margin-bottom:6px;display:block;}
.login-input{width:100%;padding:12px 15px;border:none;border-radius:7px;background:#f5f5f5;font-family:'Poppins',sans-serif;font-size:13px;color:#222;margin-bottom:18px;outline:none;}
.login-input:focus{box-shadow:0 0 0 3px rgba(255,255,255,.35);}
.role-tabs{display:flex;gap:6px;margin-bottom:20px;}
.role-tab{flex:1;padding:8px;border:2px solid rgba(255,255,255,.3);border-radius:7px;background:transparent;color:rgba(255,255,255,.7);font-family:'Poppins',sans-serif;font-size:12px;font-weight:600;cursor:pointer;transition:.2s;text-align:center;}
.role-tab.active,.role-tab:hover{border-color:#fff;color:#fff;background:rgba(255,255,255,.15);}
.login-btn{width:100%;padding:12px;background:#312e81;color:#fff;border:none;border-radius:7px;font-family:'Poppins',sans-serif;font-size:14px;font-weight:700;cursor:pointer;transition:.2s;margin-top:4px;}
.login-btn:hover{background:#1e1b4b;}
.login-hint{color:rgba(255,255,255,.55);font-size:11px;text-align:center;margin-top:14px;}

/* ══ APP SHELL ═══════════════════════════════ */
#appShell{display:none;}
#appShell.active{display:block;}

/* Topbar */
.topbar{position:fixed;top:0;left:0;right:0;height:var(--topbar-h);background:#fff;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 22px;z-index:1000;box-shadow:0 2px 12px rgba(0,0,0,.06);}
.topbar-logo{font-size:20px;font-weight:700;letter-spacing:.5px;color:var(--text);}
.topbar-logo span{background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.topbar-right{display:flex;align-items:center;gap:14px;}
.user-chip{display:flex;align-items:center;gap:10px;padding:6px 14px;border-radius:40px;background:var(--light);border:1px solid var(--border);cursor:pointer;}
.user-avatar{width:32px;height:32px;border-radius:50%;background:var(--grad);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;}
.user-name{font-size:13px;font-weight:600;}
.role-badge{font-size:10px;font-weight:700;padding:2px 8px;border-radius:20px;text-transform:uppercase;}
.rb-admin{background:#ffe0ff;color:#7a0fa0;}
.rb-employee{background:#e0f0ff;color:#0a5a9b;}
.rb-client{background:#e0ffe8;color:#0a6b2d;}
.btn-logout{padding:7px 16px;border-radius:var(--radius-sm);background:var(--light);border:1px solid var(--border);color:#555;font-family:'Poppins',sans-serif;font-size:12px;font-weight:600;cursor:pointer;}
.btn-logout:hover{background:var(--border);}
.hamburger{border:none;background:none;font-size:22px;cursor:pointer;color:#555;padding:4px 8px;}

/* Sidebar */
.sidebar{position:fixed;top:var(--topbar-h);left:0;bottom:0;width:var(--sidebar-w);background:#fff;border-right:1px solid var(--border);overflow-y:auto;z-index:900;transition:transform .25s;}
.sidebar.hidden{transform:translateX(-100%);}
.sidebar-sec{font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1.2px;padding:16px 20px 4px;}
.nav-item{display:flex;align-items:center;gap:12px;padding:11px 20px;font-size:13px;font-weight:500;color:#444;border-left:3px solid transparent;cursor:pointer;transition:.15s;text-decoration:none;}
.nav-item:hover,.nav-item.active{background:#f5eeff;color:var(--primary);border-left-color:var(--primary);}
.nav-item.active{font-weight:600;}
.nav-item svg{width:18px;height:18px;flex-shrink:0;}
.nav-badge{margin-left:auto;font-size:10px;font-weight:700;background:var(--grad);color:#fff;padding:2px 8px;border-radius:20px;}

/* Main layout */
.main-wrap{margin-left:var(--sidebar-w);margin-top:var(--topbar-h);min-height:calc(100vh - var(--topbar-h));}
.page-wrap{padding:26px;}

/* Page header */
.ph{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;gap:12px;flex-wrap:wrap;}
.ph-title{font-size:21px;font-weight:700;}
.ph-sub{font-size:12px;color:var(--muted);margin-top:2px;}

/* Cards */
.card{background:#fff;border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow);overflow:hidden;}
.card-h{padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:10px;}
.card-t{font-size:15px;font-weight:700;}
.card-b{padding:20px;}

/* Stats grid */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px;}
.stat-card{background:#fff;border-radius:var(--radius);border:1px solid var(--border);padding:18px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow);transition:.2s;}
.stat-card:hover{transform:translateY(-2px);}
.stat-icon{width:48px;height:48px;border-radius:11px;background:var(--grad);display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;flex-shrink:0;}
.si-green{background:linear-gradient(135deg,#28a745,#20c997);}
.si-red{background:linear-gradient(135deg,#dc3545,#e83e8c);}
.si-orange{background:linear-gradient(135deg,#fd7e14,#ffc107);}
.si-blue{background:linear-gradient(135deg,#007bff,#17a2b8);}
.stat-val{font-size:24px;font-weight:700;line-height:1.1;}
.stat-lbl{font-size:12px;color:var(--muted);margin-top:1px;}

/* Buttons */
.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:var(--radius-sm);font-family:'Poppins',sans-serif;font-size:13px;font-weight:600;cursor:pointer;border:none;transition:.2s;text-decoration:none;white-space:nowrap;}
.btn:hover{opacity:.87;transform:translateY(-1px);}
.btn-primary{background:var(--grad);color:#fff;}
.btn-success{background:linear-gradient(135deg,#28a745,#20c997);color:#fff;}
.btn-danger{background:linear-gradient(135deg,#dc3545,#e83e8c);color:#fff;}
.btn-warn{background:linear-gradient(135deg,#fd7e14,#ffc107);color:#fff;}
.btn-info{background:linear-gradient(135deg,#007bff,#17a2b8);color:#fff;}
.btn-light{background:var(--light);color:var(--text);border:1px solid var(--border);}
.btn-sm{padding:5px 12px;font-size:12px;}
.btn-block{width:100%;justify-content:center;}

/* Form */
.form-group{margin-bottom:15px;}
.form-label{display:block;font-size:11px;font-weight:700;color:#555;text-transform:uppercase;letter-spacing:.4px;margin-bottom:5px;}
.form-control{width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-family:'Poppins',sans-serif;font-size:13px;color:var(--text);background:#fafafa;outline:none;transition:.2s;}
.form-control:focus{border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(155,48,194,.08);}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
textarea.form-control{resize:vertical;min-height:80px;}
.form-hint{font-size:11px;color:var(--muted);margin-top:3px;}

/* Table */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
thead th{background:var(--light);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);padding:11px 13px;text-align:left;border-bottom:2px solid var(--border);}
tbody td{padding:11px 13px;border-bottom:1px solid #f0f0f0;font-size:13px;vertical-align:middle;}
tbody tr:hover{background:#fdf8ff;}
tbody tr:last-child td{border-bottom:none;}

/* Badges */
.badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;}
.b-pending{background:#fff3cd;color:#856404;}
.b-draft{background:#e2e3e5;color:#383d41;}
.b-submitted{background:#cce5ff;color:#004085;}
.b-approved{background:#d4edda;color:#155724;}
.b-rejected{background:#f8d7da;color:#721c24;}
.b-admin{background:#ffe0ff;color:#7a0fa0;}
.b-employee{background:#e0f0ff;color:#0a5a9b;}
.b-client{background:#e0ffe8;color:#0a6b2d;}

/* Alerts */
.alert{padding:11px 16px;border-radius:var(--radius-sm);font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:9px;}
.alert-success{background:#d4edda;color:#155724;border:1px solid #c3e6cb;}
.alert-danger{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;}
.alert-info{background:#d1ecf1;color:#0c5460;border:1px solid #bee5eb;}
.alert-warning{background:#fff3cd;color:#856404;border:1px solid #ffeeba;}

/* Modal */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:2000;align-items:center;justify-content:center;}
.modal-bg.open{display:flex;}
.modal-box{background:#fff;border-radius:var(--radius);padding:26px;width:460px;max-width:95vw;box-shadow:var(--shadow-lg);}
.modal-title{font-size:16px;font-weight:700;margin-bottom:14px;}
.modal-foot{display:flex;gap:10px;justify-content:flex-end;margin-top:18px;}

/* PDF Viewer area */
.pdf-frame{width:100%;height:520px;border:none;border-radius:var(--radius);background:linear-gradient(135deg,#1a1a2e,#0f3460);display:flex;align-items:center;justify-content:center;flex-direction:column;color:#fff;}
.pdf-icon{font-size:64px;margin-bottom:12px;}
.pdf-link{color:#c096ff;font-size:13px;margin-top:8px;}

/* App split */
.app-split{display:grid;grid-template-columns:1.1fr 0.9fr;gap:22px;align-items:start;}

/* Footer */
.app-footer{background:var(--dark-bg);color:rgba(255,255,255,.45);font-size:12px;text-align:center;padding:12px;}
.app-footer a{color:rgba(255,255,255,.6);margin-left:12px;}

/* Performance bar */
.perf-bar-wrap{margin-bottom:10px;}
.perf-bar-label{display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px;}
.perf-bar-track{height:9px;background:#f0f0f0;border-radius:5px;overflow:hidden;}
.perf-bar-fill{height:100%;border-radius:5px;background:var(--grad);}

/* Avatar circle */
.av{width:32px;height:32px;border-radius:50%;background:var(--grad);display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;font-weight:700;}

/* Toast */
#toast{position:fixed;bottom:26px;right:26px;z-index:9999;padding:12px 20px;border-radius:10px;color:#fff;font-family:'Poppins',sans-serif;font-size:13px;font-weight:600;background:var(--grad);box-shadow:0 6px 24px rgba(0,0,0,.2);display:none;animation:fadeUp .3s ease;}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}

/* Divider */
.divider{height:1px;background:var(--border);margin:16px 0;}

/* Misc */
.text-muted{color:var(--muted);}
.fs-12{font-size:12px;}
.fw-600{font-weight:600;}
.d-flex{display:flex;}
.align-c{align-items:center;}
.gap-8{gap:8px;}
.mt-16{margin-top:16px;}
.empty{text-align:center;padding:48px 20px;color:var(--muted);}
.empty-icon{font-size:48px;margin-bottom:10px;}
code{background:#f5eeff;color:#7a0fa0;padding:2px 7px;border-radius:4px;font-size:12px;}

/* Search wrap */
.search-wrap{display:flex;align-items:center;background:var(--light);border:1px solid var(--border);border-radius:var(--radius-sm);overflow:hidden;max-width:280px;}
.search-wrap input{border:none;background:transparent;padding:7px 12px;font-family:'Poppins',sans-serif;font-size:13px;outline:none;flex:1;}
.search-wrap button{border:none;background:var(--grad);color:#fff;padding:7px 13px;cursor:pointer;font-size:13px;}

@media(max-width:860px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.open{transform:translateX(0);}
  .main-wrap{margin-left:0;}
  .app-split{grid-template-columns:1fr;}
  .form-grid{grid-template-columns:1fr;}
  .login-left{display:none;}
  .login-right{width:100%;}
}

/* Login Success Overlay & Animation */
#loginSuccessOverlay {
  display:none; position:fixed; inset:0; background:rgba(255,255,255,0.98); 
  backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
  z-index:9999; flex-direction:column; align-items:center; justify-content:center; 
  animation: fadeIn 0.4s ease forwards;
}
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>
</head>
<body>

<!-- ══════════════════════════════════════════
     LOGIN SCREEN
══════════════════════════════════════════════ -->
<div id="loginScreen" class="screen active">
  <div class="login-card">
    <div class="login-left">
      <div>
        <p class="login-tagline">Be more than just Smart.</p>
        <div class="feat-row"><div class="feat-circle">S</div><p class="feat-text">Secure and streamline all your<br>business financial operations</p></div>
        <div class="feat-row"><div class="feat-circle">H</div><p class="feat-text">Handle credit worthiness and<br>risk exposure assessment</p></div>
        <div class="feat-row"><div class="feat-circle">R</div><p class="feat-text">Recover and track non-performing<br>assets with real-time insights</p></div>
        <div class="feat-row"><div class="feat-circle">E</div><p class="feat-text">Eliminate risks from fraudulent<br>and suspicious transactions</p></div>
      </div>
      <p class="brand-text">Be <span>SHREE</span> TECHNOLOGY</p>
    </div>
    <div class="login-right">
      <h1 class="login-title">LOGIN</h1>
      <div class="role-tabs">
        <button class="role-tab active" onclick="setRole('admin',this)">Admin</button>
        <button class="role-tab" onclick="setRole('employee',this)">Employee</button>
        <button class="role-tab" onclick="setRole('client',this)">Client</button>
      </div>
      <label class="login-label">Email Address</label>
      <input class="login-input" type="email" id="loginEmail" placeholder="Enter your email"/>
      <label class="login-label">Password</label>
      <input class="login-input" type="password" id="loginPass" placeholder="Enter your password"/>
      <div id="loginErr" style="color:#ffe0e0;font-size:12px;margin-bottom:8px;display:none;"></div>
      <button class="login-btn" onclick="doLogin()">Login</button>
      <p class="login-hint">Admin creates accounts. Contact administrator for access.</p>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════
     APP SHELL
══════════════════════════════════════════════ -->
<div id="appShell">

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="d-flex align-c gap-8">
      <button class="hamburger" onclick="toggleSidebar()">&#9776;</button>
      <div class="topbar-logo">SHREE<span>TECHNOLOGY</span></div>
    </div>
    <div class="topbar-right">
      <div class="user-chip">
        <div class="user-avatar" id="topAvatar">A</div>
        <span class="user-name" id="topName">Admin</span>
        <span class="role-badge" id="topRoleBadge">Admin</span>
      </div>
      <button class="btn-logout" onclick="doLogout()">&#x2192; Logout</button>
    </div>
  </div>

  <!-- SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <!-- Admin Nav -->
    <div id="adminNav">
      <div class="sidebar-sec">Main</div>
      <div class="nav-item active" onclick="showPage('adminDash')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> Dashboard
      </div>
      <div class="sidebar-sec">Management</div>
      <div class="nav-item" onclick="showPage('adminUsers')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg> Users
      </div>
      <div class="nav-item" onclick="showPage('adminApps')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg> Applications <span class="nav-badge">7</span>
      </div>
      <div class="nav-item" onclick="showPage('adminClients')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 7V3H2v18h20V7H12z"/></svg> Clients
      </div>
      <div class="nav-item" onclick="showPage('adminImport')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg> Import Apps
      </div>
    </div>
    <!-- Employee Nav -->
    <div id="empNav" style="display:none">
      <div class="sidebar-sec">Main</div>
      <div class="nav-item active" onclick="showPage('empDash')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> Dashboard
      </div>
      <div class="sidebar-sec">Work</div>
      <div class="nav-item" onclick="showPage('empApp')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"/></svg> Create Order
      </div>
      <div class="nav-item" onclick="showPage('empAllOrders')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg> All Orders
      </div>
    </div>
    <!-- Client Nav -->
    <div id="clientNav" style="display:none">
      <div class="sidebar-sec">Main</div>
      <div class="nav-item active" onclick="showPage('clientDash')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> Dashboard
      </div>
      <div class="nav-item" onclick="showPage('clientMyApps')">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/></svg> My Applications
      </div>
    </div>
    <!-- Common bottom -->
    <div style="margin-top:auto">
      <div class="sidebar-sec">Account</div>
      <div class="nav-item" onclick="doLogout()">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg> Log Off
      </div>
    </div>
  </div>

  <!-- MAIN WRAPPER -->
  <div class="main-wrap">

    <!-- ════ ADMIN DASHBOARD ════ -->
    <div id="adminDash" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">Admin Dashboard</div><div class="ph-sub">Welcome back, Super Admin — <?= date('D, d M Y') ?></div></div>
        <button class="btn btn-primary" onclick="showPage('adminApps')">View All Applications</button>
      </div>
      <div class="stats-grid">
        <div class="stat-card"><div><div class="stat-val">28</div><div class="stat-lbl">Total Applications</div></div></div>
        <div class="stat-card"><div><div class="stat-val">7</div><div class="stat-lbl">Awaiting Approval</div></div></div>
        <div class="stat-card"><div><div class="stat-val">14</div><div class="stat-lbl">Approved</div></div></div>
        <div class="stat-card"><div><div class="stat-val">4</div><div class="stat-lbl">Rejected</div></div></div>
        <div class="stat-card"><div><div class="stat-val">3</div><div class="stat-lbl">Employees</div></div></div>
        <div class="stat-card"><div><div class="stat-val">3</div><div class="stat-lbl">Clients</div></div></div>
      </div>
      <div style="display:grid;grid-template-columns:1.4fr 0.6fr;gap:22px;align-items:start">
        <div class="card">
          <div class="card-h"><span class="card-t">Recent Applications</span><button class="btn btn-primary btn-sm" onclick="showPage('adminApps')">View All</button></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>App ID</th><th>Client</th><th>Employee</th><th>Status</th><th>Updated</th><th>Action</th></tr></thead>
              <tbody>
                <tr><td><code>APP-2024-001</code></td><td>Acme Corp</td><td>Rasmi Jena</td><td><span class="badge b-submitted">Submitted</span></td><td class="text-muted fs-12">11 Apr, 09:21</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">Open</button></td></tr>
                <tr><td><code>APP-2024-002</code></td><td>Acme Corp</td><td>Amit Kumar</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">10 Apr, 14:05</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">Open</button></td></tr>
                <tr><td><code>APP-2024-003</code></td><td>BuildRight Ltd</td><td>Rasmi Jena</td><td><span class="badge b-draft">Draft</span></td><td class="text-muted fs-12">10 Apr, 11:30</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">Open</button></td></tr>
                <tr><td><code>APP-2024-004</code></td><td>FarmFresh</td><td>—</td><td><span class="badge b-pending">Pending</span></td><td class="text-muted fs-12">09 Apr, 08:00</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">Open</button></td></tr>
                <tr><td><code>APP-2024-005</code></td><td>Acme Corp</td><td>Amit Kumar</td><td><span class="badge b-rejected">Rejected</span></td><td class="text-muted fs-12">08 Apr, 16:44</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">Open</button></td></tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card">
          <div class="card-h"><span class="card-t">Employee Performance</span></div>
          <div class="card-b">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
              <div class="av">R</div><span class="fw-600">Rasmi Ranjan Jena</span>
            </div>
            <div class="perf-bar-wrap"><div class="perf-bar-label"><span>Submitted</span><span>8</span></div><div class="perf-bar-track"><div class="perf-bar-fill" style="width:80%"></div></div></div>
            <div class="perf-bar-wrap"><div class="perf-bar-label"><span>Approved</span><span>6</span></div><div class="perf-bar-track"><div class="perf-bar-fill" style="width:60%;background:linear-gradient(135deg,#28a745,#20c997)"></div></div></div>
            <div class="perf-bar-wrap"><div class="perf-bar-label"><span>Rejected</span><span>2</span></div><div class="perf-bar-track"><div class="perf-bar-fill" style="width:20%;background:linear-gradient(135deg,#dc3545,#e83e8c)"></div></div></div>
            <div class="divider"></div>
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
              <div class="av">A</div><span class="fw-600">Amit Kumar</span>
            </div>
            <div class="perf-bar-wrap"><div class="perf-bar-label"><span>Submitted</span><span>6</span></div><div class="perf-bar-track"><div class="perf-bar-fill" style="width:60%"></div></div></div>
            <div class="perf-bar-wrap"><div class="perf-bar-label"><span>Approved</span><span>5</span></div><div class="perf-bar-track"><div class="perf-bar-fill" style="width:50%;background:linear-gradient(135deg,#28a745,#20c997)"></div></div></div>
            <div class="perf-bar-wrap"><div class="perf-bar-label"><span>Rejected</span><span>1</span></div><div class="perf-bar-track"><div class="perf-bar-fill" style="width:10%;background:linear-gradient(135deg,#dc3545,#e83e8c)"></div></div></div>
          </div>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology. All Rights Reserved.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ ADMIN USERS ════ -->
    <div id="adminUsers" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">User Management</div><div class="ph-sub">Create and manage all user accounts</div></div>
        <button class="btn btn-primary" onclick="openModal('createUserModal')">Create User</button>
      </div>
      <div class="card">
        <div class="card-h"><span class="card-t">All Users (8)</span><div class="search-wrap"><input type="text" placeholder="Search users…"/><button>Search</button></div></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Client</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              <tr><td>1</td><td><div class="d-flex align-c gap-8"><div class="av" style="width:28px;height:28px;font-size:12px">S</div><span class="fw-600">Super Admin</span></div></td><td class="text-muted">admin@shreetech.com</td><td><span class="badge b-admin">Admin</span></td><td>—</td><td><span class="badge b-approved">Active</span></td><td><span class="text-muted fs-12">Protected</span></td></tr>
              <tr><td>2</td><td><div class="d-flex align-c gap-8"><div class="av" style="width:28px;height:28px;font-size:12px">R</div><span class="fw-600">Rasmi Ranjan Jena</span></div></td><td class="text-muted">rasmi@shreetech.com</td><td><span class="badge b-employee">Employee</span></td><td>—</td><td><span class="badge b-approved">Active</span></td><td><button class="btn btn-warn btn-sm">Disable</button> <button class="btn btn-danger btn-sm" onclick="showToast('User deleted','danger')">Delete</button></td></tr>
              <tr><td>3</td><td><div class="d-flex align-c gap-8"><div class="av" style="width:28px;height:28px;font-size:12px">A</div><span class="fw-600">Amit Kumar</span></div></td><td class="text-muted">amit@shreetech.com</td><td><span class="badge b-employee">Employee</span></td><td>—</td><td><span class="badge b-approved">Active</span></td><td><button class="btn btn-warn btn-sm">Disable</button> <button class="btn btn-danger btn-sm">Delete</button></td></tr>
              <tr><td>4</td><td><div class="d-flex align-c gap-8"><div class="av" style="width:28px;height:28px;font-size:12px;background:linear-gradient(135deg,#28a745,#20c997)">C</div><span class="fw-600">Acme Admin</span></div></td><td class="text-muted">client1@acme.com</td><td><span class="badge b-client">Client</span></td><td>Acme Corp</td><td><span class="badge b-approved">Active</span></td><td><button class="btn btn-warn btn-sm">Disable</button> <button class="btn btn-danger btn-sm">Delete</button></td></tr>
              <tr><td>5</td><td><div class="d-flex align-c gap-8"><div class="av" style="width:28px;height:28px;font-size:12px;background:linear-gradient(135deg,#007bff,#17a2b8)">B</div><span class="fw-600">BuildRight Admin</span></div></td><td class="text-muted">client2@buildright.com</td><td><span class="badge b-client">Client</span></td><td>BuildRight Ltd</td><td><span class="badge b-approved">Active</span></td><td><button class="btn btn-warn btn-sm">Disable</button> <button class="btn btn-danger btn-sm">Delete</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ ADMIN APPLICATIONS ════ -->
    <div id="adminApps" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">All Applications</div><div class="ph-sub">Review, approve or reject submitted applications</div></div>
        <button class="btn btn-primary" onclick="showPage('adminImport')">Import</button>
      </div>
      <div class="card" style="margin-bottom:16px">
        <div class="card-b" style="padding:13px 18px">
          <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
            <div class="form-group" style="margin:0;flex:1;min-width:200px"><label class="form-label">Search</label><input class="form-control" placeholder="App ID or client…"/></div>
            <div class="form-group" style="margin:0"><label class="form-label">Status</label><select class="form-control"><option>All Status</option><option>Pending</option><option>Draft</option><option>Submitted</option><option>Approved</option><option>Rejected</option></select></div>
            <button class="btn btn-primary">Filter</button>
          </div>
        </div>
      </div>
      <div style="display:flex;gap:9px;flex-wrap:wrap;margin-bottom:16px">
        <button class="btn btn-primary btn-sm">All (28)</button>
        <button class="btn btn-light btn-sm">Submitted (7)</button>
        <button class="btn btn-light btn-sm">Approved (14)</button>
        <button class="btn btn-light btn-sm">Rejected (4)</button>
        <button class="btn btn-light btn-sm">Draft (2)</button>
        <button class="btn btn-light btn-sm">Pending (1)</button>
      </div>
      <div class="card">
        <div class="card-h"><span class="card-t">Applications (28)</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>App ID</th><th>Client</th><th>Assigned To</th><th>Status</th><th>Updated</th><th>Actions</th></tr></thead>
            <tbody>
              <tr><td>1</td><td><code>APP-2024-001</code></td><td>Acme Corp</td><td>Rasmi Jena</td><td><span class="badge b-submitted">Submitted</span></td><td class="text-muted fs-12">11 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">📂 Open</button></td></tr>
              <tr><td>2</td><td><code>APP-2024-002</code></td><td>Acme Corp</td><td>Amit Kumar</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">10 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">📂 Open</button></td></tr>
              <tr><td>3</td><td><code>APP-2024-003</code></td><td>BuildRight Ltd</td><td>Rasmi Jena</td><td><span class="badge b-draft">Draft</span></td><td class="text-muted fs-12">10 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">📂 Open</button></td></tr>
              <tr><td>4</td><td><code>APP-2024-004</code></td><td>FarmFresh</td><td>Unassigned</td><td><span class="badge b-pending">Pending</span></td><td class="text-muted fs-12">09 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">Open</button></td></tr>
              <tr><td>5</td><td><code>APP-2024-005</code></td><td>Acme Corp</td><td>Amit Kumar</td><td><span class="badge b-rejected">Rejected</span></td><td class="text-muted fs-12">08 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">📂 Open</button></td></tr>
              <tr><td>6</td><td><code>APP-2024-006</code></td><td>BuildRight Ltd</td><td>Rasmi Jena</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">07 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">Open</button></td></tr>
              <tr><td>7</td><td><code>APP-2024-007</code></td><td>FarmFresh</td><td>Amit Kumar</td><td><span class="badge b-submitted">Submitted</span></td><td class="text-muted fs-12">06 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('adminViewApp')">Open</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ ADMIN VIEW APPLICATION ════ -->
    <div id="adminViewApp" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">APP-2024-001</div><div class="ph-sub">Client: Acme Corp &nbsp;|&nbsp; <span class="badge b-submitted">Submitted</span></div></div>
        <button class="btn btn-light" onclick="showPage('adminApps')">Back</button>
      </div>
      <div class="alert alert-info">This application is awaiting your review. Please check the PDF and entered data before approving or rejecting.</div>
      <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:22px;align-items:start">
        <div>
          <div class="card" style="margin-bottom:18px">
            <div class="card-h"><span class="card-t">Document</span><button class="btn btn-light btn-sm">Open in Drive</button></div>
            <div class="pdf-frame"><div class="pdf-icon">PDF</div><div>Google Drive PDF Viewer</div><div class="pdf-link">drive.google.com/file/d/APP-2024-001</div></div>
            <div style="padding:10px 16px;background:#f9f9f9;border-top:1px solid #eee;font-size:12px;color:#888">Client: <strong>Acme Corp</strong> &nbsp;|&nbsp; App ID: <code>APP-2024-001</code></div>
          </div>
          <div class="card">
            <div class="card-h"><span class="card-t">📝 Entered Data</span></div>
            <div class="card-b">
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                <div style="background:var(--light);border-radius:6px;padding:10px 13px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Applicant Name</div><div class="fw-600">Suresh Patel</div></div>
                <div style="background:var(--light);border-radius:6px;padding:10px 13px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Date of Birth</div><div class="fw-600">15 Mar 1988</div></div>
                <div style="background:var(--light);border-radius:6px;padding:10px 13px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Phone Number</div><div class="fw-600">+91 98765 43210</div></div>
                <div style="background:var(--light);border-radius:6px;padding:10px 13px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Loan Amount</div><div class="fw-600">₹ 2,50,000</div></div>
                <div style="background:var(--light);border-radius:6px;padding:10px 13px;grid-column:1/-1"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Full Address</div><div class="fw-600">42 MG Road, Bhubaneswar, Odisha - 751001</div></div>
                <div style="background:var(--light);border-radius:6px;padding:10px 13px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Purpose</div><div class="fw-600">Home Loan</div></div>
                <div style="background:var(--light);border-radius:6px;padding:10px 13px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Remarks</div><div class="fw-600">All documents verified</div></div>
              </div>
            </div>
          </div>
        </div>
        <div>
          <div class="card" style="margin-bottom:16px">
            <div class="card-h"><span class="card-t">Actions</span></div>
            <div class="card-b">
              <button class="btn btn-success btn-block" style="margin-bottom:10px" onclick="showToast('✅ Application approved!','success')">Approve Application</button>
              <button class="btn btn-danger btn-block" onclick="openModal('rejectAdminModal')">Reject Application</button>
            </div>
          </div>
          <div class="card" style="margin-bottom:16px">
            <div class="card-h"><span class="card-t">Application Info</span></div>
            <div class="card-b">
              <table style="width:100%;font-size:13px">
                <tr><td style="color:#888;padding:5px 0">App ID</td><td><code>APP-2024-001</code></td></tr>
                <tr><td style="color:#888;padding:5px 0">Client</td><td>Acme Corp</td></tr>
                <tr><td style="color:#888;padding:5px 0">Employee</td><td>Rasmi Ranjan Jena</td></tr>
                <tr><td style="color:#888;padding:5px 0">Status</td><td><span class="badge b-submitted">Submitted</span></td></tr>
                <tr><td style="color:#888;padding:5px 0">Created</td><td class="text-muted fs-12">09 Apr 2024</td></tr>
                <tr><td style="color:#888;padding:5px 0">Updated</td><td class="text-muted fs-12">11 Apr 2024, 09:21</td></tr>
              </table>
            </div>
          </div>
          <div class="card">
            <div class="card-h"><span class="card-t">📋 Audit Log</span></div>
            <div>
              <div style="padding:11px 16px;border-bottom:1px solid #f0f0f0;font-size:12px"><div style="display:flex;justify-content:space-between;margin-bottom:3px"><span class="fw-600">Rasmi Ranjan Jena</span><span class="text-muted">11 Apr, 09:21</span></div><span class="badge b-submitted">submit</span></div>
              <div style="padding:11px 16px;border-bottom:1px solid #f0f0f0;font-size:12px"><div style="display:flex;justify-content:space-between;margin-bottom:3px"><span class="fw-600">Rasmi Ranjan Jena</span><span class="text-muted">10 Apr, 15:30</span></div><span class="badge b-draft">draft</span></div>
            </div>
          </div>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ ADMIN CLIENTS ════ -->
    <div id="adminClients" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">Client Management</div><div class="ph-sub">Manage your client organisations</div></div>
        <button class="btn btn-primary" onclick="openModal('createClientModal')">Add Client</button>
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px">
        <div class="card"><div class="card-b">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px"><div style="width:44px;height:44px;border-radius:10px;background:var(--grad);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:700">A</div><div><div class="fw-600" style="font-size:15px">Acme Corporation</div><div class="text-muted fs-12">ID: 1</div></div></div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px"><div style="text-align:center;background:#f5eeff;border-radius:6px;padding:8px"><div style="font-size:18px;font-weight:700;color:#9b30c2">12</div><div style="font-size:10px;color:#888">Applications</div></div><div style="text-align:center;background:#e8fff0;border-radius:6px;padding:8px"><div style="font-size:18px;font-weight:700;color:#28a745">2</div><div style="font-size:10px;color:#888">Users</div></div></div>
          <div style="display:flex;gap:8px"><button class="btn btn-info btn-sm" style="flex:1;justify-content:center">View Apps</button><button class="btn btn-danger btn-sm">🗑</button></div>
        </div></div>
        <div class="card"><div class="card-b">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px"><div style="width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,#007bff,#17a2b8);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:700">B</div><div><div class="fw-600" style="font-size:15px">BuildRight Ltd</div><div class="text-muted fs-12">ID: 2</div></div></div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px"><div style="text-align:center;background:#f5eeff;border-radius:6px;padding:8px"><div style="font-size:18px;font-weight:700;color:#9b30c2">9</div><div style="font-size:10px;color:#888">Applications</div></div><div style="text-align:center;background:#e8fff0;border-radius:6px;padding:8px"><div style="font-size:18px;font-weight:700;color:#28a745">1</div><div style="font-size:10px;color:#888">Users</div></div></div>
          <div style="display:flex;gap:8px"><button class="btn btn-info btn-sm" style="flex:1;justify-content:center">View Apps</button><button class="btn btn-danger btn-sm">🗑</button></div>
        </div></div>
        <div class="card"><div class="card-b">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px"><div style="width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,#28a745,#20c997);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:700">F</div><div><div class="fw-600" style="font-size:15px">FarmFresh Agro</div><div class="text-muted fs-12">ID: 3</div></div></div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px"><div style="text-align:center;background:#f5eeff;border-radius:6px;padding:8px"><div style="font-size:18px;font-weight:700;color:#9b30c2">7</div><div style="font-size:10px;color:#888">Applications</div></div><div style="text-align:center;background:#e8fff0;border-radius:6px;padding:8px"><div style="font-size:18px;font-weight:700;color:#28a745">1</div><div style="font-size:10px;color:#888">Users</div></div></div>
          <div style="display:flex;gap:8px"><button class="btn btn-info btn-sm" style="flex:1;justify-content:center">View Apps</button><button class="btn btn-danger btn-sm">🗑</button></div>
        </div></div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ ADMIN IMPORT ════ -->
    <div id="adminImport" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">Import Applications</div><div class="ph-sub">Add single or bulk application IDs from Google Sheets</div></div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:22px">
        <div class="card">
          <div class="card-h"><span class="card-t">Add Single Application</span></div>
          <div class="card-b">
            <div class="form-group"><label class="form-label">Client *</label><select class="form-control"><option>— Select Client —</option><option>Acme Corporation</option><option>BuildRight Ltd</option><option>FarmFresh Agro</option></select></div>
            <div class="form-group"><label class="form-label">Application ID *</label><input class="form-control" placeholder="e.g. APP-2024-010"/></div>
            <div class="form-group"><label class="form-label">State *</label><input class="form-control" placeholder="e.g. ODISHA"/></div>
            <div class="form-group"><label class="form-label">Google Drive PDF Link *</label><input class="form-control" placeholder="https://drive.google.com/file/d/…"/><div class="form-hint">Paste the sharing link from Google Drive</div></div>
            <button class="btn btn-primary btn-block" onclick="showToast('✅ Application added successfully!','success')">Add Application</button>
          </div>
        </div>
        <div class="card">
          <div class="card-h"><span class="card-t">Bulk CSV Import</span></div>
          <div class="card-b">
            <div class="form-group"><label class="form-label">Client *</label><select class="form-control"><option>— Select Client —</option><option>Acme Corporation</option><option>BuildRight Ltd</option></select></div>
            <div class="form-group"><label class="form-label">CSV Data *</label><textarea class="form-control" rows="9" placeholder="APP-2024-011,https://drive.google.com/file/d/xxx/view&#10;APP-2024-012,https://drive.google.com/file/d/yyy/view&#10;APP-2024-013,https://drive.google.com/file/d/zzz/view"></textarea><div class="form-hint">Format: <code>ApplicationID,PDFLink</code> — one per line</div></div>
            <button class="btn btn-primary btn-block" onclick="showToast('✅ 3 applications imported!','success')">Import CSV</button>
          </div>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ EMPLOYEE DASHBOARD ════ -->
    <div id="empDash" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">Hello, Rasmi Ranjan Jena</div><div class="ph-sub">Your performance overview — <?= date('D, d M Y') ?></div></div>
        <button class="btn btn-primary" onclick="showPage('empApp')">Create Order</button>
      </div>
      <div class="stats-grid">
        <div class="stat-card"><div><div class="stat-val">14</div><div class="stat-lbl">Total Handled</div></div></div>
        <div class="stat-card"><div><div class="stat-val">8</div><div class="stat-lbl">Submitted</div></div></div>
        <div class="stat-card"><div><div class="stat-val">6</div><div class="stat-lbl">Approved</div></div></div>
        <div class="stat-card"><div><div class="stat-val">2</div><div class="stat-lbl">Drafts</div></div></div>
        <div class="stat-card"><div><div class="stat-val">2</div><div class="stat-lbl">Rejected</div></div></div>
        <div class="stat-card"><div><div class="stat-val">5</div><div class="stat-lbl">Available Pool</div></div></div>
      </div>
      <div class="card" style="margin-bottom:22px">
        <div class="card-b">
          <div style="display:flex;justify-content:space-between;margin-bottom:7px"><span class="fw-600">Completion Rate</span><span class="fw-600" style="color:#9b30c2">71%</span></div>
          <div style="height:10px;background:#f0f0f0;border-radius:5px;overflow:hidden"><div style="height:100%;width:71%;background:var(--grad);border-radius:5px"></div></div>
          <div style="display:flex;gap:18px;margin-top:9px;font-size:12px;color:#888"><span>Draft: 2</span><span>Submitted: 8</span><span>Approved: 6</span><span>Rejected: 2</span></div>
        </div>
      </div>
      <div class="card">
        <div class="card-h"><span class="card-t">My Recent Orders</span><button class="btn btn-primary btn-sm" onclick="showPage('empAllOrders')">View All</button></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>App ID</th><th>Client</th><th>Status</th><th>Updated</th><th>Action</th></tr></thead>
            <tbody>
              <tr><td><code>APP-2024-001</code></td><td>Acme Corp</td><td><span class="badge b-submitted">Submitted</span></td><td class="text-muted fs-12">11 Apr, 09:21</td><td><button class="btn btn-info btn-sm" onclick="showPage('empApp')">👁 View</button></td></tr>
              <tr><td><code>APP-2024-003</code></td><td>BuildRight Ltd</td><td><span class="badge b-draft">Draft</span></td><td class="text-muted fs-12">10 Apr, 11:30</td><td><button class="btn btn-warn btn-sm" onclick="showPage('empApp')">✏️ Continue</button></td></tr>
              <tr><td><code>APP-2024-006</code></td><td>BuildRight Ltd</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">07 Apr, 14:00</td><td><button class="btn btn-info btn-sm" onclick="showPage('empApp')">👁 View</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ EMPLOYEE APPLICATION ENTRY ════ -->
    <div id="empApp" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">Create Order</div><div class="ph-sub">Enter Application ID to load document and fill form</div></div>
      </div>
      <div class="card" style="margin-bottom:22px">
        <div class="card-b" style="padding:14px 18px">
          <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
            <div class="form-group" style="margin:0;flex:1;min-width:220px"><label class="form-label">Application ID</label><input class="form-control" id="appSearchInput" placeholder="e.g. APP-2024-001"/></div>
            <button class="btn btn-primary" onclick="loadAppDemo()">Load Application</button>
            <button class="btn btn-light" onclick="clearApp()">Clear</button>
          </div>
        </div>
      </div>
      <div id="appNotLoaded">
        <div class="card"><div class="card-b"><div class="empty"><div class="empty-icon">Search</div><p style="font-size:15px;font-weight:600;margin-bottom:8px">Enter an Application ID above</p><p>Type the Application ID and click Load Application to start data entry.</p></div></div></div>
      </div>
      <div id="appLoaded" style="display:none">
        <div id="appErrorMsg" style="display:none" class="alert alert-danger">Application ID not found in the system.</div>
        <div class="app-split">
          <div class="card">
            <div class="card-h"><span class="card-t">Document: <code id="loadedAppId">APP-2024-001</code></span><div style="display:flex;align-items:center;gap:8px"><span class="badge b-pending" id="loadedStatus">Pending</span><button class="btn btn-light btn-sm">Open</button></div></div>
            <div class="pdf-frame"><div class="pdf-icon">PDF</div><div>PDF Document Viewer</div><div class="pdf-link" id="loadedPdfLink">drive.google.com/file/d/…</div></div>
            <div style="padding:10px 16px;background:#f9f9f9;border-top:1px solid #eee;font-size:12px;color:#888">Client: <strong id="loadedClient">Acme Corp</strong></div>
          </div>
          <div class="card">
            <div class="card-h"><span class="card-t">Data Entry Form</span></div>
            <div class="card-b">
              <div class="form-group"><label class="form-label">Applicant Name *</label><input class="form-control" placeholder="Full name"/></div>
              <div class="form-grid">
                <div class="form-group"><label class="form-label">Date of Birth *</label><input class="form-control" type="date"/></div>
                <div class="form-group"><label class="form-label">Phone Number *</label><input class="form-control" placeholder="+91 XXXXX XXXXX"/></div>
              </div>
              <div class="form-group"><label class="form-label">Full Address *</label><textarea class="form-control" placeholder="Complete address"></textarea></div>
              <div class="form-grid">
                <div class="form-group"><label class="form-label">Loan Amount (₹) *</label><input class="form-control" type="number" placeholder="0.00"/></div>
                <div class="form-group"><label class="form-label">Purpose *</label><select class="form-control"><option>— Select —</option><option>Home Loan</option><option>Business Loan</option><option>Education Loan</option><option>Vehicle Loan</option><option>Personal Loan</option></select></div>
              </div>
              <div class="form-group"><label class="form-label">Additional Remarks</label><textarea class="form-control" placeholder="Any notes…"></textarea></div>
              <div class="divider"></div>
              <div style="display:flex;gap:10px">
                <button class="btn btn-warn" style="flex:1;justify-content:center" onclick="showToast('💾 Draft saved!','success')">Save Draft</button>
                <button class="btn btn-primary" style="flex:1;justify-content:center" onclick="showToast('📤 Application submitted!','success')">Submit</button>
              </div>
              <div style="margin-top:10px">
                <button class="btn btn-danger btn-block" onclick="openModal('rejectEmpModal')">Reject Application</button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ EMPLOYEE ALL ORDERS ════ -->
    <div id="empAllOrders" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">All My Orders</div><div class="ph-sub">All applications assigned to you</div></div>
        <button class="btn btn-primary" onclick="showPage('empApp')">New Order</button>
      </div>
      <div style="display:flex;gap:9px;flex-wrap:wrap;margin-bottom:16px">
        <button class="btn btn-primary btn-sm">All (14)</button>
        <button class="btn btn-light btn-sm">Draft (2)</button>
        <button class="btn btn-light btn-sm">Submitted (8)</button>
        <button class="btn btn-light btn-sm">Approved (6)</button>
        <button class="btn btn-light btn-sm">Rejected (2)</button>
      </div>
      <div class="card">
        <div class="card-h"><span class="card-t">My Orders (14)</span><div class="search-wrap"><input type="text" placeholder="Search App ID…"/><button>Search</button></div></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>App ID</th><th>Client</th><th>Status</th><th>Updated</th><th>Action</th></tr></thead>
            <tbody>
              <tr><td>1</td><td><code>APP-2024-001</code></td><td>Acme Corp</td><td><span class="badge b-submitted">Submitted</span></td><td class="text-muted fs-12">11 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('empApp')">👁 View</button></td></tr>
              <tr><td>2</td><td><code>APP-2024-002</code></td><td>Acme Corp</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">10 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('empApp')">👁 View</button></td></tr>
              <tr><td>3</td><td><code>APP-2024-003</code></td><td>BuildRight Ltd</td><td><span class="badge b-draft">Draft</span></td><td class="text-muted fs-12">10 Apr 2024</td><td><button class="btn btn-warn btn-sm" onclick="showPage('empApp')">✏️ Continue</button></td></tr>
              <tr><td>4</td><td><code>APP-2024-006</code></td><td>BuildRight Ltd</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">07 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('empApp')">👁 View</button></td></tr>
              <tr><td>5</td><td><code>APP-2024-008</code></td><td>FarmFresh</td><td><span class="badge b-rejected">Rejected</span></td><td class="text-muted fs-12">05 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('empApp')">👁 View</button></td></tr>
              <tr><td>6</td><td><code>APP-2024-009</code></td><td>Acme Corp</td><td><span class="badge b-submitted">Submitted</span></td><td class="text-muted fs-12">04 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('empApp')">👁 View</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ CLIENT DASHBOARD ════ -->
    <div id="clientDash" class="page-wrap" style="display:none">
      <div class="ph">
        <div>
          <div class="ph-title">Client Workspace</div>
          <div class="ph-sub">Welcome back. Securely manage your applications and access verified data insights in real-time.</div>
        </div>
      </div>
      <div class="alert alert-info" style="border-left: 4px solid var(--primary); background: #f8fafc; color: #475569; font-weight: 500;">
        Welcome to the Shree Technology Portal. Your dashboard provides a centralized view of all processed applications and verified results.
      </div>
      <div class="stats-grid">
        <div class="stat-card"><div><div class="stat-val">8</div><div class="stat-lbl">Approved</div></div></div>
        <div class="stat-card"><div><div class="stat-val">3</div><div class="stat-lbl">Under Review</div></div></div>
        <div class="stat-card"><div><div class="stat-val">1</div><div class="stat-lbl">Rejected</div></div></div>
        <div class="stat-card"><div><div class="stat-val">12</div><div class="stat-lbl">Total Applications</div></div></div>
      </div>
      <div class="card">
        <div class="card-h"><span class="card-t">Approved Applications (8)</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>App ID</th><th>Processed By</th><th>Status</th><th>Approved Date</th><th>View Data</th></tr></thead>
            <tbody>
              <tr><td>1</td><td><code>APP-2024-002</code></td><td>Amit Kumar</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">10 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('clientViewApp')">📂 View</button></td></tr>
              <tr><td>2</td><td><code>APP-2024-006</code></td><td>Rasmi Jena</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">07 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('clientViewApp')">📂 View</button></td></tr>
              <tr><td>3</td><td><code>APP-2024-010</code></td><td>Amit Kumar</td><td><span class="badge b-approved">Approved</span></td><td class="text-muted fs-12">01 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('clientViewApp')">📂 View</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ CLIENT MY APPLICATIONS ════ -->
    <div id="clientMyApps" class="page-wrap" style="display:none">
      <div class="ph"><div><div class="ph-title">📋 My Applications</div><div class="ph-sub">All applications linked to Acme Corporation</div></div></div>
      <div class="card">
        <div class="card-h"><span class="card-t">All Applications (12)</span></div>
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>App ID</th><th>Status</th><th>Employee</th><th>Updated</th><th>View</th></tr></thead>
            <tbody>
              <tr><td>1</td><td><code>APP-2024-001</code></td><td><span class="badge b-submitted">Submitted</span></td><td>Rasmi Jena</td><td class="text-muted fs-12">11 Apr 2024</td><td><span class="text-muted fs-12">Not available yet</span></td></tr>
              <tr><td>2</td><td><code>APP-2024-002</code></td><td><span class="badge b-approved">Approved</span></td><td>Amit Kumar</td><td class="text-muted fs-12">10 Apr 2024</td><td><button class="btn btn-info btn-sm" onclick="showPage('clientViewApp')">📂 View</button></td></tr>
              <tr><td>3</td><td><code>APP-2024-003</code></td><td><span class="badge b-draft">Draft</span></td><td>Rasmi Jena</td><td class="text-muted fs-12">10 Apr 2024</td><td><span class="text-muted fs-12">Not available yet</span></td></tr>
              <tr><td>4</td><td><code>APP-2024-004</code></td><td><span class="badge b-pending">Pending</span></td><td>—</td><td class="text-muted fs-12">09 Apr 2024</td><td><span class="text-muted fs-12">Not available yet</span></td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

    <!-- ════ CLIENT VIEW APPLICATION ════ -->
    <div id="clientViewApp" class="page-wrap" style="display:none">
      <div class="ph">
        <div><div class="ph-title">APP-2024-002</div><div class="ph-sub">Acme Corporation &nbsp;|&nbsp; <span class="badge b-approved">Approved</span></div></div>
        <button class="btn btn-light" onclick="showPage('clientDash')">Back</button>
      </div>
      <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:22px;align-items:start">
        <div class="card">
          <div class="card-h"><span class="card-t">Original Document</span><button class="btn btn-light btn-sm">Open</button></div>
          <div class="pdf-frame"><div class="pdf-icon">PDF</div><div>PDF Document Viewer</div><div class="pdf-link">drive.google.com/file/d/APP-2024-002</div></div>
        </div>
        <div>
          <div class="card" style="margin-bottom:16px">
            <div class="card-h"><span class="card-t">Application Info</span></div>
            <div class="card-b">
              <table style="width:100%;font-size:13px">
                <tr><td style="color:#888;padding:5px 0;width:120px">Application ID</td><td><code>APP-2024-002</code></td></tr>
                <tr><td style="color:#888;padding:5px 0">Status</td><td><span class="badge b-approved">Approved</span></td></tr>
                <tr><td style="color:#888;padding:5px 0">Processed By</td><td>Amit Kumar</td></tr>
                <tr><td style="color:#888;padding:5px 0">Approved On</td><td class="text-muted fs-12">10 Apr 2024</td></tr>
              </table>
            </div>
          </div>
          <div class="card">
            <div class="card-h"><span class="card-t">Entered Data</span></div>
            <div class="card-b">
              <div style="background:var(--light);border-radius:6px;padding:10px 13px;margin-bottom:9px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Applicant Name</div><div class="fw-600">Priya Sharma</div></div>
              <div style="background:var(--light);border-radius:6px;padding:10px 13px;margin-bottom:9px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Phone Number</div><div class="fw-600">+91 87654 32100</div></div>
              <div style="background:var(--light);border-radius:6px;padding:10px 13px;margin-bottom:9px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Loan Amount</div><div class="fw-600">₹ 5,00,000</div></div>
              <div style="background:var(--light);border-radius:6px;padding:10px 13px;margin-bottom:9px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Purpose</div><div class="fw-600">Business Loan</div></div>
              <div style="background:var(--light);border-radius:6px;padding:10px 13px"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:3px">Remarks</div><div class="fw-600">Priority case — verified by branch</div></div>
            </div>
          </div>
        </div>
      </div>
      <div class="app-footer" style="margin-top:24px">© 2025 Shree Technology.<a href="#">Privacy</a><a href="#">Terms</a></div>
    </div>

  </div><!-- end main-wrap -->
</div><!-- end appShell -->

<!-- ══ MODALS ══ -->
<div class="modal-bg" id="createUserModal">
  <div class="modal-box">
    <div class="modal-title">➕ Create New User</div>
    <div class="form-grid">
      <div class="form-group"><label class="form-label">Full Name *</label><input class="form-control" placeholder="Full name"/></div>
      <div class="form-group"><label class="form-label">Email *</label><input class="form-control" type="email" placeholder="email@example.com"/></div>
      <div class="form-group"><label class="form-label">Password *</label><input class="form-control" type="password" placeholder="Min 6 characters"/></div>
      <div class="form-group"><label class="form-label">Role *</label><select class="form-control" onchange="toggleClientField2(this)"><option value="employee">Employee</option><option value="client">Client</option><option value="admin">Admin</option></select></div>
      <div class="form-group" id="clientFieldWrap" style="display:none;grid-column:1/-1"><label class="form-label">Assign to Client</label><select class="form-control"><option>— Select Client —</option><option>Acme Corporation</option><option>BuildRight Ltd</option><option>FarmFresh Agro</option></select></div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-light" onclick="closeModal('createUserModal')">Cancel</button>
      <button class="btn btn-primary" onclick="closeModal('createUserModal');showToast('✅ User created!','success')">Create User</button>
    </div>
  </div>
</div>

<div class="modal-bg" id="rejectAdminModal">
  <div class="modal-box">
    <div class="modal-title">❌ Reject Application</div>
    <div class="form-group"><label class="form-label">Rejection Reason *</label><textarea class="form-control" rows="4" placeholder="Provide a clear reason for rejection…"></textarea></div>
    <div class="modal-foot">
      <button class="btn btn-light" onclick="closeModal('rejectAdminModal')">Cancel</button>
      <button class="btn btn-danger" onclick="closeModal('rejectAdminModal');showToast('❌ Application rejected','danger')">Confirm Reject</button>
    </div>
  </div>
</div>

<div class="modal-bg" id="rejectEmpModal">
  <div class="modal-box">
    <div class="modal-title">❌ Reject Application</div>
    <p style="font-size:13px;color:#666;margin-bottom:14px">Provide a reason. This will be logged in the system.</p>
    <div class="form-group"><label class="form-label">Reason *</label><textarea class="form-control" rows="4" placeholder="Explain why this application is being rejected…"></textarea></div>
    <div class="modal-foot">
      <button class="btn btn-light" onclick="closeModal('rejectEmpModal')">Cancel</button>
      <button class="btn btn-danger" onclick="closeModal('rejectEmpModal');showToast('Application rejected','danger')">Confirm Reject</button>
    </div>
  </div>
</div>

<div class="modal-bg" id="createClientModal">
  <div class="modal-box">
    <div class="modal-title">🏢 Add New Client</div>
    <div class="form-group"><label class="form-label">Company Name *</label><input class="form-control" placeholder="e.g. Acme Corporation"/></div>
    <div class="modal-foot">
      <button class="btn btn-light" onclick="closeModal('createClientModal')">Cancel</button>
      <button class="btn btn-primary" onclick="closeModal('createClientModal');showToast('✅ Client added!','success')">Add Client</button>
    </div>
  </div>
</div>

<!-- Toast -->
<div id="toast"></div>

<!-- Login Success Overlay -->
<div id="loginSuccessOverlay">
  <iframe src="https://lottie.host/embed/e58abc7f-b3d9-4ef2-b67b-b4306dc9694e/96ybltNpGv.lottie" style="width:300px; height:300px; border:none; pointer-events:none;"></iframe>
  <h2 id="successTitle" style="font-weight:700; color:var(--text);">Login Successful</h2>
  <p id="successSub" style="color:var(--muted); margin-top:5px;">Redirecting to your dashboard...</p>
</div>

<script>

// ===== SESSION AUTO LOGIN =====
window.onload = function(){
  fetch("session.php")
  .then(res => res.json())
  .then(data => {
    if(data.loggedIn){
      // PHP handles redirect at top, but fallback for JS:
      if(data.user.role === 'admin') window.location.href = "admin/dashboard.php";
      else if(data.user.role === 'employee') window.location.href = "employee/dashboard.php";
      else if(data.user.role === 'client') window.location.href = "client/dashboard.php";
    }
  })
  .catch(err => console.log("Session check failed"));
}

// ══ STATE ═══════════════════════════════════════
var currentRole = 'admin';
var currentPage = '';

// Demo app data for employee lookup
var demoApps = {
  'APP-2024-001': {client:'Acme Corp', status:'pending', pdf:'drive.google.com/file/d/APP-2024-001'},
  'APP-2024-002': {client:'Acme Corp', status:'approved', pdf:'drive.google.com/file/d/APP-2024-002'},
  'APP-2024-003': {client:'BuildRight Ltd', status:'draft', pdf:'drive.google.com/file/d/APP-2024-003'},
  'APP-2024-004': {client:'FarmFresh Agro', status:'pending', pdf:'drive.google.com/file/d/APP-2024-004'},
};

// ══ LOGIN ════════════════════════════════════════
function setRole(role, el) {
  currentRole = role;
  document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
  var emails = {admin:'admin@shreetech.com', employee:'rasmi@shreetech.com', client:'client1@acme.com'};
  document.getElementById('loginEmail').value = emails[role];
  document.getElementById('loginPass').value  = 'password';
}

function doLogin() {
  let email = document.getElementById("loginEmail").value;
  let password = document.getElementById("loginPass").value;

  fetch("login.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `email=${email}&password=${password}`
  })
  .then(res => res.json())
  .then(data => {

    if (data.success) {
      // एनीमेशन दिखाएं
      document.getElementById("successTitle").innerText = "Login Successful";
      document.getElementById("successSub").innerText = "Redirecting to your dashboard...";
      document.getElementById("loginSuccessOverlay").style.display = "flex";
      
      // एनीमेशन खत्म होने के बाद रिडायरेक्ट करें
      setTimeout(() => {
        if (data.user.role === "admin") window.location.href = "admin/dashboard.php";
        else if (data.user.role === "employee") window.location.href = "employee/dashboard.php";
        else if (data.user.role === "client") window.location.href = "client/dashboard.php";
      }, 2000);

    } else {
      document.getElementById("loginErr").innerText = data.message;
      document.getElementById("loginErr").style.display = "block";
    }
  })
  .catch(err => {
    console.log(err);
    alert("Server error");
  });
}

document.addEventListener('keydown', function(e){ if(e.key==='Enter') doLogin(); });

// ===== SET USER =====
function setUser(user){
  document.getElementById("topName").innerText = user.name;
  document.getElementById("topAvatar").innerText = user.name.charAt(0);

  let badge = document.getElementById("topRoleBadge");
  badge.innerText = user.role;

  if(user.role === "admin"){
    document.getElementById("adminNav").style.display="block";
    document.getElementById("empNav").style.display="none";
    document.getElementById("clientNav").style.display="none";
    showPage("adminDash");
  }
  else if(user.role === "employee"){
    document.getElementById("adminNav").style.display="none";
    document.getElementById("empNav").style.display="block";
    document.getElementById("clientNav").style.display="none";
    showPage("empDash");
  }
  else{
    document.getElementById("adminNav").style.display="none";
    document.getElementById("empNav").style.display="none";
    document.getElementById("clientNav").style.display="block";
    showPage("clientDash");
  }
}

function startApp(role, email) {
  // Setup user info in topbar
  var names = {admin:'Super Admin', employee:'Rasmi Ranjan Jena', client:'Acme Admin'};
  var name  = names[role] || email.split('@')[0];
  var init  = name.split(' ').map(w=>w[0]).join('').substring(0,2).toUpperCase();
  document.getElementById('topAvatar').textContent   = init;
  document.getElementById('topName').textContent     = name;
  var badge = document.getElementById('topRoleBadge');
  badge.textContent = role.charAt(0).toUpperCase() + role.slice(1);
  badge.className   = 'role-badge rb-' + role;

  // Show correct nav
  document.getElementById('adminNav').style.display  = role==='admin'    ? '' : 'none';
  document.getElementById('empNav').style.display    = role==='employee' ? '' : 'none';
  document.getElementById('clientNav').style.display = role==='client'   ? '' : 'none';

  // Switch screens
  document.getElementById('loginScreen').classList.remove('active');
  document.getElementById('appShell').classList.add('active');
  document.getElementById('appShell').style.display = 'block';

  // Land on correct dashboard
  var dashMap = {admin:'adminDash', employee:'empDash', client:'clientDash'};
  showPage(dashMap[role]);
}

function doLogout(){
  fetch("logout.php")
  .then(()=>location.reload());
}

// ══ PAGE NAVIGATION ═══════════════════════════════
function showPage(pageId) {
  // Hide all pages
  document.querySelectorAll('.main-wrap > div[id]').forEach(function(el){ el.style.display='none'; });
  var target = document.getElementById(pageId);
  if (target) target.style.display = 'block';
  currentPage = pageId;

  // Update active nav items
  document.querySelectorAll('.nav-item').forEach(function(el){ el.classList.remove('active'); });
  var navMap = {
    adminDash:'adminDash', adminUsers:'adminUsers', adminApps:'adminApps',
    adminClients:'adminClients', adminImport:'adminImport', adminViewApp:'adminApps',
    empDash:'empDash', empApp:'empApp', empAllOrders:'empAllOrders',
    clientDash:'clientDash', clientMyApps:'clientMyApps', clientViewApp:'clientDash'
  };
  document.querySelectorAll('.nav-item').forEach(function(el){
    if (el.getAttribute('onclick') && el.getAttribute('onclick').includes("'" + (navMap[pageId]||pageId) + "'")) {
      el.classList.add('active');
    }
  });

  // Scroll top
  window.scrollTo(0,0);
}

// ══ SIDEBAR ═══════════════════════════════════════
var sidebarOpen = true;
function toggleSidebar() {
  var sb = document.getElementById('sidebar');
  var mw = document.querySelector('.main-wrap');
  sidebarOpen = !sidebarOpen;
  if (sidebarOpen) {
    sb.classList.remove('hidden');
    mw.style.marginLeft = 'var(--sidebar-w)';
  } else {
    sb.classList.add('hidden');
    mw.style.marginLeft = '0';
  }
}

// ══ EMPLOYEE APP SEARCH ════════════════════════════
function loadAppDemo() {
  var id  = document.getElementById('appSearchInput').value.trim().toUpperCase();
  var app = demoApps[id];
  var loaded  = document.getElementById('appLoaded');
  var empty   = document.getElementById('appNotLoaded');
  var errMsg  = document.getElementById('appErrorMsg');

  if (!id) { showToast('Please enter an Application ID','danger'); return; }

  if (app) {
    empty.style.display   = 'none';
    errMsg.style.display  = 'none';
    loaded.style.display  = 'block';
    document.getElementById('loadedAppId').textContent  = id;
    document.getElementById('loadedClient').textContent = app.client;
    document.getElementById('loadedPdfLink').textContent= app.pdf;
    document.getElementById('loadedStatus').textContent = app.status;
    document.getElementById('loadedStatus').className   = 'badge b-' + app.status;
    showToast('✅ Application ' + id + ' loaded!', 'success');
  } else {
    empty.style.display   = 'none';
    loaded.style.display  = 'none';
    errMsg.style.display  = 'flex';
    showToast('❌ Application ID not found', 'danger');
  }
}

function clearApp() {
  document.getElementById('appSearchInput').value  = '';
  document.getElementById('appLoaded').style.display   = 'none';
  document.getElementById('appNotLoaded').style.display= 'block';
  document.getElementById('appErrorMsg').style.display = 'none';
}

// ══ MODALS ═════════════════════════════════════════
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
document.addEventListener('click', function(e){ if(e.target.classList.contains('modal-bg')) e.target.classList.remove('open'); });

function toggleClientField2(sel) {
  document.getElementById('clientFieldWrap').style.display = sel.value==='client' ? 'block' : 'none';
}

// ══ TOAST ══════════════════════════════════════════
function showToast(msg, type) {
  var t = document.getElementById('toast');
  t.textContent = msg;
  var colors = {success:'linear-gradient(135deg,#28a745,#20c997)', danger:'linear-gradient(135deg,#dc3545,#e83e8c)', default:'linear-gradient(135deg,#9b30c2,#c026a0)'};
  t.style.background = colors[type] || colors.default;
  t.style.display = 'block';
  t.style.animation = 'none';
  void t.offsetWidth;
  t.style.animation = 'fadeUp .3s ease';
  clearTimeout(t._timer);
  t._timer = setTimeout(function(){ t.style.display='none'; }, 3200);
}

// ══ INIT ═══════════════════════════════════════════
// Pre-fill demo credentials
document.getElementById('loginEmail').value = 'admin@shreetech.com';
document.getElementById('loginPass').value  = 'password';
</script>
</body>
</html>
