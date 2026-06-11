<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/Project.php';
require_once 'class/Task.php';
Auth::requireLogin();

$type   = $_GET['type'] ?? 'csv';
$projId = $_GET['project_id'] ?? null;

$projectObj = new Project();
$taskObj    = new Task();

$projects = $projId
    ? [$projectObj->getProjectById($projId)]
    : $projectObj->getAllProjects();

if ($type === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="projects_' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM

    fputcsv($out, ['Project Name','Description','Status','Priority','Due Date','Tasks Total','Tasks Done','Progress %']);
    foreach ($projects as $p) {
        if (!$p) continue;
        $stats = $taskObj->getTaskStats($p['id']);
        $prog  = $stats['total'] > 0 ? round($stats['done'] / $stats['total'] * 100) : 0;
        fputcsv($out, [
            $p['name'],
            $p['description'] ?? '',
            $p['status'],
            $p['priority'],
            $p['due_date'],
            $stats['total'],
            $stats['done'],
            $prog . '%'
        ]);
    }

    // Tasks sheet (append after blank line)
    fputcsv($out, []);
    fputcsv($out, ['Project','Task Name','Description','Status','Priority','Assigned To','Deadline']);
    foreach ($projects as $p) {
        if (!$p) continue;
        $tasks = $taskObj->getTasksByProject($p['id']);
        foreach ($tasks as $t) {
            fputcsv($out, [
                $p['name'],
                $t['name'],
                $t['description'] ?? '',
                $t['status'],
                $t['priority'],
                $t['assignee_name'] ?? '',
                $t['deadline'] ?? ''
            ]);
        }
    }
    fclose($out);
    exit();
}

// HTML/Print version
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Project Report - <?= date('d M Y') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print { .no-print { display: none !important; } body { font-size: 12px; } }
    .priority-High { color: #dc3545; } .priority-Medium { color: #ffc107; } .priority-Low { color: #198754; }
  </style>
</head>
<body class="p-4">
  <div class="no-print mb-3 d-flex gap-2">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print / Save PDF</button>
    <a href="export.php?type=csv" class="btn btn-success"><i class="bi bi-filetype-csv me-1"></i>Export CSV</a>
    <a href="projects.php" class="btn btn-outline-secondary">Back</a>
  </div>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

  <h3 class="fw-bold mb-1">Project Report</h3>
  <p class="text-muted">Generated: <?= date('d F Y, H:i') ?></p>
  <hr>

  <?php foreach ($projects as $p):
    if (!$p) continue;
    $tasks = $taskObj->getTasksByProject($p['id']);
    $stats = $taskObj->getTaskStats($p['id']);
    $prog  = $stats['total'] > 0 ? round($stats['done'] / $stats['total'] * 100) : 0;
  ?>
  <div class="mb-4">
    <div class="d-flex justify-content-between align-items-start">
      <div>
        <h5 class="fw-bold mb-0"><?= htmlspecialchars($p['name']) ?></h5>
        <small class="text-muted"><?= htmlspecialchars($p['description'] ?? '') ?></small>
      </div>
      <div class="text-end">
        <span class="badge bg-primary"><?= $p['status'] ?></span>
        <span class="badge bg-secondary ms-1"><?= $p['priority'] ?></span>
        <div class="small text-muted mt-1">Due: <?= date('d M Y', strtotime($p['due_date'])) ?></div>
      </div>
    </div>
    <div class="progress mt-2 mb-3" style="height:6px">
      <div class="progress-bar" style="width:<?= $prog ?>%"></div>
    </div>

    <?php if (!empty($tasks)): ?>
    <table class="table table-sm table-bordered">
      <thead class="table-light"><tr><th>Task</th><th>Status</th><th>Priority</th><th>Assigned</th><th>Deadline</th></tr></thead>
      <tbody>
        <?php foreach ($tasks as $t): ?>
        <tr>
          <td><?= htmlspecialchars($t['name']) ?></td>
          <td><?= $t['status'] ?></td>
          <td class="priority-<?= $t['priority'] ?>"><?= $t['priority'] ?></td>
          <td><?= htmlspecialchars($t['assignee_name'] ?? '-') ?></td>
          <td><?= $t['deadline'] ? date('d M Y', strtotime($t['deadline'])) : '-' ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
  <hr>
  <?php endforeach; ?>
</body></html>
