<?php
require_once 'class/User.php';
require_once 'class/Project.php';
session_start();

// ตรวจสอบว่าผู้ใช้ล็อกอินอยู่หรือไม่
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$project = new Project();
$projects = $project->getAllProjects();
$stats = $project->getProjectStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Project Dashboard</h2>
        <a href="add_project.php" class="btn btn-primary mb-3">Add New Project</a>
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card bg-info text-white p-3">
                    <h4>Total Projects: <?php echo $stats['total']; ?></h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white p-3">
                    <h4>Completed: <?php echo $stats['completed']; ?></h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white p-3">
                    <h4>Pending: <?php echo $stats['pending']; ?></h4>
                </div>
            </div>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $proj) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($proj['name']); ?></td>
                        <td><?php echo htmlspecialchars($proj['status']); ?></td>
                        <td><?php echo htmlspecialchars($proj['due_date']); ?></td>
                        <td>
                            <a href="edit_project.php?id=<?php echo $proj['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete_project.php?id=<?php echo $proj['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
