<?php
session_start();
require_once '../class/Auth.php';
require_once '../class/User.php';
Auth::requireAdmin();

$userObj = new User();
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $ok = $userObj->register(
            trim($_POST['username']),
            $_POST['password'],
            trim($_POST['email']),
            trim($_POST['full_name']),
            $_POST['role']
        );
        $success = $ok ? 'User created!' : '';
        $error   = $ok ? '' : 'Username or email already exists!';
    }

    if ($action === 'update') {
        $ok = $userObj->updateUser(
            (int)$_POST['user_id'],
            trim($_POST['full_name']),
            trim($_POST['email']),
            $_POST['role'],
            isset($_POST['is_active']) ? 1 : 0
        );
        if ($_POST['new_password'] ?? '') {
            $userObj->changePassword((int)$_POST['user_id'], $_POST['new_password']);
        }
        $success = $ok ? 'User updated!' : '';
        $error   = $ok ? '' : 'Update failed!';
    }

    if ($action === 'delete') {
        $uid = (int)$_POST['user_id'];
        if ($uid === $_SESSION['user_id']) {
            $error = "You cannot delete yourself!";
        } else {
            $userObj->deleteUser($uid);
            $success = 'User deleted.';
        }
    }
}

$users = $userObj->getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Management - MaGub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body data-bs-theme="dark">
<?php include '../includes/navbar.php'; ?>
<div class="container-fluid pt-5 mt-3 px-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold"><i class="bi bi-people me-2 text-primary"></i>User Management</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
      <i class="bi bi-person-plus me-1"></i>Add User
    </button>
  </div>

  <?php if ($success): ?><div class="alert alert-success alert-dismissible"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger alert-dismissible"><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

  <div class="card border-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="table-light">
          <tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-<?= $u['role']==='admin'?'danger':'primary' ?> text-white d-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:.75rem">
                  <?= strtoupper(substr($u['full_name'] ?: $u['username'], 0, 2)) ?>
                </div>
                <?= htmlspecialchars($u['full_name'] ?: '-') ?>
              </div>
            </td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><span class="badge bg-<?= $u['role']==='admin'?'danger':'secondary' ?>"><?= $u['role'] ?></span></td>
            <td><span class="badge bg-<?= $u['is_active']?'success':'secondary' ?>"><?= $u['is_active']?'Active':'Inactive' ?></span></td>
            <td class="small text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            <td>
              <button class="btn btn-outline-warning btn-sm" onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)">
                <i class="bi bi-pencil"></i>
              </button>
              <?php if ($u['id'] != $_SESSION['user_id']): ?>
              <form method="POST" class="d-inline" onsubmit="return confirm('Delete user?')">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Add New User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row g-2">
            <div class="col-6"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control"></div>
            <div class="col-6"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" required></div>
            <div class="col-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-6"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required></div>
            <div class="col-12"><label class="form-label">Role</label>
              <select name="role" class="form-select">
                <option value="employee">Employee</option>
                <option value="admin">Admin</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Create User</button></div>
      </div>
    </form>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="user_id" id="eu_id">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row g-2">
            <div class="col-6"><label class="form-label">Full Name</label><input type="text" name="full_name" id="eu_name" class="form-control"></div>
            <div class="col-6"><label class="form-label">Email *</label><input type="email" name="email" id="eu_email" class="form-control" required></div>
            <div class="col-6"><label class="form-label">Role</label>
              <select name="role" id="eu_role" class="form-select">
                <option value="employee">Employee</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <div class="col-6"><div class="form-check mt-4"><input type="checkbox" name="is_active" id="eu_active" class="form-check-input" value="1"><label class="form-check-label" for="eu_active">Active</label></div></div>
            <div class="col-12"><label class="form-label">New Password <small class="text-muted">(leave blank to keep)</small></label><input type="password" name="new_password" class="form-control"></div>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-warning">Save Changes</button></div>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editUser(u) {
  document.getElementById('eu_id').value = u.id;
  document.getElementById('eu_name').value = u.full_name || '';
  document.getElementById('eu_email').value = u.email;
  document.getElementById('eu_role').value = u.role;
  document.getElementById('eu_active').checked = u.is_active == 1;
  new bootstrap.Modal(document.getElementById('editUserModal')).show();
}
</script>
</body></html>
