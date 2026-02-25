<?php
class Notifikasi {
    private $conn;
    private $table_name = "notifikasi";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $pengajuan_id, $title, $message, $type = 'info') {
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, pengajuan_id, title, message, type) 
                  VALUES (:user_id, :pengajuan_id, :title, :message, :type)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":pengajuan_id", $pengajuan_id);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":message", $message);
        $stmt->bindParam(":type", $type);
        
        return $stmt->execute();
    }

    public function getByUser($user_id, $limit = null) {
        $query = "SELECT n.*, pb.nama_barang 
                  FROM " . $this->table_name . " n 
                  LEFT JOIN pengajuan_barang pb ON n.pengajuan_id = pb.id 
                  WHERE n.user_id = :user_id 
                  ORDER BY n.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT " . intval($limit);
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function getUnreadCount($user_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE user_id = :user_id AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    public function markAsRead($id, $user_id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET is_read = 1 
                  WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    public function markAllAsRead($user_id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET is_read = 1 
                  WHERE user_id = :user_id AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }
}
?>
