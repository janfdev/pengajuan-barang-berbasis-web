<?php
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $password;
    public $name;
    public $email;
    public $divisi;
    public $role;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {
        $query = "SELECT id, name, username, password, role, email, divisi FROM " . $this->table_name . " WHERE username = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $row['password'])) {
                $this->id = $row['id'];
                $this->name = $row['name'];
                $this->username = $row['username'];
                $this->role = $row['role'];
                $this->email = $row['email'];
                $this->divisi = $row['divisi'];
                return true;
            }
        }
        return false;
    }

    public function getAll($search = null) {
        $query = "SELECT id, username, name, email, divisi, role, created_at FROM " . $this->table_name;
        
        if ($search) {
            $query .= " WHERE name LIKE :search OR username LIKE :search OR email LIKE :search";
        }
        
        $query .= " ORDER BY name ASC";
        
        $stmt = $this->conn->prepare($query);
        if ($search) {
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(":search", $searchParam);
        }
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (username, password, name, email, divisi, role) 
                  VALUES (:username, :password, :name, :email, :divisi, :role)";
        
        $stmt = $this->conn->prepare($query);
        
        $data['username'] = htmlspecialchars(strip_tags($data['username']));
        $data['name'] = htmlspecialchars(strip_tags($data['name']));
        $data['email'] = htmlspecialchars(strip_tags($data['email'] ?? ''));
        $data['divisi'] = htmlspecialchars(strip_tags($data['divisi'] ?? ''));
        
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $stmt->bindParam(":username", $data['username']);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":divisi", $data['divisi']);
        $stmt->bindParam(":role", $data['role']);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, email=:email, divisi=:divisi, role=:role";
        
        if (!empty($data['password'])) {
            $query .= ", password=:password";
        }
        
        $query .= " WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $data['name'] = htmlspecialchars(strip_tags($data['name']));
        $data['email'] = htmlspecialchars(strip_tags($data['email'] ?? ''));
        $data['divisi'] = htmlspecialchars(strip_tags($data['divisi'] ?? ''));
        
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":divisi", $data['divisi']);
        $stmt->bindParam(":role", $data['role']);
        
        if (!empty($data['password'])) {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt->bindParam(":password", $hashedPassword);
        }
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }

    public function getByRole($role) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE role = ? ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $role);
        $stmt->execute();
        return $stmt;
    }
}
?>
