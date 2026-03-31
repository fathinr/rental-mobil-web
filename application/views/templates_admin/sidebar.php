<body class="dark-neon">
  <div id="app">
    <div class="main-wrapper">
      <div class="navbar-bg"></div>

      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg main-navbar">

  <div class="form-inline mr-auto">

    <ul class="navbar-nav mr-3">
      <li>
        <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg">
          <i class="fas fa-bars"></i>
        </a>
      </li>
    </ul>

    <div class="search-element">
      <form action="<?= base_url('admin/dashboard/search') ?>" method="get" class="d-flex" style="width: 300px;">
        <div class="input-group flex-nowrap">
          <input name="keyword" type="search" class="form-control"
            placeholder="Cari data mobil/pelanggan..." aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-primary" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>
    </div>

  </div>

  <ul class="navbar-nav ml-auto">
    <li class="dropdown">
      <a href="#" class="nav-link nav-link-user">
        <div class="d-sm-none d-lg-inline-block">
          Welcome,
          <span style="color:#ffd000;font-weight:bold;">
            <?= $this->session->userdata('nama') ?>
          </span>
        </div>
      </a>
    </li>
  </ul>

</nav>
      <!-- Sidebar -->
      <div class="main-sidebar">
  <aside id="sidebar-wrapper">
    <div class="sidebar-brand">
      <a href="<?= base_url('admin/dashboard') ?>">APP RENTAL MOBIL</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <a href="<?= base_url('admin/dashboard') ?>">RMS</a>
    </div>

    <ul class="sidebar-menu">
      <li class="menu-header">Dashboard</li>
      <li class="<?= $this->uri->segment(2) == 'dashboard' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">
          <i class="fas fa-tachometer-alt"></i> <span>Beranda Utama</span>
        </a>
      </li>

      <li class="menu-header">Data Master</li>
      <li class="<?= $this->uri->segment(2) == 'data_type' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('admin/data_type') ?>">
          <i class="fas fa-grip-horizontal"></i> <span>Kategori Tipe</span>
        </a>
      </li>
      <li class="<?= $this->uri->segment(2) == 'data_mobil' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('admin/data_mobil') ?>">
          <i class="fas fa-car"></i> <span>Daftar Mobil</span>
        </a>
      </li>
      <li class="<?= $this->uri->segment(2) == 'data_customer' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('admin/data_customer') ?>">
          <i class="fas fa-users"></i> <span>Data Pelanggan</span>
        </a>
      </li>

      <li class="menu-header">Laporan</li>
      <li class="<?= $this->uri->segment(2) == 'transaksi' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('admin/transaksi') ?>">
          <i class="fas fa-random"></i> <span>Transaksi Sewa</span>
        </a>
      </li>
      <li class="<?= $this->uri->segment(2) == 'laporan' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('admin/laporan') ?>">
          <i class="fas fa-clipboard-list"></i> <span>Laporan Bulanan</span>
        </a>
      </li>

      <li class="menu-header">Sistem</li>
      <li class="<?= $this->uri->segment(2) == 'ganti_password' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('auth/ganti_password') ?>">
          <i class="fas fa-lock"></i> <span>Ganti Password</span>
        </a>
      </li>
      <li>
        <a class="nav-link" href="<?= base_url('auth/logout') ?>">
          <i class="fas fa-sign-out-alt"></i> <span>Logout Aplikasi</span>
        </a>
      </li>
    </ul>
  </aside>
</div>