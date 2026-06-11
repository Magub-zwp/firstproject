<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/Project.php';
require_once 'class/Task.php';
require_once 'class/User.php';
require_once 'class/Notification.php';
Auth::requireLogin();

if (!isset($_GET['id'])) { header("Location: projects.php"); exit(); }
$id = (int)$_GET['id'];

$projectObj = new Project();
$taskObj    = new Task();
$userObj    = new User();
$notifObj   = new Notification();

$proj = $projectObj->getProjectById($id);
if (!$proj) { header("Location: projects.php"); exit(); }

$tasks    = $taskObj->getTasksByProject($id);
$taskStats= $taskObj->getTaskStats($id);
$users    = $userObj->getAllUsers();
$progress = $taskStats['total'] > 0 ? round($taskStats['done'] / $taskStats['total'] * 100) : 0;

// Handle task actions
$msg = ''; $msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::checkCSRF($_POST['csrf_token'] ?? '');
    $action = $_POST['action'] ?? '';

    if ($action === 'add_task') {
        $tid = $taskObj->createTask(
            $id,
            trim($_POST['name']),
            trim($_POST['description'] ?? ''),
            $_POST['status'],
            $_POST['priority'],
            $_POST['assigned_to'] ?: null,
            $_POST['deadline'] ?: null,
            $_SESSION['user_id']
        );
        if ($tid) {
            // Notify assigned user
            if ($_POST['assigned_to']) {
                $notifObj->create(
                    $_POST['assigned_to'],
                    'task_assigned',
                    "You've been assigned to task \"" . trim($_POST['name']) . "\" in project \"" . $proj['name'] . "\"",
                    $tid, 'task'
                );
            }
            $msg = 'Task added successfully!';
        } else { $msg = 'Failed to add task.'; $msgType = 'danger'; }
    }

    if ($action === 'update_task') {
        $ok = $taskObj->updateTask(
            (int)$_POST['task_id'],
            trim($_POST['name']),
            trim($_POST['description'] ?? ''),
            $_POST['status'],
            $_POST['priority'],
            $_POST['assigned_to'] ?: null,
            $_POST['deadline'] ?: null
        );
        $msg = $ok ? 'Task updated!' : 'Failed to update task.';
        $msgType = $ok ? 'success' : 'danger';
    }

    if ($action === 'delete_task') {
        $ok = $taskObj->deleteTask((int)$_POST['task_id']);
        $msg = $ok ? 'Task deleted.' : 'Failed to delete task.';
        $msgType = $ok ? 'success' : 'danger';
    }

    if ($action === 'add_comment') {
        $comment = trim($_POST['comment'] ?? '');
        if ($comment) {
            $taskObj->addComment((int)$_POST['task_id'], $_SESSION['user_id'], $comment);
        }
        // redirect to prevent resubmit
        header("Location: project_detail.php?id=$id#task-" . (int)$_POST['task_id']);
        exit();
    }

    if ($action === 'delete_comment') {
        $taskObj->deleteComment((int)$_POST['comment_id'], $_SESSION['user_id']);
        header("Location: project_detail.php?id=$id#task-" . (int)$_POST['task_id']);
        exit();
    }

    // Refresh
    $tasks     = $taskObj->getTasksByProject($id);
    $taskStats = $taskObj->getTaskStats($id);
    $progress  = $taskStats['total'] > 0 ? round($taskStats['done'] / $taskStats['total'] * 100) : 0;
}

$statusColors   = ['Todo'=>'secondary','In Progress'=>'primary','Done'=>'success'];
$priorityColors = ['High'=>'danger','Medium'=>'warning','Low'=>'success'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($proj['name']) ?> - MaGub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body data-bs-theme="dark">
<?php include 'includes/navbar.php'; ?>

<div class="container-fluid pt-5 mt-3 px-4">

  <?php if ($msg): ?>
    <div class="alert alert-<?= $msgType ?> alert-dismissible"><i class="bi bi-<?= $msgType=='success'?'check-circle':'x-circle' ?> me-2"></i><?= htmlspecialchars($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
  <?php endif; ?>

  <!-- Project Header -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
          <div class="d-flex align-items-center gap-2 mb-1">
            <a href="projects.php" class="btn btn-outline-secondary btn-sm me-2 rounded-circle" style="width: 32px; height: 32px; padding: 0; line-height: 30px;"><i class="bi bi-arrow-left"></i></a>
            <h4 class="fw-bold mb-0"><?= htmlspecialchars($proj['name']) ?></h4>
            <span class="badge bg-<?= ['Pending'=>'secondary','In Progress'=>'primary','Completed'=>'success','On Hold'=>'warning'][$proj['status']] ?>">
              <?= $proj['status'] ?>
            </span>
            <span class="badge bg-<?= $priorityColors[$proj['priority']] ?>-subtle text-<?= $priorityColors[$proj['priority']] ?> border">
              <?= $proj['priority'] ?>
            </span>
          </div>
          <p class="text-muted mb-2"><?= htmlspecialchars($proj['description'] ?? '') ?></p>
          <small class="text-muted">
            <i class="bi bi-calendar3 me-1"></i>Due: <strong><?= date('d M Y', strtotime($proj['due_date'])) ?></strong>
            &nbsp;|&nbsp;
            <i class="bi bi-person me-1"></i><?= htmlspecialchars($proj['creator_name'] ?? '-') ?>
          </small>
        </div>
        <?php if (Auth::isAdmin()): ?>
        <div class="d-flex gap-2">
          <a href="edit_project.php?id=<?= $id ?>" class="btn btn-outline-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit Project</a>
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">
            <i class="bi bi-plus-lg me-1"></i>Add Task
          </button>
        </div>
        <?php else: ?>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addTaskModal">
          <i class="bi bi-plus-lg me-1"></i>Add Task
        </button>
        <?php endif; ?>
      </div>

      <!-- Progress -->
      <div class="mt-3">
        <div class="d-flex justify-content-between small text-muted mb-1">
          <span>Progress: <?= $taskStats['done'] ?>/<?= $taskStats['total'] ?> tasks done</span>
          <span><?= $progress ?>%</span>
        </div>
        <div class="progress" style="height:8px">
          <div class="progress-bar bg-<?= $progress==100?'success':'primary' ?> transition" style="width:<?= $progress ?>%"></div>
        </div>
      </div>

      <!-- Task Stats mini -->
      <div class="row g-2 mt-2">
        <div class="col"><div class="text-center p-2 bg-secondary bg-opacity-10 rounded"><div class="fw-bold"><?= $taskStats['todo'] ?></div><div class="small text-muted">Todo</div></div></div>
        <div class="col"><div class="text-center p-2 bg-primary bg-opacity-10 rounded"><div class="fw-bold text-primary"><?= $taskStats['in_progress'] ?></div><div class="small text-muted">In Progress</div></div></div>
        <div class="col"><div class="text-center p-2 bg-success bg-opacity-10 rounded"><div class="fw-bold text-success"><?= $taskStats['done'] ?></div><div class="small text-muted">Done</div></div></div>
        <div class="col"><div class="text-center p-2 bg-info bg-opacity-10 rounded"><div class="fw-bold text-info"><?= $taskStats['total'] ?></div><div class="small text-muted">Total</div></div></div>
      </div>
    </div>
  </div>

  <!-- Task List -->
  <h5 class="fw-semibold mb-3"><i class="bi bi-list-task me-2 text-primary"></i>Tasks</h5>

  <?php if (empty($tasks)): ?>
    <div class="text-center py-5 text-muted">
      <i class="bi bi-inbox fs-1 d-block mb-2"></i>No tasks yet. Add the first task!
    </div>
  <?php else: ?>
  <?php foreach ($tasks as $t):
    $comments = $taskObj->getComments($t['id']);
    $overdue  = $t['deadline'] && $t['deadline'] < date('Y-m-d') && $t['status'] !== 'Done';
  ?>
  <div class="card border-0 shadow-sm mb-3" id="task-<?= $t['id'] ?>">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div class="flex-fill">
          <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
            <span class="badge bg-<?= $statusColors[$t['status']] ?>"><?= $t['status'] ?></span>
            <span class="badge bg-<?= $priorityColors[$t['priority']] ?>-subtle text-<?= $priorityColors[$t['priority']] ?> border" style="font-size:.7rem">
              <i class="bi bi-flag me-1"></i><?= $t['priority'] ?>
            </span>
            <h6 class="mb-0 fw-semibold <?= $t['status']==='Done'?'text-decoration-line-through text-muted':'' ?>">
              <?= htmlspecialchars($t['name']) ?>
            </h6>
          </div>
          <?php if ($t['description']): ?>
            <p class="text-muted small mb-1"><?= htmlspecialchars($t['description']) ?></p>
          <?php endif; ?>
          <div class="d-flex gap-3 small text-muted flex-wrap">
            <?php if ($t['assignee_name']): ?>
              <span><i class="bi bi-person me-1"></i><?= htmlspecialchars($t['assignee_name']) ?></span>
            <?php endif; ?>
            <?php if ($t['deadline']): ?>
              <span class="<?= $overdue?'text-danger fw-semibold':'' ?>">
                <i class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($t['deadline'])) ?>
                <?= $overdue ? '⚠️' : '' ?>
              </span>
            <?php endif; ?>
            <span><i class="bi bi-chat-left-text me-1"></i><?= count($comments) ?> comments</span>
          </div>
        </div>
        <div class="d-flex gap-1">
          <button class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#comments-<?= $t['id'] ?>">
            <i class="bi bi-chat me-1"></i>Comments
          </button>
          <button class="btn btn-outline-warning btn-sm" onclick="editTask(<?= htmlspecialchars(json_encode($t)) ?>)">
            <i class="bi bi-pencil"></i>
          </button>
          <form method="POST" class="d-inline" onsubmit="return confirm('Delete this task?')">
            <input type="hidden" name="csrf_token" value="<?= Auth::generateCSRF() ?>">
            <input type="hidden" name="action" value="delete_task">
            <input type="hidden" name="task_id" value="<?= $t['id'] ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
          </form>
        </div>
      </div>

      <!-- Comments Section -->
      <div class="collapse mt-3" id="comments-<?= $t['id'] ?>">
        <hr>
        <h6 class="small fw-semibold mb-2"><i class="bi bi-chat-left-text me-1"></i>Comments</h6>
        <?php foreach ($comments as $c): ?>
        <div class="d-flex gap-2 mb-2">
          <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:30px;height:30px;font-size:.7rem">
            <?= strtoupper(substr($c['full_name'] ?: $c['username'], 0, 2)) ?>
          </div>
          <div class="flex-fill">
            <div class="bg-light rounded p-2">
              <div class="small fw-semibold mb-1"><?= htmlspecialchars($c['full_name'] ?: $c['username']) ?> <span class="text-muted fw-normal"><?= date('d M Y H:i', strtotime($c['created_at'])) ?></span></div>
              <div class="small"><?= nl2br(htmlspecialchars($c['comment'])) ?></div>
            </div>
          </div>
          <?php if ($c['user_id'] == $_SESSION['user_id'] || Auth::isAdmin()): ?>
          <form method="POST" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?= Auth::generateCSRF() ?>">
            <input type="hidden" name="action" value="delete_comment">
            <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
            <input type="hidden" name="task_id" value="<?= $t['id'] ?>">
            <button type="submit" class="btn btn-link btn-sm text-danger p-0"><i class="bi bi-x-lg"></i></button>
          </form>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>

        <!-- Add Comment -->
        <form method="POST" class="mt-2 d-flex gap-2">
          <input type="hidden" name="csrf_token" value="<?= Auth::generateCSRF() ?>">
          <input type="hidden" name="action" value="add_comment">
          <input type="hidden" name="task_id" value="<?= $t['id'] ?>">
          <input type="text" name="comment" class="form-control form-control-sm" placeholder="Write a comment..." required>
          <button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-send"></i></button>
        </form>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Add Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= Auth::generateCSRF() ?>">
      <input type="hidden" name="action" value="add_task">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Add Task</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Task Name *</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="2"></textarea>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Status</label>
              <select name="status" class="form-select">
                <option value="Todo">Todo</option>
                <option value="In Progress">In Progress</option>
                <option value="Done">Done</option>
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
          <div class="row g-2 mt-1">
            <div class="col-6">
              <label class="form-label fw-semibold">Assign To</label>
              <select name="assigned_to" class="form-select">
                <option value="">-- Unassigned --</option>
                <?php foreach ($users as $u): ?>
                  <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['full_name'] ?: $u['username']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Deadline</label>
              <input type="date" name="deadline" class="form-control">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Task</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Edit Task Modal -->
<div class="modal fade" id="editTaskModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= Auth::generateCSRF() ?>">
      <input type="hidden" name="action" value="update_task">
      <input type="hidden" name="task_id" id="edit_task_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Task</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Task Name *</label>
            <input type="text" name="name" id="edit_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" id="edit_desc" class="form-control" rows="2"></textarea>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Status</label>
              <select name="status" id="edit_status" class="form-select">
                <option value="Todo">Todo</option>
                <option value="In Progress">In Progress</option>
                <option value="Done">Done</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Priority</label>
              <select name="priority" id="edit_priority" class="form-select">
                <option value="High">High</option>
                <option value="Medium">Medium</option>
                <option value="Low">Low</option>
              </select>
            </div>
          </div>
          <div class="row g-2 mt-1">
            <div class="col-6">
              <label class="form-label fw-semibold">Assign To</label>
              <select name="assigned_to" id="edit_assigned" class="form-select">
                <option value="">-- Unassigned --</option>
                <?php foreach ($users as $u): ?>
                  <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['full_name'] ?: $u['username']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Deadline</label>
              <input type="date" name="deadline" id="edit_deadline" class="form-control">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg me-1"></i>Update</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editTask(t) {
  document.getElementById('edit_task_id').value = t.id;
  document.getElementById('edit_name').value = t.name;
  document.getElementById('edit_desc').value = t.description || '';
  document.getElementById('edit_status').value = t.status;
  document.getElementById('edit_priority').value = t.priority;
  document.getElementById('edit_assigned').value = t.assigned_to || '';
  document.getElementById('edit_deadline').value = t.deadline || '';
  new bootstrap.Modal(document.getElementById('editTaskModal')).show();
}
</script>
</body>
</html>
