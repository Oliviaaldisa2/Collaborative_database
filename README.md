# Collaborative Database - Kelompok 3

Aplikasi inventory barang berbasis PHP + MySQL/MariaDB.

## Fitur
- Login pengguna berdasarkan role
- Dashboard jumlah barang, total stok, dan stok minimum
- CRUD barang
- Pencarian barang
- Penerimaan, pengeluaran, dan penyesuaian stok
- Riwayat transaksi terakhir
- Berita acara cetak/PDF

## Menjalankan
1. Pastikan Apache dan MySQL aktif di XAMPP.
2. Impor `migration/inventory_barang.sql` melalui phpMyAdmin.
3. Akses aplikasi melalui `http://localhost/Collaborative_database/` atau jalankan:
   ```powershell
   php -S 127.0.0.1:8080 -t .
   ```
4. Buka `http://127.0.0.1:8080/`.

## Akun Demo
- Username: `admin`, `petugas`, atau `manajer`
- Password: `password`

## Konfigurasi Database
Bawaan koneksi menggunakan `127.0.0.1`, root, tanpa password, dan database `db_collab_kelompok3`. Variabel lingkungan dapat dipakai:
`DB_HOST`, `DB_USER`, `DB_PASS`, dan `DB_NAME`.