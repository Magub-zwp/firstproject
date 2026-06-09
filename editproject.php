<?php
require_once 'class/User.php';
require_once 'class/Project.php';
session_start();


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$project = new Project();
$error = "";


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$projectData = $project->getProjectById($_GET['id']);
if (!$projectData) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];
    
    if (!empty($name) && !empty($status) && !empty($due_date)) {
        if ($project->updateProject($_GET['id'], $name, $status, $due_date)) {
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Failed to update project!";
        }
    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Edit Project</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Project Name</label>
                <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($projectData['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-control" name="status" required>
                    <option value="Pending" <?php echo ($projectData['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="In Progress" <?php echo ($projectData['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                    <option value="Completed" <?php echo ($projectData['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="due_date" class="form-label">Due Date</label>
                <input type="date" class="form-control" name="due_date" value="<?php echo htmlspecialchars($projectData['due_date']); ?>" required>
            </div>
            <button type="submit" class="btn btn-success">Update Project</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
