# Entity Relationship Diagram (ERD) — `db_collab_kelompok3`

Dokumentasi ini merangkum struktur entitas, kolom, tipe data, serta relasi antar tabel pada database **`db_collab_kelompok3`** berdasarkan diagram ERD yang telah dibuat.

---

## 1. Diagram Relasi (Mermaid)

```mermaid
erDiagram
    KATEGORI ||--o{ BARANG : mengkategorikan
    BARANG ||--o{ TRANSAKSI_STOK : tercatat_pada
    USERS ||--o{ TRANSAKSI_STOK : menginput

    KATEGORI {
        int id PK
        varchar nama_kategori
        text keterangan
    }

    USERS {
        int id PK
        varchar nama_lengkap
        varchar username
        varchar password_hash
        enum role
        timestamp created_at
    }

    BARANG {
        int id PK
        varchar kode_barang
        varchar nama_barang
        int kategori_id FK
        varchar satuan
        int stok_saat_ini
        int stok_minimum
        timestamp updated_at
    }

    TRANSAKSI_STOK {
        int id PK
        int barang_id FK
        int user_id FK
        enum jenis_transaksi
        int jumlah
        text catatan
        datetime tanggal_transaksi
    }
