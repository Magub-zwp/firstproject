<?php
require_once 'Database.php';

class Notification {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create($user_id, $type, $message, $related_id = null, $related_type = null) {
        $stmt = $this->conn->prepare(
            "INSERT INTO notifications (user_id, type, message, related_id, related_type)
             VALUES (:uid, :type, :msg, :rid, :rtype)"
        );
        return $stmt->execute([
            ':uid'   => $user_id,
            ':type'  => $type,
            ':msg'   => $message,
            ':rid'   => $related_id,
            ':rtype' => $related_type
        ]);
    }

    public function getByUser($user_id, $limit = 20) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM notifications WHERE user_id=:uid ORDER BY created_at DESC LIMIT :limit"
        );
        $stmt->bindValue(':uid', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countUnread($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) as c FROM notifications WHERE user_id=:uid AND is_read=0"
        );
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetch()['c'];
    }

    public function markAllRead($user_id) {
        $stmt = $this->conn->prepare("UPDATE notifications SET is_read=1 WHERE user_id=:uid");
        return $stmt->execute([':uid' => $user_id]);
    }

    public function markRead($id) {
        $stmt = $this->conn->prepare("UPDATE notifications SET is_read=1 WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }

    public function checkDeadlines() {
        // ดึง task ที่ deadline พรุ่งนี้ แล้วสร้าง notification
        $stmt = $this->conn->query(
            "SELECT t.id, t.name, t.deadline, t.assigned_to, p.name as project_name
             FROM tasks t JOIN projects p ON t.project_id = p.id
             WHERE t.deadline = DATE_ADD(CURDATE(), INTERVAL 1 DAY)
               AND t.status != 'Done'
               AND t.assigned_to IS NOT NULL"
        );
        $tasks = $stmt->fetchAll();
        foreach ($tasks as $task) {
            // ไม่สร้างซ้ำถ้ามีแล้ว
            $check = $this->conn->prepare(
                "SELECT id FROM notifications WHERE user_id=:uid AND related_id=:rid AND type='deadline_near'
                 AND DATE(created_at)=CURDATE()"
            );
            $check->execute([':uid' => $task['assigned_to'], ':rid' => $task['id']]);
            if (!$check->fetch()) {
                $this->create(
                    $task['assigned_to'],
                    'deadline_near',
                    "Task \"" . $task['name'] . "\" in project \"" . $task['project_name'] . "\" is due tomorrow!",
                    $task['id'],
                    'task'
                );
            }
        }
    }
}
?>
