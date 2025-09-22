<div class="normal-table-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="normal-table-list">
                    <div class="basic-tb-hd">
                        <h2>Data</h2>
                    </div>
                    <a href="index.php?page=aksi_alterenative/tambah" class="btn btn-primary notika-btn-success waves-effect">Tambah Data</a>
                    <div class="bsc-tbl">
                        <br>
                        <table class="table table-sc-ex table-striped table-bordered table-hover table-condensed">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                    <th>Email</th>
                                    <th width="150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ambil_alternative = $koneksi->query("SELECT * FROM class_alternative");
                                while ($pecah_alternative = $ambil_alternative->fetch_object()) {
                                ?>
                                    <tr>
                                        <td><?php echo $no++ ?></td>
                                        <td><?php echo $pecah_alternative->alternative_nama ?></td>
                                        <td><?php echo $pecah_alternative->alternative_jk ?></td>
                                        <td><?php echo $pecah_alternative->alternative_alamat ?></td>
                                        <td><?php echo $pecah_alternative->alternative_status ?></td>
                                        <td><?php echo $pecah_alternative->alternative_email ?></td>
                                        <td>
                                            <a href="index.php?page=aksi_alterenative/edit&id=<?php echo $pecah_alternative->alternative_id ?>" class="btn btn-warning notika-btn-success waves-effect">Edit</a>
                                            <a href="index.php?page=aksi_alterenative/proses_hapus&id=<?php echo $pecah_alternative->alternative_id ?>" class="btn btn-danger notika-btn-success waves-effect">Hapus</a>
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