<!DOCTYPE html>
<html lang="id">
<head>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Festival Layang 2026</title>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --sky:   #bfe9ff;
    --grass: #c8f5c0;
    --dark:  #1a1a2e;
    --card:  rgba(255,255,255,0.72);
    --accent:#ff6b35;
    --pixel: 'Press Start 2P', monospace;
    --soft:  'Fredoka', sans-serif;
    --r: 20px;
    --shadow: 0 8px 32px rgba(0,0,0,0.10);
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: var(--soft);
    font-weight: 400;
    background: linear-gradient(180deg, #bfe9ff 0%, #e8f8ff 40%, #d4f5c4 80%, #f0fae8 100%);
    min-height: 100vh;
    overflow-x: hidden;
    color: var(--dark);
  }

  /* BG FIXED */
  .bg-fixed {
    position: fixed;
    inset: 0;
    z-index: 0;
    overflow: hidden;
    pointer-events: none;
  }
  .bg-fixed::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse 60% 30% at 20% 20%, rgba(255,240,120,0.25) 0%, transparent 70%),
      radial-gradient(ellipse 50% 40% at 80% 10%, rgba(191,233,255,0.6) 0%, transparent 70%),
      radial-gradient(ellipse 70% 50% at 50% 90%, rgba(200,245,192,0.5) 0%, transparent 70%);
  }
  .sun {
    position: absolute;
    top: 60px; right: 30px;
    width: 70px; height: 70px;
    background: radial-gradient(circle, #ffe066 55%, rgba(255,224,102,0) 80%);
    border-radius: 50%;
    box-shadow: 0 0 40px 20px rgba(255,224,102,0.30);
    animation: pulse-sun 4s ease-in-out infinite;
  }
  @keyframes pulse-sun { 0%,100%{transform:scale(1);} 50%{transform:scale(1.08);} }

  .cloud {
    position: absolute;
    font-size: clamp(28px, 8vw, 48px);
    animation: drift 18s linear infinite;
    opacity: 0.85;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.07));
  }
  @keyframes drift { 0%{transform:translateX(-60px);} 50%{transform:translateX(30px);} 100%{transform:translateX(-60px);} }

  .kite-float {
    position: absolute;
    font-size: clamp(22px,6vw,36px);
    animation: float-kite 6s ease-in-out infinite;
    filter: drop-shadow(2px 4px 8px rgba(0,0,0,0.13));
  }
  @keyframes float-kite { 0%,100%{transform:translateY(0) rotate(-8deg);} 50%{transform:translateY(-18px) rotate(8deg);} }

  .star {
    position: absolute;
    width: 6px; height: 6px;
    background: #fff;
    border-radius: 50%;
    animation: twinkle 2.5s ease-in-out infinite;
    opacity: 0.6;
  }
  @keyframes twinkle { 0%,100%{opacity:0.2;transform:scale(1);} 50%{opacity:1;transform:scale(1.4);} }

  /* WRAPPER */
  .wrapper { position: relative; z-index: 1; }

  /* NAVBAR */
  .navbar {
    position: sticky;
    top: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    padding: 12px 16px;
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255,255,255,0.6);
    box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    gap: 10px;
  }
  .nav-logo {
    font-family: var(--pixel);
    font-size: 8px;
    color: var(--dark);
    white-space: nowrap;
    line-height: 1.6;
    flex-shrink: 0;
  }
  .nav-logo span { display: block; color: var(--accent); }
  .nav-right { display: flex; align-items: center; gap: 8px; margin-left: auto; }

  .btn-login {
    font-family: var(--soft);
    font-size: 13px;
    font-weight: 600;
    padding: 7px 16px;
    border-radius: 100px;
    border: 1.5px solid rgba(0,0,0,0.18);
    background: rgba(255,255,255,0.55);
    color: var(--dark);
    text-decoration: none;
    transition: background .2s;
    white-space: nowrap;
  }
  .btn-login:hover { background: rgba(255,255,255,0.85); }

  .btn-daftar {
    font-family: var(--soft);
    font-size: 13px;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 100px;
    background: var(--dark);
    color: #fff;
    text-decoration: none;
    transition: opacity .2s;
    white-space: nowrap;
  }
  .btn-daftar:hover { opacity: 0.82; }

  .hamburger {
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 4.5px;
    padding: 8px;
    border-radius: 10px;
    background: rgba(255,255,255,0.4);
    border: 1px solid rgba(0,0,0,0.10);
    cursor: pointer;
    transition: background .2s;
  }
  .hamburger span {
    display: block;
    width: 18px; height: 2px;
    background: #333;
    border-radius: 2px;
    transition: all .3s cubic-bezier(.4,0,.2,1);
    transform-origin: center;
  }

  /* Desktop nav links */
  .nav-links {
    display: none;
    align-items: center;
    gap: 2px;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
  }
  .nav-links a {
    font-family: var(--soft);
    font-size: 14px;
    font-weight: 500;
    padding: 7px 16px;
    border-radius: 100px;
    text-decoration: none;
    color: var(--dark);
    transition: background .2s;
  }
  .nav-links a:hover { background: rgba(0,0,0,0.07); }

  /* Mobile dropdown */
  .mobile-menu {
    display: none;
    flex-direction: column;
    gap: 4px;
    position: absolute;
    top: 100%;
    left: 0; right: 0;
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border-bottom: 1px solid rgba(0,0,0,0.08);
    padding: 10px 12px 14px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    z-index: 200;
    animation: slideDown .22s ease;
  }
  @keyframes slideDown { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
  .mobile-menu.open { display: flex; }
  .mobile-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    font-family: var(--soft);
    font-size: 15px;
    font-weight: 500;
    color: var(--dark);
    text-decoration: none;
    padding: 11px 14px;
    border-radius: 14px;
    transition: background .18s;
  }
  .mobile-menu a:hover { background: rgba(0,0,0,0.05); }
  .mobile-menu a .icon {
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(0,0,0,0.06);
    border-radius: 10px;
    font-size: 16px;
    flex-shrink: 0;
  }

  /* HERO */
  .hero {
    min-height: 100svh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 40px 20px 60px;
    position: relative;
  }
  .hero-text { max-width: 480px; }

  .hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.8);
    border-radius: 100px;
    padding: 6px 14px 6px 8px;
    font-size: 12px;
    font-weight: 600;
    color: #444;
    margin-bottom: 18px;
  }
  .hero-badge .dot { width:8px;height:8px;background:#4caf50;border-radius:50%;animation:blink 1.5s ease-in-out infinite; }
  @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.3;} }

  .hero h1 {
    font-family: var(--pixel);
    font-size: clamp(22px, 7vw, 52px);
    line-height: 1.8;
    color: var(--dark);
  }
  .hero h1 .accent { color: var(--accent); }

  .hero p {
    margin-top: 16px;
    font-size: clamp(14px, 4vw, 16px);
    color: #444;
    line-height: 1.7;
    max-width: 380px;
  }

  .hero-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 28px;
  }
  .btn-primary {
    font-family: var(--soft);
    font-size: 15px;
    font-weight: 700;
    padding: 14px 28px;
    border-radius: 100px;
    background: var(--dark);
    color: #fff;
    text-decoration: none;
    box-shadow: 0 4px 18px rgba(26,26,46,0.22);
    transition: transform .18s, box-shadow .18s;
    display: inline-block;
  }
  .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(26,26,46,0.28); }

  .btn-secondary {
    font-family: var(--soft);
    font-size: 15px;
    font-weight: 600;
    padding: 14px 28px;
    border-radius: 100px;
    background: rgba(255,255,255,0.65);
    border: 1.5px solid rgba(0,0,0,0.15);
    color: var(--dark);
    text-decoration: none;
    backdrop-filter: blur(8px);
    transition: background .18s;
    display: inline-block;
  }
  .btn-secondary:hover { background: rgba(255,255,255,0.88); }

  .hero-stats {
    display: flex;
    gap: 20px;
    margin-top: 28px;
    flex-wrap: wrap;
  }
  .stat-item { display: flex; flex-direction: column; }
  .stat-num { font-family: var(--pixel); font-size: 13px; color: var(--dark); }
  .stat-label { font-size: 11px; color: #888; margin-top: 3px; }

  /* Desktop hero card */
  .hero-card {
    display: none;
    position: absolute;
    right: 5%;
    top: 50%;
    transform: translateY(-50%) rotate(-4deg);
    width: min(280px, 35vw);
    background: var(--card);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 24px;
    padding: 16px;
    box-shadow: 0 16px 48px rgba(0,0,0,0.13), 0 0 0 1px rgba(255,255,255,0.6);
    transition: transform .4s ease;
  }
  .hero-card:hover { transform: translateY(-50%) rotate(0deg); }
  .hero-card .card-img {
    width: 100%;
    border-radius: 16px;
    aspect-ratio: 4/3;
    background: linear-gradient(135deg, #bfe9ff, #c8f5c0);
    display: flex; align-items: center; justify-content: center;
    font-size: 72px;
  }
  .hero-card h3 { font-family: var(--soft); font-weight: 700; margin-top: 12px; font-size: 15px; }
  .hero-card p { font-size: 12px; color: #666; margin-top: 2px; }

  /* SECTIONS */
  section { padding: 70px 0; }

  .section-title {
    font-family: var(--pixel);
    font-size: clamp(12px, 3.5vw, 18px);
    text-align: center;
    color: var(--dark);
    margin-bottom: 48px;
    letter-spacing: 1px;
    line-height: 1.8;
  }

  /* JUKNIS */
  .juknis { background: rgba(255,255,255,0.28); backdrop-filter: blur(10px); }

  .steps-list {
    display: flex;
    flex-direction: column;
    gap: 0;
    max-width: 480px;
    margin: 0 auto;
    padding: 0 18px;
    position: relative;
  }
  .steps-list::before {
    content: '';
    position: absolute;
    left: 38px;
    top: 28px;
    bottom: 28px;
    width: 2px;
    background: linear-gradient(180deg, rgba(26,26,46,0.15), rgba(26,26,46,0.05));
  }
  .step-item {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    padding: 18px 0;
    position: relative;
  }
  .step-num {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: var(--dark);
    color: #fff;
    font-family: var(--pixel);
    font-size: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.18);
    position: relative;
    z-index: 1;
  }
  .step-num.active { background: var(--accent); }
  .step-content h4 { font-family: var(--soft); font-size: 16px; font-weight: 700; color: var(--dark); margin-top: 8px; }
  .step-content p { font-size: 13px; color: #777; margin-top: 3px; line-height: 1.5; }

  /* ABOUT */
  .about { padding: 70px 18px; }
  .about-box {
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border-radius: 28px;
    padding: 36px 24px;
    max-width: 480px;
    margin: 0 auto;
    box-shadow: var(--shadow), 0 0 0 1px rgba(255,255,255,0.7);
  }
  .about-box h2 {
    font-family: var(--pixel);
    font-size: clamp(11px,3vw,18px);
    text-align: center;
    margin-bottom: 22px;
    line-height: 1.8;
  }
  .about-box p { font-size: 14px; line-height: 1.8; color: #555; text-align: center; }
  .about-highlights {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 24px;
  }
  .highlight-item {
    background: rgba(255,255,255,0.6);
    border-radius: 14px;
    padding: 14px 12px;
    text-align: center;
  }
  .highlight-item .emoji { font-size: 22px; margin-bottom: 6px; }
  .highlight-item p { font-size: 12px; font-weight: 600; color: var(--dark); margin: 0; }

  /* FOOTER */
  footer {
    padding: 32px 18px;
    text-align: center;
    font-size: 12px;
    color: #888;
    border-top: 1px solid rgba(0,0,0,0.07);
    background: rgba(255,255,255,0.3);
  }
  .footer-logo { font-family: var(--pixel); font-size: 8px; color: var(--dark); margin-bottom: 8px; }

  /* SCROLL REVEAL */
  .reveal { opacity: 0; transform: translateY(28px); transition: opacity .5s ease, transform .5s ease; }
  .reveal.visible { opacity: 1; transform: none; }

  /* RESPONSIVE */
  @media (min-width: 640px) {
    .lomba-grid { grid-template-columns: 1fr 1fr; max-width: 700px; }
  }
  @media (min-width: 768px) {
    .nav-links { display: flex; }
    .hamburger { display: none; }
    .hero { flex-direction: row; align-items: center; padding: 60px 5%; min-height: 100vh; }
    .hero-text { flex: 1; }
    .hero-card { display: block; }
    .lomba-grid { grid-template-columns: repeat(3, 1fr); max-width: 960px; }
    .steps-list { flex-direction: row; }
    .steps-list::before { top:20px; left:40px; right:40px; bottom:auto; width:auto; height:2px; }
    .step-item { flex-direction: column; align-items: center; flex: 1; text-align: center; gap: 10px; }
    .step-content h4 { margin-top: 0; }
    .about-box { max-width: 740px; padding: 52px; }
    .about-box p { font-size: 15px; }
  }
  @media (min-width: 1024px) {
    .lomba-grid { max-width: 1100px; }
  }
</style>
</head>
<body>

<!-- BG -->
<div class="bg-fixed">
  <div class="sun"></div>
  <div class="cloud" style="top:8%;left:5%;animation-duration:16s;">☁️</div>
  <div class="cloud" style="top:22%;left:60%;animation-duration:20s;animation-delay:-5s;font-size:28px;">☁️</div>
  <div class="cloud" style="top:45%;left:80%;animation-duration:14s;animation-delay:-8s;font-size:22px;opacity:.5">☁️</div>
  <div class="cloud" style="top:70%;left:2%;animation-duration:22s;animation-delay:-3s;font-size:20px;opacity:.4">☁️</div>
  <div class="kite-float" style="top:18%;left:8%;animation-delay:0s;">🪁</div>
  <div class="kite-float" style="top:52%;left:48%;animation-delay:2s;font-size:20px;opacity:.6">🪁</div>
  <div class="kite-float" style="top:72%;left:82%;animation-delay:4s;font-size:18px;opacity:.5">🪁</div>
  <div class="star" style="top:12%;left:30%;animation-delay:0s;"></div>
  <div class="star" style="top:28%;left:72%;animation-delay:.8s;"></div>
  <div class="star" style="top:55%;left:15%;animation-delay:1.6s;"></div>
  <div class="star" style="top:65%;left:88%;animation-delay:2.4s;"></div>
</div>

<div class="wrapper">

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-logo">🪁 FESTIVAL<span>2026</span></div>

    <div class="nav-links">
      <a href="#lomba">Lomba</a>
      <a href="#juknis">Juknis</a>
      <a href="#about">About</a>
    </div>

    <div class="nav-right">
      <a href="/login" class="btn-login">Masuk</a>
      <a href="/register" class="btn-daftar">Daftar</a>
      <button class="hamburger" id="hamburger" onclick="toggleNav()" aria-label="Menu">
        <span id="h1"></span>
        <span id="h2"></span>
        <span id="h3"></span>
      </button>
    </div>

    <div class="mobile-menu" id="mobile-menu">
      <a href="#lomba" onclick="closeNav()"><span class="icon">🪁</span> Lomba</a>
      <a href="#juknis" onclick="closeNav()"><span class="icon">📘</span> Juknis</a>
      <a href="#about" onclick="closeNav()"><span class="icon">✨</span> About</a>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-text">
      <div class="hero-badge">
        <span class="dot"></span>
        Pendaftaran Dibuka
      </div>
      <h1>FESTIVAL<br><span class="accent">LAYANG</span></h1>
      <p>Kompetisi layang-layang digital dengan sistem penilaian profesional, transparan, dan berbasis karya kreatif peserta.</p>
      <div class="hero-btns">
        <a href="/register" class="btn-primary">🪁 Daftar Sekarang</a>
        <a href="#lomba" class="btn-secondary">Lihat Lomba</a>
      </div>
      <div class="hero-stats">
        <div class="stat-item"><span class="stat-num">500+</span><span class="stat-label">Peserta</span></div>
        <div class="stat-item"><span class="stat-num">12</span><span class="stat-label">Kategori</span></div>
        <div class="stat-item"><span class="stat-num">2026</span><span class="stat-label">Edisi</span></div>
      </div>
    </div>

    <div class="hero-card">
      <div class="card-img">🪁</div>
      <h3>Festival 2026</h3>
      <p>Kompetisi Nasional Digital</p>
    </div>
  </section>

 <!-- LOMBA -->
<section id="lomba">
    <h2 class="section-title reveal">🪁 LOMBA TERSEDIA</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-8 max-w-7xl mx-auto px-6 items-stretch">

        @foreach($lomba as $item)

        <div class="
            reveal
            group
            flex
            flex-col
            h-full
            overflow-hidden
            rounded-[32px]
            bg-white/45
            backdrop-blur-2xl
            border border-white/50
            shadow-[0_12px_40px_rgba(0,0,0,0.08)]
            hover:-translate-y-2
            hover:shadow-[0_20px_60px_rgba(0,0,0,0.14)]
            transition-all
            duration-500
        ">

            <!-- IMAGE -->
            <div class="relative h-64 overflow-hidden flex-shrink-0">

                <img
                    src="{{ asset('storage/'.$item->image) }}"
                    alt="{{ $item->name }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                >

                <!-- OVERLAY -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

                <!-- STATUS -->
                <div class="absolute top-5 left-5">

                    <span class="
                        px-4 py-2
                        rounded-full
                        text-[11px]
                        font-bold
                        tracking-wide
                        text-white
                        shadow-lg

                        @if($item->status == 'open')
                            bg-emerald-500
                        @elseif($item->status == 'closed')
                            bg-red-500
                        @else
                            bg-amber-500
                        @endif
                    ">
                        {{ strtoupper($item->status) }}
                    </span>

                </div>

                <!-- TITLE -->
                <div class="absolute bottom-0 left-0 w-full p-6">

                    <h3 class="
                        text-2xl
                        font-bold
                        text-white
                        leading-tight
                        line-clamp-2
                        drop-shadow-lg
                    ">
                        {{ $item->name }}
                    </h3>

                </div>

            </div>

            <!-- CONTENT -->
            <div class="flex flex-col flex-1 p-6">

                <p class="
                    text-sm
                    text-gray-600
                    leading-relaxed
                    line-clamp-3
                    min-h-[72px]
                ">
                    {{ $item->description }}
                </p>

                <!-- FOOTER -->
                <div class="
                    mt-auto
                    pt-5
                    border-t
                    border-black/5
                    flex
                    items-center
                    justify-between
                    text-sm
                    text-gray-500
                ">

                    <div class="flex items-center gap-2">
                        <span>📅</span>
                        <span>
                            {{ $item->start_date }}
                        </span>
                    </div>

                    <div class="
                        text-3xl
                        opacity-70
                        group-hover:rotate-12
                        transition
                        duration-300
                    ">
                        🪁
                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>
</section>

  <!-- JUKNIS -->
  <section id="juknis" class="juknis">
    <h2 class="section-title reveal">📘 PETUNJUK TEKNIS</h2>
    <div class="steps-list">

      <div class="step-item reveal">
        <div class="step-num active">01</div>
        <div class="step-content">
          <h4>Register Akun</h4>
          <p>Buat akun baru dengan data lengkap dan valid.</p>
        </div>
      </div>

      <div class="step-item reveal" style="transition-delay:.1s">
        <div class="step-num">02</div>
        <div class="step-content">
          <h4>Menunggu ACC</h4>
          <p>Admin memverifikasi akun dalam 1x24 jam.</p>
        </div>
      </div>

      <div class="step-item reveal" style="transition-delay:.2s">
        <div class="step-num">03</div>
        <div class="step-content">
          <h4>Login Sistem</h4>
          <p>Masuk menggunakan akun yang sudah terverifikasi.</p>
        </div>
      </div>

      <div class="step-item reveal" style="transition-delay:.3s">
        <div class="step-num">04</div>
        <div class="step-content">
          <h4>Pilih Lomba</h4>
          <p>Pilih kategori lomba yang ingin diikuti.</p>
        </div>
      </div>

      <div class="step-item reveal" style="transition-delay:.4s">
        <div class="step-num">05</div>
        <div class="step-content">
          <h4>Upload Karya</h4>
          <p>Unggah karya terbaik dan tunggu penilaian juri.</p>
        </div>
      </div>

    </div>
  </section>

  <!-- ABOUT -->
  <section id="about" class="about">
    <div class="about-box reveal">
      <h2>✨ ABOUT SYSTEM</h2>
      <p>Festival Layang-Layang 2026 adalah platform kompetisi digital yang menghubungkan peserta dari berbagai daerah untuk mengikuti lomba secara online.</p>
      <p style="margin-top:14px;">Setiap karya dinilai oleh juri profesional berdasarkan kreativitas, teknik, serta kesesuaian tema — menghasilkan penilaian yang objektif dan adil untuk seluruh peserta.</p>
      <div class="about-highlights">
        <div class="highlight-item"><div class="emoji">🏆</div><p>Penilaian Transparan</p></div>
        <div class="highlight-item"><div class="emoji">🌐</div><p>Seluruh Indonesia</p></div>
        <div class="highlight-item"><div class="emoji">⚡</div><p>Proses Cepat</p></div>
        <div class="highlight-item"><div class="emoji">🎨</div><p>Karya Kreatif</p></div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-logo">🪁 FESTIVAL LAYANG</div>
    <p>© 2026 Festival Layang-Layang. Semua hak dilindungi.</p>
  </footer>

</div>

<script>
  let navOpen = false;

  function toggleNav() {
    navOpen = !navOpen;
    const menu = document.getElementById('mobile-menu');
    const h1 = document.getElementById('h1');
    const h2 = document.getElementById('h2');
    const h3 = document.getElementById('h3');
    menu.classList.toggle('open', navOpen);
    h1.style.transform = navOpen ? 'translateY(6.5px) rotate(45deg)' : '';
    h2.style.opacity   = navOpen ? '0' : '1';
    h2.style.transform = navOpen ? 'scaleX(0)' : '';
    h3.style.transform = navOpen ? 'translateY(-6.5px) rotate(-45deg)' : '';
  }

  function closeNav() {
    navOpen = false;
    document.getElementById('mobile-menu').classList.remove('open');
    ['h1','h2','h3'].forEach(id => { document.getElementById(id).style.transform = ''; });
    document.getElementById('h2').style.opacity = '1';
  }

  document.addEventListener('click', e => {
    if (navOpen && !document.querySelector('.navbar').contains(e.target)) closeNav();
  });

  const observer = new IntersectionObserver(entries => {
    entries.forEach(el => {
      if (el.isIntersecting) { el.target.classList.add('visible'); observer.unobserve(el.target); }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>