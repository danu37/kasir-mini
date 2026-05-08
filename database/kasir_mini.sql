-- ==========================================
-- Database Kasir Mini
-- Database untuk Sistem Point of Sale
-- ==========================================

-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS kasir_mini;
USE kasir_mini;

-- ==========================================
-- TABEL USERS
-- ==========================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir') NOT NULL DEFAULT 'kasir',
    nama_lengkap VARCHAR(150),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABEL BARANG
-- ==========================================
CREATE TABLE IF NOT EXISTS barang (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_barang VARCHAR(200) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    sku VARCHAR(100) UNIQUE,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABEL TRANSAKSI
-- ==========================================
CREATE TABLE IF NOT EXISTS transaksi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total INT NOT NULL,
    bayar INT NOT NULL,
    kembalian INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('completed', 'pending', 'cancelled') DEFAULT 'completed',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABEL DETAIL TRANSAKSI
-- ==========================================
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transaksi_id INT NOT NULL,
    barang_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan INT NOT NULL,
    subtotal INT NOT NULL,
    diskon INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (barang_id) REFERENCES barang(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABEL KATEGORI BARANG (Optional)
-- ==========================================
CREATE TABLE IF NOT EXISTS kategori_barang (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- INSERT DATA SAMPLE - USERS
-- ==========================================
INSERT INTO users (username, password, role, nama_lengkap, email) VALUES
('admin', '12345', 'admin', 'Administrator', 'admin@kasir.local'),
('kasir1', '12345', 'kasir', 'Kasir Pertama', 'kasir1@kasir.local'),
('kasir2', '12345', 'kasir', 'Kasir Kedua', 'kasir2@kasir.local');

-- ==========================================
-- INSERT DATA SAMPLE - BARANG
-- ==========================================
INSERT INTO barang (nama_barang, harga, stok, sku, deskripsi) VALUES
('Susu Kapal Api 200ml', 15000, 50, 'KAI-001', 'Susu Kapal Api ukuran 200ml'),
('Mie Instan Merk A', 3500, 100, 'MIA-001', 'Mie instan standar 1 bungkus'),
('Air Mineral 600ml', 5000, 75, 'AIR-001', 'Air mineral kemasan 600ml'),
('Roti Tawar Putih', 20000, 25, 'RTM-001', 'Roti tawar putih per bungkus'),
('Telur Ayam 1 Kg', 25000, 40, 'EGG-001', 'Telur ayam segar 1kg isi 12 butir'),
('Beras Premium 5 Kg', 85000, 20, 'RCE-001', 'Beras premium putih 5kg'),
('Gula Pasir 1 Kg', 12000, 60, 'SGR-001', 'Gula pasir putih 1kg'),
('Minyak Goreng 2 L', 28000, 35, 'OIL-001', 'Minyak goreng murni 2 liter'),
('Kopi Instan Kalengan', 18000, 45, 'KPI-001', 'Kopi instan premium 200g'),
('Snack Keripik 100g', 8000, 80, 'SNK-001', 'Keripik kentang rasa original 100g');

-- ==========================================
-- INDEX UNTUK PERFORMA
-- ==========================================
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_barang_sku ON barang(sku);
CREATE INDEX idx_transaksi_tanggal ON transaksi(tanggal);
CREATE INDEX idx_transaksi_user_id ON transaksi(user_id);
CREATE INDEX idx_detail_transaksi_transaksi_id ON detail_transaksi(transaksi_id);
CREATE INDEX idx_detail_transaksi_barang_id ON detail_transaksi(barang_id);
