<?php
include('../koneksi.php');

$id      = $_POST['id'];
$nama   = $_POST['nama'];
$jk   = $_POST['jk'];
$alm   = $_POST['alm'];
$email   = $_POST['email'];
$status   = $_POST['status'];

$edit    = $koneksi->query("UPDATE `class_alternative` SET `alternative_nama`='$nama',`alternative_jk`='$jk',`alternative_alamat`='$alm',`alternative_status`='$status',`alternative_email`='$email' WHERE `alternative_id`='$id'");

if ($edit) {
    echo "<script>alert('Data data berhasil di edit')</script>";
    echo "<script>window.location='../index.php?page=data_alternative'</script>";
} else {
    echo "<script>alert('Data data gagal di edit')</script>";
    echo "<script>window.location='../index.php?page=data_alternative'</script>";
}
