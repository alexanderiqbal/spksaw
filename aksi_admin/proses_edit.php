<?php
include('../koneksi.php');
$id = $_POST['id'];
$user = $_POST['user'];
$pass = $_POST['pass'];
$nama = $_POST['nama'];
$level = $_POST['level'];
$edit = $koneksi->query("UPDATE `class_admin` SET `admin_user`='$user',`admin_pass`='$pass',`admin_nama`='$nama',`admin_level`='$level' WHERE `admin_id`='$id'");

if ($edit) {
    echo "<script>alert('Data data berhasil di edit')</script>";
    echo "<script>window.location='../index.php?page=data_admin'</script>";
} else {
    echo "<script>alert('Data data gagal di edit')</script>";
    echo "<script>window.location='../index.php?page=data_admin'</script>";
}
