<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';

requireLogin('employee');
$user = currentUser();

$uid  = $user['user_id'];

// ── My stats ─────────────────────────────────────────────────
$myStats = $pdo->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(status='draft')     AS draft,
        SUM(status='submitted') AS submitted,
        SUM(status='approved')  AS approved,
        SUM(status='rejected')  AS rejected
    FROM applications WHERE assigned_to = ?
");
$myStats->execute([$uid]);
$myStats = $myStats->fetch();

// ── Recent my applications ───────────────────────────────────
$myApps = $pdo->prepare("
    SELECT a.*, c.company_name
    FROM applications a
    JOIN clients c ON a.client_id = c.id
    WHERE a.assigned_to = ?
    ORDER BY a.updated_at DESC LIMIT 8
");
$myApps->execute([$uid]);
$myApps = $myApps->fetchAll();

// ── Pending pool (not yet assigned) ─────────────────────────
$pendingCount = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='pending' AND assigned_to IS NULL")->fetchColumn();

renderHead('Employee Dashboard');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">Hello, <?= e($user['name']) ?></div>
      <div class="page-subtitle">Your performance overview — <?= date('D, d M Y') ?></div>
    </div>
    <a href="<?= BASE_URL ?>/employee/application.php" class="btn btn-primary">Create Order</a>
  </div>

  <!-- Stat Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <div>
        <div class="stat-value"><?= $myStats['total'] ?></div>
        <div class="stat-label">Total Handled</div>
      </div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-value"><?= $myStats['submitted'] ?></div>
        <div class="stat-label">Submitted</div>
      </div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-value"><?= $myStats['approved'] ?></div>
        <div class="stat-label">Approved</div>
      </div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-value"><?= $myStats['draft'] ?></div>
        <div class="stat-label">Drafts</div>
      </div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-value"><?= $myStats['rejected'] ?></div>
        <div class="stat-label">Rejected</div>
      </div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-value"><?= $pendingCount ?></div>
        <div class="stat-label">Available Pool</div>
      </div>
    </div>
  </div>

  <!-- Performance Bar -->
  <?php if ($myStats['total'] > 0):
      $pct = round(($myStats['submitted'] + $myStats['approved']) / $myStats['total'] * 100);
  ?>
  <div class="card" style="margin-bottom:24px">
    <div class="card-body">
      <div style="display:flex;justify-content:space-between;margin-bottom:8px">
        <span class="fw-600">Completion Rate</span>
        <span class="fw-600" style="color:var(--primary)"><?= $pct ?>%</span>
      </div>
      <div style="height:10px;background:#f0f0f0;border-radius:5px;overflow:hidden">
        <div style="height:100%;width:<?= $pct ?>%;background:var(--gradient);border-radius:5px;transition:width 1s"></div>
      </div>
      <div style="display:flex;gap:20px;margin-top:10px;font-size:12px;color:#888">
        <span>Draft: <?= $myStats['draft'] ?></span>
        <span>Submitted: <?= $myStats['submitted'] ?></span>
        <span>Approved: <?= $myStats['approved'] ?></span>
        <span>Rejected: <?= $myStats['rejected'] ?></span>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- My Recent Applications -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">My Recent Orders</span>
      <a href="<?= BASE_URL ?>/employee/my_applications.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>App ID</th><th>Client</th><th>Status</th><th>Last Updated</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($myApps as $a): ?>
          <tr>
            <td><code><?= e($a['application_id']) ?></code></td>
            <td><?= e($a['company_name']) ?></td>
            <td><span class="badge badge-<?= $a['status'] ?>"><?= $a['status'] ?></span></td>
            <td class="text-muted fs-12"><?= date('d M, H:i', strtotime($a['updated_at'])) ?></td>
            <td>
              <?php if (in_array($a['status'], ['draft'])): ?>
              <a href="<?= BASE_URL ?>/employee/application.php?app_id=<?= urlencode($a['application_id']) ?>" class="btn btn-warning btn-sm">Continue</a>
              <?php else: ?>
              <a href="<?= BASE_URL ?>/employee/application.php?app_id=<?= urlencode($a['application_id']) ?>" class="btn btn-info btn-sm">View</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($myApps)): ?>
          <tr><td colspan="5">
            <div class="empty-state">
              <p>No applications yet. <a href="<?= BASE_URL ?>/employee/application.php">Start a new one</a></p>
            </div>
          </td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php renderFooter(); ?>
</div>
<?php renderScripts(); ?>
