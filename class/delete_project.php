<?php
require_once 'User.php';
require_once 'Project.php';
session_start();

// ตรวจสอบว่าผู้ใช้ล็อกอินอยู่หรือไม่
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$project = new Project();

// ตรวจสอบว่ามี ID โปรเจกต์หรือไม่
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$projectId = $_GET['id'];
if ($project->deleteProject($projectId)) {
    header("Location: dashboard.php?success=Project deleted successfully");
    exit();
} else {
    header("Location: dashboard.php?error=Failed to delete project");
    exit();
}
?>
