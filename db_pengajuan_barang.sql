-- =====================================================
-- Database: db_pengajuan_barang
-- Sistem Pengajuan Barang dengan Role-Based Access Control
-- =====================================================

-- Drop tables if exists (in correct order due to foreign keys)
DROP TABLE IF EXISTS `pengajuan_history`;
DROP TABLE IF EXISTS `notifikasi`;
DROP TABLE IF EXISTS `audit_log`;
DROP TABLE IF EXISTS `pengajuan_barang`;
DROP TABLE IF EXISTS `stok_barang`;
DROP TABLE IF EXISTS `barang_keluar`;
DROP TABLE IF EXISTS `barang_masuk`;
DROP TABLE IF EXISTS `users`;

-- =====================================================
-- Table: users
-- =====================================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `divisi` varchar(100) DEFAULT NULL,
  `role` enum('pemohon','approver','admin') NOT NULL DEFAULT 'pemohon',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: stok_barang (Manajemen Stok)
-- =====================================================
CREATE TABLE `stok_barang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(200) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `spesifikasi` text,
  `stok` int(11) NOT NULL DEFAULT 0,
  `stok_minimum` int(11) NOT NULL DEFAULT 10,
  `satuan` varchar(20) DEFAULT 'Unit',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kategori` (`kategori`),
  KEY `idx_stok` (`stok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: pengajuan_barang (Form Pengajuan Barang)
-- =====================================================
CREATE TABLE `pengajuan_barang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `stok_barang_id` int(11) DEFAULT NULL,
  `nama_barang` varchar(200) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `spesifikasi` text NOT NULL,
  `alasan_pengajuan` text NOT NULL,
  `tanggal_kebutuhan` date NOT NULL,
  `gambar_barang` varchar(255) NOT NULL,
  `dokumen_pendukung` varchar(255) DEFAULT NULL,
  `status` enum('diajukan','disetujui','ditolak','revisi') NOT NULL DEFAULT 'diajukan',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text,
  `revision_note` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `approved_by` (`approved_by`),
  KEY `idx_status` (`status`),
  KEY `idx_kategori` (`kategori`),
  CONSTRAINT `fk_pengajuan_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pengajuan_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pengajuan_stok` FOREIGN KEY (`stok_barang_id`) REFERENCES `stok_barang` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: pengajuan_history (Timeline/Tracking)
-- =====================================================
CREATE TABLE `pengajuan_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pengajuan_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `action_by` int(11) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `pengajuan_id` (`pengajuan_id`),
  KEY `action_by` (`action_by`),
  CONSTRAINT `fk_history_pengajuan` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan_barang` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_history_user` FOREIGN KEY (`action_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: notifikasi
-- =====================================================
CREATE TABLE `notifikasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `pengajuan_id` int(11) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `pengajuan_id` (`pengajuan_id`),
  KEY `idx_is_read` (`is_read`),
  CONSTRAINT `fk_notifikasi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notifikasi_pengajuan` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan_barang` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: audit_log
-- =====================================================
CREATE TABLE `audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_value` text,
  `new_value` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: barang_masuk (Integrated dengan Pengajuan Barang)
-- =====================================================
CREATE TABLE `barang_masuk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pengajuan_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `nama_barang` varchar(200) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `keterangan` text,
  `bukti_file` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `approved_by` (`approved_by`),
  KEY `pengajuan_id` (`pengajuan_id`),
  CONSTRAINT `fk_barang_masuk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_barang_masuk_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_barang_masuk_pengajuan` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan_barang` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: barang_keluar (Integrated dengan Stok Barang)
-- =====================================================
CREATE TABLE `barang_keluar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barang_masuk_id` int(11) DEFAULT NULL,
  `stok_barang_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `nama_barang` varchar(200) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `keterangan` text,
  `bukti_file` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_by` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejection_reason` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `approved_by` (`approved_by`),
  KEY `barang_masuk_id` (`barang_masuk_id`),
  KEY `stok_barang_id` (`stok_barang_id`),
  CONSTRAINT `fk_barang_keluar_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_barang_keluar_approver` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_barang_keluar_masuk` FOREIGN KEY (`barang_masuk_id`) REFERENCES `barang_masuk` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_barang_keluar_stok` FOREIGN KEY (`stok_barang_id`) REFERENCES `stok_barang` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Insert Default Users
-- =====================================================
-- Password untuk semua user: password123
-- Hash password: password123
INSERT INTO `users` (`id`, `username`, `password`, `name`, `email`, `divisi`, `role`) VALUES
(1, 'admin', '$2y$10$f8CXd/FRShGPPzatqIPu9uNt1eIcGUjsCK2Wv9M7jY2P1WE.drO5O', 'Administrator', 'admin@example.com', 'IT', 'admin'),
(2, 'approver', '$2y$10$f8CXd/FRShGPPzatqIPu9uNt1eIcGUjsCK2Wv9M7jY2P1WE.drO5O', 'Approver Demo', 'approver@example.com', 'Manajemen', 'approver'),
(3, 'pemohon', '$2y$10$f8CXd/FRShGPPzatqIPu9uNt1eIcGUjsCK2Wv9M7jY2P1WE.drO5O', 'Pemohon Demo', 'pemohon@example.com', 'Operasional', 'pemohon');

-- =====================================================
-- Insert Sample Stok Barang
-- =====================================================
INSERT INTO `stok_barang` (`nama_barang`, `kategori`, `spesifikasi`, `stok`, `stok_minimum`, `satuan`) VALUES
('Laptop Dell Inspiron', 'Elektronik', 'Intel Core i5, 8GB RAM, 256GB SSD', 15, 5, 'Unit'),
('Meja Kantor', 'Furniture', 'Kayu Jati, Ukuran 120x60cm', 8, 3, 'Unit'),
('Kertas A4', 'ATK', 'Kertas HVS 80gsm, 1 Rim', 50, 20, 'Rim'),
('Printer HP LaserJet', 'Elektronik', 'Laser, Monochrome, USB/WiFi', 5, 2, 'Unit'),
('Kursi Ergonomis', 'Furniture', 'Kursi kerja jaring, adjustable, hitam', 20, 5, 'Unit'),
('Papan Tulis Whiteboard', 'Furniture', 'Ukuran 120x240cm, Magnetic', 5, 2, 'Unit'),
('Spidol Boardmarker Hitam', 'ATK', 'Snowman, Box isi 12', 100, 20, 'Box'),
('Spidol Boardmarker Merah', 'ATK', 'Snowman, Box isi 12', 50, 10, 'Box'),
('Map Folder Plastik', 'ATK', 'Clear Holder isi 40 lembar, Biru', 200, 50, 'Pcs'),
('Proyektor Epson', 'Elektronik', 'Epson EB-X500, XGA, 3600 Lumens', 3, 1, 'Unit'),
('Kabel HDMI 5m', 'Elektronik', 'High Speed, Gold Plated', 10, 3, 'Pcs'),
('AC Split 1PK', 'Elektronik', 'Daikin Inverter, Putih', 2, 1, 'Unit'),
('Lemari Arsip Besi', 'Furniture', 'Lion, 4 Laci, Abu-abu', 4, 1, 'Unit'),
('Kertas A3', 'ATK', '70gsm, 1 Rim', 30, 10, 'Rim');
