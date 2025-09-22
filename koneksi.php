<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_haluan");

if (mysqli_connect_errno()) {
    echo "Gagal Koneksi Database : " . mysqli_connect_errno();
}


// Untuk Rupiah
function rupiah($angka)
{
    $hasil_rupiah = "Rp " . number_format($angka);
    return $hasil_rupiah;
}

// Untuk Penomoran
$no = 1;
$a = 1;
$b = 1;
$c = 1;
$d = 1;
$e = 1;
$no_hasil = 1;
$no_normal = 1;
$no_awal = 1;
$no_untung = 1;
