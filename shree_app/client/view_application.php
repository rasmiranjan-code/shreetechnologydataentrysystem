<?php
// ============================================================
//  client/view_application.php  —  Client views approved app
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('client');
$user = currentUser();
$clientId = $user['client_id'];

$id = intval($_GET['id'] ?? 0);

// Strict: only client's own APPROVED applications
$stmt = $pdo->prepare("
    SELECT a.*, c.company_name, u.name AS employee_name
    FROM applications a
    JOIN clients c ON a.client_id = c.id
    LEFT JOIN users u ON a.assigned_to = u.id
    WHERE a.id = ? AND a.client_id = ? AND a.status = 'approved'
");
$stmt->execute([$id, $clientId]);
$app = $stmt->fetch();

if (!$app) {
    echo '<div class="alert alert-danger" style="margin:40px">Access denied or application not found.</div>';
    exit;
}

// Fetch entered data
$fields = $pdo->prepare("SELECT * FROM application_data WHERE application_id=? ORDER BY id");
$fields->execute([$app['application_id']]);
$fieldData = $fields->fetchAll();

// Fetch Survey Orders and Owners (Deep Analysis Fix)
$ostmt = $pdo->prepare("SELECT * FROM application_orders WHERE application_id = ? ORDER BY id ASC");
$ostmt->execute([$app['application_id']]);
$orders = $ostmt->fetchAll();

foreach($orders as &$o) {
    $owstmt = $pdo->prepare("SELECT * FROM order_owners WHERE order_id = ? ORDER BY id ASC");
    $owstmt->execute([$o['id']]);
    $o['owners'] = $owstmt->fetchAll();
}
unset($o); // 👈 CRITICAL FIX: Reference cleanup

renderHead('View Application');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">📂 <?= e($app['application_id']) ?></div>
      <div class="page-subtitle">Client: <?= e($app['company_name']) ?> &nbsp;|&nbsp;
        <span class="badge badge-approved">Approved</span>
      </div>
    </div>
    <a href="dashboard.php" class="btn btn-light">← Back</a>
  </div>

  <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:24px;align-items:start">

    <!-- PDF Viewer -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">📄 Original Document</span>
        <a href="<?= e($app['pdf_link']) ?>" target="_blank" class="btn btn-light btn-sm">Open ↗</a>
      </div>
      <div>
        <iframe class="pdf-viewer" src="<?= e(str_replace('/view','/preview',$app['pdf_link'])) ?>"></iframe>
      </div>
    </div>

    <!-- Data -->
    <div>
      <!-- Info Card -->
      <div class="card" style="margin-bottom:16px">
        <div class="card-header"><span class="card-title">ℹ Application Info</span></div>
        <div class="card-body">
          <table style="width:100%;font-size:13px">
            <tr><td style="color:#888;padding:5px 0;width:120px">Application ID</td><td><code><?= e($app['application_id']) ?></code></td></tr>
            <tr><td style="color:#888;padding:5px 0">Status</td><td><span class="badge badge-approved">Approved</span></td></tr>
            <tr><td style="color:#888;padding:5px 0">Processed By</td><td><?= e($app['employee_name'] ?? '—') ?></td></tr>
            <tr><td style="color:#888;padding:5px 0">Approved On</td><td><?= date('d M Y', strtotime($app['updated_at'])) ?></td></tr>
          </table>
        </div>
      </div>

      <!-- Entered Data -->
      <div class="card">
        <div class="card-header"><span class="card-title">📝 Entered Data</span></div>
        <div class="card-body">
          <?php if (empty($fieldData)): ?>
          <div class="empty-state"><p>No data available.</p></div>
          <?php else: ?>
          <?php foreach ($fieldData as $f): ?>
          <div style="background:var(--light);border-radius:6px;padding:10px 14px;margin-bottom:10px">
            <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#888;margin-bottom:3px">
              <?= e(str_replace('_',' ',$f['field_name'])) ?>
            </div>
            <div style="font-size:13px;font-weight:600;color:var(--text)"><?= e($f['field_value']) ?></div>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Land & Khata Details (Newly Added for Client) -->
      <div class="card" style="margin-top:16px">
        <div class="card-header"><span class="card-title">📍 Land & Khata Details</span></div>
        <div class="card-body">
          <?php if (empty($orders)): ?>
          <div class="empty-state"><p>No land details recorded.</p></div>
          <?php else: ?>
          <?php foreach ($orders as $o): ?>
          <div style="border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-bottom: 12px; background: #fff;">
            <div style="font-weight: 700; color: var(--primary); margin-bottom: 5px;"><?= e($o['village']) ?> - <?= e($o['survey_number']) ?></div>
            <div style="font-size: 11px; color: #888; margin-bottom: 8px;"><?= e($o['district']) ?>, <?= e($o['tehsil']) ?></div>
            
            <table style="width: 100%; font-size: 12px; border-collapse: collapse;">
              <tr style="background: var(--light); font-weight: 700;">
                <td style="padding: 5px;">Owner</td>
                <td style="padding: 5px;">Khata</td>
                <td style="padding: 5px;">Size</td>
                <td style="padding: 5px;">Share</td>
              </tr>
              <?php foreach ($o['owners'] as $ow): ?>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 5px;"><?= e($ow['owner_name']) ?></td>
                <td style="padding: 5px;"><code><?= e($ow['khata_number']) ?></code></td>
                <td style="padding: 5px;"><?= e($ow['land_size']) ?></td>
                <td style="padding: 5px;"><?= e($ow['share_of_land']) ?></td>
              </tr>
              <?php endforeach; ?>
            </table>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</div>
<?php renderFooter(); ?>
</div>
<?php renderScripts(); ?>
