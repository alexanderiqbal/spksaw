<div class="notika-status-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="wb-traffic-inner notika-shadow sm-res-mg-t-30 tb-res-mg-t-30">
                    <div class="website-traffic-ctn">
                        <?php
                        $ambil_admin = $koneksi->query("SELECT * FROM class_admin");
                        $tangkap_admin = $ambil_admin->num_rows;
                        ?>
                        <h2><span class="counter"><?php echo $tangkap_admin ?></span></h2>
                        <h5>Admin</h5>
                        <div class="sparkline-bar-stats1">8,4,5,9,8,7,3,2,0,9</div>
                    </div>

                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="wb-traffic-inner notika-shadow sm-res-mg-t-30 tb-res-mg-t-30">
                    <div class="website-traffic-ctn">
                        <?php
                        $ambil_alternative = $koneksi->query("SELECT * FROM class_alternative");
                        $tangkap_alternative = $ambil_alternative->num_rows;
                        ?>
                        <h2><span class="counter"><?php echo $tangkap_alternative ?></span></h2>
                        <h5>Data Calon Karyawan</h5>
                        <div class="sparkline-bar-stats2">0,9,1,2,0,8,3,2,1,0,9,8,3</div>
                    </div>

                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="wb-traffic-inner notika-shadow sm-res-mg-t-30 tb-res-mg-t-30 dk-res-mg-t-30">
                    <div class="website-traffic-ctn">
                        <?php
                        $ambil_sepatu = $koneksi->query("SELECT * FROM class_penilaian");
                        $tangkap_sepatu = $ambil_sepatu->num_rows;
                        ?>
                        <h2><span class="counter"><?php echo $tangkap_sepatu ?></span></h2>
                        <h5>Data Penilaian</h5>
                        <div class="sparkline-bar-stats3">3,2,1,0,9,8,3,12,3</div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="sale-statistic-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="sale-statistic-inner notika-shadow mg-tb-30">
                    <center>
                        <u>
                            <h2>Selamat Datang !</h2>
                        </u>
                        <h3 face="Arial">SISTEM PENUNJANG KEPUTUSAN PEREKRUTAN
                            KARYAWAN MENGGUNAKAN METODE SIMPLE ADDITIVE WEIGHTING (SAW) BERBASIS WEB
                            </h3>
                        <br>
                    </center>
                </div>
            </div>
        </div>
    </div>
</div>