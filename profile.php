<?php
session_start();
require_once 'class/Auth.php';
require_once 'class/User.php';
Auth::requireLogin();
$userObj = new User();
$user    = $userObj->getUserById($_SESSION['user_id']);
$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_profile') {
        $ok = $userObj->updateUser($_SESSION['user_id'], trim($_POST['full_name']), $user['email'], $user['role'], 1);
        if ($ok) {
            $_SESSION['full_name'] = trim($_POST['full_name']);
            $success = 'Profile updated!';
            $user = $userObj->getUserById($_SESSION['user_id']);
        } else $error = 'Failed to update.';
    }
    if ($action === 'change_password') {
        if ($_POST['new_pass'] !== $_POST['confirm_pass']) {
            $error = 'Passwords do not match!';
        } else {
            $ok = $userObj->changePassword($_SESSION['user_id'], $_POST['new_pass']);
            $success = $ok ? 'Password changed!' : 'Failed to change password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - MaGub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body data-bs-theme="dark">
<?php include 'includes/navbar.php'; ?>
<div class="container pt-5 mt-4" style="max-width:560px">
  <h4 class="fw-bold mb-4"><i class="bi bi-person-circle me-2 text-primary"></i>My Profile</h4>
  <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

  <div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-4">
      <div class="d-flex align-items-center gap-3 mb-4">
        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:1.5rem">
          <?= strtoupper(substr($user['full_name'] ?: $user['username'], 0, 2)) ?>
        </div>
        <div>
          <h5 class="mb-0 fw-bold"><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></h5>
          <span class="badge bg-<?= $user['role']==='admin'?'danger':'secondary' ?>"><?= $user['role'] ?></span>
        </div>
      </div>
      <form method="POST">
        <input type="hidden" name="action" value="update_profile">
        <div class="mb-3"><label class="form-label">Username</label><input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled></div>
        <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>"></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="text" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled></div>
        <button type="submit" class="btn btn-primary w-100">Save Profile</button>
      </form>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <h6 class="fw-semibold mb-3"><i class="bi bi-lock me-2"></i>Change Password</h6>
      <form method="POST">
        <input type="hidden" name="action" value="change_password">
        <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="new_pass" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="confirm_pass" class="form-control" required></div>
        <button type="submit" class="btn btn-outline-warning w-100">Change Password</button>
      </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
