<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Laporan Transaksi</h1>
        </div>

        <div class="mb-3">
            <a href="<?= base_url('admin/laporan/print_laporan?dari='.set_value('dari').'&sampai='.set_value('sampai')) ?>" class="btn btn-success" target="_blank">
                <i class="fas fa-print"></i> Cetak Laporan
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Mobil</th>
                        <th>Tgl. Rental</th>
                        <th>Tgl. Kembali</th>
                        <th>Harga/Hari</th>
                        <th>Denda/Hari</th>
                        <th>Total Denda</th>
                        <th>Status Pembayaran</th>
                        <th>Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $grand_total = 0;
                    foreach($laporan as $lp) : 
                        // Logika Baris: Menghitung Total per baris (Sewa + Denda)
                        $total_bayar = $lp->harga + $lp->total_denda; 
                        $grand_total += $total_bayar;
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $lp->nama ?></td>
                        <td><?= $lp->merk ?></td>
                        <td><?= date('d/m/Y', strtotime($lp->tanggal_rental)) ?></td>
                        <td><?= date('d/m/Y', strtotime($lp->tanggal_kembali)) ?></td>
                        <td>Rp <?= number_format($lp->harga, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($lp->denda, 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($lp->total_denda, 0, ',', '.') ?></td>
                        <td>
                            <?php if($lp->status_pembayaran == "2") { echo "Lunas"; } else { echo "Belum Lunas"; } ?>
                        </td>
                        <td><strong>Rp <?= number_format($total_bayar, 0, ',', '.') ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="9" class="text-right">Grand Total Pendapatan:</th>
                        <th class="text-success">Rp <?= number_format($grand_total, 0, ',', '.') ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
</div>