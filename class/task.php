<?php
require_once 'Database.php';

class Task {
    private $conn;
    private $table = 'tasks';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function createTask($project_id, $name, $description, $status, $priority, $assigned_to, $deadline, $created_by) {
        $stmt = $this->conn->prepare(
            "INSERT INTO tasks (project_id, name, description, status, priority, assigned_to, deadline, created_by)
             VALUES (:pid, :name, :desc, :status, :priority, :assigned_to, :deadline, :created_by)"
        );
        $result = $stmt->execute([
            ':pid'         => $project_id,
            ':name'        => $name,
            ':desc'        => $description,
            ':status'      => $status,
            ':priority'    => $priority,
            ':assigned_to' => $assigned_to ?: null,
            ':deadline'    => $deadline ?: null,
            ':created_by'  => $created_by
        ]);
        return $result ? $this->conn->lastInsertId() : false;
    }

    public function getTasksByProject($project_id) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, u.full_name as assignee_name, u.username as assignee_username
             FROM tasks t
             LEFT JOIN users u ON t.assigned_to = u.id
             WHERE t.project_id = :pid
             ORDER BY FIELD(t.priority,'High','Medium','Low'), t.deadline ASC"
        );
        $stmt->execute([':pid' => $project_id]);
        return $stmt->fetchAll();
    }

    public function getTaskById($id) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, u.full_name as assignee_name
             FROM tasks t LEFT JOIN users u ON t.assigned_to = u.id
             WHERE t.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateTask($id, $name, $description, $status, $priority, $assigned_to, $deadline) {
        $stmt = $this->conn->prepare(
            "UPDATE tasks SET name=:name, description=:desc, status=:status,
             priority=:priority, assigned_to=:assigned_to, deadline=:deadline WHERE id=:id"
        );
        return $stmt->execute([
            ':name'        => $name,
            ':desc'        => $description,
            ':status'      => $status,
            ':priority'    => $priority,
            ':assigned_to' => $assigned_to ?: null,
            ':deadline'    => $deadline ?: null,
            ':id'          => $id
        ]);
    }

    public function deleteTask($id) {
        $stmt = $this->conn->prepare("DELETE FROM tasks WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }

    public function getTaskStats($project_id) {
        $stmt = $this->conn->prepare(
            "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status='Done' THEN 1 ELSE 0 END) as done,
                SUM(CASE WHEN status='In Progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status='Todo' THEN 1 ELSE 0 END) as todo
             FROM tasks WHERE project_id=:pid"
        );
        $stmt->execute([':pid' => $project_id]);
        return $stmt->fetch();
    }

    // Comments
    public function addComment($task_id, $user_id, $comment) {
        $stmt = $this->conn->prepare(
            "INSERT INTO task_comments (task_id, user_id, comment) VALUES (:tid, :uid, :comment)"
        );
        return $stmt->execute([':tid' => $task_id, ':uid' => $user_id, ':comment' => $comment]);
    }

    public function getComments($task_id) {
        $stmt = $this->conn->prepare(
            "SELECT c.*, u.full_name, u.username, u.role
             FROM task_comments c
             JOIN users u ON c.user_id = u.id
             WHERE c.task_id = :tid
             ORDER BY c.created_at ASC"
        );
        $stmt->execute([':tid' => $task_id]);
        return $stmt->fetchAll();
    }

    public function deleteComment($id, $user_id) {
        $stmt = $this->conn->prepare("DELETE FROM task_comments WHERE id=:id AND user_id=:uid");
        return $stmt->execute([':id' => $id, ':uid' => $user_id]);
    }

    public function getMyTasks($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, p.name as project_name
             FROM tasks t
             JOIN projects p ON t.project_id = p.id
             WHERE t.assigned_to = :uid AND t.status != 'Done'
             ORDER BY t.deadline ASC"
        );
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll();
    }
}
?>
