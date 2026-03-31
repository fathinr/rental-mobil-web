<div class="main-content" style="background: #0a0a0a; min-height: 100vh;">
    <section class="section">
        <div class="section-header" style="background: transparent; border: none; box-shadow: none;">
            <h1 style="color: #fff; font-weight: 800; font-size: 24px;">LAPORAN TRANSAKSI</h1>
        </div>
    </section>

    <style>
        /* Tipografi & Kontras Utama */
        .text-gold { color: #ffd000 !important; }
        .text-white-bold { color: #ffffff !important; font-weight: 700; }
        .text-muted-custom { color: #888 !important; font-size: 11px; }

        /* Filter Card */
        .filter-glass {
            background: #151515 !important;
            border: 1px solid #252525 !important;
            border-radius: 15px !important;
            padding: 25px !important;
            margin-bottom: 30px;
        }

        /* Tabel Modern dengan Bingkai */
        .table-container-bordered {
            background: #111;
            border-radius: 12px;
            border: 1px solid #333; /* Bingkai luar tabel */
            padding: 10px;
        }

        .table-modern {
            width: 100%;
            border-collapse: separate !important;
            border-spacing: 0 8px !important;
        }

        .table-modern thead th {
            color: #ffd000 !important;
            text-transform: uppercase;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            padding: 15px 20px !important;
            border-bottom: 1px solid #333 !important;
        }

        .table-modern tbody tr {
            background: #1a1a1a !important;
            transition: 0.3s ease;
        }

        /* Border per baris agar terlihat seperti bingkai */
        .table-modern td {
            padding: 20px !important;
            border-top: 1px solid #252525 !important;
            border-bottom: 1px solid #252525 !important;
            vertical-align: middle !important;
            color: #bbb;
        }

        .table-modern td:first-child { border-left: 1px solid #252525 !important; border-radius: 8px 0 0 8px; }
        .table-modern td:last-child { border-right: 1px solid #252525 !important; border-radius: 0 8px 8px 0; }

        /* Button Print - Warna Kuning (Match dengan Tema) */
        .btn-print-custom {
            background: #ffd000 !important;
            color: #000 !important;
            font-weight: bold;
            border-radius: 6px;
            border: none;
            padding: 8px 20px;
            transition: 0.3s;
        }
        .btn-print-custom:hover {
            background: #fff !important;
            box-shadow: 0 0 15px rgba(255, 208, 0, 0.4);
        }

        .input-dark {
            background: #202020 !important;
            border: 1px solid #333 !important;
            color: #fff !important;
            border-radius: 8px;
            height: 45px;
        }
    </style>

    <div class="filter-glass shadow-lg">
        <form method="POST" action="<?= base_url('admin/laporan') ?>">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label class="text-muted-custom mb-2">DARI TANGGAL</label>
                    <input type="date" name="dari" class="form-control input-dark" value="<?= set_value('dari') ?>">
                </div>
                <div class="col-md-4">
                    <label class="text-muted-custom mb-2">SAMPAI TANGGAL</label>
                    <input type="date" name="sampai" class="form-control input-dark" value="<?= set_value('sampai') ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-warning btn-block font-weight-bold" style="height: 45px; background: #ffd000; color:#000;">
                        <i class="fas fa-filter mr-2"></i> TAMPILKAN DATA
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4 px-2">
        <a href="<?= base_url('admin/laporan/print_laporan/?dari='.set_value('dari').'&sampai='.set_value('sampai')) ?>" target="_blank" class="btn-print-custom">
            <i class="fas fa-print mr-1"></i> CETAK PDF
        </a>
        <div class="text-right">
            <span class="text-muted-custom">TOTAL PENDAPATAN</span>
            <h2 class="text-gold font-weight-bold mb-0">
                Rp<?php 
                    $grand_total = 0;
                    foreach($laporan as $tr) { $grand_total += ((float)$tr->harga + (float)$tr->total_denda); }
                    echo number_format($grand_total, 0, ',', '.');
                ?>
            </h2>
        </div>
    </div>

    <div class="table-container-bordered shadow-lg">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Customer</th>
                        <th class="text-center">Jadwal Pinjam</th>
                        <th class="text-right">Rincian Biaya</th>
                        <th class="text-center">Pengembalian</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($laporan as $tr): 
                        $val_harga = (float)$tr->harga;
                        $val_denda = (float)$tr->total_denda;
                        $subtotal  = $val_harga + $val_denda; 
                    ?>
                    <tr>
                        <td class="text-center font-weight-bold" style="color: #444;"><?= $no++ ?></td>
                        <td>
                            <div class="text-white-bold"><?= $tr->nama ?></div>
                            <div class="text-muted-custom">Unit: <?= $tr->merk ?></div> </td>
                        <td class="text-center">
                            <div style="font-size: 13px; color: #eee;"><?= date('d M Y', strtotime($tr->tanggal_rental)) ?></div>
                            <div class="text-muted-custom">s/d <?= date('d M Y', strtotime($tr->tanggal_kembali)) ?></div>
                        </td>
                        <td class="text-right">
                            <div style="font-size: 12px; color: #bbb;">Sewa: Rp<?= number_format($val_harga, 0, ',', '.') ?></div>
                            <div style="font-size: 11px; color: #ff4d4d;">Denda: Rp<?= number_format($val_denda, 0, ',', '.') ?></div>
                        </td>
                        <td class="text-center">
                            <?php if($tr->tanggal_pengembalian == "0000-00-00" || empty($tr->tanggal_pengembalian)): ?>
                                <span style="color: #ff4d4d; font-size: 10px; font-weight: 800; border: 1px dashed #ff4d4d; padding: 2px 8px; border-radius: 4px;">BELUM DIKEMBALIKAN</span>
                            <?php else: ?>
                                <span class="text-white" style="font-size: 13px;"><?= date('d M Y', strtotime($tr->tanggal_pengembalian)) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if($tr->status_rental == "Selesai"): ?>
                                <span style="background: rgba(40, 167, 69, 0.1); color: #28a745; border: 1px solid #28a745; padding: 4px 10px; border-radius: 4px; font-size: 9px; font-weight: 800;">SELESAI</span>
                            <?php else: ?>
                                <span style="background: rgba(255, 208, 0, 0.1); color: #ffd000; border: 1px solid #ffd000; padding: 4px 10px; border-radius: 4px; font-size: 9px; font-weight: 800;">PROSES</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-right" style="color: #ffd000; font-weight: 800; font-size: 15px;">
                            Rp<?= number_format($subtotal, 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>