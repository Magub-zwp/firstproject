<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/Project.php';
Auth::requireAdmin();

if (!isset($_GET['id'])) { header("Location: projects.php"); exit(); }
Auth::checkCSRF($_GET['token'] ?? '');

$projectObj = new Project();
$id = (int)$_GET['id'];

if ($projectObj->deleteProject($id)) {
    header("Location: projects.php?success=Project+deleted+successfully");
} else {
    header("Location: projects.php?error=Failed+to+delete+project");
}
exit();
