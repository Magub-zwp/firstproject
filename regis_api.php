<?php
session_start();
require_once 'class/User.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request method!"]);
    exit();
}

$username  = trim($_POST['username'] ?? '');
$password  = $_POST['password'] ?? '';
$email     = trim($_POST['email'] ?? '');
$full_name = trim($_POST['full_name'] ?? '');

if (empty($username) || empty($password) || empty($email)) {
    echo json_encode(["status" => "error", "message" => "Please fill in all required fields!"]);
    exit();
}

$user = new User();
if ($user->register($username, $password, $email, $full_name)) {
    echo json_encode(["status" => "success", "message" => "Registration successful! You can now login."]);
} else {
    echo json_encode(["status" => "error", "message" => "Username or email already exists!"]);
}
?>
