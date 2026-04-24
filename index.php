<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'CMS — Courier Management System';
$role = 'public';

$adminLink = !empty($_SESSION['admin_id']) ? 'admin/dashboard.php' : 'admin/login.php';
$agentLink = !empty($_SESSION['agent_id']) ? 'agent/dashboard.php' : 'agent/login.php';
$userLink = !empty($_SESSION['user_id']) ? 'user/dashboard.php' : 'user/login.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="CMS Courier Management System — Track shipments, manage agents, and streamline logistics across Pakistan.">
  <title>CMS — Courier Management System</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  <link rel="stylesheet"
    href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/css/style.css">
  <style>
    /* ════════════════════════════════════════════════════════════════
       HOMEPAGE-ONLY STYLES (B&W)
       ════════════════════════════════════════════════════════════════ */
    body {
      margin: 0;
    }

    /* ── Page Wipe ── */
    .page-wipe {
      position: fixed;
      inset: 0;
      z-index: 9990;
      background: #ffffff;
      transform: translateX(-101%);
      pointer-events: none;
      will-change: transform;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .page-wipe__logo {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 2.8rem;
      font-weight: 800;
      color: #000000;
      letter-spacing: .08em;
      opacity: 0;
      transform: scale(0.92);
      transition: opacity 0.2s ease 0.15s, transform 0.3s ease 0.15s;
      user-select: none;
    }

    .page-wipe.wipe-enter .page-wipe__logo,
    .page-wipe.is-wiping .page-wipe__logo {
      opacity: 1;
      transform: scale(1);
    }

    @keyframes wipeIn {
      0%   { transform: translateX(-101%); }
      100% { transform: translateX(0%); }
    }
    @keyframes wipeOut {
      0%   { transform: translateX(0%); }
      100% { transform: translateX(101%); }
    }

    .page-wipe.is-wiping {
      animation: wipeIn 0.75s cubic-bezier(0.77, 0, 0.175, 1) forwards;
    }
    .page-wipe.wipe-enter {
      animation: wipeIn 0.75s cubic-bezier(0.77, 0, 0.175, 1) forwards;
    }
    .page-wipe.wipe-leave {
      animation: wipeOut 0.75s cubic-bezier(0.77, 0, 0.175, 1) forwards;
    }

    /* ── 9to5 Sticky Header ── */
    .home-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 500;
      height: 62px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2.5rem;
      background: rgba(8, 8, 8, 0.88);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.07);
      transition: background .3s, border-color .3s;
    }

    .home-header.scrolled {
      background: rgba(8, 8, 8, 0.98);
      border-bottom-color: rgba(255, 255, 255, 0.12);
    }

    .home-header__logo {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 1.55rem;
      font-weight: 800;
      letter-spacing: .08em;
      color: #ffffff;
      text-decoration: none;
      transition: opacity .2s;
    }

    .home-header__logo:hover {
      opacity: 0.6;
    }

    /* Menu trigger */
    .home-header__trigger {
      display: flex;
      align-items: center;
      gap: .65rem;
      background: transparent;
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #e0e0e0;
      font-family: 'IBM Plex Mono', monospace;
      font-size: .68rem;
      font-weight: 600;
      letter-spacing: .14em;
      text-transform: uppercase;
      padding: .45rem .95rem;
      border-radius: 999px;
      cursor: pointer;
      transition: all .25s;
    }

    .home-header__trigger:hover {
      border-color: #fff;
      color: #fff;
    }

    /* Animated burger lines */
    .trigger-lines {
      display: flex;
      flex-direction: column;
      gap: 4px;
      width: 18px;
    }

    .trigger-lines span {
      display: block;
      height: 1.5px;
      background: currentColor;
      border-radius: 2px;
      transition: transform .35s cubic-bezier(0.77, 0, 0.175, 1), opacity .2s;
      transform-origin: center;
    }

    .home-header__trigger.is-open .trigger-lines span:nth-child(1) {
      transform: translateY(5.5px) rotate(45deg);
    }

    .home-header__trigger.is-open .trigger-lines span:nth-child(2) {
      opacity: 0;
      transform: scaleX(0);
    }

    .home-header__trigger.is-open .trigger-lines span:nth-child(3) {
      transform: translateY(-5.5px) rotate(-45deg);
    }

    /* ── Full-Screen Mega Menu ── */
    .home-mega {
      position: fixed;
      inset: 0;
      z-index: 490;
      background: #1C1C1C;
      display: flex;
      align-items: center;
      pointer-events: none;
      opacity: 0;
      clip-path: polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%);
    }

    .home-mega__inner {
      width: 100%;
      max-width: 920px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
      padding: 100px 2.5rem 3rem;
      opacity: 0.25;
      transform: translateX(-100px) translateY(-100px) scale(1.5) rotate(-15deg);
    }

    .home-mega__nav {
      display: flex;
      flex-direction: column;
      gap: .15rem;
    }

    .home-mega__link-wrapper {
      display: block;
      overflow: hidden;
      padding-top: 0.2rem;
    }

    .home-mega__link {
      display: flex;
      align-items: flex-start;
      gap: 1.5rem;
      text-decoration: none;
      color: rgba(255, 255, 255, 0.35);
      font-family: 'Barlow Condensed', sans-serif;
      font-size: clamp(3rem, 7.5vw, 6.5rem);
      font-weight: 800;
      letter-spacing: -0.03em;
      line-height: 0.9;
      text-transform: uppercase;
      padding: .28rem 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      transition: color .3s cubic-bezier(0.23, 1, 0.32, 1);
      transform: translateY(120%);
      will-change: transform;
    }

    .home-mega__link:hover {
      color: #ffffff;
    }

    .home-mega__num {
      font-family: 'IBM Plex Mono', monospace;
      font-size: clamp(1rem, 1.5vw, 1.8rem);
      color: rgba(255, 255, 255, 0.25);
      letter-spacing: .06em;
      min-width: 40px;
      margin-top: 0.05em;
    }

    /* Wipe trigger links inside menu: show arrow on hover */
    .home-mega__link.wipe-trigger::after {
      content: '→';
      font-family: 'IBM Plex Mono', monospace;
      font-size: .7rem;
      opacity: 0;
      transform: translateX(-6px);
      transition: opacity .2s, transform .2s;
      margin-left: auto;
      align-self: center;
    }

    .home-mega__link.wipe-trigger:hover::after {
      opacity: 0.5;
      transform: translateX(0);
    }

    .home-mega__footer {
      border-top: 1px solid rgba(255, 255, 255, 0.07);
      padding-top: 1.5rem;
      font-family: 'IBM Plex Mono', monospace;
      font-size: .62rem;
      color: rgba(255, 255, 255, 0.18);
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    /* ── Main Page Wrapper ── */
    .page-main {
      will-change: transform, opacity;
      transform-origin: 50% 50% 0;
      background: #080808; /* Fallback for when the page scales away */
    }

    .word-mask {
      display: inline-block;
      overflow: hidden;
      vertical-align: top;
      padding-top: 0.1em;
      margin-right: 0.15em;
    }
    .hero-word {
      display: inline-block;
      will-change: transform;
      transform: translateY(120%);
    }

    /* ── Hero ── */
    .hero {
      min-height: 88vh;
      padding-top: 62px;
      /* account for fixed header */
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding-left: 2rem;
      padding-right: 2rem;
      position: relative;
      overflow: hidden;
      background: radial-gradient(ellipse 80% 60% at 50% -10%, rgba(255, 255, 255, .05) 0%, transparent 70%),
        linear-gradient(180deg, rgba(255, 255, 255, 0.03) 0%, #080808 100%);
    }

    .hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        repeating-linear-gradient(0deg, transparent, transparent 39px, rgba(255, 255, 255, .02) 39px, rgba(255, 255, 255, .02) 40px),
        repeating-linear-gradient(90deg, transparent, transparent 39px, rgba(255, 255, 255, .02) 39px, rgba(255, 255, 255, .02) 40px);
      pointer-events: none;
    }

    .hero__eyebrow {
      font-size: .72rem;
      letter-spacing: .28em;
      text-transform: uppercase;
      color: #aaa;
      border: 1px solid rgba(255, 255, 255, 0.15);
      background: rgba(255, 255, 255, 0.04);
      padding: .35rem 1rem;
      border-radius: 999px;
      margin-bottom: 1.5rem;
    }

    .hero h1 {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: clamp(3rem, 8vw, 6.5rem);
      font-weight: 800;
      letter-spacing: .04em;
      line-height: .95;
      color: #ffffff;
      margin-bottom: 1rem;
    }

    .hero h1 span {
      color: rgba(255, 255, 255, 0.55);
    }

    .hero__sub {
      font-family: 'IBM Plex Mono', monospace;
      font-size: .88rem;
      color: #555;
      max-width: 540px;
      margin: 0 auto 2.5rem;
      line-height: 1.75;
    }

    .hero__portals {
      display: flex;
      gap: 1.25rem;
      flex-wrap: wrap;
      justify-content: center;
    }

    /* ── Portal Cards ── */
    .portal-card {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 12px;
      padding: 2.5rem 2rem;
      width: 280px;
      text-align: center;
      transition: transform .22s, border-color .22s, box-shadow .22s;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1rem;
      position: relative;
      overflow: hidden;
    }

    .portal-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: #ffffff;
      transform: scaleX(0);
      transform-origin: left;
      transition: transform .3s;
    }

    .portal-card:hover {
      transform: translateY(-6px);
      border-color: rgba(255, 255, 255, 0.2);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.5);
    }

    .portal-card:hover::after {
      transform: scaleX(1);
    }

    .portal-card__icon {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.75rem;
    }

    .portal-card h2 {
      font-size: 1.6rem;
      font-weight: 800;
      letter-spacing: .06em;
      color: #fff;
    }

    .portal-card p {
      font-size: .78rem;
      color: #555;
      line-height: 1.6;
    }

    /* Portal plain link (agent/user — no filled style) */
    .portal-plain-link {
      color: #555;
      font-size: .82rem;
      font-weight: 500;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      transition: color .2s;
      width: 100%;
      justify-content: center;
      padding: .4rem 0;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
      margin-top: .25rem;
    }

    .portal-plain-link:hover {
      color: #ddd;
    }

    /* ── Why Choose Us — Looping Words ── */
    .why-section {
      background: #080808;
      padding: 7rem 2rem;
      border-top: 1px solid rgba(255,255,255,0.05);
      position: relative;
      overflow: hidden;
    }

    .why-section::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse 80% 50% at 50% 100%, rgba(255,255,255,0.025), transparent 70%);
      pointer-events: none;
    }

    .why-inner {
      max-width: 1100px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4rem;
      align-items: center;
    }

    .why-left {
      position: relative;
    }

    .why-eyebrow {
      font-family: 'IBM Plex Mono', monospace;
      font-size: .65rem;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.3);
      margin-bottom: 1.25rem;
    }

    .why-headline {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: clamp(2.2rem, 4.5vw, 3.8rem);
      font-weight: 800;
      line-height: 1.05;
      color: #fff;
      letter-spacing: .03em;
      margin-bottom: 1.5rem;
    }

    .why-headline span {
      color: rgba(255,255,255,0.35);
    }

    .why-desc {
      font-family: 'IBM Plex Mono', monospace;
      font-size: .8rem;
      color: #444;
      line-height: 1.9;
      max-width: 380px;
    }

    /* ── Single-Column Word Looper (reference: osmo-looping-words style) ── */
    .why-right {
      position: relative;
    }

    /* The visible viewport window */
    .why-looper-wrap {
      overflow: hidden;
      /* Show current word + a peek (~40%) of the next word */
      height: 228px;
      position: relative;
      border-top: 1px solid rgba(255,255,255,0.07);
      border-bottom: 1px solid rgba(255,255,255,0.07);
    }

    /* Scrolling column */
    .why-looper-track {
      display: flex;
      flex-direction: column;
      transition: transform 0.72s cubic-bezier(0.77, 0, 0.175, 1);
    }

    /* Each word row */
    .why-looper-word {
      height: 148px;
      display: flex;
      align-items: center;
      gap: 1.25rem;
      flex-shrink: 0;
      font-family: 'Barlow Condensed', sans-serif;
      font-size: clamp(2.8rem, 5.5vw, 4.8rem);
      font-weight: 800;
      letter-spacing: .03em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.12);
      filter: blur(5px);
      /* smooth color + blur transitions */
      transition: color 0.55s ease, filter 0.55s ease;
      white-space: nowrap;
    }

    .why-looper-word .wl-num {
      font-family: 'IBM Plex Mono', monospace;
      font-size: .6rem;
      color: rgba(255,255,255,0.2);
      letter-spacing: .12em;
      min-width: 28px;
      align-self: flex-end;
      padding-bottom: .5rem;
      flex-shrink: 0;
    }

    /* Active word — full white, no blur */
    .why-looper-word.is-active {
      color: #ffffff;
      filter: blur(0);
    }

    /* Next word (peek at bottom) — dim, slight blur */
    .why-looper-word.is-next {
      color: rgba(255,255,255,0.28);
      filter: blur(2.5px);
    }

    @media (max-width: 860px) {
      .why-inner { grid-template-columns: 1fr; gap: 2.5rem; }
      .why-looper-word { font-size: clamp(2rem, 8vw, 3.5rem); height: 120px; }
      .why-looper-wrap { height: 186px; }
    }
    @media (max-width: 560px) {
      .why-looper-word { font-size: 2rem; height: 100px; }
      .why-looper-wrap { height: 154px; }
    }

    /* ── Stats Strip ── */
    .stats-strip {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 3rem;
      padding: 3rem 2rem;
      background: #080808;
      border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }

    .stat-item {
      text-align: center;
    }

    .stat-item__value {
      font-family: 'Barlow Condensed', sans-serif;
      font-size: 3.5rem;
      font-weight: 800;
      color: #ffffff;
      line-height: 1;
    }

    .stat-item__label {
      font-size: .72rem;
      color: #444;
      text-transform: uppercase;
      letter-spacing: .14em;
      margin-top: .3rem;
    }

    /* ── Footer ── */
    .landing-footer {
      text-align: center;
      padding: 2rem;
      font-size: .75rem;
      color: #333;
      border-top: 1px solid rgba(255, 255, 255, 0.07);
    }

    .landing-footer a {
      color: #555;
      text-decoration: none;
      transition: color .2s;
    }

    .landing-footer a:hover {
      color: #ddd;
    }

    @media (max-width: 700px) {
      .hero__portals {
        flex-direction: column;
        align-items: center;
      }

      .portal-card {
        width: 100%;
        max-width: 340px;
      }

      .home-header {
        padding: 0 1.25rem;
      }

      .home-mega__inner {
        padding: 90px 1.25rem 2rem;
      }

      .home-mega__link {
        font-size: clamp(1.8rem, 9vw, 2.8rem);
      }

      .trigger-label {
        display: none;
      }

      .home-header__trigger {
        gap: 0;
        padding: .45rem .75rem;
      }
    }
  </style>
</head>

<body>

  <!-- Page Wipe Overlay -->
  <div class="page-wipe" id="pageWipe">
    <span class="page-wipe__logo">⧡ CMS</span>
  </div>

  <!-- ═══ 9to5 STICKY HEADER ════════════════════════════════════════ -->
  <header class="home-header" id="homeHeader">
    <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/index.php" class="home-header__logo">⬡
      CMS</a>
    <button class="home-header__trigger" id="menuTrigger" aria-expanded="false" aria-label="Open menu">
      <span class="trigger-label">MENU</span>
      <span class="trigger-lines">
        <span></span><span></span><span></span>
      </span>
    </button>
  </header>

  <!-- ═══ FULL-SCREEN MEGA MENU ══════════════════════════════════════ -->
  <div class="home-mega" id="homeMega" aria-hidden="true">
    <div class="home-mega__inner">
      <nav class="home-mega__nav">
        <div class="home-mega__link-wrapper">
          <a href="#" class="home-mega__link scroll-link">
            <span class="home-mega__num">01</span>Home
          </a>
        </div>
        <div class="home-mega__link-wrapper">
          <a href="#features" class="home-mega__link scroll-link">
            <span class="home-mega__num">02</span>Why Choose CMS
          </a>
        </div>
        <div class="home-mega__link-wrapper">
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $adminLink ?>"
            class="home-mega__link wipe-trigger" id="adminMenuLink">
            <span class="home-mega__num">03</span>Admin Portal
          </a>
        </div>
        <div class="home-mega__link-wrapper">
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $agentLink ?>"
            class="home-mega__link wipe-trigger" id="agentMenuLink">
            <span class="home-mega__num">04</span>Agent Portal
          </a>
        </div>
        <div class="home-mega__link-wrapper">
          <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $userLink ?>"
            class="home-mega__link wipe-trigger" id="userMenuLink">
            <span class="home-mega__num">05</span>User Portal
          </a>
        </div>
      </nav>
      <div class="home-mega__footer">⬡ CMS — Courier Management System</div>
    </div>
  </div>

  <!-- ═══ MAIN PAGE CONTENT (ANIMATED GSAP) ═════════════════════════ -->
  <main class="page-main">

  <!-- ═══ HERO ══════════════════════════════════════════════════════ -->
  <section class="hero">
    <div class="hero__eyebrow" style="opacity: 0;">⬡ Courier Management System v2.0</div>
    <h1 id="heroH1">
      <div class="word-mask"><span class="hero-word">MOVE</span></div>
      <div class="word-mask"><span class="hero-word">CARGO.</span></div>
      <br>
      <div class="word-mask"><span class="hero-word">MOVE</span></div>
      <div class="word-mask"><span class="hero-word">FASTER.</span></div>
    </h1>
    <p class="hero__sub" style="opacity: 0;">
      Enterprise-grade logistics management for admins, agents, and customers.
      Real-time tracking, automated notifications, and complete shipment control.
    </p>

    <!-- Portal Cards -->
    <div class="hero__portals" id="portals" style="opacity: 0;">
      <!-- Admin — filled primary button -->
      <div class="portal-card" data-tilt>
        <div class="portal-card__icon">🛡</div>
        <h2>ADMIN</h2>
        <p>Full system control — manage all shipments, agents, customers, and generate reports.</p>
        <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $adminLink ?>"
          class="btn btn--primary btn--lg wipe-trigger" id="adminLoginBtn">Admin Login →</a>
      </div>

      <!-- Agent — same primary button style as Admin -->
      <div class="portal-card" data-tilt>
        <div class="portal-card__icon">📦</div>
        <h2>AGENT</h2>
        <p>Branch operations — book couriers, update statuses, and manage your city's shipments.</p>
        <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $agentLink ?>"
          class="btn btn--primary btn--lg wipe-trigger" id="agentLoginBtn">Agent Login →</a>
      </div>

      <!-- User — same primary button style as Admin -->
      <div class="portal-card" data-tilt>
        <div class="portal-card__icon">🔍</div>
        <h2>USER</h2>
        <p>Track your shipments in real-time with a visual timeline. Register for a personal dashboard.</p>
        <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $userLink ?>"
          class="btn btn--primary btn--lg wipe-trigger" id="userLoginBtn">User Login →</a>
      </div>
    </div>
  </section>

  <!-- ═══ STATS ════════════════════════════════════════════════════ -->
  <div class="stats-strip">
    <div class="stat-item">
      <div class="stat-item__value"><span data-count="10000">0</span>+</div>
      <div class="stat-item__label">Shipments Delivered</div>
    </div>
    <div class="stat-item">
      <div class="stat-item__value"><span data-count="3">0</span></div>
      <div class="stat-item__label">Branch Cities</div>
    </div>
    <div class="stat-item">
      <div class="stat-item__value"><span data-count="99">0</span>.2%</div>
      <div class="stat-item__label">On-Time Rate</div>
    </div>
    <div class="stat-item">
      <div class="stat-item__value">24/7</div>
      <div class="stat-item__label">Tracking Support</div>
    </div>
  </div>

  <!-- ═══ WHY CHOOSE US ═══════════════════════════════════════════ -->
  <section class="why-section" id="features">
    <div class="why-inner">
      <!-- Left: Static Headline -->
      <div class="why-left" data-aos="fade-right">
        <div class="why-eyebrow">Why choose us</div>
        <h2 class="why-headline">Built for<br><span>logistics that</span><br>never stops.</h2>
        <p class="why-desc">CMS is engineered for speed, security, and scale — giving every role the tools they need, right when they need them.</p>
      </div>

      <!-- Right: Single-Column Word Looper -->
      <div class="why-right" data-aos="fade-left" data-aos-delay="100">
        <div class="why-looper-wrap">
          <div class="why-looper-track" id="whyLooperTrack">
            <div class="why-looper-word is-active"><span class="wl-num">01</span>Real-Time Tracking</div>
            <div class="why-looper-word is-next"><span class="wl-num">02</span>Secure &amp; Role-Based</div>
            <div class="why-looper-word"><span class="wl-num">03</span>SMS Notifications</div>
            <div class="why-looper-word"><span class="wl-num">04</span>Detailed Reports</div>
            <div class="why-looper-word"><span class="wl-num">05</span>Multi-City Branches</div>
            <div class="why-looper-word"><span class="wl-num">06</span>Print Ready</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ FOOTER ══════════════════════════════════════════════════ -->
  <footer class="landing-footer">
    <p>&copy; <?= date('Y') ?> CMS Courier Management System. Built for logistics professionals.</p>
    <p style="margin-top:.4rem;">
      &middot; <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $adminLink ?>">Admin</a>
      &middot; <a href="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/<?= $agentLink ?>">Agent</a>
    </p>
  </footer>
  
  </main>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js" defer></script>
  <script src="/E-Project%20(Saad)%20(new%20menu)/E-Project%20(unfinished%20files)/courier-system/assets/js/main.js" defer></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      // ── AOS Init ────────────────────────────────────────────────────────────
      if (typeof AOS !== 'undefined') {
        AOS.init({ once: true, duration: 700, offset: 60 });
      }

      // ── Header scroll darkening ────────────────────────────────────────────
      const homeHeader = document.getElementById('homeHeader');
      if (homeHeader) {
        window.addEventListener('scroll', () => {
          homeHeader.classList.toggle('scrolled', window.scrollY > 30);
        }, { passive: true });
      }


      // ── Landing Page Mega Menu (Studio Namma Replication) ──────────────────
      const trigger  = document.getElementById('menuTrigger');
      const homeMega = document.getElementById('homeMega');
      const container = document.querySelector('.page-main');
      const menuContent = document.querySelector('.home-mega__inner');
      const links = gsap.utils.toArray('.home-mega__link');
      
      const heroWords = gsap.utils.toArray('.hero-word');
      const heroPanels = gsap.utils.toArray(['.hero__eyebrow', '.hero__sub', '.hero__portals', '.stats-strip']);

      let isOpen = false;
      let isAnimating = false;

      // Initial sequential entrance on page load
      function playHeroIn(delay = 0) {
        const tl = gsap.timeline();
        tl.set(heroPanels, { y: 20, opacity: 0 });
        tl.to(heroWords, { y: "0%", duration: 1.2, delay: delay, stagger: 0.1, ease: "power4.out" });
        tl.to(heroPanels, { y: 0, opacity: 1, duration: 1.2, stagger: 0.15, ease: "power3.out" }, "-=0.8");
      }
      playHeroIn(0.2); // Start load animation naturally

      // Hero sequence exit (fade panels down, words sweep down)
      function playHeroOut() {
        if (!heroWords.length) return;
        const tl = gsap.timeline();
        tl.to(heroPanels, { y: 20, opacity: 0, duration: 0.6, stagger: -0.1, ease: "power3.in" });
        tl.to(heroWords, { y: "120%", duration: 0.8, stagger: -0.05, ease: "power4.in" }, "-=0.4");
        return tl;
      }

      function openHomeMega() {
        if (!homeMega || !trigger || !container || isAnimating) return;
        isAnimating = true;
        isOpen = true;
        
        homeMega.style.pointerEvents = "auto";
        homeMega.setAttribute('aria-hidden', 'false');
        trigger.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';

        gsap.set(homeMega, { opacity: 1, clipPath: "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)" });
        gsap.set(menuContent, { rotation: -15, x: -100, y: -100, scale: 1.5, opacity: 0.25 });
        gsap.set(container, { transformOrigin: "50% 50% 0" });

        // Extracted Namma Hero Exit: Animate text/panels sequentially
        playHeroOut();

        const tl = gsap.timeline({
          defaults: { ease: "power4.inOut", duration: 2 },
          onComplete: () => { isAnimating = false; }
        });

        // Use slightly smaller offsets for mobile to prevent overflow breakage
        const rot = 10;
        const mainX = window.innerWidth <= 768 ? 100 : 300;
        const mainY = window.innerWidth <= 768 ? 150 : 450;

        // Animate the container immediately to match the reference site's exact timings 
        tl.to(container,   { rotation: rot, x: mainX, y: mainY, opacity: 0, scale: 1.5 }, 0.2);
        tl.to(menuContent, { rotation: 0,  x: 0,   y: 0,   scale: 1,     opacity: 1   }, 0.2);
        tl.to(homeMega,    { clipPath: "polygon(0% 0%, 100% 0%, 100% 175%, 0% 100%)" }, 0.2);

        gsap.killTweensOf(links);
        const tlLinks = gsap.timeline({ defaults: { ease: "power4.out" } });
        tlLinks.set(links, { y: "120%" });
        tlLinks.to(links, { y: "0%", duration: 1.5, delay: 0.8, stagger: 0.05, overwrite: "auto" });
      }

      function closeHomeMega() {
        if (!homeMega || !trigger || !container || isAnimating || !isOpen) return;
        isAnimating = true;

        const tl = gsap.timeline({
          defaults: { ease: "power4.inOut", duration: 2 },
          onComplete: () => {
            isOpen = false;
            isAnimating = false;
            homeMega.style.pointerEvents = "none";
            document.body.style.overflow = '';
            homeMega.setAttribute('aria-hidden', 'true');
            trigger.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            
            gsap.set(links, { clearProps: "transform" });
            gsap.set(menuContent,  { clearProps: "transform,opacity" });
            gsap.set(homeMega,  { clearProps: "clipPath,opacity" });
            gsap.set(container,    { clearProps: "transform,opacity" });
            
            // Wait slightly before panels fade in, after rotation finishes
            setTimeout(() => { playHeroIn(); }, 150);
          }
        });

        // Animate out exactly in reverse of how it came in
        tl.to(container,   { rotation: 0,  x: 0,  y: 0,  scale: 1,  opacity: 1 }, 0);
        tl.to(menuContent, { rotation: -15, x: -100, y: -100, scale: 1.5, opacity: 0.25 }, 0);
        tl.to(homeMega,    { clipPath: "polygon(0% 0%, 100% 0%, 100% 0%, 0% 0%)" }, 0);
      }

      if (trigger && homeMega) {
        trigger.addEventListener('click', () => {
          isOpen ? closeHomeMega() : openHomeMega();
        });
        document.addEventListener('keydown', e => { 
          if (e.key === 'Escape' && isOpen) closeHomeMega(); 
        });
      }

      // Close mega menu on any link click but ensure animation finishes before navigate
      document.querySelectorAll('.home-mega__link').forEach(link => {
        link.addEventListener('click', e => {
          const href = link.getAttribute('href') || '';
          if (isOpen && !isAnimating) {
            e.preventDefault();
            closeHomeMega();
            // Wait approximately the animation out duration before navigating/scrolling
            setTimeout(() => {
              if (href === '#') {
                window.scrollTo({ top: 0, behavior: 'smooth' });
              } else if (href.startsWith('#')) {
                const target = document.querySelector(href);
                if (target) {
                  const offset = (homeHeader ? homeHeader.offsetHeight : 62) + 20;
                  window.scrollTo({
                    top: target.getBoundingClientRect().top + window.scrollY - offset,
                    behavior: 'smooth'
                  });
                }
              } else {
                window.location.href = href;
              }
            }, 1000); // Navigation fires mid-way so it feels natural before it completely fades
          }
        });
      });

      // ── Why Choose Us — Seamless Infinite Word Looper ──────────────────────
      // Matches osmo-looping-words behaviour:
      //   • Active word: full-white, no blur  
      //   • Next word (peek): dim + slight blur
      //   • All others: very dim + heavy blur
      //   • Smooth vertical scroll; seamless via JS-cloned tail elements
      const looperTrack = document.getElementById('whyLooperTrack');
      if (looperTrack) {
        const ITEM_H  = 148;  // px — must match CSS .why-looper-word { height }
        const CYCLE   = 2600; // ms between advances

        // Clone all original words to the tail so the reset snap is invisible
        const origWords = Array.from(looperTrack.children);
        origWords.forEach(w => looperTrack.appendChild(w.cloneNode(true)));

        const TOTAL_ORIGINAL = origWords.length; // 6
        let idx = 0;

        // Helper — refresh active/next classes across ALL items (originals + clones)
        function refreshClasses(activeIdx) {
          const all = looperTrack.querySelectorAll('.why-looper-word');
          all.forEach((w, i) => {
            w.classList.remove('is-active', 'is-next');
            if (i === activeIdx)         w.classList.add('is-active');
            else if (i === activeIdx + 1) w.classList.add('is-next');
          });
        }

        refreshClasses(0); // initial state

        function advanceLooper() {
          idx++;

          // Animate track position
          looperTrack.style.transition = 'transform 0.72s cubic-bezier(0.77, 0, 0.175, 1)';
          looperTrack.style.transform  = `translateY(-${idx * ITEM_H}px)`;
          refreshClasses(idx);

          // When we've consumed all originals, snap silently back to position 0
          if (idx >= TOTAL_ORIGINAL) {
            setTimeout(() => {
              // Disable transition for instant snap
              looperTrack.style.transition = 'none';
              looperTrack.style.transform  = 'translateY(0)';
              void looperTrack.offsetWidth; // force reflow
              refreshClasses(0);
              idx = 0;
              // Re-enable transition on the next frame
              requestAnimationFrame(() => {
                looperTrack.style.transition = '';
              });
            }, 730); // slightly longer than the animation duration
          }
        }

        setInterval(advanceLooper, CYCLE);
      }
    });
  </script>

</body>

</html>