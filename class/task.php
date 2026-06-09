<?php
require_once 'Database.php';

class Task {
    private $conn;
    private $table = 'tasks';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    /* สร้างงานใหม่*/
    public function createTask($project_id, $name, $description, $status) {
        $query = "INSERT INTO " . $this->table . " (project_id, name, description, status) 
                  VALUES (:project_id, :name, :description, :status)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':project_id', $project_id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }

    /* ดึงงานทั้งหมดในโปรเจกต์*/
    public function getTasksByProject($project_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE project_id = :project_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':project_id', $project_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* อัปเดตสถานะของงาน*/
    public function updateTask($id, $name, $description, $status) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, description = :description, status = :status 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }

    /* ลบงาน*/
    public function deleteTask($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
?>
