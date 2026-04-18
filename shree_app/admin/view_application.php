<?php
// ============================================================
//  admin/view_application.php  —  Open, review, approve/reject
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('admin');
$user = currentUser();

$id  = intval($_GET['id'] ?? 0);
$app = $pdo->prepare("SELECT a.*, c.company_name FROM applications a JOIN clients c ON a.client_id=c.id WHERE a.id=?");
$app->execute([$id]);
$app = $app->fetch();
if (!$app) { echo '<p>Application not found.</p>'; exit; }

$success = $error = '';

// ── Approve ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'approve') {
    $pdo->prepare("UPDATE applications SET status='approved' WHERE id=?")->execute([$id]);
    logAction($pdo, $app['application_id'], $user['user_id'], 'approve');
    $success = 'Application approved and visible to client.';
    $app['status'] = 'approved';
}

// ── Admin Reject ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reject_admin') {
    $reason = trim($_POST['reason'] ?? '');
    if (!$reason) { $error = 'Please provide a rejection reason.'; }
    else {
        $pdo->prepare("UPDATE applications SET status='rejected' WHERE id=?")->execute([$id]);
        logAction($pdo, $app['application_id'], $user['user_id'], 'reject_admin', $reason);
        $success = 'Application rejected successfully.';
        $app['status'] = 'rejected';
    }
}

// ── Undo Reject ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'undo_reject') {
    // Fresh Start: Delete existing data before moving back to pending
    $pdo->prepare("DELETE FROM application_data WHERE application_id=?")->execute([$app['application_id']]);
    $pdo->prepare("DELETE FROM application_orders WHERE application_id=?")->execute([$app['application_id']]);
    
    $pdo->prepare("UPDATE applications SET status='pending', assigned_to=NULL WHERE id=?")->execute([$id]);
    logAction($pdo, $app['application_id'], $user['user_id'], 'created', 'Undo rejection - moved back to pool');
    $success = 'Application moved back to pending status.';
    $app['status'] = 'pending';
    $app['assigned_to'] = null;
}

// ── Archive / Delete ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $pdo->prepare("DELETE FROM applications WHERE id=?")->execute([$id]);
    redirect(BASE_URL . '/admin/applications.php');
}

// Fetch entered data
$fields = $pdo->prepare("SELECT * FROM application_data WHERE application_id=? ORDER BY id");
$fields->execute([$app['application_id']]);
$fieldData = $fields->fetchAll();

// Fetch logs
$logs = $pdo->prepare("SELECT l.*, u.name AS user_name FROM application_logs l JOIN users u ON l.user_id=u.id WHERE l.application_id=? ORDER BY l.created_at DESC");
$logs->execute([$app['application_id']]);
$logs = $logs->fetchAll();

// Fetch Survey Orders and Owners Deeply
$ostmt = $pdo->prepare("SELECT * FROM application_orders WHERE application_id = ? ORDER BY id ASC");
$ostmt->execute([$app['application_id']]);
$orders = $ostmt->fetchAll();

foreach($orders as &$o) {
    $owstmt = $pdo->prepare("SELECT * FROM order_owners WHERE order_id = ? ORDER BY id ASC");
    $owstmt->execute([$o['id']]);
    $o['owners'] = $owstmt->fetchAll();
}
unset($o); // 👈 CRITICAL FIX: Dangling reference ko khatam kiya

renderHead('View Application');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">Application: <?= e($app['application_id']) ?></div>
      <div class="page-subtitle">Client: <?= e($app['company_name']) ?> &nbsp;|&nbsp; Status: <span class="badge badge-<?= $app['status'] ?>"><?= $app['status'] ?></span></div>
    </div>
    <a href="<?= BASE_URL ?>/admin/applications.php" class="btn btn-light">← Back</a>
  </div>

  <?php if ($success): ?><div class="alert alert-success" data-dismiss="4000">Success: <?= e($success) ?></div><?php endif; ?>
  <?php if ($error):   ?><div class="alert alert-danger"  data-dismiss="4000">Error: <?= e($error) ?></div><?php endif; ?>
  <?php if (isset($_GET['edited'])): ?><div class="alert alert-success" data-dismiss="4000">Success: Application data updated successfully!</div><?php endif; ?>

  <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:24px;align-items:start">

    <!-- LEFT: PDF + Data -->
    <div>
      <!-- PDF Viewer -->
      <div class="card" style="margin-bottom:20px">
        <div class="card-header"><span class="card-title">Document</span>
          <a href="<?= e($app['pdf_link']) ?>" target="_blank" class="btn btn-light btn-sm">Open in Drive ↗</a>
        </div>
        <div class="card-body" style="padding:0">
          <iframe id="pdfFrame" class="pdf-viewer"
            src="<?= e(str_replace('/view','/preview',$app['pdf_link'])) ?>">
          </iframe>
        </div>
      </div>

      <!-- Entered Data -->
      <div class="card">
        <div class="card-header"><span class="card-title">Entered Data</span></div>
        <div class="card-body">
          <?php if (empty($fieldData)): ?>
          <div class="empty-state"><p>No data entered yet.</p></div>
          <?php else: ?>
          <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(200px, 1fr));gap:12px">
            <?php foreach ($fieldData as $f): ?>
            <div style="background:var(--light);border:1px solid var(--border);border-radius:6px;padding:10px 14px">
              <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--primary);margin-bottom:3px">
                <?= e(str_replace('_', ' ', $f['field_name'])) ?>
              </div>
              <div style="font-size:13px;font-weight:600;color:var(--text)"><?= e($f['field_value']) ?></div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Survey Orders Display -->
      <div class="card" style="margin-top:20px">
        <div class="card-header"><span class="card-title">Survey & Land Details</span></div>
        <div class="card-body">
          <?php if (empty($orders)): ?>
            <p class="text-muted">No survey orders recorded.</p>
          <?php else: ?>
            <?php foreach ($orders as $idx => $o): ?>
              <div style="border: 1px solid #eee; border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #fafafa;">
                <div style="font-weight: 700; margin-bottom: 10px; color: var(--primary);">Order #<?= $idx+1 ?>: <?= e($o['village']) ?> (<?= e($o['survey_number']) ?>)</div>
                <div style="font-size: 12px; color: #666; margin-bottom: 10px;">District: <?= e($o['district']) ?> | Tehsil: <?= e($o['tehsil']) ?></div>
                
                <table style="width: 100%; font-size: 12px; background: #fff; border-collapse: collapse; border: 1px solid #eee;">
                  <thead>
                    <tr style="background: #f8f9fa;">
                      <th style="padding: 8px; border: 1px solid #eee; text-align: left;">Owner Name</th>
                      <th style="padding: 8px; border: 1px solid #eee; text-align: left;">Land Size</th>
                      <th style="padding: 8px; border: 1px solid #eee; text-align: left;">Share</th>
                      <th style="padding: 8px; border: 1px solid #eee; text-align: left;">Khata No</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($o['owners'] as $ow): ?>
                      <tr>
                        <td style="padding: 8px; border: 1px solid #eee;"><?= e($ow['owner_name']) ?></td>
                        <td style="padding: 8px; border: 1px solid #eee;"><?= e($ow['land_size']) ?></td>
                        <td style="padding: 8px; border: 1px solid #eee;"><?= e($ow['share_of_land']) ?></td>
                        <td style="padding: 8px; border: 1px solid #eee;"><?= e($ow['khata_number']) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- RIGHT: Actions + Log -->
    <div>
      <!-- Actions -->
      <div class="card" style="margin-bottom:20px">
        <div class="card-header"><span class="card-title">Actions</span></div>
        <div class="card-body">
          <?php if ($app['status'] === 'submitted'): ?>
          <form method="POST" style="margin-bottom:12px">
            <input type="hidden" name="action" value="approve"/>
            <button class="btn btn-success btn-block" type="submit">Approve Application</button>
          </form>
          <button class="btn btn-danger btn-block" onclick="openModal('rejectModal')">Reject Application</button>
          <a href="edit_application.php?id=<?= $id ?>" class="btn btn-primary btn-block" style="margin-top:12px">Edit Application</a>

          <?php elseif ($app['status'] === 'approved'): ?>
          <div class="alert alert-success mb-0">This application is approved and visible to the client.</div>

          <?php elseif ($app['status'] === 'rejected'): ?>
          <div class="alert alert-danger" style="margin-bottom:12px">This application has been rejected.</div>
          <form method="POST" style="margin-bottom:10px">
            <input type="hidden" name="action" value="undo_reject"/>
            <button class="btn btn-warn btn-block" type="submit">Undo Reject</button>
          </form>
          <form method="POST" onsubmit="return confirm('Permanently delete this application?')">
            <input type="hidden" name="action" value="delete"/>
            <button class="btn btn-danger btn-sm" type="submit">Delete Permanently</button>
          </form>

          <?php else: ?>
          <div class="alert alert-info mb-0">This application is <?= $app['status'] ?> and has not been submitted yet.</div>
          <?php endif; ?>
        </div>
      </div>

      <!-- App Details -->
      <div class="card" style="margin-bottom:20px">
        <div class="card-header"><span class="card-title">Application Info</span></div>
        <div class="card-body">
          <table style="width:100%;font-size:13px">
            <tr><td style="color:#888;padding:5px 0">App ID</td><td style="font-weight:600"><code><?= e($app['application_id']) ?></code></td></tr>
            <tr><td style="color:#888;padding:5px 0">Client</td><td><?= e($app['company_name']) ?></td></tr>
            <tr><td style="color:#888;padding:5px 0">Status</td><td><span class="badge badge-<?= $app['status'] ?>"><?= $app['status'] ?></span></td></tr>
            <tr><td style="color:#888;padding:5px 0">Created</td><td><?= date('d M Y', strtotime($app['created_at'])) ?></td></tr>
            <tr><td style="color:#888;padding:5px 0">Updated</td><td><?= date('d M Y, H:i', strtotime($app['updated_at'])) ?></td></tr>
          </table>
        </div>
      </div>

      <!-- Audit Log -->
      <div class="card">
        <div class="card-header"><span class="card-title">Audit Log</span></div>
        <div class="card-body" style="padding:0">
          <?php if (empty($logs)): ?>
          <div class="empty-state" style="padding:20px"><p>No activity yet.</p></div>
          <?php else: ?>
          <?php foreach ($logs as $log): ?>
          <div style="padding:12px 16px;border-bottom:1px solid #f0f0f0;font-size:12px">
            <div style="display:flex;justify-content:space-between;margin-bottom:3px">
              <span class="fw-600"><?= e($log['user_name']) ?></span>
              <span class="text-muted"><?= date('d M, H:i', strtotime($log['created_at'])) ?></span>
            </div>
            <span class="badge badge-<?= str_replace(['_employee','_admin'],'',$log['action']) === 'reject' ? 'rejected' : ($log['action']==='approve'?'approved':'submitted') ?>"><?= $log['action'] ?></span>
            <?php if ($log['reason']): ?>
            <div style="margin-top:4px;color:#555;font-style:italic">"<?= e($log['reason']) ?>"</div>
            <?php endif; ?>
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

<!-- REJECT MODAL -->
<div class="modal-overlay" id="rejectModal">
  <div class="modal-box">
    <div class="modal-title">Reject Application</div>
    <form method="POST">
      <input type="hidden" name="action" value="reject_admin"/>
      <div class="form-group">
        <label class="form-label">Rejection Reason *</label>
        <textarea class="form-control" name="reason" rows="4" required placeholder="Provide a clear reason for rejection…" maxlength="500"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="closeModal('rejectModal')">Cancel</button>
        <button type="submit" class="btn btn-danger">Confirm Reject</button>
      </div>
    </form>
  </div>
</div>

<?php renderScripts(); ?>
