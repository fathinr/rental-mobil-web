<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Transaksi</h1>
        </div>

        <?= $this->session->flashdata('pesan'); ?>

        <div class="table-responsive">
            <table class="table table-striped table-bordered table-dark table-hover text-center">
                <thead>
                    <tr style="color: #ffd000; text-transform: uppercase; font-size: 11px;">
                        <th width="1%">No</th>
                        <th>Customer</th>
                        <th>Mobil</th>
                        <th>Tgl. Rental</th>
                        <th>Tgl. Kembali</th>
                        <th>Harga/Hari</th>
                        <th>Denda/Hari</th>
                        <th>Tgl. Dikembalikan</th>
                        <th>Total Denda</th>
                        <th>Status Rental</th>
                        <th>Bukti Bayar</th>
                        <th width="10%">Action</th>
                    </tr>
                </thead>

                <tbody style="font-size: 13px;">
                    <?php
                    $no = 1;
                    foreach ($transaksi as $tr) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td style="font-weight: bold; color: #fff;"><?= $tr->nama ?></td>
                            <td><?= $tr->merk ?></td>

                            <td><?= date('d/m/Y', strtotime($tr->tanggal_rental)) ?></td>
                            <td><?= date('d/m/Y', strtotime($tr->tanggal_kembali)) ?></td>

                            <td>Rp<?= number_format((float)$tr->harga, 0, ',', '.') ?></td>
                            <td>Rp<?= number_format((float)$tr->denda, 0, ',', '.') ?></td>

                            <td>
                                <?php
                                if ($tr->tanggal_pengembalian == "0000-00-00" || empty($tr->tanggal_pengembalian)) {
                                    // Peringatan mencolok dengan warna Kuning Neon (sesuai identitas Cardoor)
                                    echo "<span class='badge' style='background-color: #ffd000; color: #000; font-weight: 800; box-shadow: 0 0 10px rgba(255, 208, 0, 0.4);'>Belum Balik</span>";
                                } else {
                                    echo date('d/m/Y', strtotime($tr->tanggal_pengembalian));
                                }
                                ?>
                            </td>

                            <td style="color: #ff4d4d; font-weight: bold;">
                                Rp<?= number_format((float)$tr->total_denda, 0, ',', '.') ?>
                            </td>

                            <td>
                                <?php
                                if ($tr->status_rental == "Selesai") {
                                    echo "<span class='badge badge-success'>Selesai</span>";
                                } else {
                                    echo "<span class='badge' style='border: 1px solid #ffd000; color: #ffd000;'>Berjalan</span>";
                                }
                                ?>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center">
                                    <?php if ($tr->status_pembayaran == "2") : ?>
                                        <span class="btn btn-sm btn-success disabled" style="opacity: 0.8;">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                    <?php elseif ($tr->status_pembayaran == "1") : ?>
                                        <a class="btn btn-sm btn-primary" href="<?= base_url('admin/transaksi/pembayaran/' . $tr->id_rental) ?>" title="Cek Pembayaran">
                                            <i class="fas fa-search"></i>
                                        </a>
                                    <?php else : ?>
                                        <?php if (empty($tr->bukti_pembayaran)) : ?>
                                            <span class="btn btn-sm btn-danger disabled" style="opacity: 0.8;">
                                                <i class="fas fa-times-circle"></i>
                                            </span>
                                        <?php else : ?>
                                            <a class="btn btn-sm btn-warning" href="<?= base_url('admin/transaksi/pembayaran/' . $tr->id_rental) ?>" title="Menunggu Konfirmasi">
                                                <i class="fas fa-clock"></i>
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                    <?php if ($tr->status_rental == "Selesai") : ?>
                                        <?php if ($tr->status_pembayaran == "1" && $tr->total_denda > 0) : ?>
                                            <a class="btn btn-sm btn-warning" href="<?= base_url('admin/transaksi/lunasi_denda/' . $tr->id_rental) ?>" title="Lunasi Denda">
                                                <i class="fas fa-money-bill"></i>
                                            </a>
                                        <?php else : ?>
                                            <button class="btn btn-sm btn-success disabled">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <a class="btn btn-sm btn-success" style="box-shadow: 0 0 8px rgba(40, 167, 69, 0.4);" href="<?= base_url('admin/transaksi/transaksi_selesai/' . $tr->id_rental) ?>" title="Selesaikan">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        <a class="btn btn-sm btn-danger" style="box-shadow: 0 0 8px rgba(220, 53, 69, 0.4);" onclick="return confirm('Batalkan transaksi ini?')" href="<?= base_url('admin/transaksi/batal_transaksi/' . $tr->id_rental) ?>">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>