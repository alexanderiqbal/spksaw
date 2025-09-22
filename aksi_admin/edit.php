<div class="realtime-statistic-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="form-example-wrap">
                    <div class="cmp-tb-hd">
                        <h2>Edit Data Admin</h2>
                    </div>
                    <?php
                    $id = $_GET['id'];
                    $tangkap = $koneksi->query("SELECT * FROM class_admin WHERE admin_id= $id");
                    $pecah = $tangkap->fetch_object();
                    ?>
                    <form action="aksi_admin/proses_edit.php" method="post">
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Username</label>
                                <div class="nk-int-st">
                                    <input value="<?php echo $pecah->admin_id ?>" type="hidden" name="id">
                                    <input value="<?php echo $pecah->admin_user ?>" name="user" type="text" class="form-control input-sm" placeholder="Username">
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Password</label>
                                <div class="nk-int-st">
                                    <input value="<?php echo $pecah->admin_pass ?>" name="pass" type="text" class="form-control input-sm" placeholder="Password">
                                </div>
                            </div>
                        </div>
                        <div class="form-example-int">
                            <div class="form-group">
                                <label>Nama Admin</label>
                                <div class="nk-int-st">
                                    <input value="<?php echo $pecah->admin_nama ?>" name="nama" type="text" class="form-control input-sm" placeholder="Nama Admin">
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
                        <button class="btn btn-default btn-icon-notika waves-effect"><i class="notika-icon notika-checked"></i> Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>