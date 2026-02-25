<?php
class NotifikasiController {
    
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        
        $notifikasi = new Notifikasi($db);
        $stmt = $notifikasi->getByUser($_SESSION['user_id']);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/notifikasi/index.php';
        require_once 'views/layouts/footer.php';
    }

    public function markAsRead($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "notifikasi");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $notifikasi = new Notifikasi($db);
        
        if ($notifikasi->markAsRead($id, $_SESSION['user_id'])) {
            $_SESSION['success'] = "Notifikasi ditandai sebagai sudah dibaca";
        }
        
        header("Location: " . BASE_URL . "notifikasi");
    }

    public function markAllAsRead() {
        $database = new Database();
        $db = $database->getConnection();
        $notifikasi = new Notifikasi($db);
        
        if ($notifikasi->markAllAsRead($_SESSION['user_id'])) {
            $_SESSION['success'] = "Semua notifikasi ditandai sebagai sudah dibaca";
        }
        
        header("Location: " . BASE_URL . "notifikasi");
    }

    public function getUnreadCount() {
        $database = new Database();
        $db = $database->getConnection();
        $notifikasi = new Notifikasi($db);
        
        $count = $notifikasi->getUnreadCount($_SESSION['user_id']);
        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
    }
}
?>