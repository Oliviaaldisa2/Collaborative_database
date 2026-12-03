-- Gunakan database kolaborasi kelompok 3
USE db_collab_kelompok3;

-- Buat tabel inventory_barang jika belum ada
CREATE TABLE IF NOT EXISTS inventory_barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(30) NOT NULL UNIQUE,
    nama_barang VARCHAR(120) NOT NULL,
    kategori VARCHAR(60) NOT NULL,
    satuan VARCHAR(20) NOT NULL DEFAULT 'pcs',
    stok INT NOT NULL DEFAULT 0,
    harga_satuan DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    lokasi_rak VARCHAR(40) DEFAULT NULL,
    status ENUM('tersedia', 'menipis', 'habis') NOT NULL DEFAULT 'tersedia',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert data dummy inventory_barang
INSERT INTO inventory_barang (
    kode_barang,
    nama_barang,
    kategori,
    satuan,
    stok,
    harga_satuan,
    lokasi_rak,
    status
) VALUES
('BRG-001', 'Kabel LAN Cat6 UTP 305m', 'Jaringan', 'roll', 12, 1150000.00, 'RAK-A1', 'tersedia'),
('BRG-002', 'Switch Managed 24 Port Gigabit', 'Jaringan', 'unit', 4, 2450000.00, 'RAK-A2', 'menipis'),
('BRG-003', 'SSD NVMe Gen4 1TB', 'Komponen PC', 'pcs', 25, 1080000.00, 'RAK-B1', 'tersedia'),
('BRG-004', 'RAM DDR5 16GB 5600MHz', 'Komponen PC', 'pcs', 18, 950000.00, 'RAK-B2', 'tersedia'),
('BRG-005', 'Kertas HVS A4 80gsm', 'ATK', 'rim', 0, 58000.00, 'RAK-C1', 'habis'),
('BRG-006', 'Tinta Printer Hitam Original', 'ATK', 'botol', 6, 115000.00, 'RAK-C2', 'menipis'),
('BRG-007', 'Webcam Full HD 1080p USB', 'Aksesoris', 'unit', 15, 425000.00, 'RAK-D1', 'tersedia'),
('BRG-008', 'UPS 1200VA Line Interactive', 'Kelengkapan Server', 'unit', 5, 1320000.00, 'RAK-E1', 'menipis');