<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('admin');
$user = currentUser();

$id = intval($_GET['id'] ?? 0);
$app = $pdo->prepare("SELECT a.*, c.company_name FROM applications a JOIN clients c ON a.client_id=c.id WHERE a.id=?");
$app->execute([$id]);
$app = $app->fetch();

if (!$app) { echo '<p>Application not found.</p>'; exit; }

// Fetch dynamic form fields for this client
$fstmt = $pdo->prepare("SELECT * FROM form_fields WHERE client_id=? ORDER BY sort_order");
$fstmt->execute([$app['client_id']]);
$formFields = $fstmt->fetchAll();

// Fetch any saved data
$dstmt = $pdo->prepare("SELECT field_name, field_value FROM application_data WHERE application_id=?");
$dstmt->execute([$app['application_id']]);
$savedData = [];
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
unset($o);

renderHead('Edit Application');
renderTopbar();
renderSidebar();
?>
<div class="main-layout">
<div class="page-content">
    <div class="page-header">
        <div>
            <div class="page-title">Edit Application: <?= e($app['application_id']) ?></div>
            <div class="page-subtitle">Modifying data for client: <?= e($app['company_name']) ?></div>
        </div>
        <a href="view_application.php?id=<?= $id ?>" class="btn btn-light">← Back to View</a>
    </div>

    <div style="max-width: 900px; margin: 0 auto;">
        <div class="card">
            <div class="card-body" style="padding: 30px;">
                <form method="POST" action="save_edit_application.php">
                    <input type="hidden" name="id" value="<?= $id ?>"/>
                    <input type="hidden" name="application_id" value="<?= e($app['application_id']) ?>"/>

                    <h4 style="margin-bottom: 15px; color: var(--primary);">Basic Information</h4>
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
                            <input class="form-control" type="date" name="field_date" value="<?= e($savedData['date'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">State</label>
                            <input class="form-control" name="state" value="<?= e($app['state'] ?? '') ?>">
                        </div>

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

                    <div class="divider" style="margin: 30px 0;"></div>

                    <h4 style="margin-bottom: 15px; color: var(--primary); display: flex; align-items: center; gap: 8px;">Survey & Land Details</h4>
                    <div style="margin-bottom:15px;">
                        <button type="button" class="btn btn-primary btn-sm" onclick="addOrder()">+ Add New Order</button>
                    </div>

                    <div id="orders">
                        <?php foreach($existingOrders as $oIdx => $o): $oNum = $oIdx + 1; ?>
                            <div class="card order-block" style="margin-top:15px;padding:15px; background: #fafafa; border: 1px solid #ddd;" data-order-index="<?= $oNum ?>">
                                <div style="display:flex; justify-content: space-between; align-items:center; margin-bottom: 10px;">
                                    <h5 style="margin:0;">Order #<?= $oNum ?></h5>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.order-block').remove()">Remove Order</button>
                                </div>
                                <div class="form-grid">
                                    <div class="form-group"><label class="form-label">District</label><input class="form-control" name="orders[<?= $oNum ?>][district]" value="<?= e($o['district']) ?>"></div>
                                    <div class="form-group"><label class="form-label">Tehsil</label><input class="form-control" name="orders[<?= $oNum ?>][tehsil]" value="<?= e($o['tehsil']) ?>"></div>
                                    <div class="form-group"><label class="form-label">Village</label><input class="form-control" name="orders[<?= $oNum ?>][village]" value="<?= e($o['village']) ?>"></div>
                                    <div class="form-group"><label class="form-label">Survey Number</label><input class="form-control" name="orders[<?= $oNum ?>][survey]" value="<?= e($o['survey_number']) ?>"></div>
                                </div>
                                <div style="margin-top:15px;">
                                    <button type="button" class="btn btn-info btn-sm" onclick="addOwner(<?= $oNum ?>)">+ Add Owner</button>
                                </div>
                                <div id="owners_<?= $oNum ?>">
                                    <?php foreach($o['owners'] as $owIdx => $ow): $owNum = $owIdx + 1; ?>
                                        <div class="card owner-block" style="margin-top:10px;padding:12px;background:#fff; border: 1px solid #eee;">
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
                                            <div style="text-align:right; margin-top:8px">
                                                <button type="button" class="btn btn-light btn-sm" onclick="this.closest('.owner-block').remove()" style="color:red">Remove Owner</button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="divider" style="margin: 30px 0;"></div>

                    <div style="display:flex; gap:15px;">
                        <button type="submit" class="btn btn-primary btn-lg" style="flex:1">Save Changes</button>
                        <a href="view_application.php?id=<?= $id ?>" class="btn btn-light btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<script>
let orderCounter = <?= count($existingOrders) > 0 ? (max(array_column($existingOrders, 'id')) + 100) : 1 ?>;
let ownerCounter = 1000;

function addOrder(){
    orderCounter++;
    let html = `
    <div class="card order-block" style="margin-top:15px;padding:15px; background: #fafafa; border: 1px solid #ddd;" data-order-index="${orderCounter}">
        <div style="display:flex; justify-content: space-between; align-items:center; margin-bottom: 10px;">
            <h5 style="margin:0;">New Order</h5>
            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.order-block').remove()">🗑 Remove Order</button>
        </div>
        <div class="form-grid">
            <div class="form-group"><label class="form-label">District</label><input class="form-control" name="orders[${orderCounter}][district]"></div>
            <div class="form-group"><label class="form-label">Tehsil</label><input class="form-control" name="orders[${orderCounter}][tehsil]"></div>
            <div class="form-group"><label class="form-label">Village</label><input class="form-control" name="orders[${orderCounter}][village]"></div>
            <div class="form-group"><label class="form-label">Survey Number</label><input class="form-control" name="orders[${orderCounter}][survey]"></div>
        </div>
        <div style="margin-top:15px;">
            <button type="button" class="btn btn-info btn-sm" onclick="addOwner(${orderCounter})">+ Add Owner</button>
        </div>
        <div id="owners_${orderCounter}"></div>
    </div>
    `;
    document.getElementById("orders").insertAdjacentHTML("beforeend", html);
}

function addOwner(orderId){
    ownerCounter++;
    let ownersContainer = document.getElementById("owners_"+orderId);
    let html = `
    <div class="card owner-block" style="margin-top:10px;padding:12px;background:#fff; border: 1px solid #eee;">
        <div class="form-grid">
            <div class="form-group"><label class="form-label">Owner Name</label><input class="form-control" name="orders[${orderId}][owners][${ownerCounter}][name]"></div>
            <div class="form-group"><label class="form-label">Land Size</label><input class="form-control" name="orders[${orderId}][owners][${ownerCounter}][size]"></div>
            <div class="form-group"><label class="form-label">Share</label><input class="form-control" name="orders[${orderId}][owners][${ownerCounter}][share]"></div>
            <div class="form-group"><label class="form-label">Khata Number</label><input class="form-control" name="orders[${orderId}][owners][${ownerCounter}][khata]"></div>
        </div>
        <div style="text-align:right; margin-top:8px">
          <button type="button" class="btn btn-light btn-sm" onclick="this.closest('.owner-block').remove()" style="color:red">Remove Owner</button>
        </div>
    </div>
    `;
    ownersContainer.insertAdjacentHTML("beforeend", html);
}
</script>

<?php renderFooter(); renderScripts(); ?>