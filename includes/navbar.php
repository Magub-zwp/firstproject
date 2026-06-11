<?php
// คำนวณ base path แบบ dynamic
$base = '';
$depth = substr_count(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$script_dir = dirname($_SERVER['PHP_SELF']);
$parts = array_filter(explode('/', $script_dir));
$is_in_subdir = count($parts) > 1; 
$prefix = $is_in_subdir ? '../' : '';

require_once __DIR__ . '/../class/Notification.php';
require_once __DIR__ . '/../class/Auth.php';

$notif  = new Notification();
$notif->checkDeadlines();
$unread = $notif->countUnread($_SESSION['user_id']);
?>
<style>
/* Navbar Link Hover Effect (Inline to prevent cache issues) */
.nav-link-animated {
  text-decoration: none !important;
  position: relative !important;
  overflow: hidden !important;
  display: inline-block !important;
}
.nav-link-animated::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  height: 2px;
  background-color: #ffeba7;
  width: 0%;
  transition: width 0.3s ease;
}
.nav-link-animated:hover::after {
  width: 100%;
  animation: heartbeat116 1.5s ease-in-out 0.3s infinite;
}
@keyframes heartbeat116 {
  0%, 100% { width: 100%; }
  50% { width: 60%; }
}
</style>
<nav class="navbar navbar-expand-lg fixed-top" style="background: rgba(42, 43, 56, 0.8); border-bottom: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px);">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="<?= $prefix ?>dashboard.php">
      <img src="<?= $prefix ?>logomg.jpg" height="30" class="rounded me-2" alt="Logo">
      <span style="color:#ffeba7;">MaGub</span>
    </a>
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <i class="bi bi-list fs-2 text-white"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link nav-link-animated text-white" href="<?= $prefix ?>dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link nav-link-animated text-white" href="<?= $prefix ?>projects.php">Projects</a></li>
        <li class="nav-item"><a class="nav-link nav-link-animated text-white" href="<?= $prefix ?>my_tasks.php">My Tasks</a></li>
        <li class="nav-item"><a class="nav-link nav-link-animated text-white" href="<?= $prefix ?>export.php">Export</a></li>
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <li class="nav-item"><a class="nav-link nav-link-animated text-white" href="<?= $prefix ?>admin/users.php">Users</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav align-items-lg-center">
        <!-- Notifications -->
        <li class="nav-item dropdown me-4">
          <a class="nav-link text-white position-relative" href="#" id="notifDrop" data-bs-toggle="dropdown" style="overflow: visible !important;">
            <i class="bi bi-bell-fill fs-5"></i>
            <?php if ($unread > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; transform: translate(-30%, 15%) !important;">
              <?= $unread > 9 ? '9+' : $unread ?>
            </span>
            <?php endif; ?>
          </a>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-dark p-0 border-secondary shadow" style="width: 300px; max-height:400px; overflow-y:auto; margin-top: 12px;">
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom border-secondary">
              <span class="fw-semibold">Notifications</span>
              <a href="#" class="small text-muted" onclick="markAllRead(event)">Mark all read</a>
            </div>
            <div id="notifList"><div class="text-center text-muted py-3 small">Loading...</div></div>
          </div>
        </li>
        <!-- User Profile -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white d-flex align-items-center" href="#" data-bs-toggle="dropdown">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width:30px;height:30px;font-size:1rem">
              <?= strtoupper(substr($_SESSION['full_name'] ?: $_SESSION['username'], 0, 2)) ?>
            </div>
            <?= htmlspecialchars($_SESSION['full_name'] ?: $_SESSION['username']) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
            <li><a class="dropdown-item" href="<?= $prefix ?>profile.php">Profile</a></li>
            <li><hr class="dropdown-divider border-secondary"></li>
            <li><a class="dropdown-item text-danger" href="<?= $prefix ?>logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<script>
const _prefix = '<?= $prefix ?>';
document.getElementById('notifDrop').addEventListener('click', function() {
  fetch(_prefix + 'api/notifications.php')
    .then(r => r.json())
    .then(data => {
      const list = document.getElementById('notifList');
      if (!data.length) { list.innerHTML = '<div class="text-center text-muted py-3 small">No notifications</div>'; return; }
      
      const escapeHTML = str => str.replace(/[&<>'"]/g, tag => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
      }[tag] || tag));

      list.innerHTML = data.map(n => `
        <a href="#" class="dropdown-item py-2 border-bottom border-secondary text-wrap ${n.is_read == 0 ? 'bg-secondary bg-opacity-25' : ''}" 
           onclick="markRead(${n.id}, event)">
          <div class="small fw-semibold text-white">${escapeHTML(n.message)}</div>
          <div class="text-muted" style="font-size:.7rem">${n.created_at}</div>
        </a>`).join('');
    }).catch(() => {
      document.getElementById('notifList').innerHTML = '<div class="text-center text-muted py-3 small">Could not load</div>';
    });
});
function markRead(id, e) {
  e.preventDefault();
  fetch(_prefix + 'api/notifications.php?mark_read=' + id).then(() => location.reload());
}
function markAllRead(e) {
  e.preventDefault();
  fetch(_prefix + 'api/notifications.php?mark_all=1').then(() => location.reload());
}
</script>
