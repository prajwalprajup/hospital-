<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HMS Enterprise — Hospital Management System</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

<style>
/* ─── CSS Variables ─────────────────────────────────────────────── */
:root {
  --blue-deep:  #020d1f;
  --blue-mid:   #031a3d;
  --blue-glow:  #0a4aff;
  --cyan:       #00d4ff;
  --teal:       #00f5c8;
  --white:      #f0f6ff;
  --glass-bg:   rgba(255,255,255,0.05);
  --glass-border: rgba(255,255,255,0.12);
  --glass-shine:  rgba(255,255,255,0.08);
  --shadow-glow:  0 0 40px rgba(10,74,255,0.3);
  --r: 16px;
  --font-head: 'Syne', sans-serif;
  --font-body: 'DM Sans', sans-serif;
}

/* ─── Reset & Base ──────────────────────────────────────────────── */
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; }
body {
  font-family: var(--font-body);
  background: var(--blue-deep);
  color: var(--white);
  overflow-x: hidden;
  cursor: none;
}
a { text-decoration: none; color: inherit; }

/* ─── Custom Cursor ─────────────────────────────────────────────── */
#cursor {
  position: fixed; top:0; left:0; z-index:9999;
  pointer-events: none;
}
#cursor-dot {
  width:8px; height:8px; background:var(--cyan);
  border-radius:50%;
  position:absolute; transform:translate(-50%,-50%);
  transition: transform .1s;
}
#cursor-ring {
  width:36px; height:36px;
  border:1.5px solid rgba(0,212,255,0.5);
  border-radius:50%;
  position:absolute; transform:translate(-50%,-50%);
  transition: transform .15s, width .2s, height .2s, opacity .2s;
}
body:hover #cursor-ring { opacity:1; }

/* ─── WebGL Canvas ──────────────────────────────────────────────── */
#bg-canvas {
  position: fixed; inset:0; z-index:0;
  pointer-events:none;
}

/* ─── Noise texture overlay ─────────────────────────────────────── */
body::after {
  content:'';
  position:fixed; inset:0; z-index:1;
  pointer-events:none;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
  opacity: 0.03;
}

/* ─── Layout wrapper ────────────────────────────────────────────── */
#app { position:relative; z-index:2; }

/* ─── NAV ───────────────────────────────────────────────────────── */
nav {
  position: fixed; top:0; left:0; right:0; z-index:100;
  display:flex; align-items:center; justify-content:space-between;
  padding: 1.1rem 4rem;
  backdrop-filter: blur(20px) saturate(1.4);
  background: rgba(2,13,31,0.6);
  border-bottom: 1px solid var(--glass-border);
  transition: background .4s;
}
.nav-logo {
  display:flex; align-items:center; gap:.8rem;
}
.nav-logo-icon {
  width:42px; height:42px;
  background: linear-gradient(135deg, var(--blue-glow), var(--cyan));
  border-radius:12px;
  display:flex; align-items:center; justify-content:center;
  font-size:1.2rem;
  box-shadow: 0 0 20px rgba(0,212,255,0.4);
}
.nav-brand h1 { font-family:var(--font-head); font-size:1.1rem; font-weight:700; color:var(--white); }
.nav-brand p  { font-size:.68rem; color:rgba(240,246,255,0.45); letter-spacing:.06em; }
.nav-links { display:flex; gap:2.5rem; align-items:center; }
.nav-links a {
  font-size:.85rem; font-weight:500; color:rgba(240,246,255,0.6);
  transition:color .2s;
  position:relative;
}
.nav-links a::after {
  content:''; position:absolute; bottom:-4px; left:0; right:0;
  height:1px; background:var(--cyan);
  transform:scaleX(0); transform-origin:left;
  transition:transform .25s;
}
.nav-links a:hover { color:var(--white); }
.nav-links a:hover::after { transform:scaleX(1); }
.btn-nav {
  display:flex; align-items:center; gap:.5rem;
  background: linear-gradient(135deg, var(--blue-glow), var(--cyan));
  color:#fff; font-family:var(--font-head); font-weight:700;
  font-size:.82rem; letter-spacing:.04em;
  padding:.65rem 1.5rem; border-radius:50px;
  border:none; cursor:none;
  box-shadow: 0 0 24px rgba(0,212,255,0.35);
  transition: box-shadow .25s, transform .2s;
}
.btn-nav:hover { box-shadow: 0 0 40px rgba(0,212,255,0.6); transform:translateY(-2px); }

/* ─── HERO ──────────────────────────────────────────────────────── */
#hero {
  min-height:100vh;
  display:flex; align-items:center;
  padding: 8rem 4rem 4rem;
  position:relative;
  overflow:hidden;
}
.hero-content { max-width:680px; }
.hero-badge {
  display:inline-flex; align-items:center; gap:.5rem;
  background: rgba(0,212,255,0.08);
  border:1px solid rgba(0,212,255,0.25);
  border-radius:50px;
  padding:.38rem 1rem;
  font-size:.75rem; font-weight:500; color:var(--cyan);
  letter-spacing:.08em; text-transform:uppercase;
  margin-bottom:2rem;
  backdrop-filter:blur(10px);
}
.hero-badge span { width:6px; height:6px; background:var(--cyan); border-radius:50%; animation:pulse-dot 2s ease-in-out infinite; }
@keyframes pulse-dot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(.8)} }

.hero-title {
  font-family: var(--font-head);
  font-size: clamp(2.8rem, 5.5vw, 5rem);
  font-weight:800;
  line-height:1.05;
  letter-spacing:-.02em;
  margin-bottom:1.5rem;
}
.hero-title em {
  font-style:normal;
  background: linear-gradient(135deg, var(--cyan) 0%, var(--teal) 100%);
  -webkit-background-clip:text; -webkit-text-fill-color:transparent;
  background-clip:text;
}
.hero-sub {
  font-size:1.1rem; line-height:1.75;
  color:rgba(240,246,255,0.6);
  margin-bottom:2.5rem;
  max-width:520px;
}
.hero-cta { display:flex; gap:1rem; flex-wrap:wrap; }
.btn-primary {
  display:inline-flex; align-items:center; gap:.6rem;
  background: linear-gradient(135deg, var(--blue-glow), var(--cyan));
  color:#fff; font-family:var(--font-head); font-weight:700;
  font-size:.92rem; letter-spacing:.03em;
  padding:.9rem 2rem; border-radius:50px;
  border:none; cursor:none;
  box-shadow: 0 8px 32px rgba(0,212,255,0.35);
  transition: box-shadow .3s, transform .2s;
}
.btn-primary:hover { box-shadow:0 12px 48px rgba(0,212,255,0.55); transform:translateY(-3px); }
.btn-ghost {
  display:inline-flex; align-items:center; gap:.6rem;
  background: var(--glass-bg);
  backdrop-filter:blur(12px);
  border:1px solid var(--glass-border);
  color:var(--white); font-family:var(--font-head); font-weight:600;
  font-size:.92rem;
  padding:.9rem 2rem; border-radius:50px;
  cursor:none;
  transition: background .25s, border-color .25s, transform .2s;
}
.btn-ghost:hover { background:rgba(255,255,255,0.1); border-color:var(--cyan); transform:translateY(-3px); }

/* Floating card – hero right ─────── */
.hero-visual {
  position:absolute; right:4rem; top:50%;
  transform:translateY(-50%);
  width: min(480px, 40vw);
  display:flex; flex-direction:column; gap:1.2rem;
}
.hero-card {
  background: var(--glass-bg);
  backdrop-filter: blur(24px) saturate(1.5);
  border:1px solid var(--glass-border);
  border-radius:20px;
  padding:1.4rem 1.6rem;
  box-shadow: var(--shadow-glow);
  position:relative; overflow:hidden;
  transition: transform .35s;
}
.hero-card::before {
  content:''; position:absolute; inset:0;
  background: linear-gradient(135deg, var(--glass-shine) 0%, transparent 60%);
  pointer-events:none;
}
.hero-card:hover { transform:translateY(-4px) rotateX(2deg); }
.hc-label { font-size:.68rem; text-transform:uppercase; letter-spacing:.1em; color:rgba(240,246,255,0.4); margin-bottom:.5rem; }
.hc-value { font-family:var(--font-head); font-size:1.6rem; font-weight:800; }
.hc-value.cyan { color:var(--cyan); }
.hc-value.teal { color:var(--teal); }
.hc-value.white { color:var(--white); }
.hc-bar { height:4px; background:rgba(255,255,255,0.07); border-radius:2px; margin-top:.8rem; overflow:hidden; }
.hc-fill { height:100%; border-radius:2px; animation: fill-anim 2s ease-out 1.5s both; }
@keyframes fill-anim { from{width:0} }
.hc-fill.f1 { width:78%; background:linear-gradient(90deg,var(--blue-glow),var(--cyan)); }
.hc-fill.f2 { width:62%; background:linear-gradient(90deg,var(--teal),var(--cyan)); }
.hc-row { display:flex; align-items:center; justify-content:space-between; }
.hc-dot { width:8px; height:8px; border-radius:50%; }
.hc-dot.green { background:#22c55e; box-shadow:0 0 8px rgba(34,197,94,.5); }
.hc-status { font-size:.8rem; color:#22c55e; font-weight:500; }

/* ─── STATS BAND ────────────────────────────────────────────────── */
#stats {
  padding:5rem 4rem;
  display:grid; grid-template-columns:repeat(3,1fr);
  gap:2px;
  background: rgba(255,255,255,0.02);
  border-top:1px solid var(--glass-border);
  border-bottom:1px solid var(--glass-border);
}
.stat-item {
  padding:3rem 2rem; text-align:center;
  border-right:1px solid var(--glass-border);
  position:relative; overflow:hidden;
  transition:background .3s;
}
.stat-item:last-child { border-right:none; }
.stat-item:hover { background:rgba(0,212,255,0.04); }
.stat-num {
  font-family:var(--font-head); font-size:3.5rem; font-weight:800;
  background:linear-gradient(135deg,var(--white),var(--cyan));
  -webkit-background-clip:text; -webkit-text-fill-color:transparent;
  background-clip:text;
  display:block;
}
.stat-label { font-size:.85rem; color:rgba(240,246,255,0.5); margin-top:.3rem; letter-spacing:.04em; }

/* ─── FEATURES ──────────────────────────────────────────────────── */
#features { padding:7rem 4rem; }
.section-head { text-align:center; margin-bottom:5rem; }
.section-tag {
  display:inline-block;
  font-size:.72rem; letter-spacing:.12em; text-transform:uppercase;
  color:var(--cyan); margin-bottom:1rem;
}
.section-title {
  font-family:var(--font-head); font-size:clamp(2rem,3.5vw,3rem);
  font-weight:800; letter-spacing:-.02em; margin-bottom:1rem;
}
.section-sub { color:rgba(240,246,255,0.5); font-size:1rem; max-width:480px; margin:0 auto; }

.features-grid {
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:1.5rem;
}
.feat-card {
  background: var(--glass-bg);
  backdrop-filter:blur(20px) saturate(1.3);
  border:1px solid var(--glass-border);
  border-radius:20px;
  padding:2rem;
  position:relative; overflow:hidden;
  transition:transform .35s, box-shadow .35s;
  cursor:none;
}
.feat-card::before {
  content:''; position:absolute; inset:0;
  background:linear-gradient(135deg, var(--glass-shine) 0%, transparent 55%);
  pointer-events:none;
}
.feat-card::after {
  content:''; position:absolute; bottom:0; left:0; right:0; height:2px;
  background:linear-gradient(90deg, var(--blue-glow), var(--cyan));
  transform:scaleX(0); transform-origin:left;
  transition:transform .35s;
}
.feat-card:hover { transform:translateY(-8px) scale(1.015); box-shadow:0 24px 60px rgba(0,74,255,0.25); }
.feat-card:hover::after { transform:scaleX(1); }

.feat-icon {
  width:54px; height:54px; border-radius:14px;
  background:linear-gradient(135deg,rgba(10,74,255,0.25),rgba(0,212,255,0.15));
  border:1px solid rgba(0,212,255,0.2);
  display:flex; align-items:center; justify-content:center;
  font-size:1.4rem; margin-bottom:1.3rem;
  box-shadow:0 0 20px rgba(0,212,255,0.15);
}
.feat-name { font-family:var(--font-head); font-size:1.1rem; font-weight:700; margin-bottom:.7rem; }
.feat-desc { font-size:.88rem; line-height:1.7; color:rgba(240,246,255,0.55); }

/* ─── STEPS ─────────────────────────────────────────────────────── */
#steps { padding:7rem 4rem; background:rgba(255,255,255,0.015); }
.steps-track {
  display:grid; grid-template-columns:repeat(4,1fr);
  gap:0; position:relative; margin-top:4rem;
}
.steps-track::before {
  content:''; position:absolute; top:2rem; left:12.5%; right:12.5%; height:1px;
  background:linear-gradient(90deg,transparent,var(--cyan),transparent);
  z-index:0;
}
.step-item { text-align:center; padding:0 1rem; position:relative; z-index:1; }
.step-num {
  width:64px; height:64px; border-radius:50%;
  background:linear-gradient(135deg, var(--blue-glow), var(--cyan));
  display:flex; align-items:center; justify-content:center;
  font-family:var(--font-head); font-size:1.4rem; font-weight:800;
  margin:0 auto 1.2rem;
  box-shadow:0 0 30px rgba(0,212,255,0.4);
  transition:transform .3s, box-shadow .3s;
}
.step-item:hover .step-num { transform:scale(1.1); box-shadow:0 0 50px rgba(0,212,255,0.6); }
.step-title { font-family:var(--font-head); font-size:.95rem; font-weight:700; margin-bottom:.5rem; }
.step-desc { font-size:.82rem; color:rgba(240,246,255,0.5); line-height:1.6; }

/* ─── CTA SECTION ───────────────────────────────────────────────── */
#cta {
  padding:8rem 4rem;
  text-align:center; position:relative; overflow:hidden;
}
#cta::before {
  content:''; position:absolute; inset:-50%;
  background: radial-gradient(ellipse at center, rgba(10,74,255,0.18) 0%, transparent 65%);
  pointer-events:none;
}
.cta-glass {
  max-width:750px; margin:0 auto;
  background:var(--glass-bg);
  backdrop-filter:blur(30px) saturate(1.5);
  border:1px solid var(--glass-border);
  border-radius:28px;
  padding:4rem 3rem;
  position:relative; overflow:hidden;
  box-shadow: var(--shadow-glow), inset 0 1px 0 rgba(255,255,255,0.08);
}
.cta-glass::before {
  content:''; position:absolute; top:0; left:0; right:0; height:1px;
  background:linear-gradient(90deg,transparent,rgba(0,212,255,0.6),transparent);
}
.cta-title {
  font-family:var(--font-head); font-size:clamp(1.8rem,3vw,2.6rem);
  font-weight:800; margin-bottom:1rem; letter-spacing:-.02em;
}
.cta-sub { color:rgba(240,246,255,0.55); margin-bottom:2.5rem; font-size:1rem; line-height:1.7; }

/* ─── FOOTER ────────────────────────────────────────────────────── */
footer {
  padding:4rem 4rem 2rem;
  border-top:1px solid var(--glass-border);
  background:rgba(2,13,31,0.6);
}
.footer-grid {
  display:grid; grid-template-columns:2fr 1fr 1fr 1fr;
  gap:3rem; margin-bottom:3rem;
}
.footer-brand h4 { font-family:var(--font-head); font-weight:700; font-size:1rem; margin-bottom:.6rem; }
.footer-brand p { font-size:.82rem; color:rgba(240,246,255,0.4); line-height:1.7; }
.footer-col h5 { font-family:var(--font-head); font-weight:700; font-size:.82rem; letter-spacing:.06em; text-transform:uppercase; color:rgba(240,246,255,0.5); margin-bottom:1rem; }
.footer-col a {
  display:block; font-size:.82rem; color:rgba(240,246,255,0.4);
  margin-bottom:.55rem; transition:color .2s;
}
.footer-col a:hover { color:var(--cyan); }
.footer-bottom {
  border-top:1px solid rgba(255,255,255,0.06);
  padding-top:2rem; text-align:center;
  font-size:.75rem; color:rgba(240,246,255,0.25);
}

/* ─── Scroll reveal ─────────────────────────────────────────────── */
.reveal { opacity:0; transform:translateY(30px); }

/* ─── Mobile ────────────────────────────────────────────────────── */
@media(max-width:1024px) {
  nav { padding:1rem 2rem; }
  .nav-links { display:none; }
  #hero { padding:7rem 2rem 4rem; flex-direction:column; }
  .hero-visual { display:none; }
  #stats { grid-template-columns:1fr; }
  .stat-item { border-right:none; border-bottom:1px solid var(--glass-border); }
  #features, #steps, #cta, footer { padding-left:2rem; padding-right:2rem; }
  .features-grid { grid-template-columns:1fr 1fr; }
  .steps-track { grid-template-columns:1fr 1fr; }
  .footer-grid { grid-template-columns:1fr 1fr; }
}
@media(max-width:640px) {
  .features-grid, .steps-track { grid-template-columns:1fr; }
  .footer-grid { grid-template-columns:1fr; }
  .hero-title { font-size:2.4rem; }
}
</style>
    <link rel="stylesheet" href="{{ asset('css/editorial-dark.css') }}">
</head>
<body>

<!-- Custom cursor -->
<div id="cursor">
  <div id="cursor-ring"></div>
  <div id="cursor-dot"></div>
</div>

<!-- WebGL background -->
<canvas id="bg-canvas"></canvas>

<div id="app">

  <!-- ── NAV ── -->
  <nav id="navbar">
    <div class="nav-logo">
      <div class="nav-logo-icon">🏥</div>
      <div class="nav-brand">
        <h1>HMS Enterprise</h1>
        <p>Hospital Management System</p>
      </div>
    </div>
    <div class="nav-links">
      <a href="#features">Features</a>
      <a href="{{ route('login') }}">Get Started</a>
      <a href="#cta">Contact</a>
    </div>
    <a href="{{ route('login') }}" class="btn-nav">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
      Login
    </a>
  </nav>

  <!-- ── HERO ── -->
  <section id="hero">
    <div class="hero-content">
      <div class="hero-badge"><span></span>Enterprise Healthcare Platform</div>
      <h2 class="hero-title">
        Modern Care,<br>
        <em>Intelligent</em><br>
        Management.
      </h2>
      <p class="hero-sub">
        A next-generation Hospital Management System built for the demands of modern healthcare — streamlining patients, appointments, staff, and records in one immersive platform.
      </p>
      <div class="hero-cta">
        <a href="{{ route('login') }}" class="btn-primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
          Get Started
        </a>
        <button onclick="document.getElementById('features').scrollIntoView({behavior:'smooth'})" class="btn-ghost">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          Explore Features
        </button>
      </div>
    </div>

    <!-- Floating stat cards -->
    <div class="hero-visual" id="heroVisual">
      <div class="hero-card">
        <div class="hc-row">
          <div>
            <div class="hc-label">Active Patients Today</div>
            <div class="hc-value cyan" id="count-patients">0</div>
          </div>
          <div class="hc-dot green"></div>
        </div>
        <div class="hc-bar"><div class="hc-fill f1"></div></div>
      </div>
      <div class="hero-card">
        <div class="hc-label">Appointments — This Week</div>
        <div class="hc-value teal" id="count-appts">0</div>
        <div class="hc-bar"><div class="hc-fill f2"></div></div>
      </div>
      <div class="hero-card">
        <div class="hc-row">
          <div>
            <div class="hc-label">System Status</div>
            <div class="hc-status">● All systems operational</div>
          </div>
          <div>
            <div class="hc-label">Uptime</div>
            <div class="hc-value white" style="font-size:1.2rem">99.98%</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── STATS ── -->
  <section id="stats">
    <div class="stat-item reveal">
      <span class="stat-num" data-target="1284">0</span>
      <span class="stat-label">Active Patients</span>
    </div>
    <div class="stat-item reveal">
      <span class="stat-num" data-target="150">0</span>
      <span class="stat-label">Healthcare Staff</span>
    </div>
    <div class="stat-item reveal">
      <span class="stat-num">24/7</span>
      <span class="stat-label">System Availability</span>
    </div>
  </section>

  <!-- ── FEATURES ── -->
  <section id="features">
    <div class="section-head reveal">
      <div class="section-tag">Core Capabilities</div>
      <h3 class="section-title">Everything Your Hospital Needs</h3>
      <p class="section-sub">A unified platform covering every dimension of hospital operations — built for efficiency at scale.</p>
    </div>
    <div class="features-grid">
      <div class="feat-card reveal">
        <div class="feat-icon">📊</div>
        <div class="feat-name">Live Dashboard</div>
        <p class="feat-desc">Real-time analytics and KPIs for hospital-wide operations with intelligent alerting and trend visualisation.</p>
      </div>
      <div class="feat-card reveal">
        <div class="feat-icon">👥</div>
        <div class="feat-name">Patient Directory</div>
        <p class="feat-desc">Comprehensive patient profiles with complete medical history, contact data, and real-time health status tracking.</p>
      </div>
      <div class="feat-card reveal">
        <div class="feat-icon">📅</div>
        <div class="feat-name">Smart Scheduling</div>
        <p class="feat-desc">AI-assisted appointment scheduling with calendar views, queue management, and automated patient notifications.</p>
      </div>
      <div class="feat-card reveal">
        <div class="feat-icon">📋</div>
        <div class="feat-name">Medical Reports</div>
        <p class="feat-desc">Secure digital storage for all medical reports with full-text search and instant retrieval for clinicians.</p>
      </div>
      <div class="feat-card reveal">
        <div class="feat-icon">🔐</div>
        <div class="feat-name">Secure Access</div>
        <p class="feat-desc">Enterprise-grade authentication with MFA, role-based access control, and HIPAA-aligned data protection.</p>
      </div>
      <div class="feat-card reveal">
        <div class="feat-icon">🏥</div>
        <div class="feat-name">Staff Management</div>
        <p class="feat-desc">Manage staff profiles, schedules, roles, and permissions from a single centralised administration panel.</p>
      </div>
    </div>
  </section>

  <!-- ── STEPS ── -->
  <section id="steps">
    <div class="section-head reveal">
      <div class="section-tag">Onboarding</div>
      <h3 class="section-title">Up and Running in Minutes</h3>
      <p class="section-sub">Four simple steps stand between you and full access to HMS Enterprise.</p>
    </div>
    <div class="steps-track">
      <div class="step-item reveal">
        <div class="step-num">1</div>
        <div class="step-title">Click Login</div>
        <p class="step-desc">Navigate to the secure login portal from any device or browser.</p>
      </div>
      <div class="step-item reveal">
        <div class="step-num">2</div>
        <div class="step-title">Enter Credentials</div>
        <p class="step-desc">Sign in using your hospital-issued email address and password.</p>
      </div>
      <div class="step-item reveal">
        <div class="step-num">3</div>
        <div class="step-title">Authenticate</div>
        <p class="step-desc">Complete multi-factor verification for enterprise-grade security.</p>
      </div>
      <div class="step-item reveal">
        <div class="step-num">4</div>
        <div class="step-title">Access System</div>
        <p class="step-desc">Your personalised dashboard is ready — start managing operations.</p>
      </div>
    </div>
  </section>

  <!-- ── CTA ── -->
  <section id="cta">
    <div class="cta-glass reveal">
      <h3 class="cta-title">Ready to Transform Your Hospital?</h3>
      <p class="cta-sub">Sign in to HMS Enterprise and experience a new standard of healthcare management — intelligent, secure, and built for you.</p>
      <a href="{{ route('login') }}" class="btn-primary" style="display:inline-flex;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
        Access Dashboard
      </a>
    </div>
  </section>

  <!-- ── FOOTER ── -->
  <footer>
    <div class="footer-grid">
      <div class="footer-brand">
        <h4>HMS Enterprise</h4>
        <p>Hospital Management System for modern, efficient, and patient-centred healthcare delivery.</p>
      </div>
      <div class="footer-col">
        <h5>System</h5>
        <a href="{{ route('login') }}">Login</a>
        <a href="#features">Features</a>
      </div>
      <div class="footer-col">
        <h5>Support</h5>
        <a href="#">Documentation</a>
        <a href="#">Contact Us</a>
      </div>
      <div class="footer-col">
        <h5>Legal</h5>
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
      </div>
    </div>
    <div class="footer-bottom">
      © 2024 HMS Enterprise Global Solutions. All rights reserved. | Authorized Personnel Only
    </div>
  </footer>

</div><!-- /#app -->

<script>
/* ══════════════════════════════════════════════
   THREE.JS — Particle nebula background
══════════════════════════════════════════════ */
(function() {
  const canvas = document.getElementById('bg-canvas');
  const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: false });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  renderer.setSize(innerWidth, innerHeight);

  const scene  = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(60, innerWidth/innerHeight, 0.1, 300);
  camera.position.set(0, 0, 60);

  /* Particle field */
  const COUNT  = 1600;
  const pos    = new Float32Array(COUNT * 3);
  const colors = new Float32Array(COUNT * 3);
  for (let i = 0; i < COUNT; i++) {
    const r = 50 + Math.random() * 80;
    const theta = Math.random() * Math.PI * 2;
    const phi   = Math.acos(2 * Math.random() - 1);
    pos[i*3]   = r * Math.sin(phi) * Math.cos(theta);
    pos[i*3+1] = r * Math.sin(phi) * Math.sin(theta);
    pos[i*3+2] = r * Math.cos(phi);
    const t = Math.random();
    colors[i*3]   = t < .5 ? .04 + t * .3 : .0;
    colors[i*3+1] = t < .5 ? .4  + t * .5 : .8 + t * .2;
    colors[i*3+2] = 1.0;
  }
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  geo.setAttribute('color',    new THREE.BufferAttribute(colors, 3));
  const mat = new THREE.PointsMaterial({ size:.22, vertexColors:true, transparent:true, opacity:.65, sizeAttenuation:true });
  scene.add(new THREE.Points(geo, mat));

  /* DNA-like helix lines */
  const helixGeo = new THREE.BufferGeometry();
  const hPos = [];
  for (let i = 0; i < 300; i++) {
    const t = i / 300 * Math.PI * 8 - Math.PI * 4;
    hPos.push(Math.cos(t)*10, t * 2.5, Math.sin(t)*10);
    hPos.push(Math.cos(t+Math.PI)*10, t * 2.5, Math.sin(t+Math.PI)*10);
  }
  helixGeo.setAttribute('position', new THREE.Float32BufferAttribute(hPos, 3));
  const helixMat = new THREE.LineBasicMaterial({ color: 0x00d4ff, transparent:true, opacity:.12 });
  scene.add(new THREE.LineSegments(helixGeo, helixMat));

  /* Floating torus */
  const torus = new THREE.Mesh(
    new THREE.TorusGeometry(18, .4, 8, 80),
    new THREE.MeshBasicMaterial({ color: 0x0a4aff, transparent:true, opacity:.18, wireframe:false })
  );
  torus.rotation.x = Math.PI / 3;
  scene.add(torus);

  const torus2 = new THREE.Mesh(
    new THREE.TorusGeometry(28, .2, 6, 100),
    new THREE.MeshBasicMaterial({ color: 0x00d4ff, transparent:true, opacity:.08 })
  );
  torus2.rotation.x = -Math.PI / 5;
  torus2.rotation.z = Math.PI / 6;
  scene.add(torus2);

  /* Mouse parallax */
  let mx = 0, my = 0;
  window.addEventListener('mousemove', e => {
    mx = (e.clientX / innerWidth  - .5) * 2;
    my = (e.clientY / innerHeight - .5) * 2;
  });

  window.addEventListener('resize', () => {
    renderer.setSize(innerWidth, innerHeight);
    camera.aspect = innerWidth / innerHeight;
    camera.updateProjectionMatrix();
  });

  let t = 0;
  (function tick() {
    requestAnimationFrame(tick);
    t += .006;
    torus.rotation.z  += .002;
    torus2.rotation.y += .0015;
    scene.rotation.y   += (mx * .04 - scene.rotation.y) * .03;
    scene.rotation.x   += (-my * .02 - scene.rotation.x) * .03;
    camera.position.z  = 60 + Math.sin(t * .3) * 4;
    renderer.render(scene, camera);
  })();
})();

/* ══════════════════════════════════════════════
   GSAP — Scroll reveals
══════════════════════════════════════════════ */
gsap.registerPlugin(ScrollTrigger);

document.querySelectorAll('.reveal').forEach((el, i) => {
  gsap.fromTo(el,
    { opacity:0, y:40 },
    { opacity:1, y:0, duration:.9, ease:'power3.out',
      scrollTrigger: { trigger: el, start:'top 88%', toggleActions:'play none none none' },
      delay: (i % 3) * 0.1
    }
  );
});

/* Hero entrance */
gsap.fromTo('.hero-badge', { opacity:0, y:20 }, { opacity:1, y:0, duration:.8, delay:.3 });
gsap.fromTo('.hero-title',  { opacity:0, y:40 }, { opacity:1, y:0, duration:1,  delay:.5 });
gsap.fromTo('.hero-sub',    { opacity:0, y:30 }, { opacity:1, y:0, duration:.8, delay:.7 });
gsap.fromTo('.hero-cta',    { opacity:0, y:20 }, { opacity:1, y:0, duration:.7, delay:.9 });

/* Hero cards stagger */
gsap.fromTo('.hero-card', { opacity:0, x:60 },
  { opacity:1, x:0, duration:.9, stagger:.15, delay:1.1, ease:'power3.out' });

/* Floating animation for hero cards */
gsap.to('#heroVisual', {
  y: -12, duration:3, ease:'sine.inOut', yoyo:true, repeat:-1
});

/* ══════════════════════════════════════════════
   Counter animation
══════════════════════════════════════════════ */
function animateCount(el, target, suffix) {
  let start = 0;
  const dur = 2000;
  const step = ts => {
    if (!start) start = ts;
    const p = Math.min((ts - start) / dur, 1);
    el.textContent = Math.floor(p * target) + (suffix || '');
    if (p < 1) requestAnimationFrame(step);
    else el.textContent = target + (suffix || '');
  };
  requestAnimationFrame(step);
}

/* Stat numbers */
document.querySelectorAll('[data-target]').forEach(el => {
  const io = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting) {
      animateCount(el, +el.dataset.target, el.dataset.suffix || '');
      io.disconnect();
    }
  }, { threshold: .5 });
  io.observe(el);
});

/* Hero card counters */
const ioHero = new IntersectionObserver(entries => {
  if (entries[0].isIntersecting) {
    animateCount(document.getElementById('count-patients'), 284);
    animateCount(document.getElementById('count-appts'), 47);
    ioHero.disconnect();
  }
}, { threshold: .3 });
ioHero.observe(document.getElementById('hero'));

/* ══════════════════════════════════════════════
   Cursor
══════════════════════════════════════════════ */
const cursorDot  = document.getElementById('cursor-dot');
const cursorRing = document.getElementById('cursor-ring');
let cx = 0, cy = 0, rx = 0, ry = 0;
document.addEventListener('mousemove', e => { cx = e.clientX; cy = e.clientY; });
(function loop() {
  requestAnimationFrame(loop);
  rx += (cx - rx) * .15;
  ry += (cy - ry) * .15;
  cursorDot.style.left  = cx + 'px';
  cursorDot.style.top   = cy + 'px';
  cursorRing.style.left = rx + 'px';
  cursorRing.style.top  = ry + 'px';
})();
document.querySelectorAll('a, button, .feat-card, .hero-card').forEach(el => {
  el.addEventListener('mouseenter', () => {
    cursorRing.style.width  = '56px';
    cursorRing.style.height = '56px';
    cursorRing.style.borderColor = 'rgba(0,212,255,.8)';
  });
  el.addEventListener('mouseleave', () => {
    cursorRing.style.width  = '36px';
    cursorRing.style.height = '36px';
    cursorRing.style.borderColor = 'rgba(0,212,255,.5)';
  });
});

/* ══════════════════════════════════════════════
   Navbar scroll shrink
══════════════════════════════════════════════ */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.style.background = scrollY > 40
    ? 'rgba(2,13,31,0.92)' : 'rgba(2,13,31,0.6)';
});

/* Leftover dummy navigation removed */
</script>
</body>
</html>