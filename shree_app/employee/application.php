<?php
// ============================================================
//  employee/application.php  —  Search, view PDF, fill form
// ============================================================
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('employee');
$user = currentUser();
$uid  = $_SESSION['user_id'];

$app        = null;
$formFields = [];
$savedData  = [];
$error      = '';
$existingOrders = [];
$success    = '';

// ── Lookup application by ID ─────────────────────────────────
$searchId = trim($_GET['app_id'] ?? $_POST['search_app_id'] ?? '');

if ($searchId) {
    $stmt = $pdo->prepare("
        SELECT a.*, c.company_name, u.name as assigned_name, u.email as assigned_email
        FROM applications a
        JOIN clients c ON a.client_id = c.id
        LEFT JOIN users u ON a.assigned_to = u.id
        WHERE a.application_id = ?
    ");
    $stmt->execute([$searchId]);
    $app = $stmt->fetch();

    if (!$app) {
        $error = "Application ID '{$searchId}' not found in the system.";
    } elseif (in_array($app['status'], ['submitted', 'approved', 'rejected'])) {
        $error = "This application ID '{$searchId}' has already been processed or is no longer accessible.";
        $app = null;
    } else {
        // Fetch dynamic form fields for this client
        $fstmt = $pdo->prepare("SELECT * FROM form_fields WHERE client_id=? ORDER BY sort_order");
        $fstmt->execute([$app['client_id']]);
        $formFields = $fstmt->fetchAll();

        // Fetch any saved data
        $dstmt = $pdo->prepare("SELECT field_name, field_value FROM application_data WHERE application_id=?");
        $dstmt->execute([$app['application_id']]);
        foreach ($dstmt->fetchAll() as $d) {
            $savedData[$d['field_name']] = $d['field_value'];
        }

        // Fetch Survey Orders and Owners for the form
        $ostmt = $pdo->prepare("SELECT * FROM application_orders WHERE application_id = ? ORDER BY id ASC");
        $ostmt->execute([$app['application_id']]);
        $existingOrders = $ostmt->fetchAll();
        foreach($existingOrders as &$o) {
            $owstmt = $pdo->prepare("SELECT * FROM order_owners WHERE order_id = ? ORDER BY id ASC");
            $owstmt->execute([$o['id']]);
            $o['owners'] = $owstmt->fetchAll();
        }
    }
}

// ── Handle Assignment ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['form_action'], ['assign', 'force_assign'])) {
    $appId = $_POST['application_id'] ?? '';
    $pdo->prepare("UPDATE applications SET assigned_to=?, status='draft' WHERE application_id=?")
        ->execute([$uid, $appId]);
    
    $logMsg = ($_POST['form_action'] === 'force_assign') ? 'Force assigned to self' : 'Assigned to self';
    logAction($pdo, $appId, $uid, 'draft', $logMsg);
    header("Location: application.php?app_id=" . urlencode($appId));
    exit;
}

// ── Save Draft ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'draft') {
    $appId = $_POST['application_id'] ?? '';
    saveFormData($pdo, $appId, $_POST);
    $pdo->prepare("UPDATE applications SET status='draft', assigned_to=? WHERE application_id=?")
        ->execute([$uid, $appId]);
    logAction($pdo, $appId, $uid, 'draft');
    $success = 'Draft saved successfully. You can continue later.';
    header("Location: application.php?app_id=" . urlencode($appId) . "&saved=1");
    exit;
}

// ── Submit ───────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'submit') {
    $appId = $_POST['application_id'] ?? '';
    saveFormData($pdo, $appId, $_POST);
    $pdo->prepare("UPDATE applications SET status='submitted', assigned_to=? WHERE application_id=?")
        ->execute([$uid, $appId]);
    logAction($pdo, $appId, $uid, 'submit');
    header("Location: application.php?submitted=1");
    exit;
}

// ── Reject by employee ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'reject') {
    $appId  = $_POST['application_id'] ?? '';
    $reason = trim($_POST['reject_reason'] ?? '');
    if ($reason) {
        $pdo->prepare("UPDATE applications SET status='rejected', assigned_to=? WHERE application_id=?")->execute([$uid, $appId]);
        logAction($pdo, $appId, $uid, 'reject_employee', $reason);
        header("Location: application.php?rejected=1");
        exit;
    }
}

// ── Helper: save form data ────────────────────────────────────
function saveFormData($pdo, $appId, $post) {
    foreach ($post as $key => $val) {
        if (strpos($key, 'field_') === 0) {
            $fieldName = substr($key, 6); // remove 'field_' prefix
            $stmt = $pdo->prepare("
                INSERT INTO application_data (application_id, field_name, field_value)
                VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE field_value=VALUES(field_value), updated_at=NOW()
            ");
            $stmt->execute([$appId, $fieldName, $val]);
        }
    }
}

$savedFlag    = isset($_GET['saved']);
$submittedFlag= isset($_GET['submitted']);
$rejectedFlag = isset($_GET['rejected']);

renderHead('Create Order');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">

  <div class="page-header">
    <div>
      <div class="page-title">Create Order</div>
      <div class="page-subtitle">Enter an Application ID to load the document and fill the form</div>
    </div>
  </div>

  <?php if ($savedFlag):    ?><div class="alert alert-success" data-dismiss="4000">Success: Draft saved! You can continue anytime.</div><?php endif; ?>
  
  <?php if ($submittedFlag):?>
    <!-- Premium Submission Success Animation Overlay -->
    <div id="submitSuccessOverlay" style="position:fixed; inset:0; background:rgba(255,255,255,0.98); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); z-index:9999; display:flex; flex-direction:column; align-items:center; justify-content:center; animation: premiumFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; transition: opacity 0.5s;">
      <iframe src="https://lottie.host/embed/e58abc7f-b3d9-4ef2-b67b-b4306dc9694e/96ybltNpGv.lottie" style="width:380px; height:380px; border:none; pointer-events:none;"></iframe>
      <h2 style="font-weight: 700; color: #1e1b4b; margin-top: -40px; font-size: 28px; letter-spacing: -0.5px;">Order Submitted Successfully!</h2>
      <p style="color: #64748b; margin-top: 10px; font-size: 16px;">The application has been logged and sent for admin review.</p>
      <button class="btn btn-primary" style="margin-top:35px; padding: 14px 50px; border-radius: 50px; font-weight: 600; font-size: 15px; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.4); transform: translateY(0); transition: all 0.2s;" onclick="closeSubmissionOverlay()" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">Continue Workspace</button>
    </div>
    <style>
      @keyframes premiumFadeIn { 
        from { opacity: 0; transform: translateY(30px) scale(0.95); } 
        to { opacity: 1; transform: translateY(0) scale(1); } 
      }
    </style>
    <script>
      function closeSubmissionOverlay() {
        const overlay = document.getElementById('submitSuccessOverlay');
        if(overlay) { overlay.style.opacity = '0'; setTimeout(() => overlay.remove(), 500); }
      }
      // Auto-dismiss after 7 seconds for smooth UX
      setTimeout(closeSubmissionOverlay, 7000);
    </script>
    <div class="alert alert-success" data-dismiss="5000">Success: Application submitted successfully! Awaiting admin review.</div>
  <?php endif; ?>

  <?php if ($rejectedFlag): ?><div class="alert alert-warning" data-dismiss="5000">Warning: Application rejected and logged.</div><?php endif; ?>
  <?php if ($error):        ?><div class="alert alert-danger">Error: <?= e($error) ?></div><?php endif; ?>
  <?php if ($success):      ?><div class="alert alert-success" data-dismiss="4000">Success: <?= e($success) ?></div><?php endif; ?>

  <!-- Search Bar -->
  <div class="card" style="margin-bottom:24px">
    <div class="card-body" style="padding:16px 20px">
      <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap" onsubmit="document.getElementById('loadBtn').innerHTML='🔍 Loading...'; document.getElementById('loadBtn').style.opacity='0.7';">
        <div class="form-group" style="margin:0;flex:1;min-width:240px">
          <label class="form-label">Application ID</label>
          <input class="form-control" name="app_id" id="appIdInput"
                 value="<?= e($searchId) ?>"
                 placeholder="e.g. APP-2024-001" autocomplete="off" required/>
        </div>
        <button class="btn btn-primary" type="submit" id="loadBtn">Load Application</button>
        <?php if ($app): ?>
        <a href="application.php" class="btn btn-light">Clear</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <?php if ($app): ?>
  <!-- Application loaded - Centered Professional Layout -->
  <div style="max-width: 900px; margin: 0 auto;">

    <?php if ($app['assigned_to'] != $uid): ?>
      <!-- Premium Assignment Bar -->
      <div class="card" style="display: flex; align-items: center; justify-content: space-between; padding: 15px 25px; margin-bottom: 25px; background: #fff; border-left: 5px solid var(--primary);">
        
        <!-- Left: Application ID -->
        <div style="display: flex; align-items: center; gap: 10px;">
          <div style="width: 35px; height: 35px; border-radius: 50%; background: #f0f0ff; display: flex; align-items: center; justify-content: center; color: var(--primary);">
            <i class="fa-solid fa-hashtag"></i>
          </div>
          <span style="font-weight: 700; font-size: 16px; color: var(--text);"><?= e($app['application_id']) ?></span>
        </div>

        <!-- Middle: Assignment Status/Previous Employee -->
        <div style="flex: 1; text-align: center; color: #64748b; font-size: 14px;">
          <?php if ($app['assigned_to']): ?>
            Currently assigned to: <strong style="color: var(--text);"><?= e($app['assigned_name']) ?></strong>
          <?php else: ?>
            Status: <span style="color: var(--warn); font-weight: 600;">Unassigned</span>
          <?php endif; ?>
        </div>

        <!-- Right: Action Button -->
        <form method="POST" style="margin: 0;" onsubmit="<?= $app['assigned_to'] ? "return confirm('Warning: Force assign this to yourself?')" : "" ?>">
          <input type="hidden" name="application_id" value="<?= e($app['application_id']) ?>">
          <?php if (!$app['assigned_to']): ?>
            <button type="submit" name="form_action" value="assign" class="btn btn-primary" style="padding: 10px 24px; border-radius: 30px;">Assign Myself</button>
          <?php else: ?>
            <button type="submit" name="form_action" value="force_assign" class="btn btn-danger" style="padding: 10px 24px; border-radius: 30px;">Force Assign</button>
          <?php endif; ?>
        </form>
      </div>
    <?php else: ?>

      <!-- Main Data Entry Form (Only visible if assigned to current user) -->
    <div class="card">
      <div class="card-header" style="background: #fdfbff;">
        <span class="card-title">Loan Data Entry Form</span>
        <span class="badge badge-<?= $app['status'] ?>"><?= strtoupper($app['status']) ?></span>
      </div>
      <div class="card-body" style="padding: 30px;">
          <form method="POST" action="save_application.php" id="dataForm">
            <input type="hidden" name="application_id" value="<?= e($app['application_id']) ?>"/>

            <!-- HEADER (LOCKED) -->
            <!-- Basic Info Section -->
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label">Applicant Name *</label>
                <input class="form-control" name="field_applicant_name" value="<?= e($savedData['applicant_name'] ?? '') ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">Loan Amount *</label>
                <input class="form-control" name="field_loan_amount" type="number" value="<?= e($savedData['loan_amount'] ?? '') ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">Date *</label>
                <input class="form-control" type="date" name="field_date" value="<?= e($savedData['date'] ?? date('Y-m-d')) ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">State (Set by Admin)</label>
                <input class="form-control" value="<?= e($app['state'] ?? 'NOT SET') ?>" disabled>
              </div>
              
              <!-- Dynamic Client Fields (Automatically Pre-filled) -->
              <?php foreach ($formFields as $field): ?>
                <div class="form-group">
                  <label class="form-label"><?= e($field['field_label']) ?> <?= $field['is_required'] ? '*' : '' ?></label>
                  <?php if ($field['field_type'] === 'select'): ?>
                    <select class="form-control" name="field_<?= e($field['field_name']) ?>" <?= $field['is_required'] ? 'required' : '' ?>>
                      <option value="">— Select —</option>
                      <?php $options = json_decode($field['field_options'], true) ?: []; ?>
                      <?php foreach ($options as $opt): ?>
                        <option value="<?= e($opt) ?>" <?= ($savedData[$field['field_name']] ?? '') === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                      <?php endforeach; ?>
                    </select>
                  <?php else: ?>
                    <input class="form-control" type="<?= e($field['field_type']) ?>" name="field_<?= e($field['field_name']) ?>" value="<?= e($savedData[$field['field_name']] ?? '') ?>" <?= $field['is_required'] ? 'required' : '' ?>>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- PDF LINK (Instead of Iframe) -->
            <div style="margin: 20px 0; padding: 15px; background: #f3f0ff; border-radius: 8px; border: 1px dashed #9b30c2; text-align: center;">
               <span style="font-size: 13px; color: #666; display: block; margin-bottom: 8px;">Check the source document before entry:</span>
               <a href="<?= e($app['pdf_link']) ?>" target="_blank" class="btn btn-primary btn-sm">
                 View PDF Document (Opens in new tab) ↗
               </a>
            </div>

            <div class="divider" style="margin: 25px 0;"></div>

            <!-- ORDERS -->
            <h4 style="margin-bottom: 15px; color: #444; display: flex; align-items: center; gap: 8px;">Survey Orders</h4>
            <div style="margin-top:10px; margin-bottom:10px;">
                <button type="button" class="btn btn-primary btn-sm" onclick="addOrder()">+ Add Order</button>
            </div>

            <div id="orders">
              <?php foreach($existingOrders as $oIdx => $o): $oNum = $oIdx + 1; ?>
                <div class="card order-block" style="margin-top:15px;padding:15px" data-order-index="<?= $oNum ?>">
                    <h4>Order <?= $oNum ?></h4>
                    <div class="form-grid">
                        <div class="form-group"><label class="form-label">District</label><input class="form-control" name="orders[<?= $oNum ?>][district]" value="<?= e($o['district']) ?>"></div>
                        <div class="form-group"><label class="form-label">Tehsil</label><input class="form-control" name="orders[<?= $oNum ?>][tehsil]" value="<?= e($o['tehsil']) ?>"></div>
                        <div class="form-group"><label class="form-label">Village</label><input class="form-control" name="orders[<?= $oNum ?>][village]" value="<?= e($o['village']) ?>"></div>
                        <div class="form-group"><label class="form-label">Survey Number</label><input class="form-control" name="orders[<?= $oNum ?>][survey]" value="<?= e($o['survey_number']) ?>"></div>
                    </div>
                    <br>
                    <button type="button" class="btn btn-info btn-sm" onclick="addOwner(<?= $oNum ?>)">+ Add Owner</button>
                    <div id="owners_<?= $oNum ?>">
                      <?php foreach($o['owners'] as $owIdx => $ow): $owNum = $owIdx + 1; ?>
                        <div class="card owner-block" style="margin-top:10px;padding:10px;background:#fafafa">
                            <div class="form-grid">
                                <div class="form-group"><label class="form-label">Owner Name</label>
                                  <input class="form-control" name="orders[<?= $oNum ?>][owners][<?= $owNum ?>][name]" value="<?= e($ow['owner_name']) ?>"></div>
                                <div class="form-group"><label class="form-label">Land Size</label>
                                  <input class="form-control" name="orders[<?= $oNum ?>][owners][<?= $owNum ?>][size]" value="<?= e($ow['land_size']) ?>"></div>
                                <div class="form-group"><label class="form-label">Share</label>
                                  <input class="form-control" name="orders[<?= $oNum ?>][owners][<?= $owNum ?>][share]" value="<?= e($ow['share_of_land']) ?>"></div>
                                <div class="form-group"><label class="form-label">Khata Number</label>
                                  <input class="form-control" name="orders[<?= $oNum ?>][owners][<?= $owNum ?>][khata]" value="<?= e($ow['khata_number']) ?>"></div>
                            </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                    <div style="margin-top:10px; text-align:right">
                        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.order-block').remove()">Remove Order</button>
                    </div>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="divider"></div>

            <!-- ACTION -->
            <?php if (!in_array($app['status'], ['submitted','approved'])): ?>
            <div style="display:flex;gap:10px">
              <button type="submit" name="form_action" value="draft" class="btn btn-warning" style="flex:1">Save Draft</button>
              <button type="submit" name="form_action" value="submit" class="btn btn-success" style="flex:1" onclick="return confirm('Submit this application?')">Submit</button>
            </div>
            <div style="margin-top:10px">
              <button type="button" class="btn btn-danger btn-block" onclick="openModal('rejectModal')">Reject Application</button>
            </div>
            <?php endif; ?>
          </form>
      </div>
    </div>
    <?php endif; ?>

  </div><!-- end centered container -->

  <?php else: ?>
  <!-- Empty State -->
  <div class="card">
    <div class="card-body">
      <div class="empty-state" style="padding:60px">
        <div class="empty-icon">...</div>
        <p style="font-size:16px;font-weight:600;margin-bottom:8px">Enter an Application ID above</p>
        <p>Type the Application ID in the search box and click <strong>Load Application</strong> to start data entry.</p>
      </div>
    </div>
  </div>
  <?php endif; ?>

</div>
<?php renderFooter(); ?>
</div>

<!-- REJECT MODAL -->
<div class="modal-overlay" id="rejectModal">
  <div class="modal-box">
    <div class="modal-title">Reject Application</div>
    <p style="font-size:13px;color:#666;margin-bottom:16px">
      Please provide a reason for rejection. This will be recorded in the system.
    </p>
    <form method="POST">
      <input type="hidden" name="application_id" value="<?= e($app['application_id'] ?? '') ?>"/>
      <input type="hidden" name="form_action"     value="reject"/>
      <div class="form-group">
        <label class="form-label">Reason *</label>
        <textarea class="form-control" name="reject_reason" rows="4" required maxlength="500"
          placeholder="Explain why this application is being rejected…"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" onclick="closeModal('rejectModal')">Cancel</button>
        <button type="submit" class="btn btn-danger">Confirm Reject</button>
      </div>
    </form>
  </div>
</div>

<script>
let orderCounter = <?= count($existingOrders) > 0 ? (max(array_column($existingOrders, 'id')) + 100) : 1 ?>;
let ownerCounter = 1000; // Unique counter to prevent collisions

function addOrder(){
    orderCounter++;
    let html = `
    <div class="card order-block" style="margin-top:15px;padding:15px" data-order-index="${orderCounter}">
        <h4>New Order</h4>
        <div class="form-grid">
            <div class="form-group"><label class="form-label">District</label><input class="form-control" name="orders[${orderCounter}][district]"></div>
            <div class="form-group"><label class="form-label">Tehsil</label><input class="form-control" name="orders[${orderCounter}][tehsil]"></div>
            <div class="form-group"><label class="form-label">Village</label><input class="form-control" name="orders[${orderCounter}][village]"></div>
            <div class="form-group"><label class="form-label">Survey Number</label><input class="form-control" name="orders[${orderCounter}][survey]"></div>
        </div>
        <br>
        <button type="button" class="btn btn-info btn-sm" onclick="addOwner(${orderCounter})">+ Add Owner</button>
        <div id="owners_${orderCounter}"></div>
        <div style="margin-top:10px; text-align:right">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.order-block').remove()">Remove Order</button>
        </div>
    </div>
    `;
    document.getElementById("orders").insertAdjacentHTML("beforeend", html);
}

function addOwner(orderId){
    ownerCounter++;
    let ownersContainer = document.getElementById("owners_"+orderId);
    let html = `
    <div class="card owner-block" style="margin-top:10px;padding:10px;background:#fafafa">
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Owner Name</label><input class="form-control" name="orders[${orderId}][owners][${ownerCounter}][name]"></div>
            <div class="form-group"><label class="form-label">Land Size</label><input class="form-control" name="orders[${orderId}][owners][${ownerCounter}][size]"></div>
            <div class="form-group"><label class="form-label">Share</label><input class="form-control" name="orders[${orderId}][owners][${ownerCounter}][share]"></div>
            <div class="form-group"><label class="form-label">Khata Number</label><input class="form-control" name="orders[${orderId}][owners][${ownerCounter}][khata]"></div>
        </div>
        <div style="text-align:right; margin-top:5px">
          <button type="button" class="btn btn-light btn-sm" onclick="this.closest('.owner-block').remove()" style="color:red">Remove Owner</button>
        </div>
    </div>
    `;
    ownersContainer.insertAdjacentHTML("beforeend", html);
}
</script>

<?php renderScripts(); ?>
