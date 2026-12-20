# StokPintar: inventaris dan daftar belanja pintar untuk warung

Proyek akhir Pemrograman Berbasis Kerangka Kerja. Aplikasi web untuk mencatat barang masuk dan keluar, memantau stok, lalu menyusun daftar belanja otomatis dari kecepatan barang keluar.

![Tampilan Stok Barang dengan label Stok tersedia](docs/bukti/12-label-sesudah.png)

**Anggota:** Anjelia, Aggra, Nurul

## Ringkasan

| | |
|---|---|
| Masalah | Pemilik dan karyawan warung manisan perlu tahu sisa stok dan barang yang harus dibeli tanpa memeriksa satu per satu |
| Pengguna | Pemilik warung dan karyawan |
| Solusi | Stok berubah otomatis dari catatan barang masuk dan keluar; barang yang menipis ditandai dan masuk Daftar Belanja Pintar |
| Framework | Laravel 13 (pola MVC), Blade, MySQL |
| Peran | Pemilik dan karyawan, masuk dengan username |
| Alur utama | Catat barang masuk atau keluar, stok berubah, barang menipis ditandai, daftar belanja dihitung |
| Kontribusi | Daftar Belanja Pintar: perkiraan hari habis, jumlah yang perlu dibeli, dan kirim daftar ke WhatsApp |
| Antarmuka | Blade, CSS dan JavaScript biasa (tanpa Node atau proses build) |
| Pengujian | 9 skenario manual (semua lolos), 5 tes otomatis (lolos), dan uji pengguna dengan 2 penguji (lihat [docs/hasil-pengujian.md](docs/hasil-pengujian.md)) |

## Fitur

- Masuk dengan username; batas 5 percobaan per menit.
- Dashboard stok dengan pencarian dan filter (Semua, Perlu belanja, Aman). Kartu barang menampilkan label "Stok tersedia", stok minimum, dan perkiraan habis.
- Label "Segera habis" untuk barang yang stoknya masih di atas minimum tetapi diperkirakan habis dalam 3 hari atau kurang.
- Catat barang masuk dan keluar. Stok tidak bisa minus dan hanya berubah lewat catatan.
- Riwayat stok dengan tanggal dan jam pencatatan (WIB), serta ubah dan hapus catatan (stok ikut disesuaikan), khusus pemilik.
- Tambah, ubah, dan hapus barang khusus pemilik. Barang yang punya riwayat tidak bisa dihapus.
- Daftar Belanja Pintar dan tombol kirim ke WhatsApp.
- Pesan notifikasi dan halaman galat (403, 404, 419, 500) yang jelas.

## Cara menjalankan

Butuh PHP 8.4 atau lebih baru, Composer, dan MySQL.

1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu isi:
   - `DB_CONNECTION=mysql`, `DB_DATABASE=inventaris_warung`, `DB_USERNAME`, `DB_PASSWORD`
   - `SEED_PASSWORD` (sandi akun demo, buat sendiri; jangan di-commit)
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan serve`, lalu buka http://127.0.0.1:8000

Tampilan memakai berkas statis di `public/css`, jadi tidak perlu `npm install` atau `npm run build`. Font dimuat dari Google Fonts (butuh internet; bila tidak ada, tampil font bawaan).

### Akun demo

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
| Catat barang masuk atau keluar | Ya | Ya |
| Riwayat, ubah dan hapus catatan | Ya | Tidak (403) |
| Tambah, ubah, hapus barang | Ya | Tidak (403) |

## Rute

| Metode | Jalur | Fungsi | Akses |
|---|---|---|---|
| GET, POST | `/login` | Halaman dan proses masuk | Tamu |
| POST | `/logout` | Keluar | Login |
| GET | `/` | Stok barang dan daftar belanja | Login |
| GET, POST | `/movements/create`, `/movements` | Catat barang masuk atau keluar | Login |
| GET | `/laporan` | Riwayat stok | Pemilik |
| GET, PUT, DELETE | `/movements/{id}/edit`, `/movements/{id}` | Ubah dan hapus catatan | Pemilik |
| GET, POST, PUT, DELETE | `/products/create`, `/products`, `/products/{id}/edit`, `/products/{id}` | Kelola barang | Pemilik |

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

## Cara kerja Daftar Belanja Pintar

- **Stok minimum:** batas aman per barang yang ditentukan pemilik. Jika stok sama dengan atau di bawah angka ini, barang ditandai "Perlu belanja".
- **Rata-rata keluar per hari:** total barang keluar selama 7 hari penuh sebelum hari ini, dibagi 7.
- **Perkiraan habis:** stok dibagi rata-rata keluar, dibulatkan ke bawah. Barang tanpa penjualan 7 hari terakhir tidak diperkirakan.
- **Masuk daftar belanja:** stok kurang dari atau sama dengan minimum, atau perkiraan habis 3 hari atau kurang. Jika stok masih di atas minimum tetapi diperkirakan habis dalam 3 hari atau kurang, barang diberi label "Segera habis".
- **Jumlah beli:** stok minimum + kebutuhan 7 hari - stok sekarang (minimal 1).

Contoh: stok 4, minimum 5, keluar 14 dalam 7 hari (2 per hari). Perkiraan habis 4 / 2 = 2 hari. Jumlah beli = 5 + 14 - 4 = 15.

Perubahan stok dilakukan di dalam transaksi basis data dengan penguncian baris (`lockForUpdate`) agar dua catatan serentak tidak membuat stok salah.

## Struktur folder

```
.
├── README.md
├── app/
│   ├── Http/Controllers/       # AuthController, ProductController, MovementController
│   ├── Http/Middleware/        # EnsureRole (otorisasi sisi server)
│   └── Models/                 # User, Product, StockMovement
├── database/
│   ├── migrations/             # skema: users, products, stock_movements
│   └── seeders/                # data demo sintetis
├── public/
│   ├── css/stokpintar.css      # seluruh gaya tampilan
│   └── images/                 # logo, banner, ilustrasi login, foto barang
├── resources/views/
│   ├── layout.blade.php        # kerangka (sidebar, notifikasi)
│   ├── login, dashboard, movement, product, laporan
│   ├── partials/               # ikon, logo, gambar barang
│   └── errors/                 # halaman 403, 404, 419, 500
├── routes/web.php
├── tests/Feature/              # pengujian otomatis
└── docs/                       # hasil pengujian, lembar uji pengguna
    └── bukti/                  # tangkapan layar bukti pengujian dan revisi
```

## Pengujian

```
php artisan test
```

Hasil: 5 tes lolos, 10 assertion (dijalankan 16/12/2026 dan diulang 17/12/2026 setelah revisi). Terdiri dari 4 tes fitur dan 1 tes bawaan Laravel. Tes fitur: tamu diarahkan ke login, karyawan tidak boleh menambah barang, barang masuk menambah stok, stok tidak boleh minus.

### Skenario manual (16 sampai 17/12/2026)

| No | Skenario | Jenis | Hasil |
|---|---|---|---|
| 1 | Login dengan sandi salah | Tidak valid | Ditolak (lolos) |
| 2 | Pemilik membuka riwayat stok | Normal | Riwayat tampil (lolos) |
| 3 | Karyawan membuka /laporan | Tanpa izin | 403 (lolos) |
| 4 | Gula keluar 100 saat sisa 4 | Batas | Ditolak (lolos) |
| 5 | Jumlah 0 | Batas | Ditolak (lolos) |
| 6 | Gula masuk 10 | Normal | Stok 4 menjadi 14 (lolos) |
| 7 | Tambah barang bernama sama | Tidak valid | Ditolak (lolos) |
| 8 | Karyawan membuka /products/create | Tanpa izin | 403 (lolos) |
| 9 | Kirim daftar belanja ke WhatsApp | Normal | Daftar terisi (lolos) |

Bukti tangkapan layar tiap skenario ada di [docs/hasil-pengujian.md](docs/hasil-pengujian.md) dan folder `docs/bukti/`. Panduan pelaksanaan uji pengguna ada di [docs/lembar-uji-pengguna.md](docs/lembar-uji-pengguna.md).

### Uji pengguna

Dua penguji: pemilik warung (membandingkan cara lama dan aplikasi, diuji 16 sampai 17/12/2026) dan penguji kedua sebagai karyawan.

| Ukuran (pemilik) | Cara lama | StokPintar |
|---|---|---|
| Tugas 1: sebutkan sisa telur, gula, minyak | Benar, 32,52 detik | Benar, 10 detik (69% lebih cepat) |
| Tugas 2: tentukan barang yang dibeli | 4 barang (gula, telur, kopi sachet, mi), 71,83 detik | 3 barang (gula 13, kopi 32, telur 77), 14 detik (81% lebih cepat) |
| Tugas yang selesai benar | 2 dari 2 | 1 dari 2 sepenuhnya benar; tugas 2 melewatkan mi karena stoknya belum disamakan dengan stok asli |

Penguji kedua (karyawan): masuk, cek stok, dan catat 1 barang keluar berhasil dalam 39,12 detik tanpa kesalahan.

Komentar pemilik: cara lama harus mengecek satu per satu setiap mau belanja; di aplikasi, bingung mencari stok yang tersedia karena hanya berupa angka, sedangkan stok minimum ada tulisannya. Komentar karyawan: sebaiknya tanggal dan jam tiap catatan tersimpan agar bisa dicek di riwayat.

### Revisi

| Temuan | Sumber | Perubahan | Hasil uji ulang |
|---|---|---|---|
| Riwayat tidak menampilkan jam pencatatan | Karyawan (penguji kedua) | Riwayat menampilkan tanggal dan jam (WIB) | Lolos, jam tampil (catatan lama masih UTC) |
| Sulit mengenali angka stok tersedia | Pemilik warung | Menambah label "Stok tersedia" | Lolos (17/12), label tampil di kartu barang |
| Telur berstok di atas minimum berlabel "Perlu belanja" | Tim | Label kuning "Segera habis" | Label tampil di aplikasi |
| Barang di batas minimum tanpa riwayat tidak masuk daftar belanja | Temuan teknis | Jumlah beli minimal 1 (`max(1, ...)` pada `ProductController`) | Lolos (17/12): barang "tes" dengan minimum 0 muncul dengan beli 1 |

## Keterbatasan

- Hanya 2 penguji, sehingga hasil tidak bisa digeneralisasi. Pertanyaan yang sama diulang pada cara lama dan aplikasi, jadi penguji mungkin sudah hafal.
- Data demo dan saran jumlah beli dihitung dari riwayat penjualan sintetis. Catatan lama (data demo) masih memakai jam UTC.
- Perkiraan habis memakai pola 7 hari terakhir. Lonjakan penjualan mendadak dan hari libur tidak diperhitungkan.
- Stok tidak mengenal satuan, harga, atau pemasok; tidak ada pembayaran.
- Sandi demo ditentukan lewat `.env` dan tidak disimpan di repository. Aplikasi belum dirancang untuk dipasang di internet publik.

## Penggunaan AI

AI generatif (Claude dan Gemini) dipakai sebagai pendukung. Kelompok memeriksa dan menjalankan seluruh hasilnya.

- Claude membantu menyusun langkah kerja.
- Gemini membuat gambar banner, ilustrasi login, logo, dan foto barang (tanpa merek atau logo nyata).

## Dokumen proyek

Proposal, laporan, logbook, refleksi, dan presentasi dikerjakan terpisah. Hasil pengujian dan lembar uji pengguna ada di `docs/`.
