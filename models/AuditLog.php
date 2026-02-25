<?php
class AuditLog {
    private $conn;
    private $table_name = "audit_log";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function log($user_id, $action, $table_name = null, $record_id = null, $old_value = null, $new_value = null) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, action, table_name, record_id, old_value, new_value, ip_address, user_agent) 
                  VALUES (:user_id, :action, :table_name, :record_id, :old_value, :new_value, :ip_address, :user_agent)";
        
        $stmt = $this->conn->prepare($query);
        
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":action", $action);
        $stmt->bindParam(":table_name", $table_name);
        $stmt->bindParam(":record_id", $record_id);
        $stmt->bindParam(":old_value", $old_value);
        $stmt->bindParam(":new_value", $new_value);
        $stmt->bindParam(":ip_address", $ip_address);
        $stmt->bindParam(":user_agent", $user_agent);
        
        return $stmt->execute();
    }

    public function getAll($filters = [], $limit = 100) {
        $query = "SELECT al.*, u.name as user_name, u.username 
                  FROM " . $this->table_name . " al 
                  LEFT JOIN users u ON al.user_id = u.id 
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['action'])) {
            $query .= " AND al.action = :action";
            $params[':action'] = $filters['action'];
        }
        
        if (!empty($filters['user_id'])) {
            $query .= " AND al.user_id = :user_id";
            $params[':user_id'] = $filters['user_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $query .= " AND DATE(al.created_at) >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $query .= " AND DATE(al.created_at) <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }
        
        $query .= " ORDER BY al.created_at DESC LIMIT " . intval($limit);
        
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt;
    }
}
?>
