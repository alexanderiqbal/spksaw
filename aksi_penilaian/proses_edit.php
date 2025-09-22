<?php
include('../koneksi.php');

$id         = $_POST['id'];

$penampilan     = $_POST['penampilan'];
$tanggung_jawab = $_POST['tanggung_jawab'];
$kejujuran      = $_POST['kejujuran'];
$ipk            = $_POST['ipk'];
$transkrip      = $_POST['transkrip'];

$edit    = $koneksi->query("UPDATE `class_penilaian` SET `penilaian_penampilan`='$penampilan',`penilaian_tanggung_jawab`='$tanggung_jawab',`penilaian_kejujuran`='$kejujuran',`penilaian_ipk`='$ipk',`penilaian_transkrip`='$transkrip' WHERE `penilaian_id`='$id'");

if ($edit) {
    echo "<script>alert('Data data berhasil di edit')</script>";
    echo "<script>window.location='../index.php?page=data_penilaian'</script>";
} else {
    echo "<script>alert('Data data gagal di edit')</script>";
    echo "<script>window.location='../index.php?page=data_penilaian'</script>";
}
