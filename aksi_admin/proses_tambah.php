<?php
include('../koneksi.php');

$user = $_POST['user'];
$pass = $_POST['pass'];
$nama = $_POST['nama'];
$level = $_POST['level'];

$tambah = $koneksi->query("INSERT INTO `class_admin` (`admin_user`, `admin_pass`, `admin_nama`, `admin_level`) VALUES ('$user','$pass','$nama','$level') ");

if ($tambah) {
    echo "<script>alert('Data data berhasil di simpan')</script>";
    echo "<script>window.location='../index.php?page=data_admin'</script>";
} else {
    echo "<script>alert('Data data gagal di simpan')</script>";
    echo "<script>window.location='../index.php?page=data_admin'</script>";
}
