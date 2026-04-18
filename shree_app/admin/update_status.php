<?php
require_once __DIR__ . '/../config/db.php';
requireLogin('admin');

$id = intval($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

if ($action === 'approve') {
    $status = 'approved';
    // update status
    $stmt = $pdo->prepare("UPDATE applications SET status=?, updated_at=NOW() WHERE id=?");
    $stmt->execute([$status, $id]);
} elseif ($action === 'reject') {
    $pdo->prepare("UPDATE applications SET status='rejected', updated_at=NOW() WHERE id=?")->execute([$id]);
} elseif ($action === 'undo_reject') {
    // Get App ID first for cleanup
    $getApp = $pdo->prepare("SELECT application_id FROM applications WHERE id=?");
    $getApp->execute([$id]);
    $appId = $getApp->fetchColumn();

    // Trusted Clean: Delete data, orders, and logs associated with entries
    $pdo->prepare("DELETE FROM application_data WHERE application_id=?")->execute([$appId]);
    $pdo->prepare("DELETE FROM application_orders WHERE application_id=?")->execute([$appId]);
    $pdo->prepare("UPDATE applications SET status='pending', assigned_to=NULL, updated_at=NOW() WHERE id=?")->execute([$id]);
} else {
    die("Invalid action");
}
header("Location: applications.php");
exit;