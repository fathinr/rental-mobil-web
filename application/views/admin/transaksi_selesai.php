<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Konfirmasi Transaksi Selesai</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <div class="card-header alert-primary">
                    <strong>Form Pengembalian Mobil</strong>
                </div>
                <div class="card-body">
                    <?php foreach ($transaksi as $tr) : ?>
                        <form method="POST" action="<?php echo base_url('admin/transaksi/transaksi_selesai_aksi') ?>">
                            
                            <input type="hidden" name="id_rental" value="<?php echo $tr->id_rental ?>">
                            <input type="hidden" name="id_mobil" value="<?php echo $tr->id_mobil ?>">
                            <input type="hidden" name="tanggal_kembali" value="<?php echo $tr->tanggal_kembali ?>">
                            <input type="hidden" name="denda" value="<?php echo $tr->denda ?>">

                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th>Nama Customer</th>
                                            <td>: <?php echo $tr->nama ?></td>
                                        </tr>
                                        <tr>
                                            <th>Mobil</th>
                                            <td>: <?php echo $tr->merk ?></td>
                                        </tr>
                                        <tr>
                                            <th>Janji Kembali</th>
                                            <td>: <span class="badge badge-primary"><?php echo date('d/m/Y', strtotime($tr->tanggal_kembali)) ?></span></td>
                                        </tr>
                                        <tr>
                                            <th>Denda / Hari</th>
                                            <td>: Rp <?php echo number_format((float)$tr->denda, 0, ',', '.') ?></td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal Dikembalikan (Realitas)</label>
                                        <input type="date" name="tanggal_pengembalian" class="form-control" value="<?php echo date('Y-m-d') ?>" required>
                                        <small class="text-muted">Masukkan tanggal saat customer menyerahkan kunci.</small>
                                    </div>

                                    <div class="form-group">
                                        <label>Status Pengembalian</label>
                                        <select name="status_pengembalian" class="form-control" required>
                                            <option value="Kembali" <?php echo ($tr->status_pengembalian == 'Kembali') ? 'selected' : '' ?>>Sudah Kembali</option>
                                            <option value="Belum Kembali" <?php echo ($tr->status_pengembalian == 'Belum Kembali') ? 'selected' : '' ?>>Belum Kembali</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Status Rental</label>
                                        <select name="status_rental" class="form-control" required>
                                            <option value="Selesai" <?php echo ($tr->status_rental == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                                            <option value="Belum Selesai" <?php echo ($tr->status_rental == 'Belum Selesai') ? 'selected' : '' ?>>Belum Selesai</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <div class="text-right">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Simpan & Hitung Denda
                                </button>
                                <a href="<?php echo base_url('admin/transaksi') ?>" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>

                        </form>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</div>