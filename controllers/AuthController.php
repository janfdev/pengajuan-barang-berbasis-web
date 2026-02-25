<?php
class AuthController {
    
    public function login() {
        if (isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "dashboard");
            exit;
        }
        require_once 'views/auth/login.php';
    }

    public function authenticate() {
        // CSRF protection could be added here
        
        $database = new Database();
        $db = $database->getConnection();
        
        $user = new User($db);
        
        if (isset($_POST['username']) && isset($_POST['password'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            if ($user->login($username, $password)) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_name'] = $user->name;
                $_SESSION['user_role'] = $user->role;
                $_SESSION['user_email'] = $user->email;
                $_SESSION['user_divisi'] = $user->divisi;
                
                // Audit log login
                $auditLog = new AuditLog((new Database())->getConnection());
                $auditLog->log($user->id, 'LOGIN', 'users', $user->id, null, 'User logged in');
                
                header("Location: " . BASE_URL . "dashboard");
            } else {
                $_SESSION['error'] = "Username atau Password salah!";
                header("Location: " . BASE_URL . "auth/login");
            }
        }
    }

    public function logout() {
        // Audit log logout
        if (isset($_SESSION['user_id'])) {
            $auditLog = new AuditLog((new Database())->getConnection());
            $auditLog->log($_SESSION['user_id'], 'LOGOUT', 'users', $_SESSION['user_id'], null, 'User logged out');
        }
        
        session_destroy();
        header("Location: " . BASE_URL . "auth/login");
    }
}
?>
