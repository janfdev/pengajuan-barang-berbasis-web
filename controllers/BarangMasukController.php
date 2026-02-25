<?php
class BarangMasukController {
    
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        
        $barangMasuk = new BarangMasuk($db);
        
        // Support filter by status
        $filterStatus = isset($_GET['status']) ? $_GET['status'] : null;
        $stmt = $barangMasuk->getByStatus($filterStatus);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/barang_masuk/index.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function create() {
        $database = new Database();
        $db = $database->getConnection();
        
        // Get all stock items for selection
        $stokQuery = "SELECT id, nama_barang, kategori, spesifikasi, stok, satuan FROM stok_barang ORDER BY nama_barang ASC";
        $stokStmt = $db->prepare($stokQuery);
        $stokStmt->execute();
        $stokItems = $stokStmt->fetchAll(PDO::FETCH_ASSOC);

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/barang_masuk/create.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function detail($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "barang-masuk");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $barangMasukModel = new BarangMasuk($db);
        
        $data = $barangMasukModel->getById($id);
        
        if (!$data) {
            echo "Data tidak ditemukan.";
            exit;
        }

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/barang_masuk/detail.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function edit($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "barang-masuk");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $barangMasukModel = new BarangMasuk($db);
        
        $data = $barangMasukModel->getById($id);
        
        if (!$data) {
            echo "Data tidak ditemukan.";
            exit;
        }

        // Check permission: Admin can edit all, Staff can only edit their own
        if ($_SESSION['user_role'] != 'admin' && $data['user_id'] != $_SESSION['user_id']) {
            echo "<script>alert('Anda tidak memiliki akses untuk mengedit data ini!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
            exit;
        }

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/barang_masuk/edit.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function store() {
        $database = new Database();
        $db = $database->getConnection();
        $barangMasuk = new BarangMasuk($db);
        
        // Handle File Upload
        $target_dir = "uploads/";
        
        // Ensure directory exists (Defensive programming)
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = "";
        
        // File upload is now REQUIRED
        if (!isset($_FILES["bukti_file"]) || $_FILES["bukti_file"]["error"] != 0) {
            echo "<script>alert('Bukti file wajib diupload!'); window.history.back();</script>";
            return;
        }

        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
        $file_ext = strtolower(pathinfo($_FILES["bukti_file"]["name"], PATHINFO_EXTENSION));
        
        // Validate Extension
        if (!in_array($file_ext, $allowed_ext)) {
            echo "<script>alert('Format file tidak valid! Gunakan JPG, PNG, atau PDF'); window.history.back();</script>";
            return;
        }
        
        // Validate Size (Max 5MB)
        if ($_FILES["bukti_file"]["size"] > 5000000) {
            echo "<script>alert('Ukuran file terlalu besar (Max 5MB)!'); window.history.back();</script>";
            return;
        }
        
        // Generate Random Name
        $file_name = uniqid() . '.' . $file_ext;
        
        if (move_uploaded_file($_FILES["bukti_file"]["tmp_name"], $target_dir . $file_name)) {
            // Success
        } else {
            echo "<script>alert('Gagal mengupload file!'); window.history.back();</script>";
            return;
        }
        
        $stok_id = $_POST['stok_id'] ?? null;
        if ($stok_id === 'new') {
            $stok_id = null; // New item, will be created in stok_barang later or checked by name
        }

        $data = [
            'user_id' => $_SESSION['user_id'],
            'stok_barang_id' => $stok_id,
            'nama_barang' => $_POST['nama_barang'],
            'kategori' => $_POST['kategori'],
            'jumlah' => $_POST['jumlah'],
            'tanggal_masuk' => $_POST['tanggal_masuk'],
            'keterangan' => $_POST['keterangan'] ?? '',
            'bukti_file' => $file_name
        ];
        
        if ($barangMasuk->create($data)) {
            header("Location: " . BASE_URL . "barang-masuk");
        } else {
            echo "<script>alert('Gagal menyimpan data!'); window.history.back();</script>";
        }
    }

    public function update($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "barang-masuk");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $barangMasuk = new BarangMasuk($db);

        // Get existing data
        $existingData = $barangMasuk->getById($id);
        
        if (!$existingData) {
            echo "<script>alert('Data tidak ditemukan!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
            exit;
        }

        // Check permission
        if ($_SESSION['user_role'] != 'admin' && $existingData['user_id'] != $_SESSION['user_id']) {
            echo "<script>alert('Anda tidak memiliki akses untuk mengupdate data ini!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
            exit;
        }

        // Handle File Upload
        $target_dir = "uploads/";
        $file_name = $existingData['bukti_file']; // Keep old file if no new upload
        
        if (isset($_FILES["bukti_file"]) && $_FILES["bukti_file"]["error"] == 0) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
            $file_ext = strtolower(pathinfo($_FILES["bukti_file"]["name"], PATHINFO_EXTENSION));
            
            if (!in_array($file_ext, $allowed_ext)) {
                echo "<script>alert('Format file tidak valid!'); window.history.back();</script>";
                return;
            }
            
            if ($_FILES["bukti_file"]["size"] > 5000000) {
                echo "<script>alert('Ukuran file terlalu besar (Max 5MB)!'); window.history.back();</script>";
                return;
            }
            
            // Delete old file if exists
            if (!empty($existingData['bukti_file']) && file_exists($target_dir . $existingData['bukti_file'])) {
                unlink($target_dir . $existingData['bukti_file']);
            }

            $file_name = uniqid() . '.' . $file_ext;
            
            if (!move_uploaded_file($_FILES["bukti_file"]["tmp_name"], $target_dir . $file_name)) {
                echo "<script>alert('Gagal mengupload file!'); window.history.back();</script>";
                return;
            }
        }
        
        $data = [
            'nama_barang' => $_POST['nama_barang'],
            'kategori' => $_POST['kategori'],
            'jumlah' => $_POST['jumlah'],
            'tanggal_masuk' => $_POST['tanggal_masuk'],
            'keterangan' => $_POST['keterangan'] ?? '',
            'bukti_file' => $file_name
        ];
        
        if ($barangMasuk->update($id, $data)) {
            header("Location: " . BASE_URL . "barang-masuk");
        } else {
            echo "<script>alert('Gagal mengupdate data!'); window.history.back();</script>";
        }
    }

    public function delete($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "barang-masuk");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $barangMasuk = new BarangMasuk($db);

        // Get existing data
        $existingData = $barangMasuk->getById($id);
        
        if (!$existingData) {
            echo "<script>alert('Data tidak ditemukan!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
            exit;
        }

        // Check permission: Only admin can delete
        if ($_SESSION['user_role'] != 'admin') {
            echo "<script>alert('Hanya Admin yang dapat menghapus data!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
            exit;
        }

        // Delete file if exists
        if (!empty($existingData['bukti_file']) && file_exists("uploads/" . $existingData['bukti_file'])) {
            unlink("uploads/" . $existingData['bukti_file']);
        }

        if ($barangMasuk->delete($id)) {
            header("Location: " . BASE_URL . "barang-masuk");
        } else {
            echo "<script>alert('Gagal menghapus data!'); window.history.back();</script>";
        }
    }

    public function approve($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "barang-masuk");
            exit;
        }

        // Only admin can approve
        if ($_SESSION['user_role'] != 'admin') {
            echo "<script>alert('Hanya Admin yang dapat menyetujui pengajuan!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $barangMasuk = new BarangMasuk($db);

        if ($barangMasuk->approve($id, $_SESSION['user_id'])) {
            echo "<script>alert('Pengajuan berhasil disetujui!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
        } else {
            echo "<script>alert('Gagal menyetujui pengajuan!'); window.history.back();</script>";
        }
    }

    public function reject($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "barang-masuk");
            exit;
        }

        // Only admin can reject
        if ($_SESSION['user_role'] != 'admin') {
            echo "<script>alert('Hanya Admin yang dapat menolak pengajuan!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
            exit;
        }

        // Check if reason is provided
        if (!isset($_POST['rejection_reason']) || empty(trim($_POST['rejection_reason']))) {
            echo "<script>alert('Alasan penolakan wajib diisi!'); window.history.back();</script>";
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $barangMasuk = new BarangMasuk($db);

        $reason = trim($_POST['rejection_reason']);

        if ($barangMasuk->reject($id, $_SESSION['user_id'], $reason)) {
            echo "<script>alert('Pengajuan berhasil ditolak!'); window.location.href='" . BASE_URL . "barang-masuk';</script>";
        } else {
            echo "<script>alert('Gagal menolak pengajuan!'); window.history.back();</script>";
        }
    }
}
?>

