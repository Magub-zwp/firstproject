<?php
require_once 'Database.php';

class User {
    private $conn;
    private $table = 'users';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function register($username, $password, $email, $full_name = '', $role = 'employee') {
        // Check duplicate
        $check = $this->conn->prepare("SELECT id FROM users WHERE username = :u OR email = :e");
        $check->execute([':u' => $username, ':e' => $email]);
        if ($check->fetch()) return false;

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO users (username, password, email, full_name, role) VALUES (:u, :p, :e, :f, :r)"
        );
        return $stmt->execute([':u' => $username, ':p' => $hashed, ':e' => $email, ':f' => $full_name, ':r' => $role]);
    }

    public function login($username, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = :u AND is_active = 1");
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            return true;
        }
        return false;
    }

    public function getUserId($username) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE username = :u");
        $stmt->execute([':u' => $username]);
        $row = $stmt->fetch();
        return $row ? $row['id'] : null;
    }

    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT id, username, email, full_name, role, is_active, created_at FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getAllUsers() {
        $stmt = $this->conn->prepare("SELECT id, username, email, full_name, role, is_active, created_at FROM users ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateUser($id, $full_name, $email, $role, $is_active) {
        $stmt = $this->conn->prepare(
            "UPDATE users SET full_name=:f, email=:e, role=:r, is_active=:a WHERE id=:id"
        );
        return $stmt->execute([':f' => $full_name, ':e' => $email, ':r' => $role, ':a' => $is_active, ':id' => $id]);
    }

    public function changePassword($id, $new_password) {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE users SET password=:p WHERE id=:id");
        return $stmt->execute([':p' => $hashed, ':id' => $id]);
    }

    public function deleteUser($id) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }

    public function countUsers() {
        $stmt = $this->conn->query("SELECT COUNT(*) as c FROM users WHERE is_active=1");
        return $stmt->fetch()['c'];
    }
}
?>
