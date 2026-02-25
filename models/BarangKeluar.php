<?php
class BarangKeluar {
    private $conn;
    private $table_name = "barang_keluar";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT bk.*, u.name as uploader_name FROM " . $this->table_name . " bk 
                  LEFT JOIN users u ON bk.user_id = u.id 
                  ORDER BY bk.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT bk.*, u.name as uploader_name FROM " . $this->table_name . " bk 
                  LEFT JOIN users u ON bk.user_id = u.id 
                  WHERE bk.id = ?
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
                      jumlah=:jumlah, tanggal_keluar=:tanggal_keluar, keterangan=:keterangan, bukti_file=:bukti_file";

        $stmt = $this->conn->prepare($query);

        $data['nama_barang'] = htmlspecialchars(strip_tags($data['nama_barang']));
        $data['kategori'] = htmlspecialchars(strip_tags($data['kategori']));
        $data['keterangan'] = htmlspecialchars(strip_tags($data['keterangan']));

        $stmt->bindParam(":user_id", $data['user_id']);
        $stmt->bindParam(":stok_barang_id", $data['stok_barang_id']);
        $stmt->bindParam(":nama_barang", $data['nama_barang']);
        $stmt->bindParam(":kategori", $data['kategori']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":tanggal_keluar", $data['tanggal_keluar']);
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
                      jumlah=:jumlah, tanggal_keluar=:tanggal_keluar, 
                      keterangan=:keterangan, bukti_file=:bukti_file
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $data['nama_barang'] = htmlspecialchars(strip_tags($data['nama_barang']));
        $data['kategori'] = htmlspecialchars(strip_tags($data['kategori']));
        $data['keterangan'] = htmlspecialchars(strip_tags($data['keterangan']));

        $stmt->bindParam(":nama_barang", $data['nama_barang']);
        $stmt->bindParam(":kategori", $data['kategori']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":tanggal_keluar", $data['tanggal_keluar']);
        $stmt->bindParam(":keterangan", $data['keterangan']);
        $stmt->bindParam(":bukti_file", $data['bukti_file']);
        $stmt->bindParam(":id", $id);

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
        $item = $this->getById($id);
        if (!$item) return false;

        $query = "UPDATE " . $this->table_name . " 
                  SET status='approved', approved_by=:admin_id, approved_at=NOW()
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":admin_id", $admin_id);
        
        if ($stmt->execute()) {
            // Auto Decrease Stock
            require_once 'models/StokBarang.php';
            $stokBarang = new StokBarang($this->conn);
            if ($item['stok_barang_id']) {
                 $stokBarang->decreaseStock($item['jumlah'], $item['stok_barang_id']);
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
            $query = "SELECT bk.*, u.name as uploader_name, a.name as approver_name 
                      FROM " . $this->table_name . " bk 
                      LEFT JOIN users u ON bk.user_id = u.id 
                      LEFT JOIN users a ON bk.approved_by = a.id 
                      WHERE bk.status = :status
                      ORDER BY bk.created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":status", $status);
        } else {
            $query = "SELECT bk.*, u.name as uploader_name, a.name as approver_name 
                      FROM " . $this->table_name . " bk 
                      LEFT JOIN users u ON bk.user_id = u.id 
                      LEFT JOIN users a ON bk.approved_by = a.id 
                      ORDER BY bk.created_at DESC";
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
