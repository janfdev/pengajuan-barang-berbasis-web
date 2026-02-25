<?php
class UsersController {
    
    public function index() {
        if ($_SESSION['user_role'] != 'admin') {
            header("Location: " . BASE_URL . "dashboard");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM users ORDER BY created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/users/index.php'; // Ensure this view exists or create it
        require_once 'views/layouts/footer.php';
    }

    public function create() {
        if ($_SESSION['user_role'] != 'admin') return;
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/users/create.php';
        require_once 'views/layouts/footer.php';
    }

    public function store() {
        if ($_SESSION['user_role'] != 'admin') return;

        $database = new Database();
        $db = $database->getConnection();

        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $name = $_POST['name'];
        $email = $_POST['email'];
        $divisi = $_POST['divisi'];
        $role = $_POST['role'];

        $query = "INSERT INTO users (username, password, name, email, divisi, role) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        
        if ($stmt->execute([$username, $password, $name, $email, $divisi, $role])) {
            $_SESSION['success'] = "User berhasil ditambahkan";
            header("Location: " . BASE_URL . "users");
        } else {
            $_SESSION['error'] = "Gagal menambahkan user";
            header("Location: " . BASE_URL . "users/create");
        }
    }

    public function edit($id) {
        if ($_SESSION['user_role'] != 'admin') return;
        
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/users/edit.php';
        require_once 'views/layouts/footer.php';
    }

    public function update($id) {
        if ($_SESSION['user_role'] != 'admin') return;

        $database = new Database();
        $db = $database->getConnection();

        $name = $_POST['name'];
        $email = $_POST['email'];
        $divisi = $_POST['divisi'];
        $role = $_POST['role'];

        $query = "UPDATE users SET name=?, email=?, divisi=?, role=? WHERE id=?";
        $params = [$name, $email, $divisi, $role, $id];

        if (!empty($_POST['password'])) {
            $query = "UPDATE users SET name=?, email=?, divisi=?, role=?, password=? WHERE id=?";
            $params = [$name, $email, $divisi, $role, password_hash($_POST['password'], PASSWORD_DEFAULT), $id];
        }

        $stmt = $db->prepare($query);
        if ($stmt->execute($params)) {
             $_SESSION['success'] = "User berhasil diupdate";
             header("Location: " . BASE_URL . "users");
        }
    }

    public function delete($id) {
        if ($_SESSION['user_role'] != 'admin') return;
        
        $database = new Database();
        $db = $database->getConnection();
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$id])) {
            $_SESSION['success'] = "User berhasil dihapus";
        }
        header("Location: " . BASE_URL . "users");
    }
}
?>
