<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GTTP India – Login</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy:   #1a2744;
    --gold:   #c8992a;
    --gold-light: #e8b84b;
    --cream:  #fdf8f0;
    --white:  #ffffff;
    --gray:   #6b7280;
    --border: #e0d9cc;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    min-height: 100vh;
    display: flex;
    overflow: hidden;
  }

  /* ── LEFT PANEL ── */
  .left-panel {
    flex: 1;
    background: var(--navy);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 60px 50px;
    position: relative;
    overflow: hidden;
  }

  /* decorative globe rings */
  .globe-ring {
    position: absolute;
    border-radius: 50%;
    border: 1px solid rgba(200,153,42,0.15);
  }
  .globe-ring:nth-child(1) { width: 700px; height: 700px; top: -200px; left: -200px; }
  .globe-ring:nth-child(2) { width: 500px; height: 500px; top: -100px; left: -100px; border-color: rgba(200,153,42,0.1); }
  .globe-ring:nth-child(3) { width: 900px; height: 900px; bottom: -300px; right: -300px; border-color: rgba(200,153,42,0.08); }

  /* dotted world map overlay */
  .dots-bg {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, rgba(200,153,42,0.18) 1px, transparent 1px);
    background-size: 28px 28px;
    mask-image: radial-gradient(ellipse 80% 70% at 50% 50%, black 40%, transparent 100%);
  }

  .left-content {
    position: relative;
    z-index: 2;
    text-align: center;
    max-width: 420px;
  }

  .logo-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    margin-bottom: 48px;
    animation: fadeDown 0.7s ease both;
  }

  .logo-icon {
    width: 56px; height: 56px;
    background: var(--gold);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--white);
    letter-spacing: -1px;
    box-shadow: 0 8px 24px rgba(200,153,42,0.4);
  }

  .logo-text { text-align: left; }
  .logo-text .brand { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: var(--white); letter-spacing: 0.5px; }
  .logo-text .tagline { font-size: 11px; color: rgba(255,255,255,0.5); letter-spacing: 2px; text-transform: uppercase; }

  .hero-title {
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    font-weight: 700;
    color: var(--white);
    line-height: 1.2;
    margin-bottom: 20px;
    animation: fadeDown 0.7s 0.1s ease both;
  }
  .hero-title span { color: var(--gold-light); }

  .hero-sub {
    font-size: 15px;
    color: rgba(255,255,255,0.55);
    line-height: 1.7;
    margin-bottom: 48px;
    animation: fadeDown 0.7s 0.2s ease both;
  }

  .stats-row {
    display: flex;
    gap: 32px;
    justify-content: center;
    animation: fadeDown 0.7s 0.3s ease both;
  }
  .stat { text-align: center; }
  .stat-num { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--gold-light); }
  .stat-label { font-size: 11px; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 1.5px; margin-top: 2px; }

  .divider-v { width: 1px; background: rgba(255,255,255,0.1); }

  /* ── RIGHT PANEL ── */
  .right-panel {
    width: 480px;
    background: var(--white);
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 64px 56px;
    position: relative;
    box-shadow: -20px 0 60px rgba(0,0,0,0.08);
  }

  .right-panel::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 4px; height: 100%;
    background: linear-gradient(180deg, var(--gold), var(--navy));
  }

  .form-header { margin-bottom: 40px; animation: fadeRight 0.6s 0.2s ease both; }
  .form-header .welcome { font-size: 12px; color: var(--gold); text-transform: uppercase; letter-spacing: 2.5px; font-weight: 500; margin-bottom: 10px; }
  .form-header h2 { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 700; color: var(--navy); line-height: 1.2; }
  .form-header p { font-size: 14px; color: var(--gray); margin-top: 8px; }

  .form-group { margin-bottom: 22px; animation: fadeRight 0.6s ease both; }
  .form-group:nth-child(1) { animation-delay: 0.3s; }
  .form-group:nth-child(2) { animation-delay: 0.35s; }
  .form-group:nth-child(3) { animation-delay: 0.4s; }

  label { display: block; font-size: 12px; font-weight: 500; color: var(--navy); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }

  .input-wrap { position: relative; }
  .input-wrap svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #aaa; width: 18px; height: 18px; pointer-events: none; transition: color 0.2s; }

  input[type="email"],
  input[type="password"],
  input[type="text"] {
    width: 100%;
    padding: 13px 14px 13px 44px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    color: var(--navy);
    background: var(--cream);
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
  }
  input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(200,153,42,0.12); background: var(--white); }
  input:focus ~ svg { color: var(--gold); }
  .input-wrap:focus-within svg { color: var(--gold); }

  .toggle-pw {
    position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer; color: #aaa;
    display: flex; align-items: center; padding: 0;
    transition: color 0.2s;
  }
  .toggle-pw:hover { color: var(--navy); }

  .form-options {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 28px; font-size: 13px;
    animation: fadeRight 0.6s 0.45s ease both;
  }

  .remember { display: flex; align-items: center; gap: 7px; cursor: pointer; color: var(--gray); }
  .remember input[type="checkbox"] { accent-color: var(--gold); width: 15px; height: 15px; }
  .forgot { color: var(--gold); text-decoration: none; font-weight: 500; }
  .forgot:hover { color: var(--navy); }

  .btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--navy) 0%, #2a3d6e 100%);
    color: var(--white);
    border: none;
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    letter-spacing: 0.5px;
    position: relative;
    overflow: hidden;
    transition: transform 0.15s, box-shadow 0.2s;
    animation: fadeRight 0.6s 0.5s ease both;
  }
  .btn-login::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
    opacity: 0; transition: opacity 0.3s;
  }
  .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(26,39,68,0.3); }
  .btn-login:hover::after { opacity: 1; }
  .btn-login span { position: relative; z-index: 1; display: flex; align-items: center; justify-content: center; gap: 8px; }

  .divider-h {
    display: flex; align-items: center; gap: 12px;
    margin: 28px 0; color: #ccc; font-size: 12px;
    animation: fadeRight 0.6s 0.55s ease both;
  }
  .divider-h::before, .divider-h::after { content: ''; flex: 1; height: 1px; background: var(--border); }

  .role-select {
    display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;
    animation: fadeRight 0.6s 0.6s ease both;
  }
  .role-btn {
    padding: 10px 6px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    background: var(--cream);
    cursor: pointer;
    text-align: center;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    color: var(--gray);
    transition: all 0.2s;
    display: flex; flex-direction: column; align-items: center; gap: 5px;
  }
  .role-btn svg { width: 20px; height: 20px; }
  .role-btn:hover, .role-btn.active { border-color: var(--gold); background: rgba(200,153,42,0.06); color: var(--navy); }

  .footer-note {
    text-align: center; margin-top: 36px; font-size: 12px; color: #bbb;
    animation: fadeRight 0.6s 0.65s ease both;
  }
  .footer-note a { color: var(--gold); text-decoration: none; }

  /* ── ANIMATIONS ── */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-18px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeRight {
    from { opacity: 0; transform: translateX(18px); }
    to   { opacity: 1; transform: translateX(0); }
  }

  /* ── RESPONSIVE ── */
  @media (max-width: 800px) {
    body { flex-direction: column; }
    .left-panel { padding: 40px 30px; flex: none; min-height: 260px; }
    .hero-title { font-size: 28px; }
    .stats-row { gap: 20px; }
    .right-panel { width: 100%; padding: 40px 28px; box-shadow: none; }
    .right-panel::before { width: 100%; height: 4px; top: 0; left: 0; background: linear-gradient(90deg, var(--gold), var(--navy)); }
  }
</style>
</head>
<body>

<!-- LEFT -->
<div class="left-panel">
  <div class="globe-ring"></div>
  <div class="globe-ring"></div>
  <div class="globe-ring"></div>
  <div class="dots-bg"></div>

  <div class="left-content">
    <div class="logo-wrap">
      <div class="logo-icon">GT</div>
      <div class="logo-text">
        <div class="brand">GTTP India</div>
        <div class="tagline">Global Travel & Tourism</div>
      </div>
    </div>

    <h1 class="hero-title">Your Passport<br>to the <span>World</span></h1>
    <p class="hero-sub">Empowering students across India with global tourism education since 2017. Sign in to access your learning portal.</p>

    <div class="stats-row">
      <div class="stat">
        <div class="stat-num">500+</div>
        <div class="stat-label">Schools</div>
      </div>
      <div class="divider-v"></div>
      <div class="stat">
        <div class="stat-num">2017</div>
        <div class="stat-label">Est. Year</div>
      </div>
      <div class="divider-v"></div>
      <div class="stat">
        <div class="stat-num">18+</div>
        <div class="stat-label">States</div>
      </div>
    </div>
  </div>
</div>

<!-- RIGHT -->
<div class="right-panel">
  <div class="form-header">
    <div class="welcome">Welcome Back</div>
    <h2>Sign in to<br>your account</h2>
    <p>Enter your credentials to continue</p>
  </div>

  <form onsubmit="handleLogin(event)">
    <div class="form-group">
      <label>Email Address</label>
      <div class="input-wrap">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        <input type="email" placeholder="you@school.edu.in" required>
      </div>
    </div>

    <div class="form-group">
      <label>Password</label>
      <div class="input-wrap">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        <input type="password" id="pwInput" placeholder="••••••••" required>
        <button type="button" class="toggle-pw" onclick="togglePw()">
          <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" width="18" height="18">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
        </button>
      </div>
    </div>

    <div class="form-options">
      <label class="remember">
        <input type="checkbox"> Remember me
      </label>
      <a href="#" class="forgot">Forgot password?</a>
    </div>

    <button type="submit" class="btn-login">
      <span>
        Sign In
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
          <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
        </svg>
      </span>
    </button>
  </form>

  <div class="divider-h">Login as</div>

  <div class="role-select">
    <button class="role-btn active" onclick="setRole(this)">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0112 21.5a12.083 12.083 0 01-6.16-10.922L12 14z"/>
      </svg>
      Student
    </button>
    <button class="role-btn" onclick="setRole(this)">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
      </svg>
      Teacher
    </button>
    <button class="role-btn" onclick="setRole(this)">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
      </svg>
      School
    </button>
  </div>

  <div class="footer-note">
    © 2026 GTTP India · <a href="https://gttpindia.org" target="_blank">gttpindia.org</a> · Surat, Gujarat
  </div>
</div>

<script>
  function togglePw() {
    const inp = document.getElementById('pwInput');
    inp.type = inp.type === 'password' ? 'text' : 'password';
  }
  function setRole(btn) {
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  }
  function handleLogin(e) {
    e.preventDefault();
    const btn = e.target.querySelector('.btn-login');
    btn.innerHTML = '<span>Signing in…</span>';
    setTimeout(() => { btn.innerHTML = '<span>Sign In <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg></span>'; }, 1800);
  }
</script>
</body>
</html>