# Collaborative Database - Kelompok 3

Sistem Manajemen Inventori — Collaborative Web (Kelompok 3)

Repository ini berisi perancangan basis data, skrip *migration* terurut, *seed data*, *rollback*, serta pengujian kualitas data untuk Sistem Manajemen Inventori pada mata kuliah *Collaborative Computing*.

# Pembagian Peran & Tugas Tim

Pengelolaan repository menerapkan tata kelola berbasis pembagian peran dan mandat kuasa agar perubahan struktur database terkontrol dan aman:

| Anggota | Username GitHub | Peran & Kedudukan | Tanggung Jawab Utama |
Olivia Aldista `Oliviaaldisa2` | **Database Admin / Maintainer*(Kontrol Utama & Penerima Kuasa) | Mengelola repository, menjaga proteksi branch `main`, melakukan *code review* pada setiap *Pull Request*, mengontrol eksekusi *migration* final, dan melakukan *merge* ke `main`. |
Marlinawati `marlinawatithvlina-ops` | *Schema & Migration Builder* *(Anggota Perumus & Pemberi Kuasa)* | Merancang ERD dan skema relasional, menyusun file *migration* terurut beserta *constraint* (PK, FK, `UNIQUE`, `CHECK`), serta menyiapkan skrip *rollback*. |
Nabila Fadillah`Nabilacantik920` | Data, Query & Quality Tester* *(Anggota Perumus & Pemberi Kuasa)* | Menyusun *seed data* awal, membuat dan menguji *query* laporan stok/transaksi, menguji validasi integritas data, serta melengkapi dokumentasi panduan setup. |


# Struktur Basis Data

Sistem inventori menggunakan 5 tabel relasional utama:
1. kategori` Menyimpan data kategori barang.
2. `pengguna` Menyimpan data pengguna/petugas yang mengelola transaksi inventori.
3.`barang Menyimpan daftar barang, kode unik barang, stok saat ini, dan stok minimum (`CHECK stok >= 0`).
4. transaksi` Menyimpan header transaksi barang masuk (`MASUK`), keluar (`KELUAR`), atau penyesuaian (`PENYESUAIAN`).
5. detail_transaksi`
 Menyimpan rincian item barang dan kuantitas pada setiap transaksi.


# Struktur Folder Proyek

```text
collaborative_web_kelompok3/
├── docs/
│   └── erd-inventori.md        # Dokumentasi ERD & relasi tabel
├── migrations/
│   ├── V001__create_master_tables.sql
│   ├── V002__create_transaction_tables.sql
│   └── V003__seed_initial_data.sql
├── rollback/
│   ├── R002__drop_transaction_tables.sql
│   └── R001__drop_master_tables.sql
├── tests/
│   └── test_queries_and_validation.sql
└── README.md
