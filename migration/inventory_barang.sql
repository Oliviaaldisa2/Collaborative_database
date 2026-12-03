CREATE DATABASE IF NOT EXISTS db_collab_kelompok3 CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_collab_kelompok3;

CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  keterangan TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','petugas','manajer') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_barang VARCHAR(30) NOT NULL UNIQUE,
  nama_barang VARCHAR(120) NOT NULL,
  kategori_id INT NOT NULL,
  satuan VARCHAR(20) NOT NULL,
  stok_saat_ini INT NOT NULL DEFAULT 0,
  stok_minimum INT NOT NULL DEFAULT 0,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT barang_ibfk_1 FOREIGN KEY (kategori_id) REFERENCES kategori(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi_stok (
  id INT AUTO_INCREMENT PRIMARY KEY,
  barang_id INT NOT NULL,
  user_id INT NOT NULL,
  jenis_transaksi ENUM('penerimaan','pengeluaran','penyesuaian') NOT NULL,
  jumlah INT NOT NULL,
  catatan TEXT NULL,
  tanggal_transaksi DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT transaksi_stok_ibfk_1 FOREIGN KEY (barang_id) REFERENCES barang(id),
  CONSTRAINT transaksi_stok_ibfk_2 FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO kategori (id,nama_kategori,keterangan) VALUES
(1,'Jaringan','Peralatan jaringan'),
(2,'ATK','Alat tulis kantor'),
(3,'Komponen PC','Komponen komputer'),
(4,'Aksesoris','Aksesoris perangkat'),
(5,'Kelengkapan Server','Perlengkapan server');

INSERT IGNORE INTO users (id,nama_lengkap,username,password_hash,role) VALUES
(1,'Admin Inventori','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
(2,'Petugas Gudang','petugas','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','petugas'),
(3,'Manajer Operasional','manajer','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','manajer');

INSERT IGNORE INTO barang (kode_barang,nama_barang,kategori_id,satuan,stok_saat_ini,stok_minimum) VALUES
('BRG-001','Kabel LAN Cat6 UTP 305m',1,'roll',12,5),
('BRG-002','Switch Managed 24 Port Gigabit',1,'unit',4,5),
('BRG-003','SSD NVMe Gen4 1TB',3,'pcs',25,5),
('BRG-004','RAM DDR5 16GB 5600MHz',3,'pcs',18,5),
('BRG-005','Kertas HVS A4 80gsm',2,'rim',0,10),
('BRG-006','Tinta Printer Hitam Original',2,'botol',6,5),
('BRG-007','Webcam Full HD 1080p USB',4,'unit',15,5),
('BRG-008','UPS 1200VA Line Interactive',5,'unit',5,3);