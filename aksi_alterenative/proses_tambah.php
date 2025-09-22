<?php
include('../koneksi.php');

$nama   = $_POST['nama'];
$jk   = $_POST['jk'];
$alm   = $_POST['alm'];
$email   = $_POST['email'];
$status   = $_POST['status'];

$tambah  = $koneksi->query("INSERT INTO `class_alternative`(   `alternative_nama`, 
                                                            `alternative_jk`, 
                                                            `alternative_alamat`,
                                                            `alternative_status`, 
                                                            `alternative_email`) VALUES  
                                                            ('$nama',
                                                            '$jk',
                                                            '$alm',
                                                            '$status',
                                                            '$email') ");

if ($tambah) {
    echo "<script>alert('Data data berhasil di simpan')</script>";
    echo "<script>window.location='../index.php?page=data_alternative'</script>";
} else {
    echo "<script>alert('Data data gagal di simpan')</script>";
    echo "<script>window.location='../index.php?page=data_alternative'</script>";
}
