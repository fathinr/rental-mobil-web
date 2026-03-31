<style>
    /* Mengikuti tema bingkai kuning sebelumnya */
    .detail-container {
        margin-top: 180px;
        margin-bottom: 80px;
    }
    
    .card-detail {
        border: 2px solid #ffd000 !important;
        border-radius: 20px !important;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        background: #fff;
    }

    .img-detail-container {
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
        height: 100%;
    }

    .img-detail-container img {
        width: 100%;
        max-width: 450px;
        height: auto;
        object-fit: contain;
    }

    .detail-content {
        padding: 40px !important;
    }

    .detail-content h2 {
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 5px;
        color: #333;
    }

    .detail-price {
        font-size: 24px;
        font-weight: 800;
        color: #ffd000;
        margin-bottom: 25px;
        display: block;
    }

    /* Badge Status Modern */
    .badge-status {
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .status-tersedia { background: #e6fffa; color: #38b2ac; }
    .status-kosong { background: #fff5f5; color: #e53e3e; }

    /* Custom Table Styling */
    .table-detail { margin-top: 20px; }
    .table-detail th { 
        width: 40%; 
        border-top: none !important; 
        color: #777;
        font-weight: 600;
    }
    .table-detail td { 
        border-top: none !important; 
        font-weight: 700;
        color: #333;
    }

    /* Tombol Rental */
    .btn-rental-detail {
        background: #ffd000;
        color: #000;
        border: none;
        padding: 15px 40px;
        border-radius: 12px;
        font-weight: 800;
        width: 100%;
        transition: 0.3s;
        text-transform: uppercase;
    }
    .btn-rental-detail:hover {
        background: #000;
        color: #ffd000;
    }
    .btn-kembali {
        display: inline-block;
        margin-top: 20px;
        color: #aaa;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-kembali:hover { color: #333; }
</style>

<div class="container detail-container">
    <div class="card card-detail">
        <div class="card-body p-0">
            <?php foreach ($detail as $dt) : ?>
                <div class="row no-gutters">
                    <div class="col-md-5">
                        <div class="img-detail-container">
                            <img src="<?php echo base_url('assets/upload/' . $dt->gambar) ?>" alt="<?= $dt->merk ?>">
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="detail-content">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2><?php echo $dt->merk ?></h2>
                                <?php if($dt->status == '1'): ?>
                                    <span class="badge-status status-tersedia"><i class="fa fa-check-circle"></i> Tersedia</span>
                                <?php else: ?>
                                    <span class="badge-status status-kosong"><i class="fa fa-times-circle"></i> Disewa</span>
                                <?php endif; ?>
                            </div>
                            
                            <span class="detail-price">Rp <?php echo number_format($dt->harga, 0, ',', '.') ?> <small style="color:#aaa; font-size:14px">/ Hari</small></span>

                            <table class="table table-detail">
                                <tr>
                                    <th><i class="fa fa-barcode mr-2"></i> Nomor Plat</th>
                                    <td><?php echo $dt->no_plat ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fa fa-paint-brush mr-2"></i> Warna Mobil</th>
                                    <td><?php echo $dt->warna ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fa fa-calendar mr-2"></i> Tahun Produksi</th>
                                    <td><?php echo $dt->tahun ?></td>
                                </tr>
                                <tr>
                                    <th><i class="fa fa-gas-pump mr-2"></i> Status BBM</th>
                                    <td>Penuh (Full)</td>
                                </tr>
                            </table>

                            <div class="mt-4">
                                <?php 
                                    if($dt->status == "0"){
                                        echo "<button class='btn btn-rental-detail btn-kosong' style='background:#eee; color:#aaa; cursor:not-allowed;' disabled>Mobil Telah Dirental</button>";
                                    } else {
                                        echo anchor('customer/rental/tambah_rental/' . $dt->id_mobil, '<button class="btn btn-rental-detail">Sewa Mobil Sekarang</button>');
                                    }
                                ?>
                            </div>

                            <a href="<?= base_url('customer/data_mobil') ?>" class="btn-kembali">
                                <i class="fa fa-arrow-left"></i> Kembali ke Katalog
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>