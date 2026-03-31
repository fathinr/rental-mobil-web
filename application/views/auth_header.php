<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>CARDOOR — Access Portal</title>

  <link rel="stylesheet" href="<?php echo base_url('assets/assets_shop/css/bootstrap.min.css') ?>" >
  <link rel="stylesheet" href="<?php echo base_url('assets/assets_shop/css/all.css') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@800&family=Inter:wght@300;400;700&display=swap" rel="stylesheet">

  <style>
    body, html {
      background-color: #050505 !important;
      height: 100vh; margin: 0;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Inter', sans-serif;
      overflow: hidden;
      perspective: 1200px;
    }

    /* KOTAK UTAMA */
    .auth-card {
      background: #0d0d0d;
      width: 780px; 
      min-height: 450px; 
      display: flex;
      border-radius: 16px;
      border: 1px solid rgba(255, 208, 0, 0.1); /* Border tipis dasar */
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
      position: relative;
      overflow: hidden;
      opacity: 0;
      transform: scale(0.8) translateY(30px);
      animation: cardEntrance 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
      transition: transform 0.1s ease-out;
    }

    /* --- BINGKAI SUDUT (CYBER CORNERS) --- */
    .auth-card::before, .auth-card::after {
      content: "";
      position: absolute;
      width: 50px;
      height: 50px;
      border: 3px solid #ffd000;
      z-index: 20;
      pointer-events: none;
      transition: all 0.4s ease;
      filter: drop-shadow(0 0 5px rgba(255, 208, 0, 0.5));
    }

    /* Sudut Kiri Atas */
    .auth-card::before {
      top: 0; left: 0;
      border-right: none; border-bottom: none;
      border-radius: 16px 0 0 0;
    }

    /* Sudut Kanan Bawah */
    .auth-card::after {
      bottom: 0; right: 0;
      border-left: none; border-top: none;
      border-radius: 0 0 16px 0;
    }

    /* Reaksi Bingkai saat Hover/Tilt */
    .auth-card:hover::before, .auth-card:hover::after {
      width: 80px;
      height: 80px;
      border-color: #ffffff;
      filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
    }

    /* Variasi Layout */
    .auth-card.register-variant { width: 880px; flex-direction: row-reverse; }
    .auth-card.security-variant { width: 440px; min-height: auto; flex-direction: column; padding: 15px; }

    @keyframes cardEntrance { to { opacity: 1; transform: scale(1) translateY(0); } }

    .form-side { flex: 1.1; padding: 40px 50px; display: flex; flex-direction: column; justify-content: center; }
    .register-variant .form-side { flex: 1.4; }

    .visual-side {
      flex: 0.9; background: #ffd000;
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      text-align: center; padding: 30px; color: #000;
      transform: translateX(100%);
      animation: slideIn 0.8s 0.3s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }

    .register-variant .visual-side {
      background: #111; color: #ffd000; flex: 0.6;
      border-right: 1px solid rgba(255, 208, 0, 0.1);
      transform: translateX(-100%);
      animation: slideInRegister 0.8s 0.3s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
    }

    @keyframes slideIn { to { transform: translateX(0); } }
    @keyframes slideInRegister { to { transform: translateX(0); } }

    .form-control {
      background: #151515 !important; border: 1px solid #252525 !important;
      color: #ffd000 !important; border-radius: 8px !important;
      height: 42px; font-size: 13px;
    }

    .form-control:focus { border-color: #ffd000 !important; box-shadow: 0 0 12px rgba(255, 208, 0, 0.1) !important; }

    .btn-main {
      background: #ffd000; border: none; color: #000 !important;
      padding: 12px; font-weight: 800; text-transform: uppercase;
      border-radius: 8px; letter-spacing: 1px; transition: 0.4s; margin-top: 10px;
    }

    .btn-main:hover { background: #fff; transform: translateY(-3px); box-shadow: 0 10px 25px rgba(255, 208, 0, 0.2); }

    .brand-name { font-family: 'Orbitron', sans-serif; font-size: 24px; letter-spacing: 3px; margin-top: 15px; font-weight: 900; }
  </style>
</head>