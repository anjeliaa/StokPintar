# StokPintar

Aplikasi inventaris dan peringatan stok minimum untuk warung manisan. Dibuat dengan Laravel 13 dan MySQL.

**Anggota:** Anjelia, Aggra, Nurul

## Instalasi
1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu isi:
   - `DB_CONNECTION=mysql`, `DB_DATABASE=inventaris_warung`, `DB_USERNAME`, `DB_PASSWORD`
   - `SEED_PASSWORD` (sandi akun demo, buat sendiri)
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan serve`, lalu buka http://127.0.0.1:8000

## Akun demo
| Username | Peran |
|---|---|
| anjelia.pemilik | pemilik |
| nurul.karyawan | karyawan |
| aggra.karyawan | karyawan |

Sandi mengikuti `SEED_PASSWORD`. Semua data contoh bersifat sintetis.

## Hak akses
| Fitur | Pemilik | Karyawan |
|---|---|---|
| Lihat stok dan daftar belanja | Ya | Ya |
| Catat barang masuk/keluar | Ya | Ya |
| Riwayat, ubah dan hapus catatan | Ya | Tidak |
| Tambah, ubah, hapus barang | Ya | Tidak |

## ERD
```mermaid
erDiagram
    USERS ||--o{ STOCK_MOVEMENTS : mencatat
    PRODUCTS ||--o{ STOCK_MOVEMENTS : memiliki
    USERS {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
        string role
    }
    PRODUCTS {
        bigint id PK
        string name UK
        int stock
        int min_stock
    }
    STOCK_MOVEMENTS {
        bigint id PK
        bigint product_id FK
        bigint user_id FK
        enum type
        int quantity
        string note
        datetime created_at
    }
```

## Arsitektur (MVC)
```mermaid
flowchart LR
    B[Browser] --> R[Routes]
    R --> M[Middleware: auth dan EnsureRole]
    M --> C[Controller]
    C --> Mo[Model Eloquent]
    Mo --> DB[(MySQL)]
    C --> V[View Blade]
    V --> B
```

## Daftar Belanja Pintar
- Rata-rata harian = barang keluar 7 hari sebelum hari ini / 7.
- Masuk daftar jika stok <= minimum atau diperkirakan habis dalam 3 hari atau kurang.
- Jumlah beli = minimum + kebutuhan 7 hari - stok.

## Pengujian
Jalankan `php artisan test`. Hasil 16/12/2026: 5 tes lolos (4 tes fitur dan 1 tes bawaan).