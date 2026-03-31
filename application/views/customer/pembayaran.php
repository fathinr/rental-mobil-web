<div class="container mt-5 mb-5">
    <div class="row">

        <div class="col-md-8">
            <div class="card mt-5">
                <div class="card-header alert-success">
                    <strong>Invoice Pembayaran Anda</strong>
                </div>

                <div class="card-body">
                    <table class="table table-borderless">

                        <?php foreach ($transaksi as $tr) : ?>

                            <?php
                            // ======================================
                            // 1. HITUNG DURASI SEWA (SESUAI KONTRAK)
                            // ======================================
                            $tgl_rental        = strtotime($tr->tanggal_rental);
                            $tgl_kembali_janji = strtotime($tr->tanggal_kembali);

                            // Menghitung selisih hari murni (minimal 1 hari)
                            $jmlHariSewa = ($tgl_kembali_janji - $tgl_rental) / (60 * 60 * 24);
                            $jmlHariSewa = ($jmlHariSewa <= 0) ? 1 : round($jmlHariSewa);

                            // ======================================
                            // 2. HITUNG DENDA KETERLAMBATAN (FINAL)
                            // ======================================

                            // JIKA SUDAH DIKEMBALIKAN → PAKAI DATA DB
                            if ($tr->tanggal_pengembalian != "0000-00-00" && !empty($tr->tanggal_pengembalian)) {

                                $jmlHariTelat = ($tr->total_denda > 0)
                                    ? ceil($tr->total_denda / $tr->denda)
                                    : 0;

                                $total_denda = $tr->total_denda;

                            // JIKA BELUM DIKEMBALIKAN → HITUNG DARI HARI INI
                            } else {

                                $tgl_sekarang  = strtotime(date('Y-m-d'));
                                $selisih_telat = ($tgl_sekarang - $tgl_kembali_janji) / (60 * 60 * 24);

                                if ($selisih_telat > 0) {
                                    $jmlHariTelat = ceil($selisih_telat);
                                    $total_denda  = $jmlHariTelat * $tr->denda;
                                } else {
                                    $jmlHariTelat = 0;
                                    $total_denda  = 0;
                                }
                            }

                            // STATUS & PESAN
                            if ($jmlHariTelat > 0) {
                                $status_badge = "<span class='badge badge-danger'>Terlambat {$jmlHariTelat} Hari</span>";
                                $pesan_alert  = "Anda dikenakan denda keterlambatan.";
                            } else {
                                $status_badge = "<span class='badge badge-success'>Tidak Telat</span>";
                                $pesan_alert  = "Terima kasih telah mengembalikan tepat waktu.";
                            }


                            // ======================================
                            // 3. TOTAL PEMBAYARAN
                            // ======================================
                            $biaya_sewa_dasar = $tr->harga * $jmlHariSewa;
                            $total_bayar      = $biaya_sewa_dasar + $total_denda;
                            ?>

                            <tr>
                                <td colspan="3">
                                    <div class="alert <?= ($jmlHariTelat > 0) ? 'alert-danger' : 'alert-info' ?>">
                                        <strong>Status:</strong> <?= $status_badge ?><br>
                                        <small><?= $pesan_alert ?></small>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <th>Merk Mobil</th>
                                <td>:</td>
                                <td><?= $tr->merk ?></td>
                            </tr>

                            <tr>
                                <th>Batas Kembali</th>
                                <td>:</td>
                                <td><strong class="text-primary"><?= date('d F Y', $tgl_kembali_janji) ?></strong></td>
                            </tr>

                            <tr>
                                <th>Biaya Sewa (<?= $jmlHariSewa ?> Hari)</th>
                                <td>:</td>
                                <td>Rp <?= number_format($biaya_sewa_dasar, 0, ',', '.') ?></td>
                            </tr>

                            <?php if ($jmlHariTelat > 0) : ?>
                                <tr class="text-danger">
                                    <th>Denda Penalti</th>
                                    <td>:</td>
                                    <td>Rp <?= number_format($total_denda, 0, ',', '.') ?></td>
                                </tr>
                            <?php endif; ?>

                            <tr class="text-success">
                                <th>TOTAL PEMBAYARAN</th>
                                <td>:</td>
                                <td>
                                    <button class="btn btn-success btn-block" style="font-weight: bold;" disabled>
                                        Rp <?= number_format($total_bayar, 0, ',', '.') ?>
                                    </button>
                                    
                                    <?php if($jmlHariTelat > 0) : ?>
                                        <div class="mt-2 text-center">
                                            <small class="text-danger" style="font-style: italic;">
                                                *Sudah termasuk denda keterlambatan <?= $jmlHariTelat ?> hari.
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                    </td>
                            </tr>

                            <tr>
                                <td colspan="3" class="text-center">
                                    <a href="<?= base_url('customer/transaksi/cetak_invoice/' . $tr->id_rental) ?>" class="btn btn-secondary btn-sm mt-3">
                                        <i class="fa fa-print"></i> Cetak Invoice
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mt-5">
                <div class="card-header alert-primary">
                    <strong>Informasi Pembayaran</strong>
                </div>

                <div class="card-body">
                    <p class="text-success">Silakan transfer ke rekening berikut:</p>

                    <ul class="list-group list-group-flush">
                        <?php foreach ($payment as $pm) : ?>
                            <li class="list-group-item">
                                <strong><?= $pm->nama_payment ?></strong><br>
                                <span class="text-primary"><?= $pm->key_payment ?></span><br>
                                <small>a.n <?= $pm->atas_nama ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <?php
                    // Tombol pembayaran & denda
                    if ($tr->status_pembayaran == '0' 
                        || ($tr->status_pembayaran == '1' && $total_denda > 0)) : ?>

                        <button class="btn btn-danger btn-sm btn-block mt-3"
                                data-toggle="modal" data-target="#modalBayar">
                            <i class="fa fa-upload"></i>
                            <?= ($tr->status_pembayaran == '1')
                                ? 'Upload Bukti Denda'
                                : 'Upload Bukti Pembayaran'; ?>
                        </button>

                    <?php elseif ($tr->status_pembayaran == '1' && $total_denda == 0) : ?>

                        <button class="btn btn-warning btn-sm btn-block mt-3" disabled>
                            <i class="fa fa-clock-o"></i> Menunggu Mobil Dikembalikan
                        </button>

                    <?php elseif ($tr->status_pembayaran == '2') : ?>

                        <button class="btn btn-success btn-sm btn-block mt-3" disabled>
                            <i class="fa fa-check"></i> Pembayaran Lunas Total
                        </button>

                    <?php endif; ?>


                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="modalBayar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form method="POST" action="<?= base_url('customer/transaksi/pembayaran_aksi') ?>" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Bukti Pembayaran</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id_rental" value="<?= $tr->id_rental ?>">
                    <div class="form-group">
                        <label>Pilih File Gambar</label>
                        <input type="file" name="bukti_pembayaran" class="form-control" required>
                        <small class="text-muted">Format: JPG/PNG/JPEG. Maks 2MB.</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Kirim Bukti</button>
                </div>
            </div>
        </form>
    </div>
</div>