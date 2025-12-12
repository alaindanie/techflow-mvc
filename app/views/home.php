<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>TechFlow - Solidarité Citoyenne</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <style>
        /* Style pour les boutons d'action du chatbot */
        .cb-action {
          background: linear-gradient(90deg, #2563eb, #1d4ed8);
          color: #fff;
          border: none;
          border-radius: 999px;
          padding: 0.6em 1.3em;
          margin: 0.25em 0.25em 0 0;
          font-size: 1em;
          font-weight: 600;
          cursor: pointer;
          box-shadow: 0 2px 8px rgba(37,99,235,0.10);
          transition: background 0.2s, transform 0.15s;
          display: inline-block;
        }
        .cb-action:hover {
          background: #1d4ed8;
          transform: translateY(-2px) scale(1.04);
        }
    /* ---------- Variables & reset ---------- */
    :root {
      --blue-950: #020617;
      --blue-900: #0f172a;
      --blue-800: #1e293b;
      --blue-700: #1d4ed8;
      --blue-600: #2563eb;
      --blue-500: #3b82f6;
      --blue-100: #dbeafe;
      --white: #ffffff;
      --green-500: #10b981;
      --orange-500: #f59e0b;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI",
        sans-serif;
      background: #0b1120;
      color: var(--white);
      line-height: 1.5;
    }

    img {
      max-width: 100%;
      display: block;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    /* ---------- Layout helpers ---------- */
    .container {
      max-width: 1120px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      border-radius: 999px;
      padding: 0.75rem 1.5rem;
      font-weight: 600;
      border: 1px solid transparent;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease,
        transform 0.1s ease;
      font-size: 0.95rem;
      white-space: nowrap;
    }

    .btn-primary {
      background: linear-gradient(90deg, var(--blue-700), var(--blue-600));
      color: white;
      box-shadow: 0 8px 24px rgba(37,99,235,0.18);
    }

    .btn-primary:hover {
      transform: translateY(-4px) scale(1.02);
      box-shadow: 0 14px 36px rgba(37,99,235,0.22);
    }

    .btn-outline {
      background: rgba(255,255,255,0.04);
      color: var(--white);
      border-color: rgba(255, 255, 255, 0.12);
    }

    .btn-outline:hover {
      background: rgba(255, 255, 255, 0.08);
      transform: translateY(-1px);
    }

    .btn-green {
      background: var(--green-500);
      color: var(--white);
    }

    .btn-green:hover {
      background: #059669;
      transform: translateY(-1px);
    }

    .btn-blue {
      background: linear-gradient(90deg,#2b6cb0,#2563eb);
      color: var(--white);
    }

    .btn-blue:hover {
      background: #1d4ed8;
      transform: translateY(-1px);
    }

    /* ---------- Animated background (global) ---------- */
    .animated-bg {
      position: absolute;
      inset: 0;
      overflow: hidden;
      pointer-events: none;
      z-index: 0;
    }

    /* Participants hero section */
    .hero-buttons { display:flex; gap:12px; margin-top:18px }
    .hero-buttons .btn { padding:12px 18px; font-size:1rem }
    .hero-buttons .btn .count { background: rgba(255,255,255,0.12); padding:4px 8px; border-radius:999px; margin-left:8px; font-weight:700 }
    .btn-outline.small { padding:10px 14px; border-radius:12px }
    @media (max-width:700px){
      .hero-buttons{flex-direction:column}
      .hero-buttons .btn{width:100%}
    }

    /* Events section styles */
    .events-section { padding: 60px 0; position: relative; }
    .events-header { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px }
    .events-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:18px }
    .event-card { background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01)); border-radius:12px; overflow:hidden; box-shadow:0 10px 30px rgba(2,6,23,0.6); transition:transform .18s, box-shadow .18s; display:flex; flex-direction:column }
    .event-card:hover{ transform:translateY(-8px); box-shadow:0 20px 48px rgba(2,6,23,0.7) }
    .event-media{height:160px; background-size:cover; background-position:center}
    .event-body{padding:14px; flex:1; display:flex; flex-direction:column }
    .event-meta{font-size:0.9rem;color:rgba(255,255,255,0.75);margin-bottom:8px}
    .event-title{font-size:1.05rem;font-weight:700;margin-bottom:8px}
    .event-desc{flex:1;color:rgba(255,255,255,0.85);margin-bottom:12px;font-size:0.95rem}
    .event-actions{display:flex;gap:8px;align-items:center}
    .event-badge{background:linear-gradient(90deg,#16a34a,#10b981);color:#07201a;padding:6px 10px;border-radius:999px;font-weight:700;font-size:0.85rem}
    @media (max-width:1000px){ .events-grid{grid-template-columns:repeat(2,1fr)} }
    @media (max-width:700px){ .events-grid{grid-template-columns:1fr} .event-media{height:140px} }

    .orb {
      position: absolute;
      border-radius: 999px;
      filter: blur(60px);
      opacity: 0.18;
    }

    .orb.white {
      background: var(--white);
      opacity: 0.1;
      width: 380px;
      height: 380px;
      top: 8%;
      left: 8%;
      animation: orb1 18s ease-in-out infinite;
    }

    .orb.blue {
      background: var(--blue-500);
      width: 380px;
      height: 380px;
      top: 55%;
      right: 10%;
      animation: orb2 22s ease-in-out infinite;
    }

    .orb.green {
      background: var(--green-500);
      width: 320px;
      height: 320px;
      bottom: 15%;
      left: 30%;
      animation: orb3 16s ease-in-out infinite;
    }

    .shape {
      position: absolute;
      border: 2px solid rgba(255, 255, 255, 0.3);
      opacity: 0.16;
      border-radius: 1rem;
    }

    .shape.rect {
      width: 130px;
      height: 130px;
      top: 32%;
      left: 18%;
      animation: shape1 15s linear infinite;
    }

    .shape.circle {
      width: 100px;
      height: 100px;
      border-radius: 999px;
      top: 60%;
      right: 25%;
      animation: shape2 13s linear infinite;
    }

    .shape.small {
      width: 80px;
      height: 80px;
      top: 22%;
      right: 42%;
      animation: shape3 11s ease-in-out infinite;
    }

    .animated-lines {
      position: absolute;
      inset: 0;
      opacity: 0.06;
    }

    .animated-lines::before,
    .animated-lines::after {
      content: "";
      position: absolute;
      border-top: 2px solid rgba(255, 255, 255, 0.4);
      width: 150%;
      transform-origin: left;
      animation: lineDraw 10s ease-in-out infinite;
    }

    .animated-lines::before {
      top: 10%;
      left: -10%;
      transform: rotate(35deg);
    }

    .animated-lines::after {
      bottom: 10%;
      right: -10%;
      transform: rotate(-35deg);
      animation-delay: 2s;
    }

    @keyframes orb1 {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(80px, 40px) scale(1.2); }
      100% { transform: translate(0, 0) scale(1); }
    }

    @keyframes orb2 {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(-80px, 60px) scale(1.25); }
      100% { transform: translate(0, 0) scale(1); }
    }

    @keyframes orb3 {
      0% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(60px, -50px) scale(1.15); }
      100% { transform: translate(0, 0) scale(1); }
    }

    @keyframes shape1 {
      0% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-30px) rotate(180deg); }
      100% { transform: translateY(0) rotate(360deg); }
    }

    @keyframes shape2 {
      0% { transform: translateX(0) rotate(0deg); }
      50% { transform: translateX(30px) rotate(-180deg); }
      100% { transform: translateX(0) rotate(-360deg); }
    }

    @keyframes shape3 {
      0% { transform: scale(1) rotate(0deg); }
      50% { transform: scale(1.2) rotate(180deg); }
      100% { transform: scale(1) rotate(360deg); }
    }

    @keyframes lineDraw {
      0% { transform: scaleX(0); opacity: 0; }
      50% { transform: scaleX(1); opacity: 1; }
      100% { transform: scaleX(0); opacity: 0; }
    }

    /* ---------- HEADER ---------- */
    header {
      position: sticky;
      top: 0;
      z-index: 50;
      background: rgba(15, 23, 42, 0.96);
      border-bottom: 1px solid rgba(30, 64, 175, 0.7);
      backdrop-filter: blur(12px);
    }

    .header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.9rem 0;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }

    .logo-box {
      width: 40px;
      height: 40px;
      border-radius: 0.7rem;
      background: var(--white);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .logo-box img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .logo-text {
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--white);
    }

    .nav-links {
      display: flex;
      gap: 1.75rem;
      align-items: center;
    }

    .nav-links a {
      font-size: 0.95rem;
      color: var(--white);
      opacity: 0.9;
      transition: color 0.2s ease, opacity 0.2s ease;
    }

    .nav-links a:hover {
      color: var(--blue-100);
      opacity: 1;
    }

    .header-actions {
      display: flex;
      gap: 0.75rem;
      align-items: center;
    }

    @media (max-width: 768px) {
      .nav-links,
      .header-actions {
        display: none;
      }
    }

    /* ---------- HERO ---------- */
    .hero {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, var(--blue-900), var(--blue-700));
      padding: 4.5rem 0 4rem;
    }

    .hero-content {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
      gap: 3rem;
      align-items: center;
    }

    .hero-pill {
      display: inline-block;
      padding: 0.45rem 1.1rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.16);
      color: var(--white);
      font-size: 0.9rem;
      backdrop-filter: blur(10px);
      margin-bottom: 1rem;
    }

    .hero-title {
      font-size: clamp(2.5rem, 4vw, 3.4rem);
      font-weight: 700;
      margin-bottom: 1rem;
    }

    .hero-text {
      font-size: 1.1rem;
      color: var(--blue-100);
      margin-bottom: 1.75rem;
    }

    .hero-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }

    .hero-stats {
      display: flex;
      gap: 2.5rem;
      flex-wrap: wrap;
      padding-top: 0.75rem;
    }

    .hero-stat {
      min-width: 120px;
    }

    .hero-stat-value {
      font-size: 1.8rem;
      font-weight: 700;
    }

    .hero-stat-label {
      font-size: 0.9rem;
      color: var(--blue-100);
    }

    .hero-image-wrapper {
      position: relative;
    }

    .hero-image-glow {
      position: absolute;
      inset: -10px;
      border-radius: 1.5rem;
      background: rgba(16, 185, 129, 0.7);
      filter: blur(25px);
      opacity: 0.6;
    }

    .hero-image {
      position: relative;
      border-radius: 1.5rem;
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(15, 23, 42, 0.9);
    }

    @media (max-width: 900px) {
      .hero-content {
        grid-template-columns: minmax(0, 1fr);
      }
      .hero-image-wrapper {
        order: -1;
      }
    }

    /* ---------- SECTION TITLES ---------- */
    .section {
      position: relative;
      padding: 4.5rem 0;
      overflow: hidden;
    }

    .section-header {
      text-align: center;
      margin-bottom: 3rem;
      position: relative;
      z-index: 1;
    }

    .section-pill {
      display: inline-block;
      padding: 0.4rem 1.1rem;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.2);
      color: var(--white);
      font-size: 0.9rem;
      backdrop-filter: blur(8px);
      margin-bottom: 1rem;
    }

    .section-title {
      font-size: clamp(2rem, 3vw, 2.6rem);
      margin-bottom: 0.8rem;
    }

    .section-subtitle {
      font-size: 1.05rem;
      color: var(--blue-100);
      max-width: 34rem;
      margin: 0 auto;
    }

    /* ---------- PROBLÈMES ---------- */
    .problems {
      background: var(--blue-800);
    }

    .problems-inner {
      position: relative;
      z-index: 1;
    }

    .problems-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
    }

    .problem-card {
      display: flex;
      flex-direction: column;
      border-radius: 1.5rem;
      overflow: hidden;
      background: #020617;
      box-shadow: 0 20px 50px rgba(15, 23, 42, 0.9);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      text-decoration: none;
      color: inherit;
      position: relative;
    }

    .problem-card__badge {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: var(--green-500);
      color: white;
      padding: 0.3rem 0.8rem;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 600;
      z-index: 2;
    }

    .problem-card__image {
      height: 190px;
      overflow: hidden;
    }

    .problem-card__image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.35s ease;
    }

    .problem-card__body {
      padding: 1.4rem 1.6rem 1.6rem;
    }

    .problem-card__meta {
      display: flex;
      gap: 1rem;
      margin-bottom: 0.8rem;
      font-size: 0.85rem;
      color: var(--blue-100);
    }

    .problem-card__title {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 0.4rem;
    }

    .problem-card__text {
      font-size: 0.95rem;
      color: var(--blue-100);
      margin-bottom: 1rem;
    }

    .problem-card__progress {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 0.85rem;
      color: var(--blue-100);
    }

    .problem-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 30px 70px rgba(15, 23, 42, 1);
    }

    .problem-card:hover .problem-card__image img {
      transform: scale(1.06);
    }

    /* ---------- SOLUTIONS ---------- */
    .solutions {
      background: #1d4ed8;
    }

    .solutions-inner {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
      gap: 2.5rem;
      align-items: center;
    }

    @media (max-width: 900px) {
      .solutions-inner {
        grid-template-columns: minmax(0, 1fr);
      }
    }

    .solutions-text h2 {
      font-size: clamp(2.1rem, 3vw, 2.8rem);
      margin-bottom: 0.8rem;
    }

    .solutions-text p {
      font-size: 1.05rem;
      color: var(--blue-100);
      margin-bottom: 2rem;
    }

    .solutions-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 1.5rem;
    }

    .solution-item {
      display: flex;
      align-items: center;
      gap: 1rem;
      background: rgba(255, 255, 255, 0.1);
      padding: 1rem;
      border-radius: 1rem;
      transition: transform 0.2s ease;
    }

    .solution-item:hover {
      transform: translateY(-3px);
    }

    .solution-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      overflow: hidden;
      background: linear-gradient(135deg, var(--green-500), var(--orange-500));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 1.2rem;
    }

    .solution-info h4 {
      font-size: 1rem;
      margin-bottom: 0.2rem;
    }

    .solution-info p {
      font-size: 0.85rem;
      color: var(--blue-100);
      margin: 0;
    }

    .solutions-image {
      border-radius: 1.5rem;
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(15, 23, 42, 0.9);
    }

    /* ---------- SIGNALEMENT ---------- */
    .report {
      background: var(--blue-900);
    }

    .report-inner {
      position: relative;
      z-index: 1;
      max-width: 600px;
      margin: 0 auto;
      text-align: center;
    }

    .report-form {
      margin-top: 2rem;
      border-radius: 1.5rem;
      overflow: hidden;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      padding: 2rem;
    }

    .report-form .form-group {
      margin-bottom: 1.5rem;
      text-align: left;
    }

    .report-form label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: var(--white);
    }

    .report-form input,
    .report-form select {
      width: 100%;
      padding: 0.8rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 0.5rem;
      background: rgba(255, 255, 255, 0.1);
      color: var(--white);
      font-size: 1rem;
      transition: border-color 0.2s ease;
    }

    .report-form input:focus,
    .report-form select:focus {
      border-color: var(--green-500);
      outline: none;
    }

    .report-form button {
      width: 100%;
      padding: 0.8rem;
      border: none;
      border-radius: 0.5rem;
      background: var(--green-500);
      color: var(--white);
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s ease, transform 0.1s ease;
    }

    .report-form button:hover {
      background: #059669;
      transform: translateY(-2px);
    }

    /* ---------- FOOTER ---------- */
    footer {
      background: var(--blue-950);
      color: var(--white);
      padding: 3.5rem 0;
    }

    .footer-top {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 2rem;
      margin-bottom: 2.5rem;
    }

    @media (max-width: 900px) {
      .footer-top {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 640px) {
      .footer-top {
        grid-template-columns: minmax(0, 1fr);
      }
    }

    .footer-desc {
      color: #cbd5f5;
      font-size: 0.95rem;
      margin-bottom: 1.2rem;
      max-width: 260px;
    }

    .footer-social {
      display: flex;
      gap: 0.6rem;
    }

    .footer-social a {
      width: 38px;
      height: 38px;
      border-radius: 0.7rem;
      background: #0b172a;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.9rem;
      color: var(--white);
      transition: background 0.2s ease, transform 0.1s ease;
    }

    .footer-social a:hover {
      background: var(--green-500);
      transform: translateY(-2px);
    }

    .footer-col h4 {
      margin-bottom: 0.9rem;
      font-size: 1rem;
    }

    .footer-col ul {
      list-style: none;
      display: grid;
      gap: 0.4rem;
      font-size: 0.93rem;
    }

    .footer-col a {
      color: #cbd5f5;
      transition: color 0.2s ease;
    }

    .footer-col a:hover {
      color: var(--white);
    }

    .footer-bottom {
      border-top: 1px solid #0b172a;
      padding-top: 1.4rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      font-size: 0.9rem;
      color: #cbd5f5;
    }

    .footer-bottom-links {
      display: flex;
      gap: 1.5rem;
      flex-wrap: wrap;
    }

    .footer-bottom a {
      color: #cbd5f5;
      transition: color 0.2s ease;
    }

    .footer-bottom a:hover {
      color: var(--white);
    }

    @media (max-width: 600px) {
      .hero-buttons {
        flex-direction: column;
        align-items: flex-start;
      }
      .hero-stats {
        gap: 1.5rem;
      }
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <div class="container header-inner">
      <div class="logo">
        <div class="logo-box">
          <img src="../../assets/image/siteweb.png" alt="Logo TechFlow">
        </div>
        <span class="logo-text">TechFlow Solidarité</span>
      </div>

      <nav class="nav-links">
        <a href="#accueil">Accueil</a>
        <a href="/techflow-mvc/public/indexsponsor.php">sponsor</a>
        <a href="/techflow-mvc/public/intervention.php">intervention</a>
        <a href="#contact">Contact</a>
      </nav>

      <div class="header-actions">
        <a href="events.php" class="btn btn-blue">voir evenement</a>
        <a href="dashboard" class="btn btn-green">Tableau de bord</a>
      </div>
    </div>
  </header>

  <!-- HERO -->
  <section id="accueil" class="hero">
    <div class="animated-bg">
      <div class="orb white"></div>
      <div class="orb blue"></div>
      <div class="orb green"></div>
      <div class="shape rect"></div>
      <div class="shape circle"></div>
      <div class="shape small"></div>
      <div class="animated-lines"></div>
    </div>

    <div class="container hero-content">
      <div>
        <div class="hero-pill">🤝 Solidarité Citoyenne</div>
        <h1 class="hero-title">
          Ensemble, résolvons les problèmes de notre quartier
        </h1>
        <p class="hero-text">
          Signalez les problèmes de votre environnement : poubelles débordantes, 
          routes endommagées, éclairage public défaillant. La communauté et les 
          services municipaux travaillent ensemble pour des solutions rapides.
        </p>
        <div class="hero-buttons">
          <a href="participant_register.php" class="btn btn-primary">
            Participants
            <span style="font-size:1.1rem;">→</span>
          </a>
          <a href="participants.php" class="btn btn-outline">Voir les participants</a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="hero-stat-value">2,847</div>
            <div class="hero-stat-label">Problèmes résolus</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-value">24h</div>
            <div class="hero-stat-label">Délai moyen d'intervention</div>
          </div>
        </div>
      </div>

      <div class="hero-image-wrapper">
        <div class="hero-image-glow"></div>
        <div class="hero-image">
          <img
            src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=1080&q=80"
            alt="Citoyens participant au nettoyage de leur quartier"
          />
        </div>
      </div>
    </div>
  </section>

  <script>
    // Poll event counts and update cards every 10s
    async function fetchEventCounts(){
      try{
        const res = await fetch('event_counts.php');
        if(!res.ok) return;
        const data = await res.json();
        document.querySelectorAll('.event-card').forEach(card=>{
          const id = card.getAttribute('data-event-id');
          if(!id) return;
          const cnt = data[id] !== undefined ? data[id] : 0;
          const el = card.querySelector('.event-count');
          if(el) el.textContent = cnt + (cnt>1 ? ' inscrits' : ' inscrit');
        });
      }catch(e){/* ignore */}
    }
    // start and repeat
    fetchEventCounts();
    setInterval(fetchEventCounts, 10000);
  </script>





  <!-- PROBLÈMES SIGNALÉS -->
  <section id="problemes" class="section problems">
    <div class="animated-bg">
      <div class="orb white"></div>
      <div class="orb blue"></div>
      <div class="orb green"></div>
      <div class="shape rect"></div>
      <div class="shape circle"></div>
      <div class="shape small"></div>
      <div class="animated-lines"></div>
    </div>

    <div class="container problems-inner">
      <div class="section-header">
        <div class="section-pill">Problèmes en cours</div>
        <h2 class="section-title">Problèmes signalés par la communauté</h2>
        <p class="section-subtitle">
          Découvrez les problèmes actuellement traités dans votre quartier et dans les 3 cas
        </p>
      </div>

      <div class="problems-grid">
        <!-- Problème poubelles -->
        <a href="#" class="problem-card">
          <div class="problem-card__badge">EN COURS</div>
          <div class="problem-card__image">
            <img src="https://images.unsplash.com/photo-1621451537084-482c73073a0f?auto=format&fit=crop&w=900&q=80" alt="Poubelles débordantes dans la rue" />
          </div>
          <div class="problem-card__body">
            <div class="problem-card__meta">
              <span>📍 Rue de la République</span>
              <span>🕒 Signalé il y a 2h</span>
            </div>
            <h3 class="problem-card__title">Poubelles publiques débordantes</h3>
            <p class="problem-card__text">
              Les poubelles du centre-ville n'ont pas été vidées depuis 3 jours, 
              causant des nuisances olfactives et visuelles pour les riverains.
            </p>
            <div class="problem-card__progress">
              <span>🔄 Service propreté notifié</span>
            </div>
          </div>
        </a>

        <!-- Problème route -->
        <a href="#" class="problem-card">
          <div class="problem-card__badge">EN ATTENTE</div>
          <div class="problem-card__image">
            <img src="https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=900&q=80" alt="Route avec nid-de-poule dangereux" />
          </div>
          <div class="problem-card__body">
            <div class="problem-card__meta">
              <span>📍 Avenue des Tilleuls</span>
              <span>🕒 Signalé il y a 6h</span>
            </div>
            <h3 class="problem-card__title">Nid-de-poule dangereux</h3>
            <p class="problem-card__text">
              Important nid-de-poule sur la chaussée principale, risque pour 
              les véhicules et les cyclistes. Réparation urgente nécessaire.
            </p>
            <div class="problem-card__progress">
              <span>⏳ Évaluation en cours</span>
            </div>
          </div>
        </a>

        <!-- Problème éclairage -->
        <a href="#" class="problem-card">
          <div class="problem-card__badge">RÉSOLU</div>
          <div class="problem-card__image">
            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=900&q=80" alt="Lampadaire public en réparation" />
          </div>
          <div class="problem-card__body">
            <div class="problem-card__meta">
              <span>📍 Place du Marché</span>
              <span>🕒 Résolu aujourd'hui</span>
            </div>
            <h3 class="problem-card__title">Éclairage public défectueux</h3>
            <p class="problem-card__text">
              Lampadaire hors service depuis une semaine, insécurité pour 
              les piétons le soir. Réparé ce matin par le service technique.
            </p>
            <div class="problem-card__progress">
              <span>✅ Problème résolu</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- SOLUTIONS -->
  <section id="solutions" class="section solutions">
    <div class="animated-bg">
      <div class="orb white"></div>
      <div class="orb blue"></div>
      <div class="orb green"></div>
      <div class="shape rect"></div>
      <div class="shape circle"></div>
      <div class="shape small"></div>
      <div class="animated-lines"></div>
    </div>

    <div class="container solutions-inner">
      <div class="solutions-text">
        <h2>Nos solutions pour un meilleur cadre de vie</h2>
        <p>
          Grâce à la mobilisation citoyenne et à l'action des services municipaux, 
          nous transformons ensemble les problèmes en solutions concrètes.
        </p>
        <div class="solutions-grid">
          <div class="solution-item">
            <div class="solution-icon">🗑️</div>
            <div class="solution-info">
              <h4>Collecte optimisée</h4>
              <p>Adaptation des tournées de collecte selon les besoins</p>
            </div>
          </div>
          <div class="solution-item">
            <div class="solution-icon">🛣️</div>
            <div class="solution-info">
              <h4>Réparation rapide</h4>
              <p>Intervention sous 48h pour les routes dangereuses</p>
            </div>
          </div>
          <div class="solution-item">
            <div class="solution-icon">💡</div>
            <div class="solution-info">
              <h4>Maintenance préventive</h4>
              <p>Contrôle régulier de l'éclairage public</p>
            </div>
          </div>
          <div class="solution-item">
            <div class="solution-icon">👥</div>
            <div class="solution-info">
              <h4>Actions citoyennes</h4>
              <p>Organisation de journées de nettoyage collectif</p>
            </div>
          </div>
        </div>
      </div>
      <div class="solutions-image">
        <img
          src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1080&q=80"
          alt="Travailleurs municipaux réparant la voirie"
        />
      </div>
    </div>
  </section>

  <!-- SIGNALEMENT -->
  <section id="signaler" class="section report">
    <div class="animated-bg">
      <div class="orb white"></div>
      <div class="orb blue"></div>
      <div class="orb green"></div>
      <div class="shape rect"></div>
      <div class="shape circle"></div>
      <div class="shape small"></div>
      <div class="animated-lines"></div>
    </div>

    <div class="container report-inner">
      <div class="section-header">
        <div class="section-pill">Signaler un problème</div>
        <h2 class="section-title">Aidez-nous à améliorer votre quartier</h2>
        <p class="section-subtitle">
          Remplissez le formulaire ci-dessous pour signaler un problème dans votre quartier.
        </p>
      </div>
  <div class="report-form">
      <form id="reportForm" action="/techflow-mvc/add_problem.php" method="POST">

        <h2 class="form-title">Ajouter un problème</h2>
        <div id="reportFeedback" aria-live="polite" style="margin-bottom:12px"></div>


        <div class="form-group">
          <label for="title">Titre</label>
          <input type="text" id="title" name="title" placeholder="Ex : Poubelles débordantes" required>
        </div>

        <?php
        // Récupérer catégories et utilisateurs pour les selects
        require_once __DIR__ . '/../config/database.php';
        $cats = [];
        $users = [];
        try {
            $db = DatabaseConfig::getConnection();
            $s = $db->query('SELECT id, name FROM categories ORDER BY name');
            $cats = $s->fetchAll(PDO::FETCH_ASSOC);
            $s2 = $db->query('SELECT id, name FROM users ORDER BY name');
            $users = $s2->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            // ignore — selects will be empty
        }
        ?>



        <div class="form-group">
          <label for="category_input">Catégorie</label>
          <input type="text" id="category_input" name="category_input" placeholder="Ex : pompier, police, etc" class="input-dark" required>
        </div>

        <script>
        // Synchronisation select <-> input pour catégorie
        const select = document.getElementById('category_select');
        const input = document.getElementById('category_input');
        const hiddenId = document.getElementById('category_id');
        if(select && input && hiddenId) {
          select.addEventListener('change', function() {
            if(this.value) {
              hiddenId.value = this.value;
              input.value = this.options[this.selectedIndex].text;
            } else {
              hiddenId.value = '';
              input.value = '';
            }
          });
          input.addEventListener('input', function() {
            hiddenId.value = '';
            select.selectedIndex = 0;
          });
        }
        </script>



     <div class="form-group">
  <label for="user_input">Utilisateur</label>
  <input type="text" id="user_input" name="user_input" placeholder="Ex : Nom d'utilisateur" class="input-dark" required>
</div>

<style>
.input-dark {
  background: #181e2a;
  color: #fff;
  border: 1px solid #222c3c;
  border-radius: 8px;
  padding: 0.9em 1.1em;
  font-size: 1.08em;
  margin-bottom: 8px;
  width: 100%;
  box-sizing: border-box;
  transition: border 0.2s;
}

.input-dark:focus {
  border: 1.5px solid #2563eb;
  outline: none;
  background: #232b3d;
}
</style>

        <div class="form-group">
          <label for="location">Lieu</label>
          <input type="text" id="location" name="location" placeholder="Ex : Rue de la République" required>
        </div>

        <div class="form-group">
          <label for="description">Description</label>
          <input type="text" name="description" placeholder="Décrivez le problème ici..." required>
        </div>

        <div class="form-group">
          <label for="urgence">Urgence</label>
          <select id="urgence" name="urgence" required>
            <option value="faible">Faible</option>
            <option value="moyen">Moyen</option>
            <option value="élevé">Élevé</option>
            <option value="critique">Critique</option>
          </select>
        </div>

        <button type="submit" class="btn btn-green" style="width: 100%;">
          Ajouter le problème
        </button>

      </form>
      <script>
      (function(){
        const form = document.getElementById('reportForm');
        const feedback = document.getElementById('reportFeedback');
        if(!form) return;
        form.addEventListener('submit', async function(e){
          e.preventDefault();
          feedback.textContent = 'Envoi en cours...';
          feedback.style.color = '#fff';
          const fd = new FormData(form);
          try {
            const res = await fetch(form.action, { method: 'POST', body: fd });
            const data = await res.json();
            if (data && data.success) {
              feedback.textContent = 'Merci — signalement enregistré.';
              feedback.style.color = '#10b981';
              form.reset();
            } else {
              const msg = (data && data.error) ? data.error : 'Erreur lors de l\'enregistrement.';
              feedback.textContent = msg;
              feedback.style.color = '#f43f5e';
            }
          } catch (err) {
            feedback.textContent = 'Erreur réseau ou serveur.';
            feedback.style.color = '#f43f5e';
          }
          setTimeout(()=>{ feedback.textContent = ''; }, 6000);
        });
      })();
      </script>
    </div>
  </div>
</section>
  <!-- FOOTER -->
  <footer id="contact">
    <div class="container">
      <div class="footer-top">
        <div>
          <div class="logo">
            <div class="logo-box">
              <img src="../../assets/image/logosite.png" alt="Logo TechFlow">
            </div>
            <span class="logo-text">TechFlow Solidarité</span>
          </div>
          <p class="footer-desc">
            Plateforme citoyenne pour signaler et résoudre 
            les problèmes du quotidien dans votre quartier.
          </p>
          <div class="footer-social">
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Twitter">t</a>
            <a href="#" aria-label="LinkedIn">in</a>
            <a href="#" aria-label="Instagram">ig</a>
          </div>
        </div>

        <div class="footer-col">
          <h4>Problèmes courants</h4>
          <ul>
            <li><a href="#problemes">Poubelles</a></li>
            <li><a href="#problemes">Routes</a></li>
            <li><a href="#problemes">Éclairage</a></li>
            <li><a href="#problemes">Propreté</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Ressources</h4>
          <ul>
            <li><a href="#solutions">Solutions</a></li>
            <li><a href="#signaler">Signaler</a></li>
            <li><a href="#">Guide du citoyen</a></li>
            <li><a href="#">Nos partenaires</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Support</h4>
          <ul>
            <li><a href="#">FAQ</a></li>
            <li><a href="#">Centre d'aide</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">Mentions légales</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© 2025 TechFlow Solidarité. Tous droits réservés.</p>
        <div class="footer-bottom-links">
          <a href="#">Confidentialité</a>
          <a href="#">Conditions</a>
          <a href="#">Cookies</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Chatbot flottant IA -->
  <!-- Nouveau Chatbot avec boutons d'action -->
  <div id="chatbot-container">
    <button id="chatbot-toggle" aria-label="Ouvrir le chatbot">💬</button>
    <div id="chatbot-window">
      <div id="chatbot-header">
        <span>Assistant Techflow</span>
        <button id="chatbot-close">&times;</button>
      </div>
      <div id="chatbot-messages">
        <div class="message bot">
          Bonjour ! Que souhaitez-vous faire ?<br>
          <button class="cb-action" data-act="signale">Signaler un problème</button>
          <button class="cb-action" data-act="ajouter">Ajouter un participant</button>
          <button class="cb-action" data-act="liste-participants">Liste des participants</button>
          <button class="cb-action" data-act="liste-evenements">Liste des événements</button>
        </div>
      </div>
      <div id="chatbot-input-area">
        <input type="text" id="user-input" placeholder="Tapez votre message..." />
        <button id="send-btn">Envoyer</button>
      </div>
    </div>
  </div>

  <style>
    /* Chatbot floating button */
    #chatbot-container {
      position: fixed;
      bottom: 30px;
      right: 30px;
      z-index: 10000;
      font-family: Inter, system-ui, sans-serif;
    }
    #chatbot-toggle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: #e53e3e;
      color: white;
      border: none;
      font-size: 24px;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(229, 62, 62, 0.4);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      animation: bounce 2s infinite;
    }
    #chatbot-toggle:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 16px rgba(229, 62, 62, 0.6);
    }
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(-10px); }
      60% { transform: translateY(-5px); }
    }
    #chatbot-window {
      width: 340px;
      background: white;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      display: none;
      flex-direction: column;
      overflow: hidden;
      margin-bottom: 10px;
    }
    #chatbot-window.active { display: flex; }
    #chatbot-header {
      background: #e53e3e;
      color: white;
      padding: 14px 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 600;
    }
    #chatbot-close {
      background: none;
      border: none;
      color: white;
      font-size: 24px;
      cursor: pointer;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    #chatbot-messages {
      padding: 16px;
      height: 300px;
      overflow-y: auto;
      background: #f9f9f9;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .message {
      padding: 10px 14px;
      border-radius: 12px;
      max-width: 80%;
      word-wrap: break-word;
      line-height: 1.4;
    }
    .message.user {
      background: #e53e3e;
      color: white;
      align-self: flex-end;
      border-bottom-right-radius: 4px;
    }
    .message.bot {
      background: #e2e8f0;
      color: #1a202c;
      align-self: flex-start;
      border-bottom-left-radius: 4px;
    }
    #chatbot-input-area {
      display: flex;
      padding: 10px;
      background: white;
      border-top: 1px solid #eee;
    }
    #user-input {
      flex: 1;
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 24px;
      outline: none;
      font-size: 14px;
    }
    #send-btn {
      margin-left: 8px;
      padding: 10px 16px;
      background: #e53e3e;
      color: white;
      border: none;
      border-radius: 24px;
      cursor: pointer;
      font-weight: 600;
    }
    #send-btn:hover { background: #c53030; }
    @media (max-width: 480px) {
      #chatbot-window {
        width: calc(100% - 40px);
        max-width: 340px;
        bottom: 80px;
        right: 20px;
      }
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const toggleBtn = document.getElementById('chatbot-toggle');
      const closeBtn = document.getElementById('chatbot-close');
      const chatWindow = document.getElementById('chatbot-window');
      const messagesContainer = document.getElementById('chatbot-messages');
      const userInput = document.getElementById('user-input');
      const sendBtn = document.getElementById('send-btn');

      // Ouvrir/fermer le chat
      toggleBtn.addEventListener('click', () => {
        chatWindow.classList.toggle('active');
        if (chatWindow.classList.contains('active')) {
          userInput.focus();
        }
      });
      closeBtn.addEventListener('click', () => {
        chatWindow.classList.remove('active');
      });

      // Gestion des boutons d'action dans le chatbot
      messagesContainer.addEventListener('click', function(e) {
        const btn = e.target.closest('.cb-action');
        if (!btn) return;
        const act = btn.dataset.act;
        if (act === 'signale') {
          // Scroll vers la section du formulaire de signalement sur la page d'accueil
          const section = document.getElementById('signaler');
          if (section) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
          } else {
            window.location.href = '#signaler';
          }
        } else if (act === 'ajouter') {
          window.location.href = 'participant_register.php';
        } else if (act === 'liste-participants') {
          window.location.href = 'participants.php';
        } else if (act === 'liste-evenements') {
          window.location.href = 'events.php';
        }
      });

      // Envoyer message
      function sendMessage() {
        const text = userInput.value.trim();
        if (!text) return;
        addMessage(text, 'user');
        userInput.value = '';

        // Si l'utilisateur écrit "signaler un problème" ou variante, scroll vers la section
        if (/signaler( un)? probl[eè]me/i.test(text)) {
          const section = document.getElementById('signaler');
          if (section) {
            setTimeout(() => {
              section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 400);
          } else {
            window.location.href = '#signaler';
          }
        }

        // Simuler réponse IA (avec délai réaliste)
        addMessage("Réfléchissement...", 'bot', true); // placeholder
        const loadingEl = messagesContainer.lastElementChild;
        setTimeout(() => {
          loadingEl.remove();
          const response = generateAIResponse(text);
          addMessage(response, 'bot');
          messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }, 1200);
      }
      sendBtn.addEventListener('click', sendMessage);
      userInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
      });
      function addMessage(text, sender, temporary = false) {
        const msgDiv = document.createElement('div');
        msgDiv.classList.add('message', sender);
        if (temporary) msgDiv.dataset.temporary = 'true';
        msgDiv.textContent = text;
        messagesContainer.appendChild(msgDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
      }
      // 🧠 IA simulée : réponses intelligentes selon la question
      function generateAIResponse(question) {
        const lower = question.toLowerCase();
        if (lower.includes('bonjour') || lower.includes('salut') || lower.includes('hello')) {
          return "Salut ! Comment puis-je vous aider aujourd’hui ?";
        }
        if (lower.includes('nom') || lower.includes('t’appelles')) {
          return "Je suis votre assistant IA, conçu pour répondre à toutes vos questions !";
        }
        if (lower.includes('heure') || lower.includes('date')) {
          return "Je ne peux pas accéder à l’heure exacte, mais votre navigateur l’affiche en haut à droite 😉.";
        }
        if (lower.includes('météo')) {
          return "Je ne peux pas récupérer la météo en temps réel, mais vous pouvez consulter Météo-France ou Google Météo !";
        }
        if (lower.includes('merci')) {
          return "Avec plaisir ! N’hésitez pas si vous avez d’autres questions.";
        }
        if (lower.includes('aide')) {
          return "Voici des actions rapides :\n- Signaler un problème\n- Ajouter un participant\n- Liste des participants\n- Liste des événements";
        }
        // Réponse générique intelligente
        const generic = [
          "C’est une excellente question ! Voici ce que je peux vous dire à ce sujet…",
          "D’après mes connaissances, voici une réponse complète :",
          "Je comprends votre curiosité. Voici une explication claire :",
          "Voici une réponse basée sur les meilleures sources disponibles :"
        ];
        return generic[Math.floor(Math.random() * generic.length)] + " Votre question semble importante, et je ferai de mon mieux pour y répondre avec précision. Si vous avez besoin de détails supplémentaires, n’hésitez pas à demander !";
      }
    });
  </script>
  <script>
    // Smooth anchor scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    // Update hero stats (kept)
    function updateStats() {
      const statsValue = document.querySelector('.hero-stat-value');
      if (statsValue) {
        let currentValue = parseInt(statsValue.textContent.replace(/,/g,'')) || 2847;
        setInterval(() => {
          currentValue += Math.floor(Math.random() * 3);
          statsValue.textContent = currentValue.toLocaleString();
        }, 10000);
      }
    }
    updateStats();
  </script>
  <script>
    // Back button behaviour: go back if possible, otherwise go to project root
    (function () {
      const backBtn = document.getElementById('backBtn');
      if (!backBtn) return;
      backBtn.addEventListener('click', function (e) {
        e.preventDefault();
        if (window.history.length > 1) {
          window.history.back();
          return;
        }
        if (document.referrer && document.referrer !== '') {
          window.location.href = document.referrer;
          return;
        }
        // Fallback to project root — adjust if your app is mounted elsewhere
        window.location.href = '/techflow-mvc/';
      });
    })();
  </script>
</body>
</html>