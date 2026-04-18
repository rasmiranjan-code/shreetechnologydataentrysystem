<?php
// ============================================================
//  admin/dashboard.php  —  Admin analytics dashboard
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('admin');
$user = currentUser();

// ── Stats ────────────────────────────────────────────────────
$stats = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(status='pending')   AS pending,
        SUM(status='draft')     AS draft,
        SUM(status='submitted') AS submitted,
        SUM(status='approved')  AS approved,
        SUM(status='rejected')  AS rejected
    FROM applications
")->fetch();

$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role != 'admin'")->fetchColumn();
$totalClients  = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$totalEmployees= $pdo->query("SELECT COUNT(*) FROM users WHERE role='employee'")->fetchColumn();

// ── Recent applications ──────────────────────────────────────
$recentApps = $pdo->query("
    SELECT a.*, c.company_name, u.name AS employee_name
    FROM applications a
    JOIN clients c ON a.client_id = c.id
    LEFT JOIN users u ON a.assigned_to = u.id
    ORDER BY a.updated_at DESC LIMIT 10
")->fetchAll();

// ── Employee performance ─────────────────────────────────────
$empPerf = $pdo->query("
    SELECT u.name,
           COUNT(a.id) AS total,
           SUM(a.status='submitted') AS submitted,
           SUM(a.status='approved')  AS approved,
           SUM(a.status='rejected')  AS rejected
    FROM users u
    LEFT JOIN applications a ON a.assigned_to = u.id
    WHERE u.role = 'employee'
    GROUP BY u.id
")->fetchAll();

renderHead('Admin Dashboard');
renderTopbar();
renderSidebar();
?>

<div class="main-layout">
<div class="page-content">

  <!-- Page Header -->
  <div class="page-header">
    <div>
      <div class="page-title">Dashboard</div>
      <div class="page-subtitle">Welcome back, <?= e($user['name']) ?> — <?= date('D, d M Y') ?></div>
    </div>
    <a href="<?= BASE_URL ?>/admin/applications.php" class="btn btn-primary">&#43; View All Applications</a>
  </div>

  <!-- Stat Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">...</div>
      <div>
        <div class="stat-value"><?= $stats['total'] ?></div>
        <div class="stat-label">Total Applications</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon orange">...</div>
      <div>
        <div class="stat-value"><?= $stats['submitted'] ?></div>
        <div class="stat-label">Awaiting Approval</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green">...</div>
      <div>
        <div class="stat-value"><?= $stats['approved'] ?></div>
        <div class="stat-label">Approved</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red">...</div>
      <div>
        <div class="stat-value"><?= $stats['rejected'] ?></div>
        <div class="stat-label">Rejected</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon blue">...</div>
      <div>
        <div class="stat-value"><?= $totalEmployees ?></div>
        <div class="stat-label">Employees</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">...</div>
      <div>
        <div class="stat-value"><?= $totalClients ?></div>
        <div class="stat-label">Clients</div>
      </div>
    </div>
  </div>

  <!-- Two column layout -->
  <div style="display:grid;grid-template-columns:1.4fr 0.6fr;gap:24px;align-items:start">

    <!-- Recent Applications -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">Recent Applications</span>
        <a href="<?= BASE_URL ?>/admin/applications.php" class="btn btn-primary btn-sm">View All</a>
      </div>
      <div class="table-wrap">
        <table id="recentTable">
          <thead>
            <tr>
              <th>App ID</th><th>Client</th><th>Employee</th><th>Status</th><th>Updated</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentApps as $app): ?>
            <tr>
              <td><code><?= e($app['application_id']) ?></code></td>
              <td><?= e($app['company_name']) ?></td>
              <td><?= $app['employee_name'] ? e($app['employee_name']) : '<span class="text-muted">—</span>' ?></td>
              <td><span class="badge badge-<?= $app['status'] ?>"><?= $app['status'] ?></span></td>
              <td class="text-muted fs-12"><?= date('d M, H:i', strtotime($app['updated_at'])) ?></td>
              <td>
                <a href="<?= BASE_URL ?>/admin/view_application.php?id=<?= $app['id'] ?>"
                   class="btn btn-info btn-sm">Open</a>
                <?php if ($app['status'] === 'submitted'): ?>
                    <a href="update_status.php?id=<?= $app['id'] ?>&action=approve" class="btn btn-success btn-sm">Approve</a>
                    <a href="update_status.php?id=<?= $app['id'] ?>&action=reject" class="btn btn-danger btn-sm">Reject</a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($recentApps)): ?>
            <tr><td colspan="6" class="text-center text-muted" style="padding:24px">No applications yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Employee Performance -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">Employee Performance</span>
      </div>
      <div class="card-body">
        <?php foreach ($empPerf as $emp): ?>
        <div style="margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid #f0f0f0">
          <div class="d-flex align-center gap-2 mb-0" style="margin-bottom:6px">
            <div style="width:32px;height:32px;border-radius:50%;background:var(--gradient);display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;font-weight:700">
              <?= strtoupper(substr($emp['name'], 0, 1)) ?>
            </div>
            <span class="fw-600"><?= e($emp['name']) ?></span>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;margin-top:8px">
            <div style="text-align:center;background:var(--light);border-radius:6px;padding:6px">
              <div style="font-size:16px;font-weight:700;color:var(--primary)"><?= $emp['submitted'] ?></div>
              <div style="font-size:10px;color:#888">Submitted</div>
            </div>
            <div style="text-align:center;background:#e8fff0;border-radius:6px;padding:6px">
              <div style="font-size:16px;font-weight:700;color:#28a745"><?= $emp['approved'] ?></div>
              <div style="font-size:10px;color:#888">Approved</div>
            </div>
            <div style="text-align:center;background:#fff0f0;border-radius:6px;padding:6px">
              <div style="font-size:16px;font-weight:700;color:#dc3545"><?= $emp['rejected'] ?></div>
              <div style="font-size:10px;color:#888">Rejected</div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($empPerf)): ?>
        <div class="empty-state"><p>No employees found.</p></div>
        <?php endif; ?>
      </div>
    </div>

  </div><!-- end grid -->

</div><!-- end page-content -->
<?php renderFooter(); ?>
</div><!-- end main-layout -->

<?php renderScripts(); ?>
