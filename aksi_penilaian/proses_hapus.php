<?php
error_reporting(0);
include('../koneksi.php');
$id = $_GET['id'];
$hapus = $koneksi->query("DELETE FROM `class_penilaian` WHERE `penilaian_id`='$id'");

if ($hapus) {
    echo "<script>alert('Data data berhasil di hapus')</script>";
    echo "<script>window.location='index.php?page=data_penilaian'</script>";
} else {
    echo "<script>alert('Data data gagal di hapus')</script>";
    echo "<script>window.location='index.php?page=data_penilaian'</script>";
}
