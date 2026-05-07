<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Login - Festival Layang 2026</title>
<link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --dark:   #1a1a2e;
    --accent: #ff6b35;
    --soft:   'Fredoka', sans-serif;
    --pixel:  'Press Start 2P', monospace;
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: var(--soft);
    min-height: 100svh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(180deg, #bfe9ff 0%, #e8f8ff 40%, #d4f5c4 80%, #f0fae8 100%);
    overflow-x: hidden;
    padding: 24px 16px;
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
    top: 50px; right: 40px;
    width: 65px; height: 65px;
    background: radial-gradient(circle, #ffe066 55%, rgba(255,224,102,0) 80%);
    border-radius: 50%;
    box-shadow: 0 0 40px 20px rgba(255,224,102,0.28);
    animation: pulse-sun 4s ease-in-out infinite;
  }
  @keyframes pulse-sun { 0%,100%{transform:scale(1);} 50%{transform:scale(1.08);} }

  .cloud {
    position: absolute;
    font-size: clamp(24px, 6vw, 42px);
    animation: drift 18s linear infinite;
    opacity: 0.75;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.06));
  }
  @keyframes drift { 0%{transform:translateX(-50px);} 50%{transform:translateX(30px);} 100%{transform:translateX(-50px);} }

  .kite-float {
    position: absolute;
    font-size: clamp(18px, 5vw, 32px);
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

  /* BACK BUTTON */
  .btn-back {
    position: fixed;
    top: 20px;
    left: 16px;
    z-index: 50;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,0.7);
    border-radius: 100px;
    font-family: var(--soft);
    font-size: 13px;
    font-weight: 600;
    color: var(--dark);
    text-decoration: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.10);
    transition: background .2s, transform .2s;
  }
  .btn-back:hover { background: rgba(255,255,255,0.82); transform: translateX(-2px); }
  .btn-back .arrow { transition: transform .2s; }
  .btn-back:hover .arrow { transform: translateX(-3px); }

  /* CARD */
  .card {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 420px;
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border-radius: 28px;
    padding: 36px 28px 32px;
    box-shadow: 0 16px 48px rgba(0,0,0,0.12), 0 0 0 1px rgba(255,255,255,0.7);
    animation: fadeUp .4s ease both;
  }
  @keyframes fadeUp { from{opacity:0;transform:translateY(24px);} to{opacity:1;transform:none;} }

  /* LOGO */
  .logo {
    font-family: var(--pixel);
    font-size: 9px;
    color: var(--dark);
    text-align: center;
    margin-bottom: 6px;
    line-height: 1.8;
  }
  .logo span { color: var(--accent); }

  /* TITLE */
  .card h2 {
    font-family: var(--soft);
    font-size: 26px;
    font-weight: 700;
    text-align: center;
    color: var(--dark);
    margin-bottom: 28px;
  }

  /* FORM */
  .form-group { margin-bottom: 14px; }

  .form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #555;
    margin-bottom: 6px;
    padding-left: 4px;
  }

  .form-group input {
    width: 100%;
    padding: 13px 16px;
    border-radius: 14px;
    border: 1.5px solid rgba(0,0,0,0.10);
    background: rgba(255,255,255,0.65);
    font-family: var(--soft);
    font-size: 15px;
    color: var(--dark);
    outline: none;
    transition: border-color .2s, background .2s, box-shadow .2s;
    -webkit-appearance: none;
  }
  .form-group input:focus {
    border-color: var(--dark);
    background: rgba(255,255,255,0.9);
    box-shadow: 0 0 0 3px rgba(26,26,46,0.08);
  }
  .form-group input::placeholder { color: #aaa; }

  /* SUBMIT */
  .btn-submit {
    width: 100%;
    padding: 14px;
    margin-top: 8px;
    border-radius: 14px;
    border: none;
    background: var(--dark);
    color: #fff;
    font-family: var(--soft);
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 18px rgba(26,26,46,0.22);
    transition: transform .18s, box-shadow .18s, opacity .18s;
  }
  .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(26,26,46,0.28); }
  .btn-submit:active { transform: scale(0.98); opacity: 0.9; }

  /* DIVIDER */
  .divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 20px 0;
    color: #bbb;
    font-size: 12px;
  }
  .divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: rgba(0,0,0,0.10);
  }

  /* FOOTER TEXT */
  .card-footer {
    text-align: center;
    margin-top: 18px;
    font-size: 14px;
    color: #666;
  }
  .card-footer a {
    color: var(--dark);
    font-weight: 700;
    text-decoration: none;
    border-bottom: 2px solid var(--accent);
    padding-bottom: 1px;
    transition: opacity .2s;
  }
  .card-footer a:hover { opacity: 0.7; }
</style>
</head>
<body>

<!-- BG -->
<div class="bg-fixed">
  <div class="sun"></div>
  <div class="cloud" style="top:6%;left:4%;animation-duration:16s;">☁️</div>
  <div class="cloud" style="top:20%;left:65%;animation-duration:20s;animation-delay:-6s;font-size:26px;">☁️</div>
  <div class="cloud" style="top:72%;left:3%;animation-duration:22s;animation-delay:-3s;font-size:20px;opacity:.4">☁️</div>
  <div class="kite-float" style="top:15%;left:6%;animation-delay:0s;">🪁</div>
  <div class="kite-float" style="top:70%;left:80%;animation-delay:3s;font-size:18px;opacity:.5">🪁</div>
  <div class="star" style="top:10%;left:28%;animation-delay:0s;"></div>
  <div class="star" style="top:30%;left:75%;animation-delay:.8s;"></div>
  <div class="star" style="top:60%;left:12%;animation-delay:1.6s;"></div>
  <div class="star" style="top:80%;left:60%;animation-delay:2.2s;"></div>
</div>

<!-- BACK BUTTON -->
<a href="/" class="btn-back">
  <span class="arrow">←</span>
  Kembali
</a>

<!-- CARD -->
<div class="card">

  <div class="logo">🪁 FESTIVAL<span> 2026</span></div>
  <h2>Login</h2>


  


  <form method="POST" action="/login">
     @csrf
    <!-- ganti dengan input hidden CSRF jika pakai Laravel -->
    <!-- <input type="hidden" name="_token" value="..."> -->

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" placeholder="nama@email.com" required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="••••••••" required>
    </div>

    <button type="submit" class="btn-submit">Login</button>
  </form>

  <div class="divider">atau</div>

  <p class="card-footer">
    Belum punya akun? <a href="/register">Daftar</a>
  </p>

</div>

</body>
</html>