<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Mobil</h1>
        </div>

        <style>
            .card { background-color: #1a1a1a; border: 1px solid #333; } 
            
            /* Memastikan label teks berwarna putih terang */
            .form-group label { 
                color: #ffffff !important; 
                font-weight: 600;
                letter-spacing: 0.5px;
                margin-bottom: 8px;
                display: block;
            }

            .text-primary-custom { color: #6777ef; font-weight: bold; }
            
            /* Input tetap putih dengan teks hitam agar mudah diketik */
            .form-control { 
                background-color: #ffffff !important; 
                color: #000000 !important; 
            }

            /* Style untuk checkbox agar labelnya putih juga */
            .custom-control-label { color: #ffffff !important; cursor: pointer; }
        </style>

        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="<?php echo base_url('admin/data_mobil/tambah_mobil_aksi') ?>" enctype="multipart/form-data">
                    <div class="row">
                        
                        <div class="col-md-6">
                            <h5 class="text-primary-custom mb-3 border-bottom pb-2">Informasi Kendaraan</h5>
                            
                            <div class="form-group">
                                <label>Type Mobil</label>
                                <select name="kode_type" class="form-control">
                                    <option value="">--Pilih Type Mobil--</option>
                                    <?php foreach ($type as $tp) : ?>
                                        <option value="<?php echo $tp->kode_type ?>"><?php echo $tp->nama_type ?></option>
                                    <?php endforeach ?>
                                </select>
                                <?php echo form_error('kode_type','<div class="text-small text-danger">','</div>') ?>
                            </div>

                            <div class="form-group">
                                <label>Merk Mobil</label>
                                <input type="text" name="merk" class="form-control" placeholder="Contoh: Toyota Avanza">
                                <?php echo form_error('merk','<div class="text-small text-danger">','</div>') ?>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>No. Plat</label>
                                        <input type="text" name="no_plat" class="form-control" placeholder="B 1234 ABC">
                                        <?php echo form_error('no_plat','<div class="text-small text-danger">','</div>') ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Warna</label>
                                        <input type="text" name="warna" class="form-control" placeholder="Hitam/Putih">
                                        <?php echo form_error('warna','<div class="text-small text-danger">','</div>') ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Tahun</label>
                                <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2024">
                            </div>

                            <label class="mt-2 text-white font-weight-bold">Fasilitas Kendaraan</label>
                            <div class="row bg-dark p-3 rounded mx-0 border" style="border-color: #444 !important;">
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" name="ac" value="1" id="ac">
                                        <label class="custom-control-label" for="ac">AC</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="mp3_player" value="1" id="mp3">
                                        <label class="custom-control-label" for="mp3">MP3 Player</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" name="supir" value="1" id="supir">
                                        <label class="custom-control-label" for="supir">Supir</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="central_lock" value="1" id="lock">
                                        <label class="custom-control-label" for="lock">Central Lock</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-primary-custom mb-3 border-bottom pb-2">Harga & Status</h5>

                            <div class="form-group">
                                <label>Harga Sewa / Hari</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><div class="input-group-text">Rp</div></div>
                                    <input type="number" name="harga" class="form-control">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Denda Telat / Hari</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><div class="input-group-text">Rp</div></div>
                                    <input type="number" name="denda" class="form-control">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Status Mobil</label>
                                <select name="status" class="form-control">
                                    <option value="">--Pilih Status--</option>
                                    <option value="1">Tersedia</option>
                                    <option value="0">Sedang Disewa</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Upload Foto</label>
                                <input type="file" name="gambar" class="form-control">
                            </div>

                            <div class="mt-5 p-3 border rounded shadow-sm" style="border-color: #444 !important;">
                                <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-bold shadow">
                                    SIMPAN DATA
                                </button>
                                <button type="reset" class="btn btn-danger btn-block mt-2 font-weight-bold shadow-sm">
                                    RESET FORM
                                </button>
                            </div>
                        </div> 

                    </div> </form>
            </div>
        </div>
    </section>
</div>