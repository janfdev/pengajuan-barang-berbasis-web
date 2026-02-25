<?php
class PengajuanBarang {
    private $conn;
    private $table_name = "pengajuan_barang";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($user_id = null, $role = 'pemohon', $filters = []) {
        $query = "SELECT pb.*, u.name as pemohon_name, u.divisi, 
                  a.name as approver_name 
                  FROM " . $this->table_name . " pb 
                  LEFT JOIN users u ON pb.user_id = u.id 
                  LEFT JOIN users a ON pb.approved_by = a.id";
        
        $conditions = [];
        $params = [];
        
        // Filter by user role
        if ($role == 'pemohon') {
            $conditions[] = "pb.user_id = :user_id";
            $params[':user_id'] = $user_id;
        } elseif ($role == 'approver') {
            // Approver can see all pengajuan
        } elseif ($role == 'admin') {
            // Admin can see all
        }
        
        // Filter by status
        if (!empty($filters['status'])) {
            $conditions[] = "pb.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        // Filter by kategori
        if (!empty($filters['kategori'])) {
            $conditions[] = "pb.kategori = :kategori";
            $params[':kategori'] = $filters['kategori'];
        }
        
        // Filter by divisi
        if (!empty($filters['divisi'])) {
            $conditions[] = "u.divisi = :divisi";
            $params[':divisi'] = $filters['divisi'];
        }
        
        // Search by nama barang or pemohon
        if (!empty($filters['search'])) {
            $conditions[] = "(pb.nama_barang LIKE :search OR u.name LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $query .= " ORDER BY pb.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT pb.*, u.name as pemohon_name, u.divisi, u.email as pemohon_email,
                  a.name as approver_name, a.email as approver_email
                  FROM " . $this->table_name . " pb 
                  LEFT JOIN users u ON pb.user_id = u.id 
                  LEFT JOIN users a ON pb.approved_by = a.id 
                  WHERE pb.id = ?
                  LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row;
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, stok_barang_id=:stok_barang_id, nama_barang=:nama_barang, kategori=:kategori, 
                      jumlah=:jumlah, spesifikasi=:spesifikasi, alasan_pengajuan=:alasan_pengajuan,
                      tanggal_kebutuhan=:tanggal_kebutuhan, gambar_barang=:gambar_barang, 
                      dokumen_pendukung=:dokumen_pendukung";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $data['nama_barang'] = htmlspecialchars(strip_tags($data['nama_barang']));
        $data['kategori'] = htmlspecialchars(strip_tags($data['kategori']));
        $data['spesifikasi'] = htmlspecialchars(strip_tags($data['spesifikasi']));
        $data['alasan_pengajuan'] = htmlspecialchars(strip_tags($data['alasan_pengajuan']));

        $stmt->bindParam(":user_id", $data['user_id']);
        $stmt->bindParam(":stok_barang_id", $data['stok_barang_id']);
        $stmt->bindParam(":nama_barang", $data['nama_barang']);
        $stmt->bindParam(":kategori", $data['kategori']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":spesifikasi", $data['spesifikasi']);
        $stmt->bindParam(":alasan_pengajuan", $data['alasan_pengajuan']);
        $stmt->bindParam(":tanggal_kebutuhan", $data['tanggal_kebutuhan']);
        $stmt->bindParam(":gambar_barang", $data['gambar_barang']);
        $dokumen_pendukung = $data['dokumen_pendukung'] ?? null;
        $stmt->bindParam(":dokumen_pendukung", $dokumen_pendukung);

        if ($stmt->execute()) {
            $pengajuan_id = $this->conn->lastInsertId();
            
            // Create history entry
            $this->addHistory($pengajuan_id, 'diajukan', $data['user_id'], 'Pengajuan dibuat');
            
            return $pengajuan_id;
        }
        return false;
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET nama_barang=:nama_barang, kategori=:kategori, 
                      jumlah=:jumlah, spesifikasi=:spesifikasi, alasan_pengajuan=:alasan_pengajuan,
                      tanggal_kebutuhan=:tanggal_kebutuhan";
        
        if (isset($data['gambar_barang'])) {
            $query .= ", gambar_barang=:gambar_barang";
        }
        if (isset($data['dokumen_pendukung'])) {
            $query .= ", dokumen_pendukung=:dokumen_pendukung";
        }
        
        $query .= " WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $data['nama_barang'] = htmlspecialchars(strip_tags($data['nama_barang']));
        $data['kategori'] = htmlspecialchars(strip_tags($data['kategori']));
        $data['spesifikasi'] = htmlspecialchars(strip_tags($data['spesifikasi']));
        $data['alasan_pengajuan'] = htmlspecialchars(strip_tags($data['alasan_pengajuan']));

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nama_barang", $data['nama_barang']);
        $stmt->bindParam(":kategori", $data['kategori']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":spesifikasi", $data['spesifikasi']);
        $stmt->bindParam(":alasan_pengajuan", $data['alasan_pengajuan']);
        $stmt->bindParam(":tanggal_kebutuhan", $data['tanggal_kebutuhan']);
        
        if (isset($data['gambar_barang'])) {
            $stmt->bindParam(":gambar_barang", $data['gambar_barang']);
        }
        if (isset($data['dokumen_pendukung'])) {
            $stmt->bindParam(":dokumen_pendukung", $data['dokumen_pendukung']);
        }

        if ($stmt->execute()) {
            $this->addHistory($id, 'revisi', $data['user_id'] ?? null, 'Pengajuan direvisi');
            return true;
        }
        return false;
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function approve($id, $approver_id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status='disetujui', approved_by=:approver_id, approved_at=NOW()
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":approver_id", $approver_id);
        
        if ($stmt->execute()) {
            $pengajuan = $this->getById($id);
            
            // Add history
            $this->addHistory($id, 'disetujui', $approver_id, 'Pengajuan disetujui');
            
            // Update stok if barang exists
            // Also create Barang Keluar automatically
            if (!empty($pengajuan['stok_barang_id'])) {
                // If linked to stock ID
                $this->processApprovedStock($pengajuan['stok_barang_id'], $pengajuan['jumlah']);
                $this->createBarangKeluarFromPengajuan($id, $approver_id);
            } else {
                // Legacy support by name
                $this->updateStok($pengajuan['nama_barang'], $pengajuan['kategori'], $pengajuan['jumlah'], 'decrease');
                // We should also try to find the ID and create barang keluar? 
                // For now, let's assume the new flow always has stok_barang_id.
                // But for safety, try to link it.
            }
            
            return true;
        }
        return false;
    }

    public function reject($id, $approver_id, $reason) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status='ditolak', approved_by=:approver_id, approved_at=NOW(), rejection_reason=:reason
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":approver_id", $approver_id);
        $stmt->bindParam(":reason", $reason);
        
        if ($stmt->execute()) {
            $this->addHistory($id, 'ditolak', $approver_id, 'Pengajuan ditolak: ' . $reason);
            return true;
        }
        return false;
    }

    public function requestRevision($id, $approver_id, $note) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status='revisi', revision_note=:note
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":note", $note);
        
        if ($stmt->execute()) {
            $this->addHistory($id, 'revisi', $approver_id, 'Pengajuan memerlukan revisi: ' . $note);
            return true;
        }
        return false;
    }

    public function countByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    public function getHistory($pengajuan_id) {
        $query = "SELECT ph.*, u.name as action_by_name 
                  FROM pengajuan_history ph 
                  LEFT JOIN users u ON ph.action_by = u.id 
                  WHERE ph.pengajuan_id = :pengajuan_id 
                  ORDER BY ph.created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":pengajuan_id", $pengajuan_id);
        $stmt->execute();
        return $stmt;
    }

    private function addHistory($pengajuan_id, $status, $action_by, $notes) {
        $query = "INSERT INTO pengajuan_history (pengajuan_id, status, action_by, notes) 
                  VALUES (:pengajuan_id, :status, :action_by, :notes)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":pengajuan_id", $pengajuan_id);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":action_by", $action_by);
        $stmt->bindParam(":notes", $notes);
        $stmt->execute();
    }

    private function updateStok($nama_barang, $kategori, $jumlah, $action = 'decrease') {
        // Check if barang exists in stok
        $query = "SELECT id, stok FROM stok_barang WHERE nama_barang = :nama_barang AND kategori = :kategori LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama_barang", $nama_barang);
        $stmt->bindParam(":kategori", $kategori);
        $stmt->execute();
        $stok = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($stok) {
            $new_stok = $action == 'decrease' ? ($stok['stok'] - $jumlah) : ($stok['stok'] + $jumlah);
            $new_stok = max(0, $new_stok); // Prevent negative
            
            $updateQuery = "UPDATE stok_barang SET stok = :stok WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(":stok", $new_stok);
            $updateStmt->bindParam(":id", $stok['id']);
            $updateStmt->execute();
        }
    }

    public function getStatsByKategori() {
        $query = "SELECT kategori, COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE status = 'disetujui' 
                  GROUP BY kategori 
                  ORDER BY total DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getMonthlyStats($months = 6) {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $monthName = date('M Y', strtotime("-$i months"));
            
            $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                      WHERE DATE_FORMAT(created_at, '%Y-%m') = :date";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":date", $date);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $data[] = [
                'month' => $monthName,
                'total' => $result['total']
            ];
        }
        return $data;
    }

    public function createBarangMasuk($pengajuan_id, $user_id, $tanggal_masuk, $keterangan = '', $bukti_file = null) {
        // Get pengajuan data
        $pengajuan = $this->getById($pengajuan_id);
        if (!$pengajuan || $pengajuan['status'] != 'disetujui') {
            return false;
        }

        // Check if already created
        $checkQuery = "SELECT id FROM barang_masuk WHERE pengajuan_id = :pengajuan_id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(":pengajuan_id", $pengajuan_id);
        $checkStmt->execute();
        if ($checkStmt->rowCount() > 0) {
            return false; // Already created
        }

        // Create barang masuk
        $query = "INSERT INTO barang_masuk 
                  (pengajuan_id, user_id, nama_barang, kategori, jumlah, tanggal_masuk, keterangan, bukti_file, status) 
                  VALUES (:pengajuan_id, :user_id, :nama_barang, :kategori, :jumlah, :tanggal_masuk, :keterangan, :bukti_file, 'approved')";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":pengajuan_id", $pengajuan_id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":nama_barang", $pengajuan['nama_barang']);
        $stmt->bindParam(":kategori", $pengajuan['kategori']);
        $stmt->bindParam(":jumlah", $pengajuan['jumlah']);
        $stmt->bindParam(":tanggal_masuk", $tanggal_masuk);
        $stmt->bindParam(":keterangan", $keterangan);
        $stmt->bindParam(":bukti_file", $bukti_file);

        if ($stmt->execute()) {
            $barang_masuk_id = $this->conn->lastInsertId();
            
            // Update stok
            $this->updateStokFromPengajuan($pengajuan['nama_barang'], $pengajuan['kategori'], $pengajuan['jumlah'], 'increase');
            
            // Add history
            $this->addHistory($pengajuan_id, 'barang_masuk_created', $user_id, 'Barang masuk dicatat ke gudang');
            
            return $barang_masuk_id;
        }
        return false;
    }

    private function updateStokFromPengajuan($nama_barang, $kategori, $jumlah, $action = 'increase') {
        // Check if barang exists in stok
        $query = "SELECT id, stok FROM stok_barang WHERE nama_barang = :nama_barang AND kategori = :kategori LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama_barang", $nama_barang);
        $stmt->bindParam(":kategori", $kategori);
        $stmt->execute();
        $stok = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($stok) {
            $new_stok = $action == 'increase' ? ($stok['stok'] + $jumlah) : ($stok['stok'] - $jumlah);
            $new_stok = max(0, $new_stok);
            
            $updateQuery = "UPDATE stok_barang SET stok = :stok WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(":stok", $new_stok);
            $updateStmt->bindParam(":id", $stok['id']);
            $updateStmt->execute();
        } else {
            // Create new stok entry
            $insertQuery = "INSERT INTO stok_barang (nama_barang, kategori, stok, stok_minimum, satuan) 
                           VALUES (:nama_barang, :kategori, :stok, 10, 'Unit')";
            $insertStmt = $this->conn->prepare($insertQuery);
            $new_stok = $action == 'increase' ? $jumlah : 0;
            $insertStmt->bindParam(":nama_barang", $nama_barang);
            $insertStmt->bindParam(":kategori", $kategori);
            $insertStmt->bindParam(":stok", $new_stok);
            $insertStmt->execute();
        }
    }

    public function hasBarangMasuk($pengajuan_id) {
        $query = "SELECT id FROM barang_masuk WHERE pengajuan_id = :pengajuan_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":pengajuan_id", $pengajuan_id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    private function processApprovedStock($stok_id, $jumlah) {
        $updateQuery = "UPDATE stok_barang SET stok = GREATEST(0, stok - :jumlah) WHERE id = :id";
        $stmt = $this->conn->prepare($updateQuery);
        $stmt->bindParam(":jumlah", $jumlah);
        $stmt->bindParam(":id", $stok_id);
        $stmt->execute();
    }

    private function createBarangKeluarFromPengajuan($pengajuan_id, $approver_id) {
        // Fetch pengajuan details
        $p = $this->getById($pengajuan_id);
        
        $query = "INSERT INTO barang_keluar 
                  (stok_barang_id, user_id, nama_barang, kategori, jumlah, tanggal_keluar, keterangan, status, approved_by, approved_at) 
                  VALUES (:stok_id, :user_id, :nama, :kat, :jml, NOW(), :ket, 'approved', :app_by, NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":stok_id", $p['stok_barang_id']);
        $stmt->bindParam(":user_id", $p['user_id']);
        $stmt->bindParam(":nama", $p['nama_barang']);
        $stmt->bindParam(":kat", $p['kategori']);
        $stmt->bindParam(":jml", $p['jumlah']);
        
        $keterangan = "Pengajuan #" . $pengajuan_id . ": " . $p['alasan_pengajuan'];
        $stmt->bindParam(":ket", $keterangan);
        $stmt->bindParam(":app_by", $approver_id);
        
        $stmt->execute();
    }
}
?>
