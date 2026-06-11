<?php
session_start();
require_once '../class/Auth.php';
require_once '../class/Notification.php';
Auth::requireLogin();
header('Content-Type: application/json');

$notif = new Notification();

if (isset($_GET['mark_all'])) {
    $notif->markAllRead($_SESSION['user_id']);
    echo json_encode(['status' => 'ok']);
    exit;
}
if (isset($_GET['mark_read'])) {
    $notif->markRead((int)$_GET['mark_read']);
    echo json_encode(['status' => 'ok']);
    exit;
}

echo json_encode($notif->getByUser($_SESSION['user_id']));
