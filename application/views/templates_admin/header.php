<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Admin Dashboard &mdash; Rental Mobil Neon</title>

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">

  <link rel="stylesheet" href="<?= base_url('assets/assets_stisla/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/assets_stisla/assets/css/components.css') ?>">

<style>
/* ==========================================================
   ANIMATIONS (KUNING NEON EDITION)
========================================================== */
@keyframes neonFlicker {
    0%, 19%, 21%, 23%, 25%, 54%, 56%, 100% {
        border-color: rgba(255, 208, 0, 0.5);
        box-shadow: 0 0 15px rgba(255, 208, 0, 0.15);
    }
    20%, 24%, 55% {
        border-color: rgba(255, 208, 0, 0.1);
        box-shadow: none;
    }
}

@keyframes sideGlowBreathing {
    0%, 100% { border-right-color: rgba(255, 208, 0, 0.6); box-shadow: 5px 0 15px rgba(255, 208, 0, 0.25); }
    50% { border-right-color: rgba(255, 208, 0, 0.2); box-shadow: 2px 0 8px rgba(255, 208, 0, 0.1); }
}

/* ==========================================================
   1. GLOBAL BLACKOUT
========================================================== */
html {
    height: 100%;
}

body {
    background-color: #0A0A0A !important;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
}

body.dark-neon,
.main-wrapper,
.main-wrapper-1,
.main-content {
    background-color: #0A0A0A !important;
    color: #FFFFFF !important;
}

.media-body .media-title, 
.media-body .media-title a,
.customer-name, 
.user-name {
    color: #FFFFFF !important;
    font-weight: 800 !important;
    text-shadow: 0 0 5px rgba(255, 255, 255, 0.2);
}

.media-body .text-muted, 
.media-body .text-small,
.media-description {
    color: #9e9e9e !important;
    font-weight: 400 !important;
    opacity: 0.8;
}

.main-content {
    padding-top: 110px !important;
}

.main-sidebar,
.main-sidebar aside,
.main-content,
.navbar {
    transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
}

/* ==========================================================
   2. NAVBAR
========================================================= */
.navbar {
    position: absolute !important;
    top: 0;
    width: 100%;
    z-index: 800;
    background: transparent !important;
    box-shadow: none !important;
}

.navbar-bg {
    background-color: #0A0A0A !important;
    position: absolute !important;
    top: 0;
    width: 100%;
    height: 70px;
}

/* ==========================================================
   3. SIDEBAR + PEMBATAS KUNING
========================================================== */
.main-sidebar,
.main-sidebar aside,
.main-sidebar .sidebar-wrapper,
.main-sidebar .sidebar-menu,
.main-sidebar .sidebar-brand,
.main-sidebar .sidebar-brand-sm {
    background-color: #121212 !important;
}

.main-sidebar {
    border-right: 1.5px solid rgba(255, 208, 0, 0.6) !important;
    z-index: 801 !important;
    animation: sideGlowBreathing 4s infinite ease-in-out !important;
}

.main-sidebar:before,
.main-sidebar:after,
body:not(.sidebar-mini) .main-sidebar:after {
    background-color: #121212 !important;
}

body.sidebar-mini .main-sidebar {
    border-right: 1.5px solid rgba(255, 208, 0, 0.6) !important;
}

/* ==========================================================
   4. SIDEBAR STYLE KUNING
========================================================== */
.sidebar-brand a,
.sidebar-brand-sm a {
    color: #ffffff !important;
    font-weight: 800 !important;
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
}

.main-sidebar .sidebar-menu li a {
    color: #e0e0e0 !important;
    padding: 5px 20px !important;
}

@keyframes lineFlash {
    0% { box-shadow: inset 5px 0 0 #ffd000; }
    100% { box-shadow: inset 5px 0 0 transparent; }
}

.main-sidebar .sidebar-menu li.active a {
    color: #ffd000 !important;
    background-color: #1a1a1a !important;
    animation: lineFlash 0.7s forwards !important;
}

.main-sidebar .sidebar-menu li a:hover {
    background-color: rgba(255, 208, 0, 0.05) !important;
    color: #ffd000 !important;
}

/* ==========================================================
   5. CARD & STATISTIC KUNING
========================================================== */
@keyframes neonPulse {
    0%, 100% { opacity: 1; text-shadow: 0 0 8px rgba(255,208,0,0.4); }
    50% { opacity: 0.8; text-shadow: 0 0 15px rgba(255,208,0,0.7); }
}

.card {
    background-color: #161616 !important;
    border: 1px solid #282828 !important;
    border-radius: 12px !important;
    transition: transform 0.3s ease !important;
}

.card:hover {
    border-color: #ffd000 !important;
    transform: translateY(-5px) !important;
}

.card-statistic-1 .card-body {
    color: #ffd000 !important;
    animation: neonPulse 2.5s infinite;
}

.card .card-header h4 {
    color: #ffd000 !important;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.card .list-unstyled .media {
    border-bottom: 1px solid #282828;
    padding-bottom: 15px;
    margin-bottom: 15px;
}

/* ==========================================================
   6. SEARCH BAR KUNING
========================================================== */
.search-element {
    position: relative;
    z-index: 999;
    margin-left: 10px;
}

.navbar .search-element .form-control {
    background-color: #161616 !important;
    color: #ffd000 !important;
    border: 1px solid #282828 !important;
    border-radius: 6px 0 0 6px !important;
}

.search-element .input-group .btn {
    background-color: #ffd000 !important;
    border: 1px solid #ffd000 !important;
    border-radius: 0 6px 6px 0 !important;
    color: #000 !important;
    box-shadow: 0 0 12px rgba(255, 208, 0, 0.45) !important;
}

/* ==========================================================
   7. SECTION HEADER KUNING
========================================================== */
.section-header {
    background-color: #161616 !important;
    border: 1.5px solid rgba(255, 208, 0, 0.5) !important;
    border-radius: 8px !important;
    padding: 15px 25px !important;
    animation: neonFlicker 6s infinite !important;
}

.section-header h1 {
    color: #ffd000 !important;
    text-shadow: 0 0 10px rgba(255, 208, 0, 0.5) !important;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ==========================================================
   8. OPTIMASI TABEL
========================================================== */
.table tr, .table td, .table th {
    background-color: #161616 !important;
    border-color: #282828 !important;
    color: #e0e0e0 !important;
    vertical-align: middle !important;
}

.table thead th {
    background-color: #1a1a1a !important; 
    color: #ffd000 !important; 
    font-weight: 800 !important;
    text-transform: uppercase;
    border-bottom: 2px solid rgba(255, 208, 0, 0.4) !important;
    text-align: center;
}

.table td img {
    width: 70px !important;
    height: 48px !important; 
    object-fit: contain !important; 
    background-color: #FFFFFF !important; 
    border-radius: 5px;
    border: 1px solid #ffd000 !important; 
    padding: 2px;
}

.table td { text-align: center; }

/* Scrollbar Kuning */
::-webkit-scrollbar { 
    width: 6px; 
    height: 6px; 
}
::-webkit-scrollbar-track { 
    background: #0A0A0A; 
}
::-webkit-scrollbar-thumb { 
    background: rgba(255, 208, 0, 0.3); 
    border-radius: 10px; 
}
::-webkit-scrollbar-thumb:hover { 
    background: #ffd000; 
}

.main-navbar {
    left: 250px !important;
    width: calc(100% - 250px) !important;
}

body.sidebar-mini .main-navbar {
    left: 65px !important;
    width: calc(100% - 65px) !important;
}
</style>
</head>