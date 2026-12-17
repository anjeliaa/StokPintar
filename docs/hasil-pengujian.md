# Hasil Pengujian StokPintar

## Skenario manual (16-17/12/2026)
| No | Skenario | Jenis | Hasil yang diharapkan | Hasil nyata | Bukti |
|---|---|---|---|---|---|
| 1 | Login dengan sandi salah | Tidak valid | Ditolak | Lolos | [Gambar 1](bukti/01-login-salah.png) |
| 2 | Pemilik membuka riwayat stok | Normal | Riwayat tampil | Lolos | [Gambar 2](bukti/02-riwayat-pemilik.png) |
| 3 | Karyawan membuka /laporan | Tanpa izin | 403 | Lolos | [Gambar 3](bukti/03-karyawan-403.png) |
| 4 | Gula keluar 100, sisa 4 | Batas | Ditolak | Lolos | [Gambar 4](bukti/04-stok-tidak-cukup.png) |
| 5 | Jumlah 0 | Batas | Ditolak | Lolos | [Gambar 5](bukti/05-jumlah-nol.png) |
| 6 | Gula masuk 10 | Normal | Stok 4 menjadi 14 | Lolos | [Gambar 6](bukti/06-barang-masuk.png) |
| 7 | Tambah barang bernama sama | Tidak valid | Ditolak | Lolos | [Gambar 7](bukti/07-nama-ganda.png) |
| 8 | Karyawan membuka /products/create | Tanpa izin | 403 | Lolos | [Gambar 8](bukti/08-tambah-403.png) |
| 9 | Kirim daftar belanja ke WhatsApp | Normal | Daftar terisi | Lolos | [Gambar 9](bukti/09-whatsapp.png) |

## Tes otomatis (php artisan test, 16/12/2026)
5 lolos, 10 assertion (dijalankan ulang 17/12 setelah revisi): 4 tes StokPintar (tamu diarahkan ke login, karyawan tidak boleh menambah barang, barang masuk menambah stok, stok tidak boleh minus) dan 1 tes bawaan Laravel.

## Uji pengguna

### Pemilik warung (sebelum: cara lama, sesudah: aplikasi, diuji 16-17/12/2026)
| Tugas | Cara | Hasil | Waktu (detik) | Keterangan |
|---|---|---|---|---|
| Sebutkan sisa telur, gula, minyak | Lama | Benar | 32,52 | |
| Sebutkan sisa telur, gula, minyak | Aplikasi | Benar | 10 | 69% lebih cepat |
| Tentukan barang yang dibeli | Lama | Gula, telur, kopi sachet, mi | 71,83 | 4 barang, dinilai benar |
| Tentukan barang yang dibeli | Aplikasi | Gula 13, kopi 32, telur 77 | 14 | 81% lebih cepat, mi tidak muncul karena stoknya belum disamakan |

Catatan: stok mi instan baru disamakan pukul 12.00 WIB (riwayat: keluar 31), setelah hasil uji dicatat. Sesudahnya daftar aplikasi memuat mi (beli 70 saat minimum mi 31; beli 49 setelah minimum dikembalikan ke 10).

Komentar cara lama: setiap mau belanja harus dicek satu per satu.
Komentar aplikasi: bingung mencari stok yang tersedia karena hanya angka, sedangkan stok minimum ada tulisannya.

### Penguji kedua (sebagai karyawan)
| Tugas | Berhasil? | Waktu (detik) | Kesalahan | Komentar |
|---|---|---|---|---|
| Masuk, cek stok, catat 1 barang keluar | Ya | 39,12 | Tidak ada | Sebaiknya tanggal dan jam tiap catatan otomatis tersimpan agar bisa dicek di riwayat |

## Revisi
| Temuan | Sumber | Perubahan | Hasil uji ulang |
|---|---|---|---|
| Riwayat tidak menampilkan jam pencatatan | Karyawan (penguji kedua) | Riwayat menampilkan tanggal dan jam (WIB) | Lolos, jam tampil (catatan lama masih UTC) |
| Sulit mengenali angka stok tersedia | Pemilik warung | Menambah label "Stok tersedia" | Sudah diuji ulang (17/12), label tampil di kartu barang |
| Telur berstok di atas minimum berlabel "Perlu belanja" | Tim | Label kuning "Segera habis" | Label tampil di aplikasi |
| Barang di batas minimum tanpa riwayat tidak masuk daftar belanja | Temuan teknis | Jumlah beli minimal 1 | Lolos (17/12): barang "tes" minimum 0 muncul dengan beli 1 |

## Keterbatasan
- Pertanyaan yang sama diulang, sehingga penguji mungkin sudah hafal.
- Saran jumlah beli dihitung dari riwayat penjualan sintetis.
- Jumlah penguji sangat sedikit, sehingga hasil tidak bisa digeneralisasi.

## Lampiran bukti

### Gambar 1. Login dengan sandi salah ditolak
![Login dengan sandi salah ditolak](bukti/01-login-salah.png)

### Gambar 2. Pemilik membuka riwayat
![Pemilik membuka riwayat](bukti/02-riwayat-pemilik.png)

### Gambar 3. Karyawan ditolak membuka riwayat (403)
![Karyawan ditolak membuka riwayat (403)](bukti/03-karyawan-403.png)

### Gambar 4. Stok keluar melebihi sisa ditolak
![Stok keluar melebihi sisa ditolak](bukti/04-stok-tidak-cukup.png)

### Gambar 5. Jumlah 0 ditolak
![Jumlah 0 ditolak](bukti/05-jumlah-nol.png)

### Gambar 6. Barang masuk menambah stok
![Barang masuk menambah stok](bukti/06-barang-masuk.png)

### Gambar 7. Nama barang ganda ditolak
![Nama barang ganda ditolak](bukti/07-nama-ganda.png)

### Gambar 8. Karyawan ditolak menambah barang (403)
![Karyawan ditolak menambah barang (403)](bukti/08-tambah-403.png)

### Gambar 9. Daftar belanja terkirim ke WhatsApp
![Daftar belanja terkirim ke WhatsApp](bukti/09-whatsapp.png)

### Gambar 10. Tes otomatis (5 lolos)
![Tes otomatis (5 lolos)](bukti/10-tes-otomatis.png)

### Gambar 11. Label stok: sebelum
![Label stok: sebelum](bukti/11-label-sebelum.png)

### Gambar 12. Label stok: sesudah
![Label stok: sesudah](bukti/12-label-sesudah.png)

### Gambar 13. Jam di riwayat: sebelum
![Jam di riwayat: sebelum](bukti/13-riwayat-sebelum.png)

### Gambar 14. Jam di riwayat: sesudah
![Jam di riwayat: sesudah](bukti/14-riwayat-sesudah.png)

### Gambar 15. Label Segera habis
![Label Segera habis](bukti/15-segera-habis.png)

### Gambar 16. Barang di batas minimum masuk daftar belanja
![Barang di batas minimum masuk daftar belanja](bukti/16-tes-beli-1.png)

### Gambar 17. Daftar belanja sesudah stok mi disamakan
![Daftar belanja sesudah stok mi disamakan](bukti/17-daftar-belanja-mi.png)
