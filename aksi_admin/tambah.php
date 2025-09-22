<div class="realtime-statistic-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="form-example-wrap">
                    <div class="cmp-tb-hd">
                        <h2>Tambah Data</h2>
                    </div>
                    <form action="aksi_admin/proses_tambah.php" method="post">
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Username</label>
                                <div class="nk-int-st">
                                    <input autofocus name="user" type="text" class="form-control input-sm" placeholder="Username">
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Password</label>
                                <div class="nk-int-st">
                                    <input name="pass" type="text" class="form-control input-sm" placeholder="Password">
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Nama Admin</label>
                                <div class="nk-int-st">
                                    <input name="nama" type="text" class="form-control input-sm" placeholder="Nama Admin">
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Level</label>
                                <div class="nk-int-st">
                                <select name="level" class="form-control input-sm">
                                    <option value="Admin">Admin</option>
                                    <option value="Kabag">Kabag</option>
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