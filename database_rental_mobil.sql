-- ========================================
-- SCRIPT DATABASE RENTAL MOBIL
-- Framework: CodeIgniter 4
-- Database: MySQL 8.0+
-- ========================================

-- DROP DATABASE IF EXISTS
DROP DATABASE IF EXISTS rental_mobil;
CREATE DATABASE rental_mobil CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rental_mobil;

-- ========================================
-- TABEL USER (Admin)
-- ========================================
CREATE TABLE `user` (
    `id_user` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'operator') DEFAULT 'operator',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- TABEL MOBIL
-- ========================================
CREATE TABLE `mobil` (
    `id_mobil` INT AUTO_INCREMENT PRIMARY KEY,
    `kode_mobil` VARCHAR(20) NOT NULL UNIQUE,
    `merk` VARCHAR(50) NOT NULL,
    `tipe` VARCHAR(50) NOT NULL,
    `tahun` YEAR NOT NULL,
    `plat_nomor` VARCHAR(20) NOT NULL UNIQUE,
    `harga_sewa` DECIMAL(12, 2) NOT NULL,
    `status` ENUM('Tersedia', 'Disewa', 'Maintenance') DEFAULT 'Tersedia',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- TABEL PELANGGAN
-- ========================================
CREATE TABLE `pelanggan` (
    `id_pelanggan` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `alamat` TEXT NOT NULL,
    `no_ktp` VARCHAR(20) NOT NULL UNIQUE,
    `no_hp` VARCHAR(15) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- TABEL TRANSAKSI SEWA
-- ========================================
CREATE TABLE `transaksi` (
    `id_transaksi` INT AUTO_INCREMENT PRIMARY KEY,
    `id_pelanggan` INT NOT NULL,
    `id_mobil` INT NOT NULL,
    `tanggal_sewa` DATETIME NOT NULL,
    `tanggal_kembali_dijadwalkan` DATETIME NOT NULL,
    `tanggal_kembali_real` DATETIME NULL,
    `lama_sewa_dijadwalkan` INT DEFAULT 0 COMMENT 'Dalam hari',
    `lama_sewa_real` INT DEFAULT 0 COMMENT 'Dalam hari',
    `harga_sewa_per_hari` DECIMAL(12, 2) NOT NULL,
    `total_sewa` DECIMAL(12, 2) DEFAULT 0,
    `denda` DECIMAL(12, 2) DEFAULT 0,
    `total_pembayaran` DECIMAL(12, 2) DEFAULT 0,
    `status` ENUM('Proses', 'Dikembalikan', 'Dibatalkan') DEFAULT 'Proses',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan`(`id_pelanggan`) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (`id_mobil`) REFERENCES `mobil`(`id_mobil`) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX `idx_status` (`status`),
    INDEX `idx_pelanggan` (`id_pelanggan`),
    INDEX `idx_mobil` (`id_mobil`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- FUNCTION: HITUNG_DENDA
-- ========================================
DELIMITER $$

CREATE FUNCTION `hitung_denda`(
    p_tanggal_kembali_dijadwal DATETIME,
    p_tanggal_kembali_real DATETIME,
    p_harga_per_hari DECIMAL(12, 2)
) RETURNS DECIMAL(12, 2)
DETERMINISTIC
READS SQL DATA
COMMENT 'Menghitung denda keterlambatan Rp 50.000 per hari'
BEGIN
    DECLARE v_hari_telat INT DEFAULT 0;
    DECLARE v_denda DECIMAL(12, 2) DEFAULT 0;
    
    -- Hitung selisih hari (hanya jika telat)
    IF p_tanggal_kembali_real > p_tanggal_kembali_dijadwal THEN
        SET v_hari_telat = DATEDIFF(DATE(p_tanggal_kembali_real), DATE(p_tanggal_kembali_dijadwal));
        -- Denda Rp 50.000 per hari keterlambatan
        SET v_denda = v_hari_telat * 50000;
    ELSE
        SET v_denda = 0;
    END IF;
    
    RETURN v_denda;
END$$

DELIMITER ;

-- ========================================
-- STORED PROCEDURE: HITUNG_TOTAL_SEWA
-- ========================================
DELIMITER $$

CREATE PROCEDURE `hitung_total_sewa`(
    IN p_id_transaksi INT,
    OUT p_total_sewa DECIMAL(12, 2),
    OUT p_denda DECIMAL(12, 2),
    OUT p_total_pembayaran DECIMAL(12, 2)
)
COMMENT 'Menghitung total sewa, denda, dan total pembayaran'
BEGIN
    DECLARE v_lama_sewa INT;
    DECLARE v_harga_per_hari DECIMAL(12, 2);
    DECLARE v_tanggal_kembali_dijadwal DATETIME;
    DECLARE v_tanggal_kembali_real DATETIME;
    
    -- Ambil data transaksi
    SELECT 
        DATEDIFF(DATE(tanggal_kembali_dijadwalkan), DATE(tanggal_sewa)),
        harga_sewa_per_hari,
        tanggal_kembali_dijadwalkan,
        tanggal_kembali_real
    INTO 
        v_lama_sewa,
        v_harga_per_hari,
        v_tanggal_kembali_dijadwal,
        v_tanggal_kembali_real
    FROM transaksi
    WHERE id_transaksi = p_id_transaksi;
    
    -- Hitung total sewa
    SET p_total_sewa = v_lama_sewa * v_harga_per_hari;
    
    -- Hitung denda (jika ada tanggal kembali real)
    IF v_tanggal_kembali_real IS NOT NULL THEN
        SET p_denda = hitung_denda(v_tanggal_kembali_dijadwal, v_tanggal_kembali_real, v_harga_per_hari);
    ELSE
        SET p_denda = 0;
    END IF;
    
    -- Hitung total pembayaran
    SET p_total_pembayaran = p_total_sewa + p_denda;
END$$

DELIMITER ;

-- ========================================
-- TRIGGER: UPDATE STATUS MOBIL SAAT DISEWA
-- ========================================
DELIMITER $$

CREATE TRIGGER `trg_update_status_mobil_disewa`
AFTER INSERT ON `transaksi`
FOR EACH ROW
BEGIN
    -- Update status mobil menjadi "Disewa" ketika transaksi dibuat
    UPDATE mobil 
    SET status = 'Disewa' 
    WHERE id_mobil = NEW.id_mobil;
END$$

DELIMITER ;

-- ========================================
-- TRIGGER: UPDATE STATUS MOBIL SAAT DIKEMBALIKAN
-- ========================================
DELIMITER $$

CREATE TRIGGER `trg_update_status_mobil_dikembalikan`
AFTER UPDATE ON `transaksi`
FOR EACH ROW
BEGIN
    -- Update status mobil menjadi "Tersedia" ketika transaksi dikembalikan
    IF NEW.status = 'Dikembalikan' AND OLD.status != 'Dikembalikan' THEN
        UPDATE mobil 
        SET status = 'Tersedia' 
        WHERE id_mobil = NEW.id_mobil;
    END IF;
END$$

DELIMITER ;

-- ========================================
-- TRIGGER: HITUNG LAMA SEWA REAL SAAT DIKEMBALIKAN
-- ========================================
DELIMITER $$

CREATE TRIGGER `trg_hitung_lama_sewa_real`
BEFORE UPDATE ON `transaksi`
FOR EACH ROW
BEGIN
    -- Hitung lama sewa real ketika mobil dikembalikan
    IF NEW.tanggal_kembali_real IS NOT NULL AND OLD.tanggal_kembali_real IS NULL THEN
        SET NEW.lama_sewa_real = DATEDIFF(DATE(NEW.tanggal_kembali_real), DATE(NEW.tanggal_sewa));
    END IF;
END$$

DELIMITER ;

-- ========================================
-- DATA DUMMY
-- ========================================

-- User Admin
INSERT INTO `user` (username, password, role) VALUES 
('admin', '$2y$10$YfZMCQnwi1lM7BPB9M8cCePjC0jI8w5Zz8bYrB4lM9pQ6dL2kK9nK', 'admin'),
('operator', '$2y$10$YfZMCQnwi1lM7BPB9M8cCePjC0jI8w5Zz8bYrB4lM9pQ6dL2kK9nK', 'operator');
-- password: admin123 (password_hash gunakan PHP password_hash())

-- Mobil
INSERT INTO `mobil` (kode_mobil, merk, tipe, tahun, plat_nomor, harga_sewa, status) VALUES 
('MOB001', 'Toyota', 'Avanza', 2023, 'B 1234 ABC', 300000, 'Tersedia'),
('MOB002', 'Honda', 'Jazz', 2022, 'B 5678 DEF', 250000, 'Tersedia'),
('MOB003', 'Mitsubishi', 'Xpander', 2023, 'B 9012 GHI', 350000, 'Tersedia'),
('MOB004', 'Daihatsu', 'Terios', 2021, 'B 3456 JKL', 280000, 'Tersedia'),
('MOB005', 'Suzuki', 'Ertiga', 2020, 'B 7890 MNO', 270000, 'Tersedia');

-- Pelanggan
INSERT INTO `pelanggan` (nama, alamat, no_ktp, no_hp) VALUES 
('Budi Santoso', 'Jl. Merdeka No. 10, Jakarta', '1234567890123456', '085712345678'),
('Siti Nurhaliza', 'Jl. Sudirman No. 25, Jakarta', '9876543210987654', '081298765432'),
('Ahmad Wijaya', 'Jl. Ahmad Yani No. 15, Bandung', '1122334455667788', '087754321098'),
('Rini Handayani', 'Jl. Gatot Subroto No. 50, Surabaya', '5566778899001122', '089876543210');

-- ========================================
-- VIEWS (OPTIONAL - untuk memudahkan query)
-- ========================================

CREATE VIEW `v_transaksi_detail` AS
SELECT 
    t.id_transaksi,
    t.id_pelanggan,
    t.id_mobil,
    p.nama AS nama_pelanggan,
    p.no_ktp,
    p.no_hp,
    m.kode_mobil,
    m.merk,
    m.tipe,
    m.plat_nomor,
    t.tanggal_sewa,
    t.tanggal_kembali_dijadwalkan,
    t.tanggal_kembali_real,
    t.lama_sewa_dijadwalkan,
    t.lama_sewa_real,
    t.harga_sewa_per_hari,
    t.total_sewa,
    t.denda,
    t.total_pembayaran,
    t.status,
    t.created_at
FROM transaksi t
JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
JOIN mobil m ON t.id_mobil = m.id_mobil;

-- ========================================
-- END OF DATABASE SCRIPT
-- ========================================
