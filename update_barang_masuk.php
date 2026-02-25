<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "Starting BarangMasuk update...\n";

// 1. Add stok_barang_id column to barang_masuk
try {
    $checkCol = $db->query("SHOW COLUMNS FROM barang_masuk LIKE 'stok_barang_id'");
    if ($checkCol->rowCount() == 0) {
        $db->exec("ALTER TABLE barang_masuk ADD COLUMN stok_barang_id INT(11) DEFAULT NULL AFTER user_id");
        $db->exec("ALTER TABLE barang_masuk ADD CONSTRAINT fk_barang_masuk_stok FOREIGN KEY (stok_barang_id) REFERENCES stok_barang(id) ON DELETE SET NULL");
        echo "Added stok_barang_id column to barang_masuk.\n";
    } else {
        echo "Column stok_barang_id already exists in barang_masuk.\n";
    }
} catch (PDOException $e) {
    echo "Error adding column: " . $e->getMessage() . "\n";
}

// 2. Link existing barang_masuk to stok_barang
echo "Linking existing barang_masuk to stok...\n";
$sqlLink = "UPDATE barang_masuk bm 
            JOIN stok_barang s ON bm.nama_barang = s.nama_barang 
            SET bm.stok_barang_id = s.id 
            WHERE bm.stok_barang_id IS NULL";
$db->exec($sqlLink);

echo "Update Complete!\n";
?>
