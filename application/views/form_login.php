<body>
  <div class="auth-card" id="card">
    
    <div class="form-side">
      <h3 style="font-weight: 800; color: #fff; margin-bottom: 5px; letter-spacing: -0.5px;">SIGN IN</h3>
      <p style="color: #666; font-size: 13px; margin-bottom: 30px;">Akses portal eksklusif CARDOOR</p>

      <div class="mb-3"><?php echo $this->session->flashdata('pesan') ?></div>

      <form method="POST" action="<?php echo base_url('auth') ?>">
        <div class="form-group mb-3">
          <label style="color:#ffd000; font-size:10px; font-weight:700; letter-spacing:1.5px; margin-bottom:8px; display:block; opacity: 0.8;">USERNAME</label>
          <input type="text" class="form-control" name="username" placeholder="Username" autofocus>
        </div>
        <div class="form-group mb-4">
          <label style="color:#ffd000; font-size:10px; font-weight:700; letter-spacing:1.5px; margin-bottom:8px; display:block; opacity: 0.8;">PASSWORD</label>
          <input type="password" class="form-control" name="password" placeholder="••••••••">
        </div>
        <button type="submit" class="btn-main w-100">Masuk Sekarang</button>
      </form>

      <p style="color: #444; font-size: 11px; margin-top: 30px; text-align: center;">
        BELUM PUNYA AKUN? <a href="<?php echo base_url('register') ?>" style="color: #ffd000; text-decoration: none; font-weight: 700;">DAFTAR SEKARANG</a>
      </p>
    </div>

    <div class="visual-side">
      <div id="icon-container">
         <i class="fas fa-car-side" style="font-size: 90px; filter: drop-shadow(0 10px 10px rgba(0,0,0,0.1));"></i>
      </div>
      <h1 class="brand-name">CARDOOR</h1>
      <div style="width: 40px; height: 3px; background: #000; margin: 15px 0;"></div>
      <p style="font-size: 12px; font-weight: 600; line-height: 1.6; max-width: 200px;">
        SEWA MOBIL IMPIAN ANDA DENGAN GAYA FUTURISTIK.
      </p>
    </div>
  </div>

  <script>
    const card = document.getElementById('card');
    const icon = document.getElementById('icon-container');

    // 1. Mouse Tilt Effect
    document.addEventListener('mousemove', (e) => {
      let x = (window.innerWidth / 2 - e.pageX) / 50;
      let y = (window.innerHeight / 2 - e.pageY) / 50;
      card.style.transform = `rotateX(${-y}deg) rotateY(${x}deg)`;
    });

    // 2. Smooth Floating Icon
    let angle = 0;
    function animate() {
      angle += 0.04;
      icon.style.transform = `translateY(${Math.sin(angle) * 12}px)`;
      requestAnimationFrame(animate);
    }
    setTimeout(animate, 1000);
  </script>
</body>