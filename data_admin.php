<div class="normal-table-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="normal-table-list">
                    <div class="basic-tb-hd">
                        <h2>Data User</h2>
                    </div>
                    <a href="index.php?page=aksi_admin/tambah" class="btn btn-primary notika-btn-success waves-effect">Tambah Data</a>
                    <div class="bsc-tbl">
                        <br>
                        <table class="table table-sc-ex table-striped table-bordered table-hover table-condensed">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Password</th>
                                    <th>Nama</th>
                                    <th>Level</th>
                                    <th width="150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ambil_admin = $koneksi->query("SELECT * FROM class_admin");
                                while ($pecah_admin = $ambil_admin->fetch_object()) {
                                ?>
                                    <tr>
                                        <td><?php echo $no++ ?></td>
                                        <td><?php echo $pecah_admin->admin_user ?></td>
                                        <td><?php echo $pecah_admin->admin_pass ?></td>
                                        <td><?php echo $pecah_admin->admin_nama ?></td>
                                        <td><?php echo $pecah_admin->admin_level ?></td>
                                        <td>
                                            <a href="index.php?page=aksi_admin/edit&id=<?php echo $pecah_admin->admin_id ?>" class="btn btn-warning notika-btn-success waves-effect">Edit</a>
                                            <a href="index.php?page=aksi_admin/proses_hapus&id=<?php echo $pecah_admin->admin_id ?>" class="btn btn-danger notika-btn-success waves-effect">Hapus</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>