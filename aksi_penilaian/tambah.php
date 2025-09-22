<div class="realtime-statistic-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="form-example-wrap">
                    <div class="cmp-tb-hd">
                        <h2>Tambah Data</h2>
                    </div>
                    <form action="aksi_penilaian/proses_tambah.php" method="post">
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Nama Calon Karyawan</label>
                                <div class="bootstrap-select fm-cmp-mg">
                                    <select class="selectpicker" name="calon">
                                        <?php
                                        $ambil_alternative = $koneksi->query("SELECT a.alternative_nama,a.alternative_id FROM class_alternative a  WHERE a.alternative_id NOT IN (SELECT b.alternative_id FROM class_penilaian b)");
                                        while ($pecah_alternative = $ambil_alternative->fetch_object()) {
                                        ?>
                                            <option value="<?php echo $pecah_alternative->alternative_id ?>"><?php echo $pecah_alternative->alternative_nama ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Penampilan</label>
                                <div class="bootstrap-select fm-cmp-mg">
                                    <select required class="selectpicker" name="penampilan">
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
                                            <select required class="selectpicker" name="tanggung_jawab">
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
                                            <select required class="selectpicker" name="kejujuran">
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
                                            <select required class="selectpicker" name="ipk">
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
                                        <select required class="selectpicker" name="transkrip">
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