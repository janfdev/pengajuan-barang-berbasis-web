<?php
class BarangMasuk {
    private $conn;
    private $table_name = "barang_masuk";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($user_id = null, $role = 'admin') {
        $query = "SELECT bm.*, u.name as uploader_name, pb.id as pengajuan_id, pb.nama_barang as pengajuan_nama 
                  FROM " . $this->table_name . " bm 
                  LEFT JOIN users u ON bm.user_id = u.id 
                  LEFT JOIN pengajuan_barang pb ON bm.pengajuan_id = pb.id 
                  ORDER BY bm.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT bm.*, u.name as uploader_name, pb.id as pengajuan_id, pb.nama_barang as pengajuan_nama 
                  FROM " . $this->table_name . " bm 
                  LEFT JOIN users u ON bm.user_id = u.id 
                  LEFT JOIN pengajuan_barang pb ON bm.pengajuan_id = pb.id 
                  WHERE bm.id = ?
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
                      jumlah=:jumlah, tanggal_masuk=:tanggal_masuk, keterangan=:keterangan, bukti_file=:bukti_file";

        $stmt = $this->conn->prepare($query);

        $data['nama_barang'] = htmlspecialchars(strip_tags($data['nama_barang']));
        $data['kategori'] = htmlspecialchars(strip_tags($data['kategori']));
        $data['keterangan'] = htmlspecialchars(strip_tags($data['keterangan']));

        $stmt->bindParam(":user_id", $data['user_id']);
        $stmt->bindParam(":stok_barang_id", $data['stok_barang_id']);
        $stmt->bindParam(":nama_barang", $data['nama_barang']);
        $stmt->bindParam(":kategori", $data['kategori']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":tanggal_masuk", $data['tanggal_masuk']);
        $stmt->bindParam(":keterangan", $data['keterangan']);
        $stmt->bindParam(":bukti_file", $data['bukti_file']);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET nama_barang=:nama_barang, kategori=:kategori, 
                      jumlah=:jumlah, tanggal_masuk=:tanggal_masuk, 
                      keterangan=:keterangan, bukti_file=:bukti_file
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $data['nama_barang'] = htmlspecialchars(strip_tags($data['nama_barang']));
        $data['kategori'] = htmlspecialchars(strip_tags($data['kategori']));
        $data['keterangan'] = htmlspecialchars(strip_tags($data['keterangan']));

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nama_barang", $data['nama_barang']);
        $stmt->bindParam(":kategori", $data['kategori']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":tanggal_masuk", $data['tanggal_masuk']);
        $stmt->bindParam(":keterangan", $data['keterangan']);
        $stmt->bindParam(":bukti_file", $data['bukti_file']);

        if ($stmt->execute()) {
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

    public function countAll() {
        $query = "SELECT SUM(jumlah) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    public function approve($id, $admin_id) {
        // Get Item Details first
        $item = $this->getById($id);
        if (!$item) return false;

        $query = "UPDATE " . $this->table_name . " 
                  SET status='approved', approved_by=:admin_id, approved_at=NOW()
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":admin_id", $admin_id);
        
        if ($stmt->execute()) {
            // Auto Increase Stock
            require_once 'models/StokBarang.php';
            $stokBarang = new StokBarang($this->conn);
            
            if (!empty($item['stok_barang_id'])) {
                // Increase by ID
                $stokBarang->increaseStockById($item['jumlah'], $item['stok_barang_id']);
            } else {
                // Increase by Name (Fallback or New Item)
                $stokBarang->increaseStock($item['jumlah'], $item['nama_barang'], $item['kategori']);
            }
            return true;
        }
        return false;
    }

    public function reject($id, $admin_id, $reason) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status='rejected', approved_by=:admin_id, approved_at=NOW(), rejection_reason=:reason
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->bindParam(":reason", $reason);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getByStatus($status = null) {
        if ($status) {
            $query = "SELECT bm.*, u.name as uploader_name, a.name as approver_name 
                      FROM " . $this->table_name . " bm 
                      LEFT JOIN users u ON bm.user_id = u.id 
                      LEFT JOIN users a ON bm.approved_by = a.id 
                      WHERE bm.status = :status
                      ORDER BY bm.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":status", $status);
        } else {
            $query = "SELECT bm.*, u.name as uploader_name, a.name as approver_name 
                      FROM " . $this->table_name . " bm 
                      LEFT JOIN users u ON bm.user_id = u.id 
                      LEFT JOIN users a ON bm.approved_by = a.id 
                      ORDER BY bm.created_at DESC";
            $stmt = $this->conn->prepare($query);
        }
        $stmt->execute();
        return $stmt;
    }

    public function countByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
?>
