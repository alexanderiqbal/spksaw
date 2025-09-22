<div class="realtime-statistic-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="form-example-wrap">
                    <div class="cmp-tb-hd">
                        <h2>Edit Data Penilaian</h2>
                    </div>
                    <?php
                    $id = $_GET['id'];
                    $tangkap = $koneksi->query("SELECT * FROM class_penilaian JOIN class_alternative ON class_penilaian.alternative_id=class_alternative.alternative_id WHERE class_penilaian.penilaian_id= $id");
                    $pecah = $tangkap->fetch_object();
                    ?>
                    <form action="aksi_penilaian/proses_edit.php" method="post">
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Nama Calon Karyawan</label>
                                <div class="nk-int-st">
                                    <input value="<?php echo $pecah->penilaian_id ?>" name="id" type="hidden">
                                    <input value="<?php echo $pecah->alternative_nama ?>" name="tas" type="text" class="form-control input-sm" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Penampilan</label>
                                <div class="bootstrap-select fm-cmp-mg">
                                    <select class="selectpicker" name="penampilan">
                                        <option value="">Pilih</option>
                                        <option value="2">Rendah (R)</option>
                                        <option value="3">Cukup (C)</option>
                                        <option value="4">Tinggi (T)</option>
                                        <option value="5">Sangat Tinggi (ST)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-example-int">
                                <div class="form-group">
                                    <label>Tanggung Jawab</label>
                                    <div class="nk-int-st">
                                        <div class="bootstrap-select fm-cmp-mg">
                                            <select class="selectpicker" name="tanggung_jawab">
                                                <option value="">Pilih</option>
                                                <option value="2">Rendah (R)</option>
                                                <option value="3">Cukup (C)</option>
                                                <option value="4">Tinggi (T)</option>
                                                <option value="5">Sangat Tinggi (ST)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-example-int">
                                <div class="form-group">
                                    <label>Kejujuran</label>
                                    <div class="nk-int-st">
                                        <div class="bootstrap-select fm-cmp-mg">
                                            <select class="selectpicker" name="kejujuran">
                                                <option value="">Pilih</option>
                                                <option value="2">Rendah (R)</option>
                                                <option value="3">Cukup (C)</option>
                                                <option value="4">Tinggi (T)</option>
                                                <option value="5">Sangat Tinggi (ST)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-example-int">
                                <div class="form-group">
                                    <label>Indeks Prestasi Kumulatif</label>
                                    <div class="nk-int-st">
                                        <div class="bootstrap-select fm-cmp-mg">
                                            <select class="selectpicker" name="ipk">
                                                <option value="">Pilih</option>
                                                <option value="2">Rendah (R)</option>
                                                <option value="3">Cukup (C)</option>
                                                <option value="4">Tinggi (T)</option>
                                                <option value="5">Sangat Tinggi (ST)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-example-int">
                                <div class="form-group">
                                    <label>Transkrip Nilai</label>
                                    <div class="bootstrap-select fm-cmp-mg">
                                        <select class="selectpicker" name="transkrip">
                                            <option value="">Pilih</option>
                                            <option value="2">Rendah (R)</option>
                                            <option value="3">Cukup (C)</option>
                                            <option value="4">Tinggi (T)</option>
                                            <option value="5">Sangat Tinggi (ST)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-success btn-icon-notika waves-effect"><i class="notika-icon notika-checked"></i> Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>