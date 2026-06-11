<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/Project.php';
Auth::requireAdmin();

$projectObj = new Project();
if (!isset($_GET['id'])) { header("Location: projects.php"); exit(); }
$id   = (int)$_GET['id'];
$proj = $projectObj->getProjectById($id);
if (!$proj) { header("Location: projects.php"); exit(); }

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    Auth::checkCSRF($_POST['csrf_token'] ?? '');
    $name        = trim($_POST['name']);
    $description = trim($_POST['description'] ?? '');
    $status      = $_POST['status'];
    $priority    = $_POST['priority'];
    $due_date    = $_POST['due_date'];
    if (!empty($name) && !empty($status) && !empty($due_date)) {
        if ($projectObj->updateProject($id, $name, $description, $status, $priority, $due_date)) {
            header("Location: projects.php?success=Project+updated");
            exit();
        } else { $error = "Failed to update!"; }
    } else { $error = "All required fields must be filled."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Project - MaGub</title>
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
        <h4 class="mb-0 fw-bold">Edit Project</h4>
      </div>
      <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
      <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= Auth::generateCSRF() ?>">
        <div class="mb-3">
          <label class="form-label fw-semibold">Project Name *</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($proj['name']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($proj['description'] ?? '') ?></textarea>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-6">
            <label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
              <?php foreach (['Pending','In Progress','Completed','On Hold'] as $s): ?>
                <option value="<?= $s ?>" <?= $proj['status']==$s?'selected':'' ?>><?= $s ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label fw-semibold">Priority</label>
            <select name="priority" class="form-select">
              <?php foreach (['High','Medium','Low'] as $p): ?>
                <option value="<?= $p ?>" <?= $proj['priority']==$p?'selected':'' ?>><?= $p ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Due Date *</label>
          <input type="date" name="due_date" class="form-control" value="<?= htmlspecialchars($proj['due_date']) ?>" required>
        </div>
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-warning flex-fill"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
          <a href="project_detail.php?id=<?= $id ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
