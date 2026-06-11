<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/Project.php';
Auth::requireLogin();

$project = new Project();
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    Auth::checkCSRF($_POST['csrf_token'] ?? '');
    $name        = trim($_POST['name']);
    $description = trim($_POST['description'] ?? '');
    $status      = $_POST['status'];
    $priority    = $_POST['priority'];
    $due_date    = $_POST['due_date'];

    if (!empty($name) && !empty($status) && !empty($due_date)) {
        if ($project->addProject($name, $description, $status, $priority, $due_date, $_SESSION['user_id'])) {
            header("Location: projects.php?success=Project+added+successfully");
            exit();
        } else { $error = "Failed to add project!"; }
    } else { $error = "Name, status and due date are required!"; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Project - MaGub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body data-bs-theme="dark">
<?php include 'includes/navbar.php'; ?>
<div class="container-fluid pt-5 mt-3 px-4">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="d-flex align-items-center mb-3">
        <a href="projects.php" class="btn btn-outline-secondary btn-sm me-3 rounded-circle" style="width: 32px; height: 32px; padding: 0; line-height: 30px;"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 fw-bold">New Project</h4>
      </div>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>
  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= Auth::generateCSRF() ?>">
        <div class="mb-3">
          <label class="form-label fw-semibold">Project Name *</label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Website Redesign" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="3" placeholder="Describe the project goals..."></textarea>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-6">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
              <option value="Pending">Pending</option>
              <option value="In Progress">In Progress</option>
              <option value="On Hold">On Hold</option>
              <option value="Completed">Completed</option>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold">Priority</label>
            <select name="priority" class="form-select">
              <option value="Medium">Medium</option>
              <option value="High">High</option>
              <option value="Low">Low</option>
            </select>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Due Date *</label>
          <input type="date" name="due_date" class="form-control" required min="<?= date('Y-m-d') ?>">
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-plus-lg me-1"></i>Create Project</button>
          <a href="projects.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
