<body>
  <div class="auth-card register-variant" id="card">
    
    <div class="form-side">
      <h3 style="font-weight: 800; color: #fff; margin-bottom: 5px; letter-spacing: -0.5px;">REGISTER</h3>
      <p style="color: #666; font-size: 12px; margin-bottom: 25px;">Lengkapi data diri untuk bergabung dengan CARDOOR</p>

      <form method="POST" action="<?php echo base_url('register') ?>">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label style="color:#ffd000; font-size:9px; font-weight:700; margin-bottom:6px; display:block;">NAMA LENGKAP</label>
            <input type="text" name="nama" class="form-control" placeholder="Nama Anda" autofocus>
          </div>
          <div class="col-md-6 mb-3">
            <label style="color:#ffd000; font-size:9px; font-weight:700; margin-bottom:6px; display:block;">USERNAME</label>
            <input type="text" name="username" class="form-control" placeholder="Username">
          </div>
        </div>

        <div class="form-group mb-3">
          <label style="color:#ffd000; font-size:9px; font-weight:700; margin-bottom:6px; display:block;">ALAMAT TEMPAT TINGGAL</label>
          <input type="text" name="alamat" class="form-control" placeholder="Alamat Lengkap">
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label style="color:#ffd000; font-size:9px; font-weight:700; margin-bottom:6px; display:block;">JENIS KELAMIN</label>
            <select name="gender" class="form-control">
              <option value="">-- Pilih --</option>
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label style="color:#ffd000; font-size:9px; font-weight:700; margin-bottom:6px; display:block;">NO. TELEPON</label>
            <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-4">
            <label style="color:#ffd000; font-size:9px; font-weight:700; margin-bottom:6px; display:block;">NOMOR KTP</label>
            <input type="text" name="no_ktp" class="form-control" placeholder="NIK KTP">
          </div>
          <div class="col-md-6 mb-4">
            <label style="color:#ffd000; font-size:9px; font-weight:700; margin-bottom:6px; display:block;">SECURE PASSWORD</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••">
          </div>
        </div>

        <button type="submit" class="btn-main w-100">Daftar Sekarang</button>
      </form>

      <p style="color: #444; font-size: 11px; margin-top: 20px; text-align: center;">
        SUDAH PUNYA AKUN? <a href="<?php echo base_url('auth') ?>" style="color: #ffd000; text-decoration: none; font-weight: 700;">MASUK SEKARANG</a>
      </p>
    </div>

    <div class="visual-side">
      <div id="icon-container-reg">
         <i class="fas fa-user-plus" style="font-size: 70px; filter: drop-shadow(0 0 10px rgba(255,208,0,0.3));"></i>
      </div>
      <h1 class="brand-name">JOIN US</h1>
      <div style="width: 30px; height: 2px; background: #ffd000; margin: 15px 0;"></div>
      <p style="font-size: 11px; font-weight: 600; line-height: 1.6; max-width: 180px;">MEMBER PORTAL CARDOOR.</p>
    </div>

  </div>

  <script>
    const card = document.getElementById('card');
    const iconReg = document.getElementById('icon-container-reg');
    document.addEventListener('mousemove', (e) => {
      let x = (window.innerWidth / 2 - e.pageX) / 60;
      let y = (window.innerHeight / 2 - e.pageY) / 60;
      card.style.transform = `rotateX(${-y}deg) rotateY(${x}deg)`;
    });
    let angleReg = 0;
    function animateReg() {
      angleReg += 0.04;
      iconReg.style.transform = `translateY(${Math.sin(angleReg) * 10}px)`;
      requestAnimationFrame(animateReg);
    }
    setTimeout(animateReg, 1000);
  </script>
</body>