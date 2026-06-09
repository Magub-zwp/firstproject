<?php
require_once 'Database.php';

class Project {
    private $conn;
    private $table = 'projects';
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    //เพิ่ม
    public function addProject($name, $status, $due_date) {
        $query = "INSERT INTO " . $this->table . " (name, status, due_date) VALUES (:name, :status, :due_date)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':due_date', $due_date);

        return $stmt->execute();
    }

    //ดึงโปรเจกต์ทั้งหมด 
    public function getAllProjects() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY due_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ดึงรายละเอียดโปรเจกต์ 
    public function getProjectById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //ดึงข้อมูลสถิติของโปรเจกต์ 
    public function getProjectStats() {
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending
                FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //แก้ไข
    public function updateProject($id, $name, $status, $due_date) {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name, status = :status, due_date = :due_date 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':due_date', $due_date);

        return $stmt->execute();
    }

    //ลบ
    public function deleteProject($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
?>
