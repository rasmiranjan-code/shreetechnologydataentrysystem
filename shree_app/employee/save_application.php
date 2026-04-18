<?php
require_once __DIR__ . '/../config/db.php';
requireLogin('employee');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid Request");
}

$user = currentUser();
// login.php में ID 'user_id' की (key) में स्टोर है
$uid = $user['user_id'];
// session check
$uid = $_SESSION['user_id'] ?? null;

// 👉 Application ID hidden input से लेना होगा
$application_id = $_POST['application_id'] ?? '';

if (!$application_id) {
    die("Application ID missing");
}

// फॉर्म एक्शन चेक करें (draft या submit)
$action_type = $_POST['form_action'] ?? 'submit';
$status = ($action_type === 'draft') ? 'draft' : 'submitted';

try {

    // =========================
    // START TRANSACTION
    // =========================
    $pdo->beginTransaction();

    // =========================
    // SAVE BASIC FIELDS (field_applicant_name, etc.)
    // =========================
    // Filter out dynamic fields and update application_data table
    foreach ($_POST as $key => $val) {
        if (strpos($key, 'field_') === 0) {
            $fieldName = substr($key, 6); // remove 'field_' prefix
            $stmt = $pdo->prepare("
                INSERT INTO application_data (application_id, field_name, field_value)
                VALUES (?,?,?)
            ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), updated_at = NOW()
            ");
            $stmt->execute([$application_id, $fieldName, $val]);
        }
    }

    // =========================
    // DELETE OLD DATA (if edit)
    // CLEANUP OLD LAND DATA
    // =========================
    // Deleting from application_orders will automatically delete from order_owners 
    // because of the ON DELETE CASCADE foreign key.
    $pdo->prepare("DELETE FROM application_orders WHERE application_id = ?")->execute([$application_id]);

    // =========================
    // INSERT ORDERS
    // =========================
    if (!empty($_POST['orders'])) {
        $stmtOrder = $pdo->prepare("INSERT INTO application_orders (application_id, district, tehsil, village, survey_number) VALUES (?, ?, ?, ?, ?)");
        $stmtOwner = $pdo->prepare("INSERT INTO order_owners (order_id, owner_name, land_size, share_of_land, khata_number) VALUES (?, ?, ?, ?, ?)");

        foreach ($_POST['orders'] as $order) {
            $district = $order['district'] ?? '';
            $tehsil   = $order['tehsil'] ?? '';
            $village  = $order['village'] ?? '';
            $survey   = $order['survey'] ?? '';

            // Skip truly empty order blocks
            if (empty(trim($district)) && empty(trim($survey)) && empty(trim($village))) continue;

            $stmtOrder->execute([$application_id, $district, $tehsil, $village, $survey]);
            $order_id = $pdo->lastInsertId();

            // =========================
            // INSERT OWNERS
            // =========================
            if (!empty($order['owners'])) {
                foreach ($order['owners'] as $owner) {
                    $name  = $owner['name'] ?? '';
                    $size  = $owner['size'] ?? '';
                    $share = $owner['share'] ?? '';
                    $khata = $owner['khata'] ?? '';

                    // Skip empty owner rows
                    if (empty(trim($name)) && empty(trim($khata))) continue;

                    $stmtOwner->execute([$order_id, $name, $size, $share, $khata]);
                }
            }
        }
    }

    // =========================
    // UPDATE APPLICATION STATUS
    // =========================
    $pdo->prepare("UPDATE applications SET status = ?, assigned_to = ? WHERE application_id = ?")
        ->execute([$status, $uid, $application_id]);

    // =========================
    // LOG ACTION
    // =========================
    logAction($pdo, $application_id, $uid, $action_type);

    // =========================
    // COMMIT
    // =========================
    $pdo->commit();

    // वापस एप्लीकेशन पेज पर भेजें
    header("Location: application.php?app_id=" . urlencode($application_id) . "&" . ($status === 'draft' ? 'saved=1' : 'submitted=1'));
    exit;

} catch (Exception $e) {

    $pdo->rollBack();

    echo "❌ Error: " . $e->getMessage();
}