<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/layout.php';
requireLogin('admin');

// =============================
// GOOGLE SHEET AUTO IMPORT
// =============================
$success = '';
$error = '';

if (isset($_GET['auto_import'])) {

    try {
        $url = "https://docs.google.com/spreadsheets/d/1EyNQd1M_V0xVt0GwQj0kwGxnUrSu_a9Acs6Yf0PfXuk/gviz/tq?tqx=out:json&tq&gid=0";

        $json = file_get_contents($url);

        if (!$json) {
            throw new Exception("Failed to fetch Google Sheet.");
        }

        // Clean JSON
        $json = substr($json, strpos($json, "{"));
        $json = substr($json, 0, strrpos($json, "}") + 1);

        $data = json_decode($json, true);

        if (!$data) {
            throw new Exception("Invalid JSON from Google Sheet.");
        }

        $stmt = $pdo->prepare(
            "INSERT IGNORE INTO applications (application_id, client_id, pdf_link, status)
             VALUES (?, ?, ?, 'pending')"
        );

        $imported = 0;

        foreach ($data['table']['rows'] as $row) {

            $application_id = $row['c'][0]['v'] ?? '';
            $client_id      = $row['c'][1]['v'] ?? '';
            $pdf_link       = $row['c'][2]['v'] ?? '';

            if (!empty($application_id) && !empty($client_id) && !empty($pdf_link)) {
                $stmt->execute([$application_id, $client_id, $pdf_link]);
                $imported += $stmt->rowCount();
            }
        }

        $success = "Auto imported {$imported} applications from Google Sheet.";

    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// =============================
// CSV IMPORT
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'import') {

    $client_id = intval($_POST['client_id'] ?? 0);
    $raw       = trim($_POST['csv_data'] ?? '');

    if (!$client_id || !$raw) {
        $error = 'Please select client and paste CSV.';
    } else {

        $lines = explode("\n", $raw);

        $stmt = $pdo->prepare(
            "INSERT IGNORE INTO applications (application_id, client_id, pdf_link, status)
             VALUES (?, ?, ?, 'pending')"
        );

        $imported = 0;

        foreach ($lines as $line) {
            $parts = str_getcsv(trim($line));

            if (count($parts) >= 2 && $parts[0] && $parts[1]) {
                $stmt->execute([trim($parts[0]), $client_id, trim($parts[1])]);
                $imported += $stmt->rowCount();
            }
        }

        $success = "Imported {$imported} applications.";
    }
}

// =============================
// SINGLE ADD
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'single') {

    $client_id = intval($_POST['client_id'] ?? 0);
    $app_id    = trim($_POST['application_id'] ?? '');
    $pdf_link  = trim($_POST['pdf_link'] ?? '');
    $state     = trim($_POST['state'] ?? '');

    if (!$client_id || !$app_id || !$pdf_link || !$state) {
        $error = 'All fields required.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO applications (application_id, client_id, pdf_link, state, status)
                 VALUES (?, ?, ?, ?, 'pending')"
            );
            $stmt->execute([$app_id, $client_id, $pdf_link, $state]);

            $success = "Application added successfully.";

        } catch (PDOException $e) {
            $error = 'Error: Application already exists.';
        }
    }
}

// =============================
// FETCH CLIENTS
// =============================
$clients = $pdo->query("SELECT * FROM clients ORDER BY company_name")->fetchAll();

renderHead('Import Applications');
renderTopbar();
renderSidebar();
?>

<div class="main-layout">
<div class="page-content">

<div class="page-header">
  <div>
    <div class="page-title">Import Applications</div>
    <div class="page-subtitle">Google Sheet + CSV + Manual Add</div>
  </div>
</div>

<?php if ($success): ?>
<div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<!-- 🔥 AUTO IMPORT BUTTON -->
<a href="import.php?auto_import=1" class="btn btn-success" style="margin-bottom:20px">
    Auto Import from Google Sheet
</a>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">

<!-- SINGLE ADD -->
<div class="card">
<div class="card-header">Add Application</div>
<div class="card-body">
<form method="POST">
<input type="hidden" name="action" value="single">

<select name="client_id" class="form-control" required>
<option value="">Select Client</option>
<?php foreach ($clients as $c): ?>
<option value="<?= $c['id'] ?>"><?= e($c['company_name']) ?></option>
<?php endforeach; ?>
</select>

<input type="text" name="application_id" placeholder="Application ID" class="form-control" required>

<input type="text" name="state" placeholder="State Name (e.g. ODISHA, BIHAR)" class="form-control" required>

<input type="text" name="pdf_link" placeholder="Google Drive Link" class="form-control" required>

<button class="btn btn-primary">Add</button>
</form>
</div>
</div>

<!-- CSV IMPORT -->
<div class="card">
<div class="card-header">CSV Import</div>
<div class="card-body">
<form method="POST">
<input type="hidden" name="action" value="import">

<select name="client_id" class="form-control" required>
<option value="">Select Client</option>
<?php foreach ($clients as $c): ?>
<option value="<?= $c['id'] ?>"><?= e($c['company_name']) ?></option>
<?php endforeach; ?>
</select>

<textarea name="csv_data" rows="8" class="form-control"
placeholder="APP001,https://drive.google.com/file/d/..."></textarea>

<button class="btn btn-primary">Import CSV</button>
</form>
</div>
</div>

</div>

</div>
</div>

<?php renderFooter(); ?>
<?php renderScripts(); ?>