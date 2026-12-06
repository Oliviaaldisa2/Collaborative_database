USE db_collab_kelompok3;

INSERT IGNORE INTO kategori (id, nama_kategori, keterangan) VALUES
(1, 'Jaringan', 'Peralatan jaringan'),
(2, 'ATK', 'Alat tulis kantor'),
(3, 'Komponen PC', 'Komponen komputer'),
(4, 'Aksesoris', 'Aksesoris perangkat'),
(5, 'Kelengkapan Server', 'Perlengkapan server');

INSERT IGNORE INTO users (id, nama_lengkap, username, password_hash, role) VALUES
(1, 'Olivia Aldista', 'olivia_admin', '$2y$10$dummyhashadmin1234567890', 'admin'),
(2, 'Nabila Fadillah', 'nabila_petugas', '$2y$10$dummyhashpetugas12345678', 'petugas'),
(3, 'Marlinawati', 'marlina_manajer', '$2y$10$dummyhashmanajer12345678', 'manajer');

INSERT IGNORE INTO barang (id, kode_barang, nama_barang, kategori_id, satuan, stok_saat_ini, stok_minimum) VALUES
(1, 'BRG-001', 'Router Mikrotik RB750Gr3', 1, 'unit', 12, 5),
(2, 'BRG-002', 'Kertas A4 Sinar Dunia 80gsm', 2, 'rim', 35, 10),
(3, 'BRG-003', 'RAM DDR4 8GB Kingston', 3, 'pcs', 4, 5),
(4, 'BRG-004', 'Mouse Wireless Logitech M185', 4, 'pcs', 20, 5),
(5, 'BRG-005', 'Kabel Patch Cord Cat6 2M', 5, 'pcs', 3, 10);

INSERT IGNORE INTO transaksi_stok (id, barang_id, user_id, jenis_transaksi, jumlah, catatan, tanggal_transaksi) VALUES
(1, 1, 2, 'penerimaan', 5, 'Restock router jaringan bulan Desember', '2026-12-01 09:00:00'),
(2, 2, 2, 'pengeluaran', 10, 'Permintaan ATK bagian administrasi', '2026-12-02 11:15:00'),
(3, 3, 2, 'pengeluaran', 2, 'Penggantian RAM PC operasional', '2026-12-03 14:30:00'),
(4, 4, 1, 'penyesuaian', 20, 'Stock opname aksesoris komputer', '2026-12-04 16:00:00');
