<?php
class PengajuanBarangController {
    
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        
        $pengajuanBarang = new PengajuanBarang($db);
        
        // Get filters
        $filters = [
            'status' => $_GET['status'] ?? null,
            'kategori' => $_GET['kategori'] ?? null,
            'divisi' => $_GET['divisi'] ?? null,
            'search' => $_GET['search'] ?? null
        ];
        
        $stmt = $pengajuanBarang->getAll($_SESSION['user_id'], $_SESSION['user_role'], $filters);
        
        // Get all categories for filter
        $kategoriQuery = "SELECT DISTINCT kategori FROM pengajuan_barang ORDER BY kategori";
        $kategoriStmt = $db->prepare($kategoriQuery);
        $kategoriStmt->execute();
        
        // Get all divisions for filter
        $divisiQuery = "SELECT DISTINCT u.divisi FROM pengajuan_barang pb LEFT JOIN users u ON pb.user_id = u.id WHERE u.divisi IS NOT NULL ORDER BY u.divisi";
        $divisiStmt = $db->prepare($divisiQuery);
        $divisiStmt->execute();
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/pengajuan_barang/index.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function create() {
        // Get categories from stok_barang
        $database = new Database();
        $db = $database->getConnection();
        
        // Get all stock items for selection
        $stokQuery = "SELECT id, nama_barang, kategori, spesifikasi, stok, satuan FROM stok_barang ORDER BY nama_barang ASC";
        $stokStmt = $db->prepare($stokQuery);
        $stokStmt->execute();
        $stokItems = $stokStmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/pengajuan_barang/create.php';
        require_once 'views/layouts/footer.php';
    }

    public function store() {
        $database = new Database();
        $db = $database->getConnection();
        
        $pengajuanBarang = new PengajuanBarang($db);
        $notifikasi = new Notifikasi($db);
        $auditLog = new AuditLog($db);
        
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // Validate gambar_barang (WAJIB)
        if (!isset($_FILES["gambar_barang"]) || $_FILES["gambar_barang"]["error"] != 0) {
            $_SESSION['error'] = "Gambar barang wajib diupload!";
            header("Location: " . BASE_URL . "pengajuan-barang/create");
            exit;
        }

        $allowed_image_ext = ['jpg', 'jpeg', 'png', 'webp'];
        $image_ext = strtolower(pathinfo($_FILES["gambar_barang"]["name"], PATHINFO_EXTENSION));
        
        if (!in_array($image_ext, $allowed_image_ext)) {
            $_SESSION['error'] = "Format gambar tidak valid! Gunakan JPG, PNG, atau WEBP";
            header("Location: " . BASE_URL . "pengajuan-barang/create");
            exit;
        }
        
        if ($_FILES["gambar_barang"]["size"] > 2097152) { // 2MB
            $_SESSION['error'] = "Ukuran gambar terlalu besar (Max 2MB)!";
            header("Location: " . BASE_URL . "pengajuan-barang/create");
            exit;
        }
        
        $gambar_name = uniqid() . '.' . $image_ext;
        if (!move_uploaded_file($_FILES["gambar_barang"]["tmp_name"], $target_dir . $gambar_name)) {
            $_SESSION['error'] = "Gagal mengupload gambar!";
            header("Location: " . BASE_URL . "pengajuan-barang/create");
            exit;
        }

        // Handle dokumen_pendukung (optional)
        $dokumen_name = null;
        if (isset($_FILES["dokumen_pendukung"]) && $_FILES["dokumen_pendukung"]["error"] == 0) {
            $allowed_doc_ext = ['pdf', 'doc', 'docx'];
            $doc_ext = strtolower(pathinfo($_FILES["dokumen_pendukung"]["name"], PATHINFO_EXTENSION));
            
            if (in_array($doc_ext, $allowed_doc_ext)) {
                if ($_FILES["dokumen_pendukung"]["size"] <= 5242880) { // 5MB
                    $dokumen_name = uniqid() . '.' . $doc_ext;
                    move_uploaded_file($_FILES["dokumen_pendukung"]["tmp_name"], $target_dir . $dokumen_name);
                }
            }
        }
        
        $data = [
            'user_id' => $_SESSION['user_id'],
            'stok_barang_id' => $_POST['stok_id'] ?? null,
            'nama_barang' => $_POST['nama_barang'],
            'kategori' => $_POST['kategori'],
            'jumlah' => $_POST['jumlah'],
            'spesifikasi' => $_POST['spesifikasi'],
            'alasan_pengajuan' => $_POST['alasan_pengajuan'],
            'tanggal_kebutuhan' => $_POST['tanggal_kebutuhan'],
            'gambar_barang' => $gambar_name,
            'dokumen_pendukung' => $dokumen_name
        ];
        
        $pengajuan_id = $pengajuanBarang->create($data);
        
        if ($pengajuan_id) {
            // Create notification for approvers
            $approvers = (new User($db))->getByRole('approver');
            while ($approver = $approvers->fetch(PDO::FETCH_ASSOC)) {
                $notifikasi->create(
                    $approver['id'],
                    $pengajuan_id,
                    'Pengajuan Barang Baru',
                    'Pengajuan baru dari ' . $_SESSION['user_name'] . ': ' . $_POST['nama_barang'],
                    'info'
                );
            }
            
            // Audit log
            $auditLog->log($_SESSION['user_id'], 'CREATE_PENGAJUAN', 'pengajuan_barang', $pengajuan_id, null, json_encode($data));
            
            $_SESSION['success'] = "Pengajuan berhasil dibuat!";
            header("Location: " . BASE_URL . "pengajuan-barang");
        } else {
            // Delete uploaded file if failed
            if (file_exists($target_dir . $gambar_name)) {
                unlink($target_dir . $gambar_name);
            }
            $_SESSION['error'] = "Gagal menyimpan pengajuan!";
            header("Location: " . BASE_URL . "pengajuan-barang/create");
        }
    }

    public function detail($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        
        $data = $pengajuanBarang->getById($id);
        
        if (!$data) {
            $_SESSION['error'] = "Data tidak ditemukan.";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Get history
        $history = $pengajuanBarang->getHistory($id);
        
        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/pengajuan_barang/detail.php';
        require_once 'views/layouts/footer.php';
    }

    public function edit($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        
        $data = $pengajuanBarang->getById($id);
        
        if (!$data) {
            $_SESSION['error'] = "Data tidak ditemukan.";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Check permission: Pemohon can only edit their own pending/revisi pengajuan
        if ($_SESSION['user_role'] == 'pemohon' && ($data['user_id'] != $_SESSION['user_id'] || !in_array($data['status'], ['diajukan', 'revisi']))) {
            $_SESSION['error'] = "Anda tidak memiliki akses untuk mengedit pengajuan ini!";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Get categories
        $kategoriQuery = "SELECT DISTINCT kategori FROM stok_barang ORDER BY kategori";
        $kategoriStmt = $db->prepare($kategoriQuery);
        $kategoriStmt->execute();

        require_once 'views/layouts/header.php';
        require_once 'views/layouts/sidebar.php';
        require_once 'views/pengajuan_barang/edit.php';
        require_once 'views/layouts/footer.php';
    }
    
    public function update($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        $auditLog = new AuditLog($db);

        $existingData = $pengajuanBarang->getById($id);
        
        if (!$existingData) {
            $_SESSION['error'] = "Data tidak ditemukan!";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Check permission
        if ($_SESSION['user_role'] == 'pemohon' && ($existingData['user_id'] != $_SESSION['user_id'] || !in_array($existingData['status'], ['diajukan', 'revisi']))) {
            $_SESSION['error'] = "Anda tidak memiliki akses untuk mengupdate pengajuan ini!";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        $target_dir = "uploads/";
        $gambar_name = $existingData['gambar_barang'];
        $dokumen_name = $existingData['dokumen_pendukung'];
        
        // Handle new gambar upload
        if (isset($_FILES["gambar_barang"]) && $_FILES["gambar_barang"]["error"] == 0) {
            $allowed_image_ext = ['jpg', 'jpeg', 'png', 'webp'];
            $image_ext = strtolower(pathinfo($_FILES["gambar_barang"]["name"], PATHINFO_EXTENSION));
            
            if (in_array($image_ext, $allowed_image_ext) && $_FILES["gambar_barang"]["size"] <= 2097152) {
                // Delete old image
                if (!empty($existingData['gambar_barang']) && file_exists($target_dir . $existingData['gambar_barang'])) {
                    unlink($target_dir . $existingData['gambar_barang']);
                }
                
                $gambar_name = uniqid() . '.' . $image_ext;
                move_uploaded_file($_FILES["gambar_barang"]["tmp_name"], $target_dir . $gambar_name);
            }
        }
        
        // Handle new dokumen upload
        if (isset($_FILES["dokumen_pendukung"]) && $_FILES["dokumen_pendukung"]["error"] == 0) {
            $allowed_doc_ext = ['pdf', 'doc', 'docx'];
            $doc_ext = strtolower(pathinfo($_FILES["dokumen_pendukung"]["name"], PATHINFO_EXTENSION));
            
            if (in_array($doc_ext, $allowed_doc_ext) && $_FILES["dokumen_pendukung"]["size"] <= 5242880) {
                // Delete old document
                if (!empty($existingData['dokumen_pendukung']) && file_exists($target_dir . $existingData['dokumen_pendukung'])) {
                    unlink($target_dir . $existingData['dokumen_pendukung']);
                }
                
                $dokumen_name = uniqid() . '.' . $doc_ext;
                move_uploaded_file($_FILES["dokumen_pendukung"]["tmp_name"], $target_dir . $dokumen_name);
            }
        }
        
        $data = [
            'user_id' => $_SESSION['user_id'],
            'nama_barang' => $_POST['nama_barang'],
            'kategori' => $_POST['kategori'],
            'jumlah' => $_POST['jumlah'],
            'spesifikasi' => $_POST['spesifikasi'],
            'alasan_pengajuan' => $_POST['alasan_pengajuan'],
            'tanggal_kebutuhan' => $_POST['tanggal_kebutuhan'],
            'gambar_barang' => $gambar_name,
            'dokumen_pendukung' => $dokumen_name
        ];
        
        if ($pengajuanBarang->update($id, $data)) {
            // If status was revisi, change back to diajukan
            if ($existingData['status'] == 'revisi') {
                $updateStatusQuery = "UPDATE pengajuan_barang SET status = 'diajukan', revision_note = NULL WHERE id = :id";
                $updateStmt = $db->prepare($updateStatusQuery);
                $updateStmt->bindParam(":id", $id);
                $updateStmt->execute();
            }
            
            $auditLog->log($_SESSION['user_id'], 'UPDATE_PENGAJUAN', 'pengajuan_barang', $id, json_encode($existingData), json_encode($data));
            
            $_SESSION['success'] = "Pengajuan berhasil diupdate!";
            header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
        } else {
            $_SESSION['error'] = "Gagal mengupdate pengajuan!";
            header("Location: " . BASE_URL . "pengajuan-barang/edit/" . $id);
        }
    }

    public function delete($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        $auditLog = new AuditLog($db);

        $existingData = $pengajuanBarang->getById($id);
        
        if (!$existingData) {
            $_SESSION['error'] = "Data tidak ditemukan!";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Check permission: Only admin or pemohon can delete their own pending pengajuan
        if ($_SESSION['user_role'] != 'admin' && ($existingData['user_id'] != $_SESSION['user_id'] || $existingData['status'] != 'diajukan')) {
            $_SESSION['error'] = "Anda tidak memiliki akses untuk menghapus pengajuan ini!";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Delete files
        $target_dir = "uploads/";
        if (!empty($existingData['gambar_barang']) && file_exists($target_dir . $existingData['gambar_barang'])) {
            unlink($target_dir . $existingData['gambar_barang']);
        }
        if (!empty($existingData['dokumen_pendukung']) && file_exists($target_dir . $existingData['dokumen_pendukung'])) {
            unlink($target_dir . $existingData['dokumen_pendukung']);
        }

        if ($pengajuanBarang->delete($id)) {
            $auditLog->log($_SESSION['user_id'], 'DELETE_PENGAJUAN', 'pengajuan_barang', $id, json_encode($existingData), null);
            $_SESSION['success'] = "Pengajuan berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus pengajuan!";
        }
        
        header("Location: " . BASE_URL . "pengajuan-barang");
    }

    public function approve($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Only approver and admin can approve
        if (!in_array($_SESSION['user_role'], ['approver', 'admin'])) {
            $_SESSION['error'] = "Hanya Approver dan Admin yang dapat menyetujui pengajuan!";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        $notifikasi = new Notifikasi($db);
        $auditLog = new AuditLog($db);

        $pengajuan = $pengajuanBarang->getById($id);
        
        if ($pengajuanBarang->approve($id, $_SESSION['user_id'])) {
            // Notify pemohon
            $notifikasi->create(
                $pengajuan['user_id'],
                $id,
                'Pengajuan Disetujui',
                'Pengajuan Anda untuk ' . $pengajuan['nama_barang'] . ' telah disetujui',
                'success'
            );
            
            $auditLog->log($_SESSION['user_id'], 'APPROVE_PENGAJUAN', 'pengajuan_barang', $id, null, 'approved');
            
            $_SESSION['success'] = "Pengajuan berhasil disetujui!";
        } else {
            $_SESSION['error'] = "Gagal menyetujui pengajuan!";
        }
        
        header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
    }

    public function reject($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Only approver and admin can reject
        if (!in_array($_SESSION['user_role'], ['approver', 'admin'])) {
            $_SESSION['error'] = "Hanya Approver dan Admin yang dapat menolak pengajuan!";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Check if reason is provided
        if (!isset($_POST['rejection_reason']) || empty(trim($_POST['rejection_reason']))) {
            $_SESSION['error'] = "Alasan penolakan wajib diisi!";
            header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        $notifikasi = new Notifikasi($db);
        $auditLog = new AuditLog($db);

        $pengajuan = $pengajuanBarang->getById($id);
        $reason = trim($_POST['rejection_reason']);

        if ($pengajuanBarang->reject($id, $_SESSION['user_id'], $reason)) {
            // Notify pemohon
            $notifikasi->create(
                $pengajuan['user_id'],
                $id,
                'Pengajuan Ditolak',
                'Pengajuan Anda untuk ' . $pengajuan['nama_barang'] . ' telah ditolak. Alasan: ' . $reason,
                'danger'
            );
            
            $auditLog->log($_SESSION['user_id'], 'REJECT_PENGAJUAN', 'pengajuan_barang', $id, null, 'rejected: ' . $reason);
            
            $_SESSION['success'] = "Pengajuan berhasil ditolak!";
        } else {
            $_SESSION['error'] = "Gagal menolak pengajuan!";
        }
        
        header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
    }

    public function requestRevision($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Only approver and admin can request revision
        if (!in_array($_SESSION['user_role'], ['approver', 'admin'])) {
            $_SESSION['error'] = "Hanya Approver dan Admin yang dapat meminta revisi!";
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Check if note is provided
        if (!isset($_POST['revision_note']) || empty(trim($_POST['revision_note']))) {
            $_SESSION['error'] = "Catatan revisi wajib diisi!";
            header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        $notifikasi = new Notifikasi($db);
        $auditLog = new AuditLog($db);

        $pengajuan = $pengajuanBarang->getById($id);
        $note = trim($_POST['revision_note']);

        if ($pengajuanBarang->requestRevision($id, $_SESSION['user_id'], $note)) {
            // Notify pemohon
            $notifikasi->create(
                $pengajuan['user_id'],
                $id,
                'Pengajuan Memerlukan Revisi',
                'Pengajuan Anda untuk ' . $pengajuan['nama_barang'] . ' memerlukan revisi. Catatan: ' . $note,
                'warning'
            );
            
            $auditLog->log($_SESSION['user_id'], 'REVISION_REQUEST', 'pengajuan_barang', $id, null, 'revision: ' . $note);
            
            $_SESSION['success'] = "Permintaan revisi berhasil dikirim!";
        } else {
            $_SESSION['error'] = "Gagal mengirim permintaan revisi!";
        }
        
        header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
    }

    public function createBarangMasuk($id = null) {
        if (!$id) {
            header("Location: " . BASE_URL . "pengajuan-barang");
            exit;
        }

        // Only admin can create barang masuk
        if ($_SESSION['user_role'] != 'admin') {
            $_SESSION['error'] = "Hanya Admin yang dapat mencatat barang masuk!";
            header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
            exit;
        }

        $database = new Database();
        $db = $database->getConnection();
        $pengajuanBarang = new PengajuanBarang($db);
        $auditLog = new AuditLog($db);
        $notifikasi = new Notifikasi($db);

        $pengajuan = $pengajuanBarang->getById($id);
        
        if (!$pengajuan || $pengajuan['status'] != 'disetujui') {
            $_SESSION['error'] = "Pengajuan harus dalam status disetujui!";
            header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
            exit;
        }

        // Check if already created
        if ($pengajuanBarang->hasBarangMasuk($id)) {
            $_SESSION['error'] = "Barang masuk sudah pernah dicatat untuk pengajuan ini!";
            header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
            exit;
        }

        // Handle file upload
        $target_dir = "uploads/";
        $bukti_file = null;
        
        if (isset($_FILES["bukti_file"]) && $_FILES["bukti_file"]["error"] == 0) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
            $file_ext = strtolower(pathinfo($_FILES["bukti_file"]["name"], PATHINFO_EXTENSION));
            
            if (in_array($file_ext, $allowed_ext) && $_FILES["bukti_file"]["size"] <= 5242880) {
                $bukti_file = uniqid() . '.' . $file_ext;
                move_uploaded_file($_FILES["bukti_file"]["tmp_name"], $target_dir . $bukti_file);
            }
        }

        $tanggal_masuk = $_POST['tanggal_masuk'] ?? date('Y-m-d');
        $keterangan = $_POST['keterangan'] ?? 'Barang masuk dari pengajuan #' . $id;

        $barang_masuk_id = $pengajuanBarang->createBarangMasuk($id, $_SESSION['user_id'], $tanggal_masuk, $keterangan, $bukti_file);

        if ($barang_masuk_id) {
            // Notify pemohon
            $notifikasi->create(
                $pengajuan['user_id'],
                $id,
                'Barang Masuk Dicatat',
                'Barang dari pengajuan Anda (' . $pengajuan['nama_barang'] . ') telah dicatat masuk ke gudang',
                'success'
            );
            
            $auditLog->log($_SESSION['user_id'], 'CREATE_BARANG_MASUK_FROM_PENGAJUAN', 'barang_masuk', $barang_masuk_id, null, 'pengajuan_id: ' . $id);
            
            $_SESSION['success'] = "Barang masuk berhasil dicatat! Stok telah diperbarui.";
            header("Location: " . BASE_URL . "barang-masuk/detail/" . $barang_masuk_id);
        } else {
            $_SESSION['error'] = "Gagal mencatat barang masuk!";
            header("Location: " . BASE_URL . "pengajuan-barang/detail/" . $id);
        }
    }
}
?>
