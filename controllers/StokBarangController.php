<?php
class StokBarangController {
    
    public function index() {
        // Only admin can access
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak! Hanya Admin yang dapat mengelola stok barang.";
            header("Location: " . BASE_URL . "dashboard");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        
        $stokBarang = new StokBarang($db);
        
        $search = $_GET['search'] ?? null;
        $stmt = $stokBarang->getAll($search);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/stok_barang/index.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function create() {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/stok_barang/create.php';
        require_once 'views/layouts/footer.php';
    }

    public function store() {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $stokBarang = new StokBarang($db);
        $auditLog = new AuditLog($db);
        
        $data = [
            'nama_barang' => $_POST['nama_barang'],
            'kategori' => $_POST['kategori'],
            'spesifikasi' => $_POST['spesifikasi'] ?? '',
            'stok' => $_POST['stok'],
            'stok_minimum' => $_POST['stok_minimum'],
            'satuan' => $_POST['satuan']
        ];
        
        if ($stokBarang->create($data)) {
            $auditLog->log($_SESSION['user_id'], 'CREATE_STOK_BARANG', 'stok_barang', null, null, json_encode($data));
            $_SESSION['success'] = "Stok barang berhasil ditambahkan!";
            header("Location: " . BASE_URL . "stok-barang");
        } else {
            $_SESSION['error'] = "Gagal menyimpan stok barang!";
            header("Location: " . BASE_URL . "stok-barang/create");
        }
    }

    public function edit($id = null) {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        if (!$id) {
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $stokBarang = new StokBarang($db);
        
        $data = $stokBarang->getById($id);
        
        if (!$data) {
            $_SESSION['error'] = "Data tidak ditemukan.";
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/stok_barang/edit.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function update($id = null) {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        if (!$id) {
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $stokBarang = new StokBarang($db);
        $auditLog = new AuditLog($db);

        $existingData = $stokBarang->getById($id);
        
        if (!$existingData) {
            $_SESSION['error'] = "Data tidak ditemukan!";
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }
        
        $data = [
            'nama_barang' => $_POST['nama_barang'],
            'kategori' => $_POST['kategori'],
            'spesifikasi' => $_POST['spesifikasi'] ?? '',
            'stok' => $_POST['stok'],
            'stok_minimum' => $_POST['stok_minimum'],
            'satuan' => $_POST['satuan']
        ];
        
        if ($stokBarang->update($id, $data)) {
            $auditLog->log($_SESSION['user_id'], 'UPDATE_STOK_BARANG', 'stok_barang', $id, json_encode($existingData), json_encode($data));
            $_SESSION['success'] = "Stok barang berhasil diupdate!";
            header("Location: " . BASE_URL . "stok-barang");
        } else {
            $_SESSION['error'] = "Gagal mengupdate stok barang!";
            header("Location: " . BASE_URL . "stok-barang/edit/" . $id);
        }
    }

    public function delete($id = null) {
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Akses ditolak!";
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        if (!$id) {
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $stokBarang = new StokBarang($db);
        $auditLog = new AuditLog($db);

        $existingData = $stokBarang->getById($id);
        
        if (!$existingData) {
            $_SESSION['error'] = "Data tidak ditemukan!";
            header("Location: " . BASE_URL . "stok-barang");
            exit;
        }

        if ($stokBarang->delete($id)) {
            $auditLog->log($_SESSION['user_id'], 'DELETE_STOK_BARANG', 'stok_barang', $id, json_encode($existingData), null);
            $_SESSION['success'] = "Stok barang berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus stok barang!";
        }
        
        header("Location: " . BASE_URL . "stok-barang");
    }
}
?>
