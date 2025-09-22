<?php
error_reporting(0);
include('../koneksi.php');
$id = $_GET['id'];
$hapus = $koneksi->query("DELETE FROM `class_alternative` WHERE `alternative_id`='$id'");

if ($hapus) {
    echo "<script>alert('Data data berhasil di hapus')</script>";
    echo "<script>window.location='index.php?page=data_alternative'</script>";
} else {
    echo "<script>alert('Data data gagal di hapus')</script>";
    echo "<script>window.location='index.php?page=data_alternative'</script>";
}
