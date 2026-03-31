<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Form Update Type Mobil</h1>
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
        </style>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <?php foreach ($type as $tp) : ?>
                        <form method="POST" action="<?php echo base_url('admin/data_type/update_type_aksi') ?>">
                            
                            <div class="form-group">
                                <label>Kode Type</label>
                                <input type="hidden" name="id_type" value="<?php echo $tp->id_type ?>">
                                <input type="text" name="kode_type" class="form-control" value="<?php echo $tp->kode_type ?>"> 
                                <?php echo form_error('kode_type','<div class="text-small text-danger">','</div>') ?>
                            </div>

                            <div class="form-group">
                                <label>Nama Type</label>
                                <input type="text" name="nama_type" class="form-control" value="<?php echo $tp->nama_type ?>"> 
                                <?php echo form_error('nama_type','<div class="text-small text-danger">','</div>') ?>
                            </div>

                            <div class="mt-4 pt-3 border-top" style="border-color: #444 !important;">
                                <button type="submit" class="btn btn-primary shadow font-weight-bold px-4">
                                    Simpan Perubahan
                                </button>
                                
                                <a href="<?php echo base_url('admin/data_type') ?>" class="btn btn-warning shadow-sm font-weight-bold px-4 ml-2">
                                    Kembali
                                </a>
                                <button type="reset" class="btn btn-danger shadow-sm font-weight-bold px-4 ml-2">
                                    Reset
                                </button>
                            </div>
                        </form>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>