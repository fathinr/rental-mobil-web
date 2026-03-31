<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Tambah Data Customer</h1>
        </div>

        <style>
            .card { background-color: #1a1a1a; border: 1px solid #333; } 
            .form-group label { 
                color: #ffffff !important; 
                font-weight: 600;
                margin-bottom: 8px;
                display: block;
            }
            .form-control { background-color: #ffffff !important; color: #000000 !important; }
            .btn-warning { color: #212529 !important; font-weight: bold; }
            .text-primary-custom { color: #6777ef; font-weight: bold; }
        </style>

        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="<?php echo base_url('admin/data_customer/tambah_customer_aksi') ?>">
                    <div class="row">
                        
                        <div class="col-md-6">
                            <h5 class="text-primary-custom mb-3 border-bottom pb-2">Identitas Pribadi</h5>
                            
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap">
                                <?php echo form_error('nama','<span class="text-small text-danger">','</span>') ?>
                            </div>

                            <div class="form-group">
                                <label>No. KTP</label>
                                <input type="text" name="no_ktp" class="form-control" placeholder="Masukkan 16 digit No. KTP">
                                <?php echo form_error('no_ktp','<span class="text-small text-danger">','</span>') ?>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Gender</label>
                                        <select class="form-control" name="gender">
                                            <option value="">-- Pilih --</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                        <?php echo form_error('gender','<span class="text-small text-danger">','</span>') ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>No. Telepon</label>
                                        <input type="text" name="no_telepon" class="form-control" placeholder="0812xxxx">
                                        <?php echo form_error('no_telepon','<span class="text-small text-danger">','</span>') ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="alamat" class="form-control" style="height: 80px !important;" placeholder="Alamat lengkap..."></textarea>
                                <?php echo form_error('alamat','<span class="text-small text-danger">','</span>') ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-primary-custom mb-3 border-bottom pb-2">Informasi Akun</h5>

                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Buat username unik">
                                <?php echo form_error('username','<span class="text-small text-danger">','</span>') ?>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                                <?php echo form_error('password','<span class="text-small text-danger">','</span>') ?>
                            </div>

                            <div class="mt-5 p-3 border rounded shadow-sm" style="border-color: #444 !important;">
                                <button type="submit" class="btn btn-primary btn-block btn-lg font-weight-bold shadow">
                                    SIMPAN DATA CUSTOMER
                                </button>
                                
                                <div class="row mt-2">
                                    <div class="col-6">
                                        <a href="<?php echo base_url('admin/data_customer') ?>" class="btn btn-warning btn-block font-weight-bold shadow-sm">KEMBALI</a>
                                    </div>
                                    <div class="col-6">
                                        <button type="reset" class="btn btn-danger btn-block font-weight-bold shadow-sm">RESET FORM</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div> </form>
            </div>
        </div>
    </section>
</div>