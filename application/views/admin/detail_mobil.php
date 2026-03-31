<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Mobil</h1>
        </div>

        <div class="section-body">
            <?php foreach ($detail as $dt) : ?>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="row"> 
                            
                            <div class="col-md-5 text-center mb-4">
                                <div class="p-2 border rounded bg-white">
                                    <img class="img-fluid rounded shadow" 
                                     style="max-height: 350px; width: 100%; object-fit: contain; background-color: #f8f9fa;" 
                                     src="<?php echo base_url() . 'assets/upload/' . $dt->gambar ?>" 
                                     alt="Gambar Mobil">
                                </div>
                            </div>

                            <div class="col-md-7">
                                <table class="table table-striped table-borderless">
                                    <tbody>
                                        <tr>
                                            <th width="30%">Merk</th>
                                            <td width="2%">:</td>
                                            <td><strong><?php echo $dt->merk ?></strong></td>
                                        </tr>
                                        <tr>
                                            <th>Type Mobil</th>
                                            <td>:</td>
                                            <td>
                                                <?php 
                                                    foreach($type as $tp){
                                                        if($dt->kode_type == $tp->kode_type){ echo $tp->nama_type; }
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>No. Plat</th>
                                            <td>:</td>
                                            <td><span class="badge badge-dark"><?php echo $dt->no_plat ?></span></td>
                                        </tr>
                                        <tr>
                                            <th>Warna</th>
                                            <td>:</td>
                                            <td><?php echo $dt->warna ?></td>
                                        </tr>
                                        <tr>
                                            <th>Tahun</th>
                                            <td>:</td>
                                            <td><?php echo $dt->tahun ?></td>
                                        </tr>
                                        <tr>
                                            <th>Harga Sewa</th>
                                            <td>:</td>
                                            <td><b class="text-primary">Rp. <?php echo number_format($dt->harga, 0, ',', '.') ?></b></td>
                                        </tr>
                                        <tr>
                                            <th>Denda</th>
                                            <td>:</td>
                                            <td>Rp. <?php echo number_format($dt->denda, 0, ',', '.') ?></td>
                                        </tr>
                                        <tr>
                                            <th>Fasilitas</th>
                                            <td>:</td>
                                            <td>
                                                <div class="d-flex flex-wrap" style="gap: 5px;">
                                                    <?php echo ($dt->status == "0") ? "<span class='badge badge-danger'>Tidak Tersedia</span>" : "<span class='badge badge-success'>Tersedia</span>"; ?>
                                                    <?php if($dt->ac == "1") echo "<span class='badge badge-info'>AC</span>"; ?>
                                                    <?php if($dt->supir == "1") echo "<span class='badge badge-info'>Supir</span>"; ?>
                                                    <?php if($dt->mp3_player == "1") echo "<span class='badge badge-info'>MP3</span>"; ?>
                                                    <?php if($dt->central_lock == "1") echo "<span class='badge badge-info'>Central Lock</span>"; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="mt-4 text-right">
                                    <a class="btn btn-danger shadow-sm mr-2" href="<?php echo base_url('admin/data_mobil') ?>">
                                       <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                    <a class="btn btn-primary shadow-sm" href="<?php echo base_url('admin/data_mobil/update_mobil/') . $dt->id_mobil ?>">
                                       <i class="fas fa-edit"></i> Update Data
                                    </a>
                                </div>
                            </div> </div> </div>
                </div>
            <?php endforeach ?>
        </div>
    </section>
</div>