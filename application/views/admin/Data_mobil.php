<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Mobil</h1>
        </div>

        <a href="<?php echo base_url('admin/data_mobil/tambah_mobil') ?>" class="btn btn-warning mb-3" style="background-color: #ffd000; border: none; color: black; font-weight: bold;">
            <i class="fas fa-plus"></i> Tambah Data
        </a>

        <?php echo $this->session->flashdata('pesan') ?>

        <div class="table-responsive">
            <table class="table table-hover table-striped table-dark">
                <thead>
                    <tr>
                        <th width="20px">No</th>
                        <th>Gambar</th>
                        <th>Type</th>
                        <th>Merk</th>
                        <th>No. Plat</th>
                        <th>Status</th>
                        <th width="150px">Aksi</th>
                    </tr> </thead>
                <tbody>
                    <?php
                        $no = 1;
                        foreach ($mobil as $mb) : ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td> 
                                    <img height="50px" src="<?php echo base_url() . 'assets/upload/' . $mb->gambar ?>" style="border: 1px solid #ffd000; border-radius: 5px;">
                                </td>
                                <td><?php echo $mb->kode_type ?></td>
                                <td><?php echo $mb->merk ?></td>
                                <td><?php echo $mb->no_plat ?></td>
                                <td><?php 
                                    if($mb->status == "0"){
                                        echo "<span class='badge badge-danger'> Tidak Tersedia </span>";
                                    } else{
                                        // Badge tersedia diubah ke kuning neon agar matching
                                        echo "<span class='badge' style='background-color: #ffd000; color: black;'> Tersedia </span>";
                                    }
                                ?></td>

                                <td>
                                    <a href="<?php echo base_url('admin/data_mobil/detail_mobil/').$mb->id_mobil ?>" class="btn btn-sm btn-success"><i class="fas fa-eye"></i></a>
                                    <a href="<?php echo base_url('admin/data_mobil/update_mobil/').$mb->id_mobil ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                    <a href="<?php echo base_url('admin/data_mobil/delete_mobil/').$mb->id_mobil ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr> <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section> </div> 