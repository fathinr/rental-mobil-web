<style>
    /* Styling Halaman Transaksi */
    .transaction-container {
        margin-top: 150px;
        margin-bottom: 80px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
        border: none;
    }

    .transaction-header {
        background: #333;
        color: #fff;
        padding: 25px 25px 15px 25px; 
        font-weight: 700;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        gap: 10px;
        /* GARIS PEMBATAS KUNING */
        border-bottom: 4px solid #ffd000; 
    }

    .transaction-header i {
        color: #ffd000;
    }

    .flash-container {
        background: #333; 
        padding: 0 25px 10px 25px;
        border-bottom: 4px solid #ffd000;
    }

    .table-custom {
        margin-bottom: 0;
    }

    .table-custom thead {
        background-color: #333; 
    }

    .table-custom th {
        border: none !important;
        color: #ffd000 !important;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
        padding: 15px !important;
        vertical-align: middle;
    }

    .table-custom td {
        padding: 18px 15px !important;
        vertical-align: middle;
        color: #333;
        font-size: 14px;
        border-color: #f1f1f1 !important;
    }

    .btn-action {
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 22px; 
        transition: 0.3s;
        text-transform: uppercase;
        font-size: 11px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-pay {
        background-color: #ffd000;
        color: #333;
        /* MEMBERIKAN JARAK KE KANAN AGAR TIDAK MENEMPEL DENGAN TOMBOL BATAL */
        margin-right: 15px; 
    }

    .btn-pay:hover {
        background-color: #e6bc00;
        color: #000;
    }

    .btn-cancel {
        background-color: #ff4d4d;
        color: #fff;
    }

    .btn-cancel:hover {
        background-color: #cc0000;
        color: #fff;
    }

    .badge-finished {
        background-color: #f4f7f6;
        color: #28a745;
        padding: 8px 15px;
        border-radius: 8px;
        font-weight: 700;
        display: inline-block;
    }

    @media (max-width: 768px) {
        .transaction-container {
            width: 95% !important;
            margin-top: 100px;
        }
        .btn-pay {
            margin-right: 5px; /* Jarak lebih kecil di HP agar muat */
        }
    }
</style>

<div class="container">
    <div class="card transaction-container mx-auto" style="width: 92%">
        
        <div class="transaction-header">
            <i class="fa fa-exchange"></i> Data Transaksi Anda
        </div>

        <?php if($this->session->flashdata('pesan')): ?>
        <div class="flash-container">
            <?php echo $this->session->flashdata('pesan') ?>
        </div>
        <?php endif; ?>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Merk Mobil</th>
                            <th class="text-center">No. Plat</th>
                            <th>Harga Sewa</th>
                            <th class="text-center">Status / Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($transaksi as $tr) : ?>
                            <tr>
                                <td class="text-center" width="5%"><?php echo $no++ ?></td>
                                <td>
                                    <div style="font-weight: 700;"><?php echo $tr->merk ?></div>
                                    <small class="text-muted">Customer: <?php echo $tr->nama ?></small>
                                </td> 
                                <td class="text-center">
                                    <span class="badge badge-dark" style="background: #333; padding: 6px 12px;"><?php echo $tr->no_plat ?></span>
                                </td>
                                <td style="font-weight: 700; color: #333;">
                                    Rp. <?php echo number_format($tr->harga,0,',','.')?>
                                </td>
                                <td class="text-center">
                                    <?php if($tr->status_rental == "Selesai") { ?>
                                        <span class="badge-finished">
                                            <i class="fa fa-check-circle"></i> Rental Selesai
                                        </span>
                                    <?php } else { ?>
                                        <div class="d-flex justify-content-center">
                                            <a href="<?php echo base_url('customer/transaksi/pembayaran/' . $tr->id_rental) ?>" class="btn btn-action btn-pay">
                                                <i class="fa fa-money"></i> Pembayaran
                                            </a>
                                            <a onclick="return confirm('Anda yakin membatalkan transaksi ini?')" 
                                               href="<?php echo base_url('customer/transaksi/batal_transaksi/' . $tr->id_rental) ?>" 
                                               class="btn btn-action btn-cancel">
                                                <i class="fa fa-times"></i> Batal
                                            </a>
                                        </div>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>    
        </div>
    </div>
</div>