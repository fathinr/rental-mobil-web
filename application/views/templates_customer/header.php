<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon" />

    <title>Cardoor - Marketplace Rental Mobil Se-Dunia</title>

    <style>
        /* --- 1. INDIKATOR MENU AKTIF --- */
        #header-area .mainmenu ul li.active > a {
            color: #ffd000 !important; /* Teks jadi kuning saat aktif */
        }

        #header-area .mainmenu ul li.active > a::after {
            content: '';
            display: block;
            width: 100%;
            height: 2px;
            background: #ffd000;
            margin-top: 5px;
            transition: width 0.3s;
        }

        /* --- 2. PENGATURAN POSISI DROPDOWN --- */
        #header-area .mainmenu ul li.dropdown-akun {
            margin-left: 50px !important;
            position: relative;
        }

        /* --- 3. ANIMASI DROPDOWN (KOLOM VERTIKAL) --- */
        #header-area .mainmenu ul li ul.sub-menu-akun {
            width: 250px !important;
            background-color: #1a1a1a !important;
            border-radius: 8px !important;
            padding: 0 !important;
            border: 1px solid #333 !important;
            box-shadow: 0px 15px 30px rgba(0,0,0,0.6) !important;
            margin-top: 15px !important; 
            right: 0 !important;
            left: auto !important;
            overflow: hidden !important;
            
            /* Logic Animasi Slide & Fade */
            display: block !important;
            visibility: hidden;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            pointer-events: none;
        }

        #header-area .mainmenu ul li:hover > ul.sub-menu-akun {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        /* --- 4. STYLING ISI DROPDOWN --- */
        #header-area .sub-menu-akun .user-name-display {
            background-color: #000000 !important;
            color: #ffd000 !important;
            font-weight: 800 !important;
            padding: 15px 20px !important;
            border-bottom: 1px solid #222 !important;
            display: flex !important;
            align-items: center !important;
            pointer-events: none;
        }

        #header-area .sub-menu-akun li a.menu-item {
            color: #ffffff !important; 
            background-color: transparent !important;
            padding: 12px 20px !important;
            display: flex !important;
            align-items: center !important;
            font-weight: 600 !important;
            text-transform: none !important;
            transition: 0.3s ease-in-out !important;
        }

        /* Efek Hover: Baris bergeser sedikit ke kanan */
        #header-area .sub-menu-akun li a.menu-item:hover {
            background-color: #ffd000 !important;
            color: #000000 !important;
            padding-left: 30px !important; 
        }

        #header-area .sub-menu-akun li a i {
            color: #ffd000 !important;
            margin-right: 12px !important;
            width: 20px !important;
            transition: 0.3s;
        }

        #header-area .sub-menu-akun li a.menu-item:hover i {
            color: #000000 !important;
            transform: scale(1.2);
        }
        /* --- 5. FIX NAVBAR KONSISTEN HITAM --- */
        #header-area {
            background-color: #000000 !important; /* Memaksa background jadi hitam */
            position: fixed;
            width: 100%;
            z-index: 999;
        }

        #header-bottom {
            background-color: #000000 !important; /* Memastikan bagian bawah header juga hitam */
            padding: 10px 0; /* Memberikan sedikit ruang agar lebih rapi */
        }

        /* Menghilangkan transparansi saat di halaman beranda */
        .vegas-container #header-area {
            background-color: #000000 !important;
        }
    </style>

    <link href="<?php echo base_url() ?>/assets/assets_shop/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/plugins/vegas.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/plugins/slicknav.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/plugins/magnific-popup.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/plugins/owl.carousel.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/plugins/gijgo.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/font-awesome.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/reset.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/style.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>/assets/assets_shop/css/responsive.css" rel="stylesheet">

</head>

<body class="loader-active">
    <?php echo $this->session->flashdata('pesan') ?>
    
    <div class="preloader">
        <div class="preloader-spinner">
            <div class="loader-content">
                <img src="<?php echo base_url() ?>assets/assets_shop/img/preloader.gif" alt="JSOFT">
            </div>
        </div>
    </div>

    <header id="header-area" class="fixed-top">
        <div id="header-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <a href="javascript:void(0)" class="logo" style="cursor: default;">
                            <img src="<?php echo base_url() ?>assets/assets_shop/img/logo.png" alt="JSOFT">
                        </a>
                    </div>

                    <div class="col-lg-8 d-none d-xl-block">
                        <nav class="mainmenu alignright">
                            <ul>
                                <li class="<?php echo $this->uri->segment(2) == 'dashboard' ? 'active' : ''; ?>">
                                    <a href="<?php echo base_url('customer/dashboard') ?>">Beranda</a>
                                </li>

                                <li class="<?php echo $this->uri->segment(2) == 'data_mobil' ? 'active' : ''; ?>">
                                    <a href="<?php echo base_url('customer/data_mobil') ?>">Mobil</a>
                                </li>

                                <?php if ($this->session->userdata('nama')) { ?>
                                    
                                    <li class="<?php echo $this->uri->segment(2) == 'transaksi' ? 'active' : ''; ?>">
                                        <a href="<?php echo base_url('customer/transaksi') ?>">Transaksi</a>
                                    </li>

                                    <li class="dropdown-akun">
                                        <a href="javascript:void(0)">
                                            <i class="fa fa-user-circle"></i> Akun Saya <i class="fa fa-angle-down"></i>
                                        </a>
                                        <ul class="sub-menu-akun">
                                            <li>
                                                <a class="user-name-display">
                                                    <i class="fa fa-id-badge"></i> Halo, <?php echo $this->session->userdata('nama'); ?>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?php echo base_url('auth/ganti_password') ?>" class="menu-item">
                                                    <i class="fa fa-key"></i> Ganti Password
                                                </a>
                                            </li>
                                            <li>
                                                <a href="<?php echo base_url('auth/logout') ?>" class="menu-item text-danger">
                                                    <i class="fa fa-sign-out"></i> Logout
                                                </a>
                                            </li>
                                        </ul>
                                    </li>

                                <?php } else { ?>
                                    <li class="<?php echo $this->uri->segment(1) == 'register' ? 'active' : ''; ?>">
                                        <a href="<?php echo base_url('register') ?>">Register</a>
                                    </li>
                                    <li class="<?php echo $this->uri->segment(1) == 'auth' ? 'active' : ''; ?>">
                                        <a href="<?php echo base_url('auth') ?>">Login</a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>