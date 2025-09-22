<?php include('koneksi.php'); ?>
<!doctype html>
<html class="no-js" lang="">

<head>
    <title>Haluan</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>
    <div class="normal-table-area">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-3">
                    <table>
                        <tr>
                            <th> <img width="100px" height="100px" src="img/haluan.png"> </th>
                            <th>
                                <h1>Sistem Penunjang Keputusan</h1>
                            </th>
                        </tr>
                    </table>
                </div>
                <div class="col-md-9 col-9">
                    <h1>Sistem Penunjang Keputusan</h1>
                    <h2>Dalam Menentukan Calon Karyawan Terbaik PT Haluan Sumbar Mandiri</h2>
                    <h5>Alamat : Jl. Dr. Hamka Kota Padang, Sumatera Barat</h5>
                    <hr>
                </div>

            </div>
            <h3 class="col-md-12" align="center"><u>Laporan Analisa Penentuan Calon Karyawan Terbaik</u></h3>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="normal-table-list">
                        <div class="basic-tb-hd">
                            <h2>Matrix Awal</h2>
                        </div>
                        <table class="table table-sc-ex table-striped table-bordered table-hover table-condensed">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Alternatif</th>
                                    <th>Nama</th>
                                    <th>C1</th>
                                    <th>C2</th>
                                    <th>C3</th>
                                    <th>C4</th>
                                    <th>C5</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ambil_penilaian = $koneksi->query("SELECT * FROM class_penilaian JOIN class_alternative ON class_penilaian.alternative_id=class_alternative.alternative_id ");
                                while ($pecah = $ambil_penilaian->fetch_object()) {
                                ?>
                                    <tr>
                                        <td><?php echo $no_awal++ ?></td>
                                        <td>A-0<?php echo $a++ ?></td>
                                        <td><?php echo $pecah->alternative_nama ?></td>
                                        <td><?php echo $pecah->penilaian_penampilan ?></td>
                                        <td><?php echo $pecah->penilaian_tanggung_jawab ?></td>
                                        <td><?php echo $pecah->penilaian_kejujuran ?></td>
                                        <td><?php echo $pecah->penilaian_ipk ?></td>
                                        <td><?php echo $pecah->penilaian_transkrip ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <hr>
                        <div class="basic-tb-hd">
                            <h2>Matrix Normalisasi</h2>
                        </div>
                        <table class="table table-sc-ex table-striped table-bordered table-hover table-condensed">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Alternatif</th>
                                    <th>Nama</th>
                                    <th>C1</th>
                                    <th>C2</th>
                                    <th>C3</th>
                                    <th>C4</th>
                                    <th>C5</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ambil_nilai = $koneksi->query("SELECT  min(penilaian_penampilan) as minK1,
                                                                    max(penilaian_tanggung_jawab) as maxK2,
                                                                    min(penilaian_kejujuran) as minK3,
                                                                    max(penilaian_ipk) as maxK4,
                                                                    max(penilaian_transkrip) as maxK5
                                                                    FROM class_penilaian");
                                $pecah_nilai = $ambil_nilai->fetch_object();

                                $ambil_penilaian = $koneksi->query("SELECT * FROM class_penilaian JOIN class_alternative ON class_penilaian.alternative_id=class_alternative.alternative_id ");
                                while ($pecah = $ambil_penilaian->fetch_object()) {
                                ?>
                                    <tr>
                                        <td><?php echo $no_normal++ ?></td>
                                        <td>A-0<?php echo $b++ ?></td>
                                        <td><?php echo $pecah->alternative_nama ?></td>
                                        <td><?php echo round($pecah_nilai->minK1 / $pecah->penilaian_penampilan, 2) ?></td>
                                        <td><?php echo round($pecah->penilaian_tanggung_jawab / $pecah_nilai->maxK2, 2) ?></td>
                                        <td><?php echo round($pecah_nilai->minK3 / $pecah->penilaian_kejujuran, 2) ?></td>
                                        <td><?php echo round($pecah->penilaian_ipk / $pecah_nilai->maxK4, 2) ?></td>
                                        <td><?php echo round($pecah->penilaian_transkrip / $pecah_nilai->maxK5, 2) ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <br>
                        <hr>
                        <div class="basic-tb-hd">
                            <h2>Hasil Analisa</h2>
                        </div>
                        <br>
                        <tbody>
                            <?php
                            $ambil_nilai = $koneksi->query("SELECT  min(penilaian_penampilan) as minK1,
                                                                    max(penilaian_tanggung_jawab) as maxK2,
                                                                    min(penilaian_kejujuran) as minK3,
                                                                    max(penilaian_ipk) as maxK4,
                                                                    max(penilaian_transkrip) as maxK5
                                                                    FROM class_penilaian");
                            $pecah_nilai = $ambil_nilai->fetch_object();

                            $ambil_penilaian = $koneksi->query("SELECT * FROM class_penilaian JOIN class_alternative ON class_penilaian.alternative_id=class_alternative.alternative_id ");
                            while ($pecah = $ambil_penilaian->fetch_object()) {

                                $x = (round(($pecah_nilai->minK1 / $pecah->penilaian_penampilan) * 0.30, 2)
                                    + round(($pecah->penilaian_tanggung_jawab / $pecah_nilai->maxK2) * 0.20, 2)
                                    + round(($pecah_nilai->minK3 / $pecah->penilaian_kejujuran) * 0.15, 2)
                                    + round(($pecah->penilaian_ipk / $pecah_nilai->maxK4) * 0.20, 2)
                                    + round(($pecah->penilaian_transkrip / $pecah_nilai->maxK5) * 0.15, 2))
                            ?>

                            <?php } ?>

                            <table class="table table-sc-ex table-striped table-bordered table-hover table-condensed">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Alternatif</th>
                                        <th>Nama Karyawan</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sxxx = 1;
                                    $hasil = $koneksi->query("SELECT * FROM `class_hasil` LEFT JOIN class_alternative ON class_hasil.alternative_id=class_alternative.alternative_id ORDER BY class_hasil.hasil_nilai DESC");
                                    while ($pecahHasil = $hasil->fetch_object()) {

                                    ?>
                                        <tr>
                                            <td><?php echo $no++ ?></td>
                                            <td>A-0<?php echo $sxxx++ ?></td>
                                            <td><?php echo $pecahHasil->alternative_nama ?></td>
                                            <td><?php echo $pecahHasil->hasil_nilai ?></td>
                                        </tr>
                                    <?php

                                    } ?>
                                </tbody>
                            </table>

                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.print();
    </script>
</body>

</html>