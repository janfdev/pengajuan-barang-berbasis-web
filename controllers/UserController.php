<?php
class UserController {
    
    public function index() {
        // Only admin can access
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak! Hanya Admin yang dapat mengelola user.";
            header("Location: " . BASE_URL . "dashboard");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        
        $user = new User($db);
        
        $search = $_GET['search'] ?? null;
        $stmt = $user->getAll($search);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/users/index.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function create() {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/users/create.php';
        require_once 'views/layouts/footer.php';
    }

    public function store() {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $user = new User($db);
        $auditLog = new AuditLog($db);
        
        // Validate username uniqueness
        $checkQuery = "SELECT id FROM users WHERE username = :username";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(":username", $_POST['username']);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            $_SESSION['error'] = "Username sudah digunakan!";
            header("Location: " . BASE_URL . "users/create");
            exit;
        }
        
        $data = [
            'username' => $_POST['username'],
            'password' => $_POST['password'],
            'name' => $_POST['name'],
            'email' => $_POST['email'] ?? '',
            'divisi' => $_POST['divisi'] ?? '',
            'role' => $_POST['role']
        ];
        
        if ($user->create($data)) {
            $auditLog->log($_SESSION['user_id'], 'CREATE_USER', 'users', null, null, json_encode($data));
            $_SESSION['success'] = "User berhasil ditambahkan!";
            header("Location: " . BASE_URL . "users");
        } else {
            $_SESSION['error'] = "Gagal menyimpan user!";
            header("Location: " . BASE_URL . "users/create");
        }
    }

    public function edit($id = null) {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        if (!$id) {
            header("Location: " . BASE_URL . "users");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $user = new User($db);
        
        $data = $user->getById($id);
        
        if (!$data) {
            $_SESSION['error'] = "Data tidak ditemukan.";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/users/edit.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function update($id = null) {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        if (!$id) {
            header("Location: " . BASE_URL . "users");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $user = new User($db);
        $auditLog = new AuditLog($db);

        $existingData = $user->getById($id);
        
        if (!$existingData) {
            $_SESSION['error'] = "Data tidak ditemukan!";
            header("Location: " . BASE_URL . "users");
            exit;
        }
        
        $data = [
            'name' => $_POST['name'],
            'email' => $_POST['email'] ?? '',
            'divisi' => $_POST['divisi'] ?? '',
            'role' => $_POST['role']
        ];
        
        // Only update password if provided
        if (!empty($_POST['password'])) {
            $data['password'] = $_POST['password'];
        }
        
        if ($user->update($id, $data)) {
            $auditLog->log($_SESSION['user_id'], 'UPDATE_USER', 'users', $id, json_encode($existingData), json_encode($data));
            $_SESSION['success'] = "User berhasil diupdate!";
            header("Location: " . BASE_URL . "users");
        } else {
            $_SESSION['error'] = "Gagal mengupdate user!";
            header("Location: " . BASE_URL . "users/edit/" . $id);
        }
    }

    public function delete($id = null) {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        if (!$id) {
            header("Location: " . BASE_URL . "users");
            exit;
        }

        // Prevent self-deletion
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = "Anda tidak dapat menghapus akun sendiri!";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $user = new User($db);
        $auditLog = new AuditLog($db);

        $existingData = $user->getById($id);
        
        if (!$existingData) {
            $_SESSION['error'] = "Data tidak ditemukan!";
            header("Location: " . BASE_URL . "users");
            exit;
        }

        if ($user->delete($id)) {
            $auditLog->log($_SESSION['user_id'], 'DELETE_USER', 'users', $id, json_encode($existingData), null);
            $_SESSION['success'] = "User berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus user!";
        }
        
        header("Location: " . BASE_URL . "users");
    }
}
?>
