<div class="realtime-statistic-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="form-example-wrap">
                    <div class="cmp-tb-hd">
                        <h2>Edit Data Calon Karyawan</h2>
                    </div>
                    <?php
                    $id = $_GET['id'];
                    $tangkap = $koneksi->query("SELECT * FROM class_alternative WHERE alternative_id= $id");
                    $pecah = $tangkap->fetch_object();
                    ?>
                    <form action="aksi_alterenative/proses_edit.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $pecah->alternative_id ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input required type="text" class="form-control" name="nama" placeholder="Nama Calon Karyawan" value="<?php echo $pecah->alternative_nama ?>">
                                </div>
                                <div class="form-group">
                                    <label>Jenis Kelamin</label>
                                    <select name="jk" class="form-control">
                                        <option value="L">Laki-Laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea required type="text" class="form-control" name="alm" value="<?php echo $pecah->alternative_alamat ?>" placeholder="Alamat" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="Permanent">Permanent</option>
                                        <option value="Kontrak">Kontrak</option>
                                        <option value="Probation">Probatian</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input required type="email" class="form-control" name="email" placeholder="Email" value="<?php echo $pecah->alternative_email ?>">
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-success btn-icon-notika waves-effect"><i class="notika-icon notika-checked"></i> Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>