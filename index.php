<?php
session_start();
include('koneksi.php');

if (empty($_SESSION['admin'])) {
    echo "<script>
  alert('Anda harus login');
  location='login.php';
  </script>";
}
?>
<!doctype html>
<html class="no-js" lang="">

<head>
    <title>Haluan</title>
    <?php include('component/head.php') ?>
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>
    <div class="header-top-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="logo-area">
                        <center> <a href="index.php">
                                <img style="width:100px;" src="img/haluan.png" alt="" />
                            </a> </center>
                        <center><u><b style="font-size: 25px; color: #F6F8FA;" face="Arial">Sistem Penunjang Keputusan Menggunakan Metode Simple Additive Weighting (SAW)</b></u></center>
                        <center>
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                        <ul class="nav nav-tabs notika-menu-wrap menu-it-icon-pro">
                                            <?php
                                            if ($_SESSION['level'] == "Admin") :
                                            ?>

                                                <li>
                                                    <a href="index.php" style="color:#F6F8FA"><i class="notika-icon notika-house"></i>Home</a>
                                                </li>

                                                <li>
                                                    <a href="index.php?page=data_admin" style="color:#F6F8FA"><i class="notika-icon notika-support"></i> Data Admin</a>
                                                </li>
                                                <li>
                                                    <a href="index.php?page=data_alternative" style="color:#F6F8FA"><i class="notika-icon notika-edit"></i> Data Calon Karyawan</a>
                                                </li>
                                                <li>
                                                    <a href="index.php?page=data_penilaian" style="color:#F6F8FA"><i class="notika-icon notika-edit"></i> Penilaian</a>
                                                </li>
                                                <li>
                                                    <a href="index.php?page=data_hasil" style="color:#F6F8FA"><i class="notika-icon notika-bar-chart"></i> Analisa</a>
                                                </li>
                                                <li>
                                                    <a href="data_laporan.php" style="color:#F6F8FA"><i class="notika-icon notika-form"></i> Laporan</a>
                                                </li>
                                                <li>
                                                    <a href="index.php?page=logout" style="color:#F6F8FA"><i class="notika-icon notika-back"></i> Logout</a>
                                                </li>

                                            <?php else : ?>
                                                <li>
                                                    <a href="index.php" style="color:#F6F8FA"><i class="notika-icon notika-house"></i>Home</a>
                                                </li>
                                                <li>
                                                    <a href="index.php?page=data_penilaian" style="color:#F6F8FA"><i class="notika-icon notika-edit"></i> Penilaian</a>
                                                </li>
                                                <li>
                                                    <a href="index.php?page=logout" style="color:#F6F8FA"><i class="notika-icon notika-back"></i> Logout</a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                        </center>

                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
        <!-- Ngga bole di apus -->
    </div>
    </div>
    </div>
    </div>

    <!--<?php include('component/menu.php'); ?>-->

    <?php include('conten.php'); ?>

    <?php include('component/footer.php'); ?>

    <?php include('component/script.php'); ?>


</body>

</html>