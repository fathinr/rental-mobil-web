<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Update Data Mobil</h1>
        </div>

        <style>
            .card { background-color: #1a1a1a; border: 1px solid #333; } 
            .form-group label { 
                color: #ffffff !important; 
                font-weight: 600;
                margin-bottom: 8px;
                display: block;
            }
            .text-primary-custom { color: #6777ef; font-weight: bold; }
            .form-control { background-color: #ffffff !important; color: #000000 !important; }
            .img-preview { width: 150px; border-radius: 8px; border: 2px solid #444; margin-top: 10px; }
            /* Memastikan teks pada tombol warning (kuning) tetap hitam agar terbaca */
            .btn-warning { color: #212529 !important; font-weight: bold; }
        </style>

        <div class="card shadow">
            <div class="card-body">
                <?php foreach ($mobil as $mb) : ?>    
                <form method="POST" action="<?php echo base_url('admin/data_mobil/update_mobil_aksi') ?>" enctype="multipart/form-data">
                    <div class="row">
                        
                        <div class="col-md-6">
                            <h5 class="text-primary-custom mb-3 border-bottom pb-2">Informasi Kendaraan</h5>
                            
                            <div class="form-group">
                                <label>Type Mobil</label>
                                <input type="hidden" name="id_mobil" value="<?php echo $mb->id_mobil ?>">
                                <select name="kode_type" class="form-control">
                                    <option value="<?php echo $mb->kode_type ?>"><?php echo $mb->kode_type ?> (Saat Ini)</option>
                                    <?php foreach ($type as $tp) : ?>
                                        <option value="<?php echo $tp->kode_type ?>"><?php echo $tp->nama_type ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Merk</label>
                                <input type="text" name="merk" class="form-control" value="<?php echo $mb->merk ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>No. Plat</label>
                                        <input type="text" name="no_plat" class="form-control" value="<?php echo $mb->no_plat ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Warna</label>
                                        <input type="text" name="warna" class="form-control" value="<?php echo $mb->warna ?>">
                                    </div>
                                </div>
                            </div>

                            <label class="text-white font-weight-bold">Fitur Tambahan</label>
                            <div class="row bg-dark p-3 rounded mx-0 border mb-4" style="border-color: #444 !important;">
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" name="ac" value="1" id="ac" <?php if($mb->ac == "1") echo "checked"; ?>>
                                        <label class="custom-control-label text-white" for="ac">AC</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="mp3_player" value="1" id="mp3" <?php if($mb->mp3_player == "1") echo "checked"; ?>>
                                        <label class="custom-control-label text-white" for="mp3">MP3</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" name="supir" value="1" id="supir" <?php if($mb->supir == "1") echo "checked"; ?>>
                                        <label class="custom-control-label text-white" for="supir">Supir</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="central_lock" value="1" id="lock" <?php if($mb->central_lock == "1") echo "checked"; ?>>
                                        <label class="custom-control-label text-white" for="lock">Central Lock</label>
                                    </div>
                                </div>
                            </div>
                        </div> 

                        <div class="col-md-6">
                            <h5 class="text-primary-custom mb-3 border-bottom pb-2">Biaya & Gambar</h5>

                            <div class="form-group">
                                <label>Harga Sewa / Hari</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><div class="input-group-text font-weight-bold">Rp</div></div>
                                    <input type="number" name="harga" class="form-control" value="<?php echo $mb->harga ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tahun</label>
                                        <input type="number" name="tahun" class="form-control" value="<?php echo $mb->tahun ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option <?php if($mb->status == "1") echo "selected"; ?> value="1">Tersedia</option>
                                            <option <?php if($mb->status == "0") echo "selected"; ?> value="0">Disewa</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Ganti Gambar</label>
                                <input type="file" name="gambar" class="form-control">
                                <div class="mt-2 text-center bg-dark p-2 rounded border" style="border-color:#444;">
                                    <img src="<?php echo base_url().'assets/upload/'.$mb->gambar ?>" class="img-preview">
                                </div>
                            </div>
                            
                            <div class="mt-4 p-3 border rounded shadow-sm" style="border-color: #444 !important;">
                                <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-bold shadow">UPDATE DATA</button>
                                
                                <div class="row mt-2">
                                    <div class="col-6">
                                        <a href="<?php echo base_url('admin/data_mobil') ?>" class="btn btn-warning btn-block font-weight-bold shadow-sm">KEMBALI</a>
                                    </div>
                                    <div class="col-6">
                                        <button type="reset" class="btn btn-danger btn-block font-weight-bold shadow-sm">RESET</button>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div> 
                </form>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>