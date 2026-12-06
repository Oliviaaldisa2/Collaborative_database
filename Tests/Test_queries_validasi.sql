USE db_collab_kelompok3;

-- Laporan stok barang dan status stok minimum
SELECT
    b.kode_barang,
    b.nama_barang,
    k.nama_kategori,
    b.stok_saat_ini,
    b.stok_minimum,
    b.satuan,
    CASE
        WHEN b.stok_saat_ini <= b.stok_minimum THEN 'PERLU RESTOCK'
        ELSE 'AMAN'
    END AS status_stok
FROM barang b
JOIN kategori k ON b.kategori_id = k.id
ORDER BY b.kode_barang ASC;

-- Riwayat transaksi stok beserta petugas dan barang
SELECT
    ts.id AS id_transaksi,
    ts.tanggal_transaksi,
    ts.jenis_transaksi,
    b.kode_barang,
    b.nama_barang,
    ts.jumlah,
    b.satuan,
    u.nama_lengkap AS petugas,
    ts.catatan
FROM transaksi_stok ts
JOIN barang b ON ts.barang_id = b.id
JOIN users u ON ts.user_id = u.id
ORDER BY ts.tanggal_transaksi DESC;

-- Uji validasi constraint (harus gagal saat dijalankan langsung)
-- INSERT INTO barang (kode_barang, nama_barang, kategori_id, satuan, stok_saat_ini, stok_minimum)
-- VALUES ('BRG-001', 'Duplikat Kode Barang', 1, 'unit', 5, 2);

-- INSERT INTO barang (kode_barang, nama_barang, kategori_id, satuan, stok_saat_ini, stok_minimum)
-- VALUES ('BRG-999', 'Kategori Tidak Ada', 999, 'pcs', 5, 2);
