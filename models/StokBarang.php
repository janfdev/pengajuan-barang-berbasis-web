<?php
class StokBarang {
    private $conn;
    private $table_name = "stok_barang";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($search = null) {
        $query = "SELECT * FROM " . $this->table_name;
        
        if ($search) {
            $query .= " WHERE nama_barang LIKE :search OR kategori LIKE :search";
        }
        
        $query .= " ORDER BY nama_barang ASC";
        
        $stmt = $this->conn->prepare($query);
        if ($search) {
            $searchParam = '%' . $search . '%';
            $stmt->bindParam(":search", $searchParam);
        }
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nama_barang=:nama_barang, kategori=:kategori, spesifikasi=:spesifikasi,
                      stok=:stok, stok_minimum=:stok_minimum, satuan=:satuan";

        $stmt = $this->conn->prepare($query);

        $data['nama_barang'] = htmlspecialchars(strip_tags($data['nama_barang']));
        $data['kategori'] = htmlspecialchars(strip_tags($data['kategori']));
        $data['spesifikasi'] = htmlspecialchars(strip_tags($data['spesifikasi'] ?? ''));

        $stmt->bindParam(":nama_barang", $data['nama_barang']);
        $stmt->bindParam(":kategori", $data['kategori']);
        $stmt->bindParam(":spesifikasi", $data['spesifikasi']);
        $stmt->bindParam(":stok", $data['stok']);
        $stmt->bindParam(":stok_minimum", $data['stok_minimum']);
        $stmt->bindParam(":satuan", $data['satuan']);

        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET nama_barang=:nama_barang, kategori=:kategori, spesifikasi=:spesifikasi,
                      stok=:stok, stok_minimum=:stok_minimum, satuan=:satuan
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $data['nama_barang'] = htmlspecialchars(strip_tags($data['nama_barang']));
        $data['kategori'] = htmlspecialchars(strip_tags($data['kategori']));
        $data['spesifikasi'] = htmlspecialchars(strip_tags($data['spesifikasi'] ?? ''));

        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nama_barang", $data['nama_barang']);
        $stmt->bindParam(":kategori", $data['kategori']);
        $stmt->bindParam(":spesifikasi", $data['spesifikasi']);
        $stmt->bindParam(":stok", $data['stok']);
        $stmt->bindParam(":stok_minimum", $data['stok_minimum']);
        $stmt->bindParam(":satuan", $data['satuan']);

        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }

    public function getLowStock() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE stok <= stok_minimum 
                  ORDER BY stok ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getByKategori() {
        $query = "SELECT kategori, SUM(stok) as total_stok, COUNT(*) as jumlah_barang 
                  FROM " . $this->table_name . " 
                  GROUP BY kategori 
                  ORDER BY kategori ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function increaseStock($jumlah, $nama_barang, $kategori) {
        // Check if exists
        $query = "SELECT id, stok FROM " . $this->table_name . " WHERE nama_barang = :nama_barang AND kategori = :kategori LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama_barang", $nama_barang);
        $stmt->bindParam(":kategori", $kategori);
        $stmt->execute();
        
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $new_stok = $row['stok'] + $jumlah;
            $updateQuery = "UPDATE " . $this->table_name . " SET stok = :stok WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(":stok", $new_stok);
            $updateStmt->bindParam(":id", $row['id']);
            return $updateStmt->execute();
        } else {
            // Create New
            $insertQuery = "INSERT INTO " . $this->table_name . " (nama_barang, kategori, stok, stok_minimum, satuan) VALUES (:nama_barang, :kategori, :stok, 10, 'Unit')";
            $insertStmt = $this->conn->prepare($insertQuery);
            $insertStmt->bindParam(":nama_barang", $nama_barang);
            $insertStmt->bindParam(":kategori", $kategori);
            $insertStmt->bindParam(":stok", $jumlah);
            return $insertStmt->execute();
        }
    }

    public function decreaseStock($jumlah, $id) {
        $query = "SELECT stok FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $new_stok = $row['stok'] - $jumlah;
            if ($new_stok < 0) return false; // Prevent negative stock

            $updateQuery = "UPDATE " . $this->table_name . " SET stok = :stok WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(":stok", $new_stok);
            $updateStmt->bindParam(":id", $id);
            return $updateStmt->execute();
        }
        return false;
    }

    public function increaseStockById($jumlah, $id) {
        $query = "UPDATE " . $this->table_name . " SET stok = stok + :jumlah WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":jumlah", $jumlah);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>
