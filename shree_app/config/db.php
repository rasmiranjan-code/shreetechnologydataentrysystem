<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'shree_app');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('BASE_URL', 'http://localhost/shree_app');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Optimization for higher concurrent users
    $pdo->exec("SET SESSION wait_timeout=30");

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Global Helper Functions
 */

function e($val) {
    return htmlspecialchars($val ?? '', ENT_QUOTES, 'UTF-8');
}

function currentUser() {
    return $_SESSION;
}

function requireLogin($role = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "/index.php");
        exit;
    }
    if ($role && $_SESSION['role'] !== $role) {
        die("Unauthorized access.");
    }
}

function logAction($pdo, $appId, $userId, $action, $reason = null) {
    $stmt = $pdo->prepare("INSERT INTO application_logs (application_id, user_id, action, reason) VALUES (?, ?, ?, ?)");
    $stmt->execute([$appId, $userId, $action, $reason]);
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}