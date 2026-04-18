<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "config/db.php";

header('Content-Type: application/json');

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if(empty($email) || empty($password)){
    echo json_encode([
        "success" => false,
        "message" => "Email and Password required"
    ]);
    exit;
}

// DB से user fetch
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if($user){
    
    // password check
    if(password_verify($password, $user['password'])){

        // session set
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['client_id'] = $user['client_id'];

        echo json_encode([
            "success" => true,
            "user" => [
                "name" => $user['name'],
                "role" => $user['role']
            ]
        ]);

    } else {
        echo json_encode([
            "success" => false,
            "message" => "Wrong Password"
        ]);
    }

} else {
    echo json_encode([
        "success" => false,
        "message" => "User not found"
    ]);
}
?>