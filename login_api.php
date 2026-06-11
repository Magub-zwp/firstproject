<?php
session_start();
require_once 'class/User.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request method!"]);
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Please fill in all fields!"]);
    exit();
}

$user = new User();
if ($user->login($username, $password)) {
    echo json_encode(["status" => "success", "message" => "Login successful!", "redirect" => "dashboard.php"]);
} else {
    echo json_encode(["status" => "error", "message" => "Incorrect username or password!"]);
}
?>
