<div class="realtime-statistic-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="form-example-wrap">
                    <div class="cmp-tb-hd">
                        <center>
                            <h2>Tambah Data</h2>
                        </center>
                    </div>
                    <form action="aksi_alterenative/proses_tambah.php" method="post">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input required type="text" class="form-control" name="nama" placeholder="Nama">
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
                                    <textarea name="alm" cols="3" rows="3" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="Nikah">Nikah</option>
                                        <option value="Belum Menikah">Belum Menikah</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input required type="email" class="form-control" name="email" placeholder="Email">
                                </div>
                            </div>
                        </div>
                        <button class="btn btn-success btn-icon-notika waves-effect"><i class="notika-icon notika-checked"></i>
                            Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>