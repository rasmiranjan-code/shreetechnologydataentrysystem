<?php
// ============================================================
//  client/dashboard.php  —  Client sees only their approved apps
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('client');
$user = currentUser();
$clientId = $user['client_id'];

if (!$clientId) {
    echo '<p class="alert alert-danger">Your account is not linked to a client. Contact admin.</p>';
    exit;
}

// Fetch client info
$client = $pdo->prepare("SELECT * FROM clients WHERE id=?");
$client->execute([$clientId]);
$client = $client->fetch();

// Stats
$stats = $pdo->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(status='approved')  AS approved,
        SUM(status='submitted') AS submitted,
        SUM(status='rejected')  AS rejected
    FROM applications WHERE client_id=?
");
$stats->execute([$clientId]);
$stats = $stats->fetch();

// Approved applications (client can only see approved)
$search = trim($_GET['q'] ?? '');
$where  = ['a.client_id=?', "a.status='approved'"];
$params = [$clientId];
if ($search) { $where[] = 'a.application_id LIKE ?'; $params[] = "%$search%"; }

$stmt = $pdo->prepare("
    SELECT a.*, u.name AS employee_name
    FROM applications a
    LEFT JOIN users u ON a.assigned_to = u.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY a.updated_at DESC
");
$stmt->execute($params);
$apps = $stmt->fetchAll();

renderHead('Client Dashboard');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">🏢 <?= e($client['company_name']) ?></div>
      <div class="page-subtitle">Welcome, <?= e($user['name']) ?> — Your approved applications</div>
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon green">✅</div>
      <div>
        <div class="stat-value"><?= $stats['approved'] ?></div>
        <div class="stat-label">Approved</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon blue">⏳</div>
      <div>
        <div class="stat-value"><?= $stats['submitted'] ?></div>
        <div class="stat-label">Under Review</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red">❌</div>
      <div>
        <div class="stat-value"><?= $stats['rejected'] ?></div>
        <div class="stat-label">Rejected</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">📋</div>
      <div>
        <div class="stat-value"><?= $stats['total'] ?></div>
        <div class="stat-label">Total Applications</div>
      </div>
    </div>
  </div>

  <!-- Search -->
  <div class="card" style="margin-bottom:16px">
    <div class="card-body" style="padding:14px 20px">
      <form method="GET" style="display:flex;gap:12px;align-items:flex-end">
        <div class="form-group" style="margin:0;flex:1;max-width:320px">
          <label class="form-label">Search Applications</label>
          <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Application ID…"/>
        </div>
        <button class="btn btn-primary" type="submit">🔍 Search</button>
        <?php if ($search): ?><a href="dashboard.php" class="btn btn-light">Clear</a><?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Approved Applications Table -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">✅ Approved Applications (<?= count($apps) ?>)</span>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>App ID</th><th>Processed By</th><th>Status</th><th>Approved Date</th><th>View Data</th></tr>
        </thead>
        <tbody>
          <?php foreach ($apps as $i => $a): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><code><?= e($a['application_id']) ?></code></td>
            <td><?= $a['employee_name'] ? e($a['employee_name']) : '—' ?></td>
            <td><span class="badge badge-approved">Approved</span></td>
            <td class="text-muted fs-12"><?= date('d M Y', strtotime($a['updated_at'])) ?></td>
            <td>
              <a href="<?= BASE_URL ?>/client/view_application.php?id=<?= $a['id'] ?>"
                 class="btn btn-info btn-sm">📂 View</a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($apps)): ?>
          <tr><td colspan="6">
            <div class="empty-state">
              <div class="empty-icon">📭</div>
              <p>No approved applications yet.<br>
              <span class="text-muted fs-12">Applications appear here after admin approval.</span></p>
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
