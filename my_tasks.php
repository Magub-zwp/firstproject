<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/Task.php';
Auth::requireLogin();

$taskObj = new Task();
$tasks   = $taskObj->getMyTasks($_SESSION['user_id']);
$statusColors   = ['Todo'=>'secondary','In Progress'=>'primary','Done'=>'success'];
$priorityColors = ['High'=>'danger','Medium'=>'warning','Low'=>'success'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Tasks - MaGub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body data-bs-theme="dark">
<?php include 'includes/navbar.php'; ?>
<div class="container-fluid pt-5 mt-3 px-4">
  <h4 class="fw-bold mb-4"><i class="bi bi-list-task me-2 text-primary"></i>My Tasks</h4>
  <?php if (empty($tasks)): ?>
    <div class="text-center py-5 text-muted">
      <i class="bi bi-check-circle fs-1 d-block mb-2 text-success"></i>
      <h5>All caught up!</h5><p>No pending tasks assigned to you.</p>
    </div>
  <?php else: ?>
  <div class="row g-3">
    <?php foreach ($tasks as $t):
      $overdue = $t['deadline'] && $t['deadline'] < date('Y-m-d');
    ?>
    <div class="col-md-6 col-lg-4">
      <div class="card border-0 shadow-sm h-100 <?= $overdue?'border-start border-danger border-3':'' ?>">
        <div class="card-body">
          <div class="d-flex justify-content-between mb-2">
            <span class="badge bg-<?= $statusColors[$t['status']] ?>"><?= $t['status'] ?></span>
            <span class="badge bg-<?= $priorityColors[$t['priority']] ?>-subtle text-<?= $priorityColors[$t['priority']] ?> border"><?= $t['priority'] ?></span>
          </div>
          <h6 class="fw-semibold mb-1"><?= htmlspecialchars($t['name']) ?></h6>
          <div class="small text-muted mb-2"><i class="bi bi-folder2 me-1"></i><?= htmlspecialchars($t['project_name']) ?></div>
          <?php if ($t['deadline']): ?>
          <div class="small <?= $overdue?'text-danger fw-semibold':' text-muted' ?>">
            <i class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($t['deadline'])) ?>
            <?= $overdue ? ' ⚠️ Overdue!' : '' ?>
          </div>
          <?php endif; ?>
          <a href="project_detail.php?id=<?= $t['project_id'] ?>#task-<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary mt-2 w-100">
            <i class="bi bi-arrow-right-circle me-1"></i>View Task
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
