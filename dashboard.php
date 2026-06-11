<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/Project.php';
require_once 'class/Task.php';
require_once 'class/User.php';
Auth::requireLogin();

$project = new Project();
$task    = new Task();
$user    = new User();

$stats        = $project->getProjectStats();
$statusChart  = $project->getStatusChartData();
$priorityChart= $project->getPriorityChartData();
$monthlyData  = $project->getMonthlyData();
$myTasks      = $task->getMyTasks($_SESSION['user_id']);
$userCount    = Auth::isAdmin() ? $user->countUsers() : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - MaGub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body data-bs-theme="dark">
<?php include 'includes/navbar.php'; ?>

<div class="container-fluid pt-5 mt-3 px-4">

  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-0 fw-bold">Dashboard</h4>
      <small class="text-muted">Welcome back, <?= htmlspecialchars($_SESSION['full_name'] ?: $_SESSION['username']) ?>!</small>
    </div>
    <a href="add_project.php" class="btn btn-primary">
      <i class="bi bi-plus-lg me-1"></i>New Project
    </a>
  </div>

  <!-- Stat Cards -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="rounded-3 bg-primary bg-opacity-10 p-3 me-3"><i class="bi bi-folder2 text-primary fs-4"></i></div>
            <div>
              <div class="text-muted small">Total Projects</div>
              <div class="fw-bold fs-4"><?= $stats['total'] ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="rounded-3 bg-success bg-opacity-10 p-3 me-3"><i class="bi bi-check-circle text-success fs-4"></i></div>
            <div>
              <div class="text-muted small">Completed</div>
              <div class="fw-bold fs-4"><?= $stats['completed'] ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="rounded-3 bg-warning bg-opacity-10 p-3 me-3"><i class="bi bi-clock text-warning fs-4"></i></div>
            <div>
              <div class="text-muted small">In Progress</div>
              <div class="fw-bold fs-4"><?= $stats['in_progress'] ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <?php if (Auth::isAdmin()): ?>
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="rounded-3 bg-info bg-opacity-10 p-3 me-3"><i class="bi bi-people text-info fs-4"></i></div>
            <div>
              <div class="text-muted small">Team Members</div>
              <div class="fw-bold fs-4"><?= $userCount ?></div>
            </div>
          </div>
        </div>
      </div>
      <?php else: ?>
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="rounded-3 bg-danger bg-opacity-10 p-3 me-3"><i class="bi bi-exclamation-triangle text-danger fs-4"></i></div>
            <div>
              <div class="text-muted small">Overdue</div>
              <div class="fw-bold fs-4 text-danger"><?= $stats['overdue'] ?></div>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Charts + My Tasks -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">Project Status</h6>
          <canvas id="statusChart" height="200"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">Priority Breakdown</h6>
          <canvas id="priorityChart" height="200"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">Projects per Month</h6>
          <canvas id="monthlyChart" height="200"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- My Tasks -->
  <?php if (!empty($myTasks)): ?>
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold border-0 pt-3">
      <i class="bi bi-list-task me-2 text-primary"></i>My Pending Tasks
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr><th>Task</th><th>Project</th><th>Priority</th><th>Deadline</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($myTasks as $t): 
            $overdue = $t['deadline'] && $t['deadline'] < date('Y-m-d');
          ?>
          <tr>
            <td><a href="project_detail.php?id=<?= $t['project_id'] ?>#task-<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></a></td>
            <td><?= htmlspecialchars($t['project_name']) ?></td>
            <td><?php
              $pc = ['High'=>'danger','Medium'=>'warning','Low'=>'success'];
              echo "<span class='badge bg-{$pc[$t['priority']]}'>{$t['priority']}</span>";
            ?></td>
            <td class="<?= $overdue ? 'text-danger fw-semibold' : '' ?>">
              <?= $t['deadline'] ? date('d M Y', strtotime($t['deadline'])) : '-' ?>
              <?= $overdue ? '<i class="bi bi-exclamation-circle ms-1"></i>' : '' ?>
            </td>
            <td><span class="badge bg-secondary"><?= $t['status'] ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const statusData = <?= json_encode($statusChart) ?>;
const priorityData = <?= json_encode($priorityChart) ?>;
const monthlyData = <?= json_encode($monthlyData) ?>;

new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: statusData.map(d => d.status),
    datasets: [{ data: statusData.map(d => d.count),
      backgroundColor: ['#6c757d','#0d6efd','#198754','#ffc107'] }]
  },
  options: { plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('priorityChart'), {
  type: 'pie',
  data: {
    labels: priorityData.map(d => d.priority),
    datasets: [{ data: priorityData.map(d => d.count),
      backgroundColor: ['#198754','#ffc107','#dc3545'] }]
  },
  options: { plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('monthlyChart'), {
  type: 'bar',
  data: {
    labels: monthlyData.map(d => d.month),
    datasets: [{ label: 'Projects', data: monthlyData.map(d => d.count),
      backgroundColor: '#0d6efd88', borderColor: '#0d6efd', borderWidth: 1 }]
  },
  options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>
</body>
</html>
