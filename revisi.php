<?php
// Jalankan dari folder proyek: php revisi.php

function ubah(string $file, string $pola, string $baru, string $sudah): void
{
    $isi = file_get_contents($file);
    if (str_contains($isi, $sudah)) {
        echo "OK (sudah terpasang): $file\n";
        return;
    }
    $hasil = preg_replace($pola, $baru, $isi, -1, $jumlah);
    if (! $jumlah) {
        echo "GAGAL, ubah manual: $file\n";
        return;
    }
    file_put_contents($file, $hasil);
    echo "DIUBAH: $file\n";
}

// Riwayat menampilkan tanggal dan jam
ubah('resources/views/laporan.blade.php', "/format\(\s*(['\"])d\/m\/Y\\1\s*\)/", "format('d/m/Y H:i')", 'd/m/Y H:i');

// Zona waktu WIB
ubah('config/app.php', "/'timezone'\s*=>\s*[^\\n]*,/", "'timezone' => 'Asia/Jakarta',", "'timezone' => 'Asia/Jakarta'");

// Cek revisi sebelumnya
$cek = [
    'Label Stok tersedia' => ['resources/views/dashboard.blade.php', 'Stok tersedia'],
    'Label Segera habis' => ['resources/views/dashboard.blade.php', 'Segera habis'],
    'Jumlah beli minimal 1' => ['app/Http/Controllers/ProductController.php', 'max(1,'],
];
foreach ($cek as $nama => [$file, $teks]) {
    echo (str_contains(file_get_contents($file), $teks) ? 'OK' : 'BELUM')." : $nama\n";
}
