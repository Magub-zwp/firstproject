<?php
session_start();
require_once 'class/User.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request method!"]);
    exit();
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Please fill in both fields!"]);
    exit();
}

$user = new User();
if ($user->login($username, $password)) {
    $_SESSION['user_id'] = $user->getUserId($username); // ตรวจสอบว่ามีฟังก์ชันนี้ใน User.php
    $_SESSION['username'] = $username;
    
    echo json_encode([
        "status" => "success",
        "message" => "Login successful!",
        "redirect" => "dashboard.php",
        "session_id" => session_id() // ส่งค่า session id กลับไปตรวจสอบ
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Incorrect username or password!"]);
}
?>
