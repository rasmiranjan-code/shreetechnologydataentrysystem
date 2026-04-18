<?php
require_once __DIR__ . '/../config/db.php';
requireLogin('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid Request");
}

$user = currentUser();
$uid = $user['user_id'];

$id = intval($_POST['id'] ?? 0);
$application_id = $_POST['application_id'] ?? '';

if (!$id || !$application_id) {
    die("Missing identification parameters");
}

try {
    $pdo->beginTransaction();

    // 1. Update State in applications table
    if (isset($_POST['state'])) {
        $pdo->prepare("UPDATE applications SET state = ? WHERE id = ?")->execute([$_POST['state'], $id]);
    }

    // 2. Save dynamic fields
    $stmtData = $pdo->prepare("
        INSERT INTO application_data (application_id, field_name, field_value)
        VALUES (?,?,?)
        ON DUPLICATE KEY UPDATE field_value = VALUES(field_value), updated_at = NOW()
    ");

    foreach ($_POST as $key => $val) {
        if (strpos($key, 'field_') === 0) {
            $fieldName = substr($key, 6);
            $stmtData->execute([$application_id, $fieldName, $val]);
        }
    }

    // 3. Cleanup and Re-insert Orders & Owners
    $pdo->prepare("DELETE FROM application_orders WHERE application_id = ?")->execute([$application_id]);

    if (!empty($_POST['orders'])) {
        $stmtOrder = $pdo->prepare("INSERT INTO application_orders (application_id, district, tehsil, village, survey_number) VALUES (?, ?, ?, ?, ?)");
        $stmtOwner = $pdo->prepare("INSERT INTO order_owners (order_id, owner_name, land_size, share_of_land, khata_number) VALUES (?, ?, ?, ?, ?)");

        foreach ($_POST['orders'] as $order) {
            $district = $order['district'] ?? '';
            $tehsil   = $order['tehsil'] ?? '';
            $village  = $order['village'] ?? '';
            $survey   = $order['survey'] ?? '';

            if (empty(trim($district)) && empty(trim($survey)) && empty(trim($village))) continue;

            $stmtOrder->execute([$application_id, $district, $tehsil, $village, $survey]);
            $order_id = $pdo->lastInsertId();

            if (!empty($order['owners'])) {
                foreach ($order['owners'] as $owner) {
                    $name  = $owner['name'] ?? '';
                    $size  = $owner['size'] ?? '';
                    $share = $owner['share'] ?? '';
                    $khata = $owner['khata'] ?? '';

                    if (empty(trim($name)) && empty(trim($khata))) continue;

                    $stmtOwner->execute([$order_id, $name, $size, $share, $khata]);
                }
            }
        }
    }

    // 4. Log the admin modification
    logAction($pdo, $application_id, $uid, 'submit', 'Application data modified by Admin');

    // 5. Update updated_at
    $pdo->prepare("UPDATE applications SET updated_at = NOW() WHERE id = ?")->execute([$id]);

    $pdo->commit();

    header("Location: view_application.php?id=" . $id . "&edited=1");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}