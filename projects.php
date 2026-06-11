<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/Project.php';
Auth::requireLogin();

$project = new Project();
$search   = trim($_GET['search'] ?? '');
$status_f = $_GET['status'] ?? '';
$priority_f = $_GET['priority'] ?? '';
$projects = $project->getAllProjects($search, $status_f, $priority_f);

// Flash messages
$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects - MaGub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body data-bs-theme="dark">
<?php include 'includes/navbar.php'; ?>

<div class="container-fluid pt-5 mt-3 px-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-folder2-open me-2 text-primary"></i>All Projects</h4>
    <a href="add_project.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Project</a>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success alert-dismissible"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible"><i class="bi bi-x-circle me-2"></i><?= htmlspecialchars($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
  <?php endif; ?>

  <!-- Search & Filter -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <form method="GET" class="row g-2">
        <div class="col-md-5">
          <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control" placeholder="Search projects..." value="<?= htmlspecialchars($search) ?>">
          </div>
        </div>
        <div class="col-md-3">
          <select name="status" class="form-select">
            <option value="">All Statuses</option>
            <?php foreach (['Pending','In Progress','Completed','On Hold'] as $s): ?>
              <option value="<?= $s ?>" <?= $status_f == $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <select name="priority" class="form-select">
            <option value="">All Priorities</option>
            <?php foreach (['High','Medium','Low'] as $p): ?>
              <option value="<?= $p ?>" <?= $priority_f == $p ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
          <button type="submit" class="btn btn-primary flex-fill">Filter</button>
          <a href="projects.php" class="btn btn-outline-secondary">Clear</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Project Cards -->
  <div class="row g-3">
    <?php if (empty($projects)): ?>
      <div class="col-12 text-center py-5 text-muted">
        <i class="bi bi-folder-x fs-1 d-block mb-2"></i>No projects found
      </div>
    <?php else: ?>
    <?php foreach ($projects as $p):
      $statusColor = ['Pending'=>'secondary','In Progress'=>'primary','Completed'=>'success','On Hold'=>'warning'];
      $priorityColor = ['High'=>'danger','Medium'=>'warning','Low'=>'success'];
      $progress = $p['task_count'] > 0 ? round($p['done_count'] / $p['task_count'] * 100) : 0;
      $overdue = $p['due_date'] < date('Y-m-d') && $p['status'] !== 'Completed';
    ?>
    <div class="col-md-6 col-lg-4">
      <div class="card border-0 shadow-sm h-100 project-card">
        <div class="card-body">
          <div class="d-flex justify-content-between mb-2">
            <span class="badge bg-<?= $statusColor[$p['status']] ?>"><?= $p['status'] ?></span>
            <span class="badge bg-<?= $priorityColor[$p['priority']] ?>-subtle text-<?= $priorityColor[$p['priority']] ?> border border-<?= $priorityColor[$p['priority']] ?>-subtle"><?= $p['priority'] ?></span>
          </div>
          <h6 class="fw-bold mb-1"><?= htmlspecialchars($p['name']) ?></h6>
          <p class="text-muted small mb-2" style="min-height:2.5em"><?= htmlspecialchars(substr($p['description'] ?? '', 0, 80)) ?><?= strlen($p['description'] ?? '') > 80 ? '...' : '' ?></p>

          <!-- Progress bar -->
          <div class="mb-2">
            <div class="d-flex justify-content-between small text-muted mb-1">
              <span>Tasks: <?= $p['done_count'] ?>/<?= $p['task_count'] ?></span>
              <span><?= $progress ?>%</span>
            </div>
            <div class="progress" style="height:6px">
              <div class="progress-bar bg-<?= $progress == 100 ? 'success' : 'primary' ?>" style="width:<?= $progress ?>%"></div>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center small text-muted mb-3">
            <span><i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($p['due_date'])) ?>
              <?php if ($overdue): ?><span class="text-danger fw-semibold ms-1">(Overdue!)</span><?php endif; ?>
            </span>
            <span><i class="bi bi-person me-1"></i><?= htmlspecialchars($p['creator_name'] ?? '-') ?></span>
          </div>

          <div class="d-flex gap-2">
            <a href="project_detail.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary flex-fill">
              <i class="bi bi-eye me-1"></i>View
            </a>
            <?php if (Auth::isAdmin()): ?>
            <a href="edit_project.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-warning">
              <i class="bi bi-pencil"></i>
            </a>
            <a href="delete_project.php?id=<?= $p['id'] ?>&token=<?= Auth::generateCSRF() ?>" class="btn btn-sm btn-outline-danger" 
               onclick="return confirm('Delete this project and all its tasks?')">
              <i class="bi bi-trash"></i>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
