<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Dashboard - Festival Layang 2026</title>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --dark:   #1a1a2e;
    --accent: #ff6b35;
    --soft:   'Fredoka', sans-serif;
    --pixel:  'Press Start 2P', monospace;
    --card:   rgba(255,255,255,0.60);
    --shadow: 0 8px 32px rgba(0,0,0,0.10);
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: var(--soft);
    min-height: 100svh;
    background: linear-gradient(180deg, #bfe9ff 0%, #e8f8ff 40%, #d4f5c4 80%, #f0fae8 100%);
    overflow-x: hidden;
    color: var(--dark);
  }

  /* BG */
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
      radial-gradient(ellipse 60% 30% at 20% 20%, rgba(255,240,120,0.22) 0%, transparent 70%),
      radial-gradient(ellipse 50% 40% at 80% 10%, rgba(191,233,255,0.55) 0%, transparent 70%),
      radial-gradient(ellipse 70% 50% at 50% 90%, rgba(200,245,192,0.45) 0%, transparent 70%);
  }
  .sun {
    position: absolute;
    top: 50px; right: 40px;
    width: 60px; height: 60px;
    background: radial-gradient(circle, #ffe066 55%, rgba(255,224,102,0) 80%);
    border-radius: 50%;
    box-shadow: 0 0 40px 18px rgba(255,224,102,0.28);
    animation: pulse-sun 4s ease-in-out infinite;
  }
  @keyframes pulse-sun { 0%,100%{transform:scale(1);} 50%{transform:scale(1.08);} }

  .cloud {
    position: absolute;
    font-size: clamp(22px, 5vw, 38px);
    animation: drift 18s linear infinite;
    opacity: 0.7;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.05));
  }
  @keyframes drift { 0%{transform:translateX(-50px);} 50%{transform:translateX(28px);} 100%{transform:translateX(-50px);} }

  .kite-float {
    position: absolute;
    font-size: clamp(16px, 4vw, 28px);
    animation: float-kite 6s ease-in-out infinite;
    filter: drop-shadow(2px 4px 8px rgba(0,0,0,0.12));
  }
  @keyframes float-kite { 0%,100%{transform:translateY(0) rotate(-8deg);} 50%{transform:translateY(-16px) rotate(8deg);} }

  .star {
    position: absolute;
    width: 5px; height: 5px;
    background: #fff;
    border-radius: 50%;
    animation: twinkle 2.5s ease-in-out infinite;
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

  .nav-hello {
    font-family: var(--soft);
    font-size: 15px;
    font-weight: 700;
    color: var(--dark);
    flex-shrink: 0;
  }

  .nav-right {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-left: auto;
  }

  .nav-link {
    font-family: var(--soft);
    font-size: 13px;
    font-weight: 600;
    padding: 7px 14px;
    border-radius: 100px;
    text-decoration: none;
    color: #666;
    transition: background .18s, color .18s;
    white-space: nowrap;
  }
  .nav-link:hover, .nav-link.active { background: rgba(0,0,0,0.07); color: var(--dark); }

  .btn-logout {
    font-family: var(--soft);
    font-size: 13px;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 100px;
    background: var(--dark);
    color: #fff;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: opacity .2s;
    white-space: nowrap;
  }
  .btn-logout:hover { opacity: 0.82; }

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
  .nav-links-desk {
    display: none;
    align-items: center;
    gap: 2px;
  }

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
  .mobile-menu a, .mobile-menu button {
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
    background: none;
    border: none;
    cursor: pointer;
    width: 100%;
    text-align: left;
  }
  .mobile-menu a:hover, .mobile-menu button:hover { background: rgba(0,0,0,0.05); }
  .mobile-menu .icon {
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(0,0,0,0.06);
    border-radius: 10px;
    font-size: 16px;
    flex-shrink: 0;
  }
  .mobile-menu .logout-row { color: #e74c3c; }

  /* MAIN CONTENT */
  .main { padding: 20px 16px 40px; display: flex; flex-direction: column; gap: 18px; }

  /* HERO BANNER */
  .hero-banner {
    position: relative;
    border-radius: 22px;
    overflow: hidden;
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    box-shadow: 0 12px 36px rgba(0,0,0,0.18);
    min-height: 160px;
    display: flex;
    align-items: flex-end;
    padding: 24px 22px;
  }
  .hero-banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse 60% 80% at 80% 20%, rgba(100,180,255,0.18) 0%, transparent 60%),
      radial-gradient(ellipse 50% 60% at 20% 80%, rgba(255,107,53,0.12) 0%, transparent 60%);
  }
  .hero-kites {
    position: absolute;
    top: 16px; right: 20px;
    font-size: 36px;
    animation: float-kite 5s ease-in-out infinite;
    filter: drop-shadow(0 4px 12px rgba(0,0,0,0.3));
  }
  .hero-banner .hero-text { position: relative; z-index: 1; }
  .hero-banner h2 { font-family: var(--soft); font-size: 22px; font-weight: 700; color: #fff; }
  .hero-banner p { font-size: 14px; color: rgba(255,255,255,0.80); margin-top: 4px; }

  /* STATS ROW */
  .stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
  }
  .stat-card {
    background: var(--card);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-radius: 18px;
    padding: 16px 12px;
    text-align: center;
    box-shadow: var(--shadow), 0 0 0 1px rgba(255,255,255,0.55);
  }
  .stat-card .emoji { font-size: 22px; margin-bottom: 6px; }
  .stat-card .num { font-family: var(--pixel); font-size: 12px; color: var(--dark); }
  .stat-card .label { font-size: 11px; color: #888; margin-top: 3px; }

  /* INFO CARDS */
  .info-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 14px;
  }
  .info-card {
    background: var(--card);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-radius: 20px;
    padding: 20px 20px 18px;
    box-shadow: var(--shadow), 0 0 0 1px rgba(255,255,255,0.55);
    transition: transform .2s, box-shadow .2s;
  }
  .info-card:hover { transform: translateY(-3px); box-shadow: 0 16px 36px rgba(0,0,0,0.13); }
  .info-card h3 { font-family: var(--soft); font-size: 17px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
  .info-card p { font-size: 13px; color: #666; line-height: 1.6; }
  .info-card a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 14px;
    font-size: 13px;
    font-weight: 700;
    color: var(--dark);
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 100px;
    background: rgba(0,0,0,0.07);
    transition: background .18s;
  }
  .info-card a:hover { background: rgba(0,0,0,0.13); }

  /* SCROLL REVEAL */
  .reveal { opacity: 0; transform: translateY(20px); transition: opacity .45s ease, transform .45s ease; }
  .reveal.visible { opacity: 1; transform: none; }

  /* RESPONSIVE */
  @media (min-width: 640px) {
    .info-grid { grid-template-columns: 1fr 1fr; }
  }
  @media (min-width: 768px) {
    .nav-links-desk { display: flex; }
    .hamburger { display: none; }
    .main { padding: 28px 32px 60px; gap: 24px; }
    .hero-banner { min-height: 200px; padding: 32px 36px; }
    .hero-banner h2 { font-size: 28px; }
    .info-grid { grid-template-columns: repeat(3, 1fr); }
  }
  @media (min-width: 1024px) {
    .main { max-width: 1100px; margin: 0 auto; }
  }
</style>
</head>
<body>

<!-- BG -->
<div class="bg-fixed">
  <div class="sun"></div>
  <div class="cloud" style="top:6%;left:3%;animation-duration:16s;">☁️</div>
  <div class="cloud" style="top:18%;left:62%;animation-duration:20s;animation-delay:-6s;font-size:24px;">☁️</div>
  <div class="cloud" style="top:70%;left:2%;animation-duration:22s;animation-delay:-3s;font-size:18px;opacity:.4">☁️</div>
  <div class="kite-float" style="top:12%;left:5%;animation-delay:0s;">🪁</div>
  <div class="kite-float" style="top:68%;left:82%;animation-delay:3s;font-size:16px;opacity:.5">🪁</div>
  <div class="star" style="top:8%;left:25%;animation-delay:0s;"></div>
  <div class="star" style="top:25%;left:78%;animation-delay:.8s;"></div>
  <div class="star" style="top:55%;left:10%;animation-delay:1.6s;"></div>
  <div class="star" style="top:78%;left:55%;animation-delay:2.2s;"></div>
</div>

<div class="wrapper">

 <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-hello">Halo, {{ auth()->user()->name }} 👋</div>


    <!-- Desktop links -->
    <div class="nav-links-desk">
      <a href="/dashboard-user" class="nav-link active">Home</a>
      <a href="/lomba" class="nav-link">Lomba</a>
      <a href="/ranking" class="nav-link">Ranking</a>
    </div>

    <div class="nav-right">
      <!-- Desktop logout -->
      <form action="/logout" method="POST" class="nav-links-desk">
        <button type="submit" class="btn-logout">Logout</button>
         @csrf
      </form>
      <!-- Hamburger -->
      <button class="hamburger" id="hamburger" onclick="toggleNav()" aria-label="Menu">
        <span id="h1"></span>
        <span id="h2"></span>
        <span id="h3"></span>
      </button>
    </div>

    <!-- Mobile dropdown -->
    <div class="mobile-menu" id="mobile-menu">
      <a href="/dashboard-user" onclick="closeNav()"><span class="icon">🏠</span> Home</a>
      <a href="/lomba" onclick="closeNav()"><span class="icon">🪁</span> Lomba</a>
      <a href="/ranking" onclick="closeNav()"><span class="icon">🏆</span> Ranking</a>
      <form action="/logout" method="POST" style="margin:0">
        <button type="submit" class="logout-row"><span class="icon">🚪</span> Logout</button>
      </form>
    </div>
  </nav>

  <!-- MAIN -->
  <main class="main">

    <!-- HERO BANNER -->
    <div class="hero-banner reveal">
      <div class="hero-kites">🪁</div>
      <div class="hero-text">
        <h2>Welcome Back 🚀</h2>
        <p>Siap ikut lomba hari ini?</p>
      </div>
    </div>

    <!-- STATS -->
    <div class="stats-row">
      <div class="stat-card reveal">
        <div class="emoji">🪁</div>
        <div class="num">12</div>
        <div class="label">Lomba</div>
      </div>
      <div class="stat-card reveal" style="transition-delay:.1s">
        <div class="emoji">🏆</div>
        <div class="num">500+</div>
        <div class="label">Peserta</div>
      </div>
      <div class="stat-card reveal" style="transition-delay:.2s">
        <div class="emoji">⭐</div>
        <div class="num">-</div>
        <div class="label">Rank Saya</div>
      </div>
    </div>

    <!-- INFO CARDS -->
    <div class="info-grid">

      <div class="info-card reveal">
        <h3>🎯 Ikuti Lomba</h3>
        <p>Temukan lomba menarik dan mulai berkompetisi sekarang.</p>
        <a href="/lomba">Lihat Lomba →</a>
      </div>

      <div class="info-card reveal" style="transition-delay:.1s">
        <h3>🏆 Ranking</h3>
        <p>Lihat siapa yang menjadi juara saat ini.</p>
        <a href="/ranking">Lihat Ranking →</a>
      </div>

      <div class="info-card reveal" style="transition-delay:.2s">
        <h3>📢 Info Event</h3>
        <p>Pantau update lomba dan pengumuman terbaru dari panitia.</p>
      </div>

    </div>

  </main>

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
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>