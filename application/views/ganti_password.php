<body>
  <div class="auth-card security-variant" id="card">
    
    <div class="form-side">
      <div id="icon-shield" style="text-align: center; margin-bottom: 10px;">
        <i class="fas fa-shield-alt" style="font-size: 55px; color: #ffd000; filter: drop-shadow(0 0 15px rgba(255,208,0,0.3));"></i>
      </div>

      <h3 style="font-weight: 800; color: #fff; margin: 0; letter-spacing: 0.5px; text-align: center;">SECURE RESET</h3>
      <p style="color: #666; font-size: 12px; margin-bottom: 25px; text-align: center;">Perbarui kunci akses akun CARDOOR Anda</p>

      <div class="mb-3">
        <?php echo $this->session->flashdata('pesan') ?>
      </div>

      <form method="POST" action="<?php echo base_url('auth/ganti_password_aksi') ?>">
        
        <div class="form-group mb-4">
          <label style="color:#ffd000; font-size:10px; font-weight:700; letter-spacing:1.5px; margin-bottom:8px; display:block; opacity: 0.8;">PASSWORD BARU</label>
          <input type="password" name="pass_baru" class="form-control" placeholder="••••••••" autofocus>
          <?php echo form_error('pass_baru','<div class="text-danger small mt-1" style="font-size:10px;">','</div>') ?>
        </div>

        <div class="form-group mb-4">
          <label style="color:#ffd000; font-size:10px; font-weight:700; letter-spacing:1.5px; margin-bottom:8px; display:block; opacity: 0.8;">KONFIRMASI PASSWORD</label>
          <input type="password" name="ulang_pass" class="form-control" placeholder="••••••••">
          <?php echo form_error('ulang_pass','<div class="text-danger small mt-1" style="font-size:10px;">','</div>') ?>
        </div>

        <button type="submit" class="btn-main w-100">Simpan Perubahan</button>
      </form>

      <p style="margin-top: 30px; text-align: center;">
        <a href="<?php echo base_url('auth') ?>" style="color: #444; font-size: 10px; text-decoration: none; font-weight: 800; letter-spacing: 1px;">
          <i class="fas fa-arrow-left" style="font-size: 9px;"></i> KEMBALI KE LOGIN
        </a>
      </p>
    </div>

  </div>

  <script>
    const card = document.getElementById('card');
    const shield = document.getElementById('icon-shield');

    // Mouse Tilt Effect
    document.addEventListener('mousemove', (e) => {
      let x = (window.innerWidth / 2 - e.pageX) / 45;
      let y = (window.innerHeight / 2 - e.pageY) / 45;
      card.style.transform = `rotateX(${-y}deg) rotateY(${x}deg)`;
    });

    // Floating Shield Animation
    let angleShield = 0;
    function animateShield() {
      angleShield += 0.05;
      shield.style.transform = `translateY(${Math.sin(angleShield) * 8}px)`;
      requestAnimationFrame(animateShield);
    }
    
    // Aktifkan animasi shield
    setTimeout(animateShield, 1000);
  </script>
</body>
</html>