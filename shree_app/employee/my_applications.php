<?php
// ============================================================
//  employee/my_applications.php  —  All orders by this employee
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('employee');
$user = currentUser();
$uid  = $user['id'];

$status_filter = $_GET['status'] ?? '';
$search        = trim($_GET['q'] ?? '');

$where  = ['a.assigned_to = ?', "a.status != 'rejected'"];
$params = [$uid];

if ($status_filter) { $where[] = 'a.status = ?'; $params[] = $status_filter; }
if ($search)        { $where[] = 'a.application_id LIKE ?'; $params[] = "%$search%"; }

$stmt = $pdo->prepare("
    SELECT a.*, c.company_name
    FROM applications a
    JOIN clients c ON a.client_id = c.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY a.updated_at DESC
");
$stmt->execute($params);
$apps = $stmt->fetchAll();

// Count by status for tabs
$countStmt = $pdo->prepare("SELECT status, COUNT(*) FROM applications WHERE assigned_to=? GROUP BY status");
$countStmt->execute([$uid]);
$counts = $countStmt->fetchAll(PDO::FETCH_KEY_PAIR);

renderHead('All Orders');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">📁 All My Orders</div>
      <div class="page-subtitle">All applications assigned to you</div>
    </div>
    <a href="<?= BASE_URL ?>/employee/application.php" class="btn btn-primary">➕ New Order</a>
  </div>

  <!-- Filter -->
  <div class="card" style="margin-bottom:16px">
    <div class="card-body" style="padding:14px 20px">
      <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
        <div class="form-group" style="margin:0;flex:1;min-width:200px">
          <label class="form-label">Search</label>
          <input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Application ID…"/>
        </div>
        <div class="form-group" style="margin:0">
          <label class="form-label">Status</label>
          <select class="form-control" name="status">
            <option value="">All</option>
            <?php foreach (['draft','submitted','approved','rejected'] as $s): ?>
            <option value="<?= $s ?>" <?= $status_filter===$s?'selected':'' ?>><?= ucfirst($s) ?> (<?= $counts[$s]??0 ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <button class="btn btn-primary" type="submit">Filter</button>
        <a class="btn btn-light" href="my_applications.php">Clear</a>
      </form>
    </div>
  </div>

  <!-- Status Tabs -->
  <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
    <?php foreach ([''=>'All','draft'=>'Draft','submitted'=>'Submitted','approved'=>'Approved','rejected'=>'Rejected'] as $ts=>$tl):
        $isAct = $ts === $status_filter;
        $cnt   = $ts ? ($counts[$ts]??0) : array_sum($counts);
        $href  = 'my_applications.php' . ($ts ? '?status='.$ts : '');
    ?>
    <a href="<?= $href ?>" class="btn <?= $isAct?'btn-primary':'btn-light' ?> btn-sm"><?= $tl ?> (<?= $cnt ?>)</a>
    <?php endforeach; ?>
  </div>

  <div class="card">
    <div class="card-header">
      <span class="card-title">Applications (<?= count($apps) ?>)</span>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>App ID</th><th>Client</th><th>Status</th><th>Updated</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($apps as $i => $a): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><code><?= e($a['application_id']) ?></code></td>
            <td><?= e($a['company_name']) ?></td>
            <td><span class="badge badge-<?= $a['status'] ?>"><?= $a['status'] ?></span></td>
            <td class="text-muted fs-12"><?= date('d M Y, H:i', strtotime($a['updated_at'])) ?></td>
            <td>
              <a href="<?= BASE_URL ?>/employee/application.php?app_id=<?= urlencode($a['application_id']) ?>"
                 class="btn btn-<?= $a['status']==='draft'?'warning':'info' ?> btn-sm">
                <?= $a['status']==='draft' ? '✏️ Continue' : '👁 View' ?>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($apps)): ?>
          <tr><td colspan="6">
            <div class="empty-state"><div class="empty-icon">📭</div><p>No applications found.</p></div>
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
