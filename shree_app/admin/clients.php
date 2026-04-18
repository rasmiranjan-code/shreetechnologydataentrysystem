<?php
// ============================================================
//  admin/clients.php  —  Manage clients
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('admin');

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $name = trim($_POST['company_name'] ?? '');
        if (!$name) { $error = 'Company name is required.'; }
        else {
            $pdo->prepare("INSERT INTO clients (company_name) VALUES (?)")->execute([$name]);
            $success = "Client '{$name}' created.";
        }
    }

    if ($action === 'delete') {
        $cid = intval($_POST['client_id'] ?? 0);
        $pdo->prepare("DELETE FROM clients WHERE id=?")->execute([$cid]);
        $success = 'Client deleted.';
    }
}

$clients = $pdo->query("
    SELECT c.*, COUNT(a.id) AS app_count, COUNT(DISTINCT u.id) AS user_count
    FROM clients c
    LEFT JOIN applications a ON a.client_id = c.id
    LEFT JOIN users u ON u.client_id = c.id AND u.role='client'
    GROUP BY c.id ORDER BY c.company_name
")->fetchAll();

renderHead('Clients');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">Client Management</div>
      <div class="page-subtitle">Manage your client organisations</div>
    </div>
    <button class="btn btn-primary" onclick="openModal('createClientModal')">Add Client</button>
  </div>

  <?php if ($success): ?><div class="alert alert-success" data-dismiss="4000">Success: <?= e($success) ?></div><?php endif; ?>
  <?php if ($error):   ?><div class="alert alert-danger"  data-dismiss="4000">Error: <?= e($error) ?></div><?php endif; ?>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px">
    <?php foreach ($clients as $c): ?>
    <div class="card">
      <div class="card-body">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
          <div style="width:44px;height:44px;border-radius:10px;background:var(--gradient);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:700">
            <?= strtoupper(substr($c['company_name'],0,1)) ?>
          </div>
          <div>
            <div class="fw-600" style="font-size:15px"><?= e($c['company_name']) ?></div>
            <div class="text-muted fs-12">ID: <?= $c['id'] ?></div>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px">
          <div style="text-align:center;background:var(--light);border-radius:6px;padding:8px">
            <div style="font-size:18px;font-weight:700;color:var(--primary)"><?= $c['app_count'] ?></div>
            <div style="font-size:10px;color:#888">Applications</div>
          </div>
          <div style="text-align:center;background:#e8fff0;border-radius:6px;padding:8px">
            <div style="font-size:18px;font-weight:700;color:#28a745"><?= $c['user_count'] ?></div>
            <div style="font-size:10px;color:#888">Users</div>
          </div>
        </div>
        <div style="display:flex;gap:8px">
          <a href="applications.php?client_id=<?= $c['id'] ?>" class="btn btn-info btn-sm flex-1" style="justify-content:center">View Apps</a>
          <form method="POST" onsubmit="return confirm('Delete this client and all its data?')">
            <input type="hidden" name="action"    value="delete"/>
            <input type="hidden" name="client_id" value="<?= $c['id'] ?>"/>
            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
          </form>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

</div>
<?php renderFooter(); ?>
</div>

<!-- CREATE CLIENT MODAL -->
<div class="modal-overlay" id="createClientModal">
  <div class="modal-box">
    <div class="modal-title">🏢 Add New Client</div>
    <form method="POST">
      <input type="hidden" name="action" value="create"/>
      <div class="form-group">
        <label class="form-label">Company Name *</label>
        <input class="form-control" name="company_name" placeholder="e.g. Acme Corporation" required/>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="closeModal('createClientModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Client</button>
      </div>
    </form>
  </div>
</div>

<?php renderScripts(); ?>
