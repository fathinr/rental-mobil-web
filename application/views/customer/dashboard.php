<style>
    /* =========================================
       1. HERO SECTION (GLASSMORPHISM) - ASLI
    ============================================ */
    #slideslow-bg {
        background-image: linear-gradient(180deg, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.4) 50%, rgba(0, 0, 0, 0.8) 100%), 
                          url('<?php echo base_url() ?>assets/assets_shop/img/slider-img/slider-img-2.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .slideshowcontent {
        padding: 50px;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: inline-block;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        animation: fadeInUpHero 1.2s ease-out;
    }

    .slideshowcontent h1 {
        font-size: 72px !important;
        font-weight: 900 !important;
        color: #ffffff !important;
        text-transform: uppercase;
        line-height: 1.1;
    }

    .btn-hero {
        background: #ffd000;
        color: #000 !important;
        padding: 18px 45px;
        border-radius: 12px;
        font-weight: 800;
        text-transform: uppercase;
        transition: all 0.4s ease;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }

    /* =========================================
       2. PARTNER AREA (MEDIUM GREY) - ASLI
    ============================================ */
    #partner-area {
        padding: 50px 0;
        background-color: #e0e0e0;
        border-top: 1px solid #d0d0d0;
        border-bottom: 1px solid #d0d0d0;
    }

    .partner-content-wrap {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .single-partner-card {
        background: #f5f5f5;
        padding: 12px 25px;
        border-radius: 8px;
        border-left: 4px solid #ffd000; 
        box-shadow: 2px 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        min-width: 180px;
    }

    .single-partner-card:hover {
        background: #333;
        transform: translateY(-5px);
        border-left: 4px solid #ffffff;
    }

    .partner-name {
        font-weight: 700;
        color: #444; 
        text-transform: uppercase;
        margin: 0;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .single-partner-card:hover .partner-name {
        color: #ffd000;
    }

    .partner-title {
        letter-spacing: 4px; 
        font-weight: 800; 
        color: #555; 
        margin-bottom: 30px;
        font-size: 14px;
    }

    /* =========================================
       3. FUN FACT (1 BARIS & CENTER) - ASLI
    ============================================ */
    #funfact-area {
        background-image: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), 
                          url('<?php echo base_url() ?>assets/assets_shop/img/funfact-bg.jpg');
        background-size: cover;
        background-attachment: fixed;
        padding: 100px 0;
    }

    .funfact-row-custom {
        display: flex;
        flex-direction: row;
        justify-content: center;
        align-items: center;
        flex-wrap: nowrap;
        gap: 25px;
        width: 100%;
    }

    .single-funfact {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 40px 20px;
        text-align: center;
        transition: all 0.4s ease;
        min-width: 280px;
    }

    .single-funfact:hover {
        transform: translateY(-10px);
        border-color: #ffd000;
        background: rgba(255, 255, 255, 0.08);
    }

    .funfact-icon {
        width: 75px;
        height: 75px;
        line-height: 75px;
        background: #ffd000;
        color: #000;
        font-size: 32px;
        border-radius: 50%;
        margin: 0 auto 20px;
        box-shadow: 0 10px 20px rgba(255, 208, 0, 0.3);
    }

    .funfact-content p {
        font-size: 45px !important;
        font-weight: 800 !important;
        color: #fff !important;
        margin: 0;
    }

    .funfact-content h4 {
        color: #ffd000;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    /* =========================================
       4. CHOOSE CAR SECTION - UPDATED (GRID READY)
    ============================================ */
    #choose-car {
        background-color: #ffffff;
        padding: 100px 0;
    }

    .home2-car-filter {
        display: flex;
        flex-direction: column;
        gap: 10px;
        background: #f8f9fa;
        padding: 20px;
        border-radius: 15px;
        border: 1px solid #eee;
    }

    .home2-car-filter a {
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        color: #555;
        transition: all 0.3s ease;
        text-decoration: none;
        border: 1px solid transparent;
    }

    .home2-car-filter a.active, 
    .home2-car-filter a:hover {
        background: #ffd000;
        color: #000;
        box-shadow: 0 5px 15px rgba(255, 208, 0, 0.3);
    }

    .single-popular-car {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        border: 2px solid #ffd000; /* Dipertegas agar premium */
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        margin-bottom: 30px;
        transition: all 0.4s ease;
    }

    .single-popular-car:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .p-car-thumbnails img {
        width: 100%;
        height: 200px;
        object-fit: contain;
        padding: 20px;
        transition: transform 0.5s ease;
    }

    .p-car-content {
        padding: 25px;
        background: #fff;
    }

    .p-car-content h3 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .p-car-content .price {
        font-size: 18px;
        color: #ffd000;
        background: #000;
        padding: 5px 15px;
        border-radius: 50px;
        display: inline-block;
        margin-bottom: 15px;
    }

    /* GRID SISTEM UNTUK BARIS DAN KOLOM FITUR */
    .car-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr; /* 2 Kolom menyamping */
        gap: 10px;
        margin: 15px 0;
        padding-top: 15px;
        border-top: 1px solid #f5f5f5;
    }

    .info-item {
        background: #f9f9f9;
        border: 1px solid #eee;
        padding: 8px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #666;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-transform: uppercase;
    }

    .info-item i { color: #ffd000; font-size: 14px; }

    /* TOMBOL AKSI */
    .car-btn-group {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-main {
        flex: 1;
        padding: 12px;
        border-radius: 10px;
        font-weight: 800;
        text-align: center;
        font-size: 12px;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-rent { background: #ffd000; color: #000; }
    .btn-rent:hover { background: #000; color: #ffd000; }
    .btn-info { background: #f1f1f1; color: #555; }

    /* =========================================
       5. FOOTER AREA - ASLI
    ============================================ */
    #footer-area {
        background-color: #1a1a1a;
        color: #fff;
    }

    .footer-widget-area {
        padding: 80px 0;
        border-top: 2px solid #ffd000;
    }

    .single-footer-widget h2 {
        font-size: 22px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 30px;
        color: #ffd000;
        position: relative;
        padding-bottom: 10px;
    }

    .get-touch li i {
        width: 35px;
        height: 35px;
        line-height: 35px;
        background: rgba(255, 208, 0, 0.1);
        color: #ffd000;
        text-align: center;
        border-radius: 50%;
        font-size: 16px;
    }

    /* Responsif Mobile */
    @media (max-width: 991px) {
        .funfact-row-custom { flex-wrap: wrap; }
        .slideshowcontent h1 { font-size: 40px !important; }
    }
</style>

<section id="slideslow-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="slideshowcontent" style="margin-top: 150px; margin-bottom: 50px;">
                    <h1 style="letter-spacing: 2px; margin-bottom: 15px;">SELAMAT DATANG!</h1>
                    
                    <p style="font-size: 18px; letter-spacing: 1px; margin-bottom: 5px; color: #ffffff;">
                        RENTAL MOBIL TERBAIK SE-DUNIA
                    </p>
                    
                    <p style="margin-bottom: 40px;">
                        <span style="color: #ffd000; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                            Harga Bersahabat, Kualitas Paling Mantap
                        </span>
                    </p>
                    
                    <a href="<?php echo base_url('customer/data_mobil') ?>" class="btn-hero" style="display: inline-flex; align-items: center; justify-content: center; min-width: 260px; padding: 18px 30px;">
                        <i class="fa fa-car" style="font-size: 20px;"></i> BOOKING SEKARANG
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="partner-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <p class="partner-title">PARTNER RENTAL KAMI</p>
                <div class="partner-content-wrap">
                    <?php foreach ($rental as $rt) : ?>
                        <div class="single-partner-card">
                            <h5 class="partner-name">
                                <i class="fa fa-car"></i> <?php echo $rt->nama_rental ?>
                            </h5>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="funfact-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="funfact-row-custom">
                    <div class="single-funfact">
                        <div class="funfact-icon"><i class="fa fa-smile-o"></i></div>
                        <div class="funfact-content">
                            <p><?php echo $total_customer ?>+</p>
                            <h4>Happy Customer</h4>
                        </div>
                    </div>
                    <div class="single-funfact">
                        <div class="funfact-icon"><i class="fa fa-car"></i></div>
                        <div class="funfact-content">
                            <p><?php echo $total_mobil ?>+</p>
                            <h4>Mobil Tersedia</h4>
                        </div>
                    </div>
                    <div class="single-funfact">
                        <div class="funfact-icon"><i class="fa fa-university"></i></div>
                        <div class="funfact-content">
                            <p><?php echo $total_rental ?>+</p>
                            <h4>Penyedia Rental</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <section id="choose-car" class="section-padding">
    <div class="container">
        <div class="row">
    <div class="col-lg-12 text-center">
        <div class="section-title" style="margin-bottom: 50px;">
            <h2 style="font-weight: 900; text-transform: uppercase; letter-spacing: 2px;">Pilih Mobil Anda</h2>
            <div style="width: 60px; height: 3px; background: #ffd000; margin: 15px auto;"></div>
            <p style="color: #888;">Armada terbaik dengan kondisi prima siap menemani perjalanan Anda.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3">
        <div class="home2-car-filter">
            <h6 style="font-weight: 800; margin-bottom: 15px; color: #333;">KATEGORI</h6>
            <a href="#" data-filter="*" class="active">Semua Mobil</a>
            <?php foreach ($type as $tp) : ?>
                <a href="#" data-filter=".<?php echo $tp->kode_type ?>"><?php echo $tp->nama_type ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="row popular-car-gird">
            <?php foreach ($mobil as $mb) : ?>
                <div class="col-lg-6 col-md-6 <?php echo $mb->kode_type ?>">
                    <div class="single-popular-car">
                        <div class="p-car-thumbnails">
                            <a href="<?php echo base_url('customer/data_mobil/detail_mobil/'.$mb->id_mobil) ?>">
                                <img src="<?php echo base_url('assets/upload/'.$mb->gambar) ?>" alt="<?php echo $mb->merk ?>">
                            </a>
                        </div>

                        <div class="p-car-content">
                            <h3><?php echo $mb->merk ?></h3>
                            <span class="price">Rp <?php echo number_format($mb->harga,0,',','.') ?> <small>/ Hari</small></span>
                            
                            <div class="car-info-grid">
                                <div class="info-item"><i class="fa <?= $mb->ac == '1' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i> AC</div>
                                <div class="info-item"><i class="fa <?= $mb->supir == '1' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i> Supir</div>
                                <div class="info-item"><i class="fa <?= $mb->mp3_player == '1' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i> Audio</div>
                                <div class="info-item"><i class="fa <?= $mb->central_lock == '1' ? 'fa-check-circle' : 'fa-times-circle' ?>"></i> Lock</div>
                            </div>

                            <div class="car-btn-group">
                                <?php if($mb->status == "1"): ?>
                                    <a href="<?= base_url('customer/rental/tambah_rental/'.$mb->id_mobil) ?>" class="btn-main btn-rent">RENTAL</a>
                                <?php else: ?>
                                    <button class="btn-main" style="background:#eee; color:#aaa; cursor:not-allowed;" disabled>KOSONG</button>
                                <?php endif; ?>

                                <a href="<?= base_url('customer/data_mobil/detail_mobil/'.$mb->id_mobil) ?>" class="btn-main btn-info">DETAIL</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div> </div> </section>