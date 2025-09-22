<?php
session_start();
include('koneksi.php');

$user = $_POST['username'];
$pass = $_POST['password'];

$ambil = $koneksi->query("SELECT * FROM class_admin WHERE admin_user='$user' AND admin_pass='$pass' ");
$a = $ambil->fetch_array();
$cek = mysqli_num_rows($ambil);
if ($cek == 1) {
    $_SESSION['admin'] = $a['admin_nama'];
    $_SESSION['level'] = $a['admin_level'];
    echo "<script>alert('Anda Berhasil Login');
            window.location='index.php';
            </script>";
} else {
    echo "<script>
                alert('Anda Gagal Login');
                window.location='login.php';
                </script>";
}
