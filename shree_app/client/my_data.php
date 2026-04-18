<?php
// ============================================================
//  client/my_data.php  —  All client applications (all statuses)
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('client');
$user     = currentUser();
$clientId = $user['client_id'];

if (!$clientId) { echo '<p class="alert alert-danger">Account not linked to client.</p>'; exit; }

$search = trim($_GET['q'] ?? '');
$where  = ['a.client_id=?'];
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

renderHead('My Applications');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">📋 My Applications</div>
      <div class="page-subtitle">All applications linked to your account</div>
    </div>
  </div>

  <div class="card" style="margin-bottom:16px">
    <div class="card-body" style="padding:14px 20px">
      <form method="GET" style="display:flex;gap:12px;align-items:flex-end">
        <div class="form-group" style="margin:0;flex:1;max-width:320px">
          <label class="form-label">Search by App ID</label>
          <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="APP-2024-001"/>
        </div>
        <button class="btn btn-primary" type="submit">🔍 Search</button>
        <?php if ($search): ?><a href="my_data.php" class="btn btn-light">Clear</a><?php endif; ?>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><span class="card-title">Applications (<?= count($apps) ?>)</span></div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>App ID</th><th>Status</th><th>Employee</th><th>Updated</th><th>View</th></tr></thead>
        <tbody>
          <?php foreach ($apps as $i => $a): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><code><?= e($a['application_id']) ?></code></td>
            <td><span class="badge badge-<?= $a['status'] ?>"><?= $a['status'] ?></span></td>
            <td><?= $a['employee_name'] ? e($a['employee_name']) : '—' ?></td>
            <td class="text-muted fs-12"><?= date('d M Y', strtotime($a['updated_at'])) ?></td>
            <td>
              <?php if ($a['status'] === 'approved'): ?>
              <a href="<?= BASE_URL ?>/client/view_application.php?id=<?= $a['id'] ?>" class="btn btn-info btn-sm">📂 View</a>
              <?php else: ?>
              <span class="text-muted fs-12">Not available yet</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($apps)): ?>
          <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">📭</div><p>No applications found.</p></div></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php renderFooter(); ?>
</div>
<?php renderScripts(); ?>
