<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Customer</h1>
        </div>

        <a href="<?php echo base_url('admin/data_customer/tambah_customer')?>" class="btn mb-3" style="background-color: #ffd000; color: #000; font-weight: bold; border: none;">
            <i class="fas fa-plus mr-1"></i> Tambah Customer
        </a>

        <?php echo $this->session->flashdata('pesan') ?>

        <div class="table-responsive">
            <table class="table table-hover table-bordered table-striped table-dark">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Nama</th>
                        <th width="10%">Username</th>
                        <th width="20%">Alamat</th>
                        <th width="10%">Gender</th>
                        <th width="12%">No. Telp</th>
                        <th width="12%">No. KTP</th>
                        <th width="8%">Password</th>
                        <th width="8%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($customer as $cs) :
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $no++ ?></td>
                        <td><strong style="color: #fff;"><?php echo $cs->nama ?></strong></td>
                        <td><?php echo $cs->username ?></td>
                        <td>
                            <div style="max-height: 50px; overflow-y: auto; font-size: 12px; line-height: 1.4;">
                                <?php echo $cs->alamat ?>
                            </div>
                        </td>
                        <td class="text-center"><?php echo $cs->gender ?></td>
                        <td><?php echo $cs->no_telepon ?></td>
                        <td><?php echo $cs->no_ktp ?></td>
                        <td>
                            <small class="text-muted d-inline-block text-truncate" style="max-width: 80px;" title="<?php echo $cs->password ?>">
                                <?php echo $cs->password ?>
                            </small>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center">
                                <a href="<?php echo base_url('admin/data_customer/update_customer/') . $cs->id_customer?>" 
                                   class="btn btn-sm btn-primary mr-1" 
                                   style="box-shadow: 0 0 8px rgba(103, 119, 239, 0.3); border: 1px solid rgba(255,255,255,0.1);" 
                                   title="Edit">
                                     <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo base_url('admin/data_customer/delete_customer/') . $cs->id_customer?>" 
                                   class="btn btn-sm btn-danger" 
                                   style="box-shadow: 0 0 8px rgba(252, 84, 75, 0.3); border: 1px solid rgba(255,255,255,0.1);" 
                                   title="Hapus" 
                                   onclick="return confirm('Yakin ingin menghapus?')">
                                     <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>