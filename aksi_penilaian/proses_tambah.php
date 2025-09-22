<?php
include('../koneksi.php');

$calon            = $_POST['calon'];
$penampilan     = $_POST['penampilan'];
$tanggung_jawab = $_POST['tanggung_jawab'];
$kejujuran      = $_POST['kejujuran'];
$ipk            = $_POST['ipk'];
$transkrip      = $_POST['transkrip'];

$tambah  = $koneksi->query("INSERT INTO `class_penilaian` (`alternative_id`, `penilaian_penampilan`, `penilaian_tanggung_jawab`, `penilaian_kejujuran`, `penilaian_ipk`, `penilaian_transkrip`) VALUES ('$calon','$penampilan','$tanggung_jawab','$kejujuran','$ipk','$transkrip')");

if ($tambah) {
    echo "<script>alert('Data data berhasil di simpan')</script>";
    echo "<script>window.location='../index.php?page=data_penilaian'</script>";
} else {
    echo "<script>alert('Data data gagal di simpan')</script>";
    echo "<script>window.location='../index.php?page=data_penilaian'</script>";
}
