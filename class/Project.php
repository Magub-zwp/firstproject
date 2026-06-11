<?php
require_once 'Database.php';

class Project {
    private $conn;
    private $table = 'projects';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function addProject($name, $description, $status, $priority, $due_date, $created_by) {
        $stmt = $this->conn->prepare(
            "INSERT INTO projects (name, description, status, priority, due_date, created_by)
             VALUES (:name, :desc, :status, :priority, :due_date, :created_by)"
        );
        return $stmt->execute([
            ':name'       => $name,
            ':desc'       => $description,
            ':status'     => $status,
            ':priority'   => $priority,
            ':due_date'   => $due_date,
            ':created_by' => $created_by
        ]);
    }

    public function getAllProjects($search = '', $status_filter = '', $priority_filter = '') {
        $sql = "SELECT p.*, u.full_name as creator_name,
                    (SELECT COUNT(*) FROM tasks WHERE project_id = p.id) as task_count,
                    (SELECT COUNT(*) FROM tasks WHERE project_id = p.id AND status = 'Done') as done_count
                FROM projects p
                LEFT JOIN users u ON p.created_by = u.id
                WHERE 1=1";
        $params = [];
        if ($search) {
            $sql .= " AND (p.name LIKE :search OR p.description LIKE :search2)";
            $params[':search']  = "%$search%";
            $params[':search2'] = "%$search%";
        }
        if ($status_filter) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $status_filter;
        }
        if ($priority_filter) {
            $sql .= " AND p.priority = :priority";
            $params[':priority'] = $priority_filter;
        }
        $sql .= " ORDER BY p.due_date ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getProjectById($id) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, u.full_name as creator_name FROM projects p
             LEFT JOIN users u ON p.created_by = u.id WHERE p.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateProject($id, $name, $description, $status, $priority, $due_date) {
        $stmt = $this->conn->prepare(
            "UPDATE projects SET name=:name, description=:desc, status=:status,
             priority=:priority, due_date=:due_date WHERE id=:id"
        );
        return $stmt->execute([
            ':name'     => $name,
            ':desc'     => $description,
            ':status'   => $status,
            ':priority' => $priority,
            ':due_date' => $due_date,
            ':id'       => $id
        ]);
    }

    public function deleteProject($id) {
        $stmt = $this->conn->prepare("DELETE FROM projects WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }

    public function getProjectStats() {
        $stmt = $this->conn->query(
            "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status='Completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status='In Progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status='On Hold' THEN 1 ELSE 0 END) as on_hold,
                SUM(CASE WHEN due_date < CURDATE() AND status != 'Completed' THEN 1 ELSE 0 END) as overdue
             FROM projects"
        );
        return $stmt->fetch();
    }

    public function getStatusChartData() {
        $stmt = $this->conn->query(
            "SELECT status, COUNT(*) as count FROM projects GROUP BY status"
        );
        return $stmt->fetchAll();
    }

    public function getPriorityChartData() {
        $stmt = $this->conn->query(
            "SELECT priority, COUNT(*) as count FROM projects GROUP BY priority"
        );
        return $stmt->fetchAll();
    }

    public function getMonthlyData() {
        $stmt = $this->conn->query(
            "SELECT DATE_FORMAT(MIN(created_at), '%b %Y') as month,
                    COUNT(*) as count
             FROM projects
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')
             ORDER BY MIN(created_at) ASC"
        );
        return $stmt->fetchAll();
    }

    public function getLastInsertId() {
        return $this->conn->lastInsertId();
    }
}
?>
