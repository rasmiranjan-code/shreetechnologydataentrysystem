<?php
// ============================================================
//  admin/applications.php  —  View & filter all applications
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('admin');

$status_filter = $_GET['status'] ?? '';
$search        = trim($_GET['q'] ?? '');

$where  = ['1=1'];
$params = [];

if ($status_filter) { $where[] = 'a.status = ?'; $params[] = $status_filter; }
if ($search)        { $where[] = '(a.application_id LIKE ? OR c.company_name LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }

$sql = "SELECT a.*, c.company_name, u.name AS employee_name
        FROM applications a
        JOIN clients c ON a.client_id = c.id
        LEFT JOIN users u ON a.assigned_to = u.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY a.updated_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$apps = $stmt->fetchAll();

// Count by status
$counts = $pdo->query("SELECT status, COUNT(*) AS cnt FROM applications GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

renderHead('Applications');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">📁 All Applications</div>
      <div class="page-subtitle">Review, approve or reject submitted applications</div>
    </div>
    <a href="<?= BASE_URL ?>/admin/import.php" class="btn btn-primary">⬆ Import Applications</a>
  </div>

  <!-- Filter Bar -->
  <div class="card" style="margin-bottom:20px">
    <div class="card-body" style="padding:14px 20px">
      <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        <div class="form-group" style="margin:0;flex:1;min-width:200px">
          <label class="form-label">Search</label>
          <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="App ID or client name…"/>
        </div>
        <div class="form-group" style="margin:0">
          <label class="form-label">Status</label>
          <select class="form-control" name="status">
            <option value="">All Status</option>
            <?php foreach (['pending','draft','submitted','approved','rejected'] as $s): ?>
            <option value="<?= $s ?>" <?= $status_filter===$s?'selected':'' ?>><?= ucfirst($s) ?> (<?= $counts[$s]??0 ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <button class="btn btn-primary" type="submit">🔍 Filter</button>
        <a class="btn btn-light"  href="applications.php">Clear</a>
      </form>
    </div>
  </div>

  <!-- Status Quick Tabs -->
  <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
    <?php
    $tabStatuses = ['all'=>'All','submitted'=>'Awaiting','approved'=>'Approved','rejected'=>'Rejected','draft'=>'Draft','pending'=>'Pending'];
    foreach ($tabStatuses as $ts => $tl):
        $cnt   = ($ts === 'all') ? array_sum($counts) : ($counts[$ts] ?? 0);
        $isAct = ($ts === 'all' && !$status_filter) || $ts === $status_filter;
        $href  = $ts === 'all' ? 'applications.php' : 'applications.php?status='.$ts;
    ?>
    <a href="<?= $href ?>" class="btn <?= $isAct ? 'btn-primary' : 'btn-light' ?> btn-sm"><?= $tl ?> (<?= $cnt ?>)</a>
    <?php endforeach; ?>
  </div>

  <div class="card">
    <div class="card-header">
      <span class="card-title">Applications (<?= count($apps) ?>)</span>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>#</th><th>App ID</th><th>Client</th><th>Assigned To</th><th>Status</th><th>Updated</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($apps as $i => $app): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><code><?= e($app['application_id']) ?></code></td>
            <td><?= e($app['company_name']) ?></td>
            <td><?= $app['employee_name'] ? e($app['employee_name']) : '<span class="text-muted">Unassigned</span>' ?></td>
            <td><span class="badge badge-<?= $app['status'] ?>"><?= $app['status'] ?></span></td>
            <td class="text-muted fs-12"><?= date('d M Y, H:i', strtotime($app['updated_at'])) ?></td>
            <td>
              <a href="<?= BASE_URL ?>/admin/view_application.php?id=<?= $app['id'] ?>" class="btn btn-info btn-sm">📂 Open</a>
              <?php if ($app['status'] === 'submitted'): ?>
                  <a href="update_status.php?id=<?= $app['id'] ?>&action=approve" class="btn btn-success btn-sm">✅ Approve</a>
                  <a href="update_status.php?id=<?= $app['id'] ?>&action=reject" class="btn btn-danger btn-sm">❌ Reject</a>
              <?php elseif ($app['status'] === 'rejected'): ?>
                  <a href="update_status.php?id=<?= $app['id'] ?>&action=undo_reject" class="btn btn-warn btn-sm">↩️ Undo Reject</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($apps)): ?>
          <tr><td colspan="7"><div class="empty-state"><div class="empty-icon">📭</div><p>No applications found.</p></div></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php renderFooter(); ?>
</div>
<?php renderScripts(); ?>
