<?php
// Vue du dashboard (pure view). Elle s'attend à recevoir :
// $user, $stats, $recentProblems, $recentUsers, $recentSponsors, $totalSponsors, $allSponsors
if (!isset($user)) {
  if (session_status() !== PHP_SESSION_ACTIVE) session_start();
  $user = $_SESSION['user'] ?? ['first_name' => 'Utilisateur', 'role' => 'agent'];
}
$firstName = htmlspecialchars($user['first_name'] ?? 'Utilisateur');
$role = $user['role'] ?? 'agent';
$roleLabel = $role === 'admin' ? 'Administrateur' : 'Agent';
?>
 <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Backoffice – VoiceCitoyen</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --bg-main: #050b1a;
      --bg-card: #0f172a;
      --primary: #365cf5;
      --success: #16a34a;
      --danger: #ef4444;
      --text-main: #f9fafb;
      --text-muted: #9ca3af;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: radial-gradient(circle at top left, #1d2b64, #050b1a);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
    }

    /* SIDEBAR */
    .sidebar {
      width: 260px;
      background: #020617;
      border-right: 1px solid rgba(148, 163, 184, 0.2);
      padding: 1.5rem 1rem;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .sidebar-title {
      font-size: 1.1rem;
      font-weight: 700;
      letter-spacing: 0.03em;
      text-align: center;
      padding: 0.75rem 1rem;
      border-radius: 999px;
      background: linear-gradient(90deg, #1d4ed8, #2563eb, #22c55e);
    }

    .sidebar-title span {
      font-size: 0.8rem;
      text-transform: uppercase;
    }

    .nav-section-title {
      font-size: 0.75rem;
      text-transform: uppercase;
      color: var(--text-muted);
      letter-spacing: 0.08em;
      margin-bottom: 0.5rem;
      padding-left: 0.5rem;
    }

    .sidebar-nav {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }

    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      padding: 0.55rem 0.75rem;
      border-radius: 0.6rem;
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.9rem;
      transition: background 0.2s, color 0.2s, transform 0.1s;
    }

    .sidebar-link.active,
    .sidebar-link:hover {
      background: rgba(55, 65, 81, 0.7);
      color: #f9fafb;
      transform: translateX(2px);
    }

    .icon-pill {
      width: 28px;
      height: 28px;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.95rem;
      background: radial-gradient(circle at 30% 0, #facc15, #f97316);
    }

    .icon-pill.green {
      background: radial-gradient(circle at 30% 0, #22c55e, #16a34a);
    }

    .icon-pill.blue {
      background: radial-gradient(circle at 30% 0, #38bdf8, #1d4ed8);
    }

    .icon-pill.pink {
      background: radial-gradient(circle at 30% 0, #f472b6, #ec4899);
    }

    .icon-pill.purple {
      background: radial-gradient(circle at 30% 0, #a855f7, #6366f1);
    }

    .icon-pill.teal {
      background: radial-gradient(circle at 30% 0, #22d3ee, #0284c7);
    }

    .sidebar-footer {
      margin-top: auto;
      font-size: 0.8rem;
      color: var(--text-muted);
      text-align: center;
      border-top: 1px solid rgba(148, 163, 184, 0.3);
      padding-top: 0.75rem;
    }

    /* MAIN WRAPPER */
    .main-wrapper {
      margin-left: 260px;
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* HEADER */
    .app-header {
      padding: 0.9rem 1.75rem;
      border-bottom: 1px solid rgba(148, 163, 184, 0.25);
      backdrop-filter: blur(16px);
      background: linear-gradient(90deg, rgba(15, 23, 42, 0.96), rgba(15, 23, 42, 0.85));
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .header-title {
      font-size: 1.15rem;
      font-weight: 600;
    }

    .badge-pill {
      background: rgba(31, 41, 55, 0.9);
      border-radius: 999px;
      padding: 0.25rem 0.8rem;
      font-size: 0.8rem;
      color: var(--text-muted);
    }

    .search-input {
      background: rgba(15, 23, 42, 0.85);
      border-radius: 999px;
      border: 1px solid rgba(148, 163, 184, 0.5);
      padding: 0.35rem 0.9rem;
      color: var(--text-main);
      font-size: 0.9rem;
      outline: none;
      width: 230px;
    }

    .search-input::placeholder {
      color: var(--text-muted);
    }

    /* CONTENT */
    .content {
      padding: 1.5rem 1.75rem 2.5rem;
    }

    .hero-title {
      font-size: 1.9rem;
      font-weight: 700;
      margin-bottom: 0.4rem;
    }

    .hero-subtitle {
      color: var(--text-muted);
      font-size: 0.95rem;
    }

    .card-soft {
      background: var(--bg-card);
      border-radius: 1rem;
      padding: 1.2rem 1.4rem; /* Adjusted padding */
      padding-left: 1rem; /* Reduced left space */
      border: 1px solid rgba(148, 163, 184, 0.25);
      box-shadow: 0 18px 45px rgba(15, 23, 42, 0.8);
    }

    .kpi-card {
      display: flex;
      gap: 0.7rem; /* Closer icon to text */
      align-items: center;
    }

    .kpi-icon {
      width: 40px;
      height: 40px;
      border-radius: 999px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      background: radial-gradient(circle at 30% 0, #22c55e, #16a34a);
    }

    .kpi-label {
      font-size: 0.8rem;
      text-transform: uppercase;
      color: var(--text-muted);
      letter-spacing: 0.09em;
      margin-bottom: 0.1rem;
    }

    .kpi-value {
      font-size: 1.25rem;
      font-weight: 700;
    }

    .kpi-trend {
      font-size: 0.8rem;
    }

    .kpi-trend.text-success {
      color: #4ade80 !important;
    }

    .kpi-trend.text-danger {
      color: #f97373 !important;
    }

    .table-dark-custom {
      --bs-table-bg: transparent;
      --bs-table-border-color: rgba(55, 65, 81, 0.7);
      --bs-table-striped-bg: rgba(17, 24, 39, 0.9);
      --bs-table-striped-color: var(--text-main);
      color: var(--text-main);
      font-size: 0.85rem;
    }

    .table-dark-custom thead th {
      border-bottom-color: rgba(148, 163, 184, 0.5);
      color: var(--text-muted);
      font-weight: 500;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    /* Events table accents and colored rows */
    .events-table thead th {
      background: linear-gradient(90deg, rgba(17,24,39,0.6), rgba(15,23,42,0.45));
      color: var(--text-muted);
      border-bottom: 1px solid rgba(148,163,184,0.35);
    }

    .events-table tbody tr {
      transition: transform .12s ease, box-shadow .12s ease;
      border-left: 6px solid transparent;
    }

    .events-table tbody tr:hover {
      transform: translateX(6px);
      box-shadow: 0 8px 20px rgba(2,6,23,0.6);
    }

    /* Accent colors cycling per row */
    .events-table tbody tr:nth-child(3n+1) { border-left-color: rgba(54,92,245,0.95); }
    .events-table tbody tr:nth-child(3n+2) { border-left-color: rgba(34,197,94,0.95); }
    .events-table tbody tr:nth-child(3n)   { border-left-color: rgba(236,72,153,0.95); }

    /* small colored dot before event name matching the row accent */
    .events-table tbody tr td:first-child { position: relative; }
    .events-table tbody tr:nth-child(3n+1) td:first-child::before,
    .events-table tbody tr:nth-child(3n+2) td:first-child::before,
    .events-table tbody tr:nth-child(3n) td:first-child::before {
      content: '';
      display: inline-block;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      margin-right: 10px;
      vertical-align: middle;
    }
    .events-table tbody tr:nth-child(3n+1) td:first-child::before { background: rgba(54,92,245,0.95); }
    .events-table tbody tr:nth-child(3n+2) td:first-child::before { background: rgba(34,197,94,0.95); }
    .events-table tbody tr:nth-child(3n)   td:first-child::before { background: rgba(236,72,153,0.95); }

    /* Optional event badge styles (use in partial if you want status badges) */
    .event-badge { padding: .25rem .5rem; border-radius: .45rem; font-size: .75rem; color: #fff; display:inline-block; }
    .event-badge.published { background: linear-gradient(90deg,#16a34a,#22c55e); }
    .event-badge.draft { background: linear-gradient(90deg,#f59e0b,#f97316); }
    .event-badge.cancelled { background: linear-gradient(90deg,#ef4444,#dc2626); }

    /* Participants table accents and badges */
    .participants-table thead th {
      background: linear-gradient(90deg, rgba(8,10,20,0.6), rgba(10,12,24,0.45));
      color: var(--text-muted);
      border-bottom: 1px solid rgba(148,163,184,0.25);
    }

    .participants-table tbody tr { transition: transform .12s ease, box-shadow .12s ease; }
    .participants-table tbody tr:hover { transform: translateX(4px); box-shadow: 0 6px 18px rgba(2,6,23,0.55); }

    /* left accent for participants rows (subtle) */
    .participants-table tbody tr { border-left: 4px solid transparent; }
    .participants-table tbody tr:nth-child(2n+1) { border-left-color: rgba(59,130,246,0.85); }
    .participants-table tbody tr:nth-child(2n)   { border-left-color: rgba(99,102,241,0.85); }

    /* Dot before name */
    .participants-table tbody tr td:first-child { position: relative; }
    .participants-table tbody tr td:first-child::before { content: ''; display:inline-block; width:8px;height:8px;border-radius:50%;margin-right:8px;vertical-align:middle;background:rgba(59,130,246,0.95); }

    /* Participant badge */
    .participant-badge { padding: .25rem .45rem; border-radius: .45rem; font-size: .75rem; color: #fff; display:inline-block; }
    .participant-badge.active { background: linear-gradient(90deg,#10b981,#34d399); }
    .participant-badge.pending { background: linear-gradient(90deg,#f59e0b,#f97316); }
    .participant-badge.removed { background: linear-gradient(90deg,#ef4444,#dc2626); }

    /* Problems table accents and badges */
    .problems-table thead th {
      background: linear-gradient(90deg, rgba(12,14,24,0.6), rgba(14,16,28,0.45));
      color: var(--text-muted);
      border-bottom: 1px solid rgba(148,163,184,0.25);
    }

    .problems-table tbody tr { transition: transform .12s ease, box-shadow .12s ease; }
    .problems-table tbody tr:hover { transform: translateX(4px); box-shadow: 0 6px 18px rgba(2,6,23,0.55); }

    /* left accent for problem rows */
    .problems-table tbody tr { border-left: 5px solid transparent; }
    .problems-table tbody tr:nth-child(3n+1) { border-left-color: rgba(249,115,22,0.92); } /* orange */
    .problems-table tbody tr:nth-child(3n+2) { border-left-color: rgba(236,72,153,0.92); } /* pink */
    .problems-table tbody tr:nth-child(3n)   { border-left-color: rgba(59,130,246,0.92); } /* blue */

    .problems-table tbody tr td:first-child { position: relative; }
    .problems-table tbody tr td:first-child::before { content: ''; display:inline-block; width:9px;height:9px;border-radius:50%;margin-right:9px;vertical-align:middle;background:rgba(249,115,22,0.95); }

    /* Problem badge */
    .problem-badge { padding: .25rem .45rem; border-radius: .45rem; font-size: .75rem; color: #fff; display:inline-block; }
    .problem-badge.open { background: linear-gradient(90deg,#f97316,#fb923c); }
    .problem-badge.investigating { background: linear-gradient(90deg,#ef4444,#f43f5e); }
    .problem-badge.resolved { background: linear-gradient(90deg,#10b981,#34d399); }

    .status-pill {
      padding: 0.17rem 0.7rem;
      border-radius: 999px;
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.09em;
    }

    .status-green {
      background: rgba(34, 197, 94, 0.18);
      color: #bbf7d0;
    }

    .status-yellow {
      background: rgba(234, 179, 8, 0.18);
      color: #facc15;
    }

    .status-blue {
      background: rgba(59, 130, 246, 0.18);
      color: #bfdbfe;
    }

    .footer {
      margin-top: auto;
      padding: 0.75rem 1.75rem;
      font-size: 0.8rem;
      color: var(--text-muted);
      border-top: 1px solid rgba(148, 163, 184, 0.25);
      background: rgba(15, 23, 42, 0.95);
    }

    /* Logo + Profile */
    .logo-box {
      display: flex;
      align-items: center;
      gap: 0.9rem;
    }

    .logo-circle {
      width: 40px;
      height: 40px;
      border-radius: 999px;
      overflow: hidden;
      border: 2px solid rgba(96, 165, 250, 0.8);
      background: #020617;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logo-circle img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .profile-mini {
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }

    .profile-avatar {
      width: 40px;
      height: 40px;
      border-radius: 999px;
      overflow: hidden;
      border: 2px solid rgba(96, 165, 250, 0.8);
      background: #020617;
    }

    .profile-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .profile-text {
      display: flex;
      flex-direction: column;
      line-height: 1.1;
    }

    .profile-name {
      font-size: 0.9rem;
      font-weight: 600;
    }

    .profile-role {
      font-size: 0.75rem;
      color: var(--text-muted);
    }

    /* Responsive */
    @media (max-width: 992px) {
      .sidebar {
        display: none;
      }
      .main-wrapper {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>
  <!-- SIDEBAR GÉNÉRAL -->
  <aside class="sidebar">
    <div class="sidebar-title">
      <span>VoiceCitoyen – Backoffice</span>
    </div>

    <div>
      <div class="nav-section-title">Navigation principale</div>
      <ul class="sidebar-nav">
      <!-- ÉVÉNEMENTS / PARTICIPANTS PANNEL -->
      <section class="mb-4" id="evenementsPanel" style="display:none;">
        <div class="card-soft">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h6 class="mb-1">Gestion Événements / Participants</h6>
              <small class="text-secondary">Basculez entre la liste des événements et la liste des participants.</small>
            </div>
            <div>
              <button id="btnShowEvents" class="btn btn-sm btn-outline-primary">Événements</button>
              <button id="btnShowParticipants" class="btn btn-sm btn-outline-secondary">Participants</button>
            </div>
          </div>

          <div id="evenementsPanelContent">
            <!-- contenu chargé dynamiquement -->
            <div class="text-secondary">Sélectionnez « Événements » ou « Participants » pour afficher la liste.</div>
          </div>
        </div>
      </section>

      <!-- GRAPH + RÉPARTITION PAR MODULE -->
          <a href="" class="sidebar-link active">
            <span class="icon-pill blue">🏠</span>
            <span>accueil</span>
          </a>
        </li>

        <!-- 👉 change les href vers tes vraies vues MVC -->
      
        <li>
          <a href="#" class="sidebar-link modal-link" data-modal-url="/techflow-mvc/app/views/back/events_list.php">
            <span class="icon-pill pink">📅</span>
            <span>Événements</span>
          </a>
        </li>
        <li>
         <a href="/techflow-mvc/public/?url=participants_list" class="sidebar-link modal-link" data-modal-url="/techflow-mvc/public/?url=participants_list">
            <span class="icon-pill purple">📊</span>
            <span>Participants</span>
          </a>
        </li>
  
        
      </ul>
    </div>

    <div class="sidebar-footer">
      <span class="text-secondary">Gestion complète des 6 modules</span>
    </div>
  </aside>

  <!-- MAIN WRAPPER -->
  <div class="main-wrapper">
    <!-- HEADER -->
    <header class="app-header d-flex justify-content-between align-items-center">
      <!-- Gauche : logo + titre -->
      <div class="logo-box">
        <div class="logo-circle">
          <!-- logo inline (remplace le fichier manquant) -->
          <svg width="40" height="40" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="VoiceCitoyen">
            <defs>
              <linearGradient id="g1" x1="0" x2="1">
                <stop offset="0" stop-color="#1d4ed8" />
                <stop offset="1" stop-color="#22c55e" />
              </linearGradient>
            </defs>
            <rect rx="10" width="48" height="48" fill="url(#g1)" />
            <text x="50%" y="57%" text-anchor="middle" fill="#fff" font-family="sans-serif" font-size="18" font-weight="700">VC</text>
          </svg>
        </div>
        <div>
          <div class="header-title">Dashboard global</div>
          <div class="badge-pill mt-1">
            Vue d’ensemble : Utilisateurs, Plaintes, Interventions, Événements, Sondages, Sponsors
          </div>
        </div>
      </div>

      <!-- Droite : recherche + profil -->
      <div class="d-flex align-items-center gap-3">
        <div class="d-none d-md-flex align-items-center">
          <input class="search-input" placeholder="Rechercher une plainte, un utilisateur..." />
        </div>

        <div class="profile-mini">
          <div class="profile-avatar" aria-hidden="false" title="Admin">
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#6d6be7,#6a5eea);color:#fff;font-weight:700;border-radius:999px;">A</div>
          </div>
          <div class="profile-text">
            <div class="profile-name">Equipe TechFlow</div>
            <div class="profile-role">Administrateur global</div>
          </div>
        </div>
      </div>
    </header>

    <!-- CONTENT -->
    <main class="content">
      <!-- HERO -->
      <section class="mb-4">
        <h1 class="hero-title">Suivi centralisé de toute la plateforme</h1>
        <p class="hero-subtitle">
          Sur ce dashboard, vous avez un aperçu rapide de l’activité de chaque module :
          utilisateurs, communication, interventions, événements, sondages et sponsors.
        </p>
      </section>

      <!-- KPIs GLOBAUX -->
      <section class="mb-4">
        <div class="row g-3">
          <div class="col-md-4 col-lg-2 col-sm-6">
            <div class="card-soft">
              <div class="kpi-card">
                <div class="kpi-icon">👤</div>
                <div>
                  <div class="kpi-label">Utilisateur</div>
                  <div class="kpi-value">1 254</div>
                  <div class="kpi-trend text-success">+32 ce mois</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-lg-2 col-sm-6">
            <div class="card-soft">
              <div class="kpi-card">
                <div class="kpi-icon">💬</div>
                <div>
                  <div class="kpi-label">Plaintes / messages</div>
                  <div class="kpi-value">842</div>
                  <div class="kpi-trend text-success">+18 aujourd’hui</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-lg-2 col-sm-6">
            <div class="card-soft">
              <div class="kpi-card">
                <div class="kpi-icon">🛠</div>
                <div>
                  <div class="kpi-label">Intervention en cours</div>
                  <div class="kpi-value">37</div>
                  <div class="kpi-trend text-danger">12 en retard</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-lg-2 col-sm-6">
            <div class="card-soft">
              <div class="kpi-card">
                <div class="kpi-icon">📅</div>
                <div>
                  <div class="kpi-label">Événements à venir</div>
                  <div class="kpi-value">5</div>
                  <div class="kpi-trend text-success">2 cette semaine</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-lg-2 col-sm-6">
            <div class="card-soft">
              <div class="kpi-card">
                <div class="kpi-icon">📊</div>
                <div>
                  <div class="kpi-label">Sondages actifs</div>
                  <div class="kpi-value">3</div>
                  <div class="kpi-trend text-success">+1 nouveau</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-lg-2 col-sm-6">
            <div class="card-soft">
              <div class="kpi-card">
                <div class="kpi-icon">🤝</div>
                <div>
                  <div class="kpi-label">Sponsors</div>
                  <div class="kpi-value">9</div>
                  <div class="kpi-trend text-success">3 en négociation</div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

      <!-- GRAPH + RÉPARTITION PAR MODULE -->
      <section class="mb-4">
        <div class="row g-3">
          <div class="col-lg-7">
            <div class="card-soft h-100">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                  <h6 class="mb-1">Activité globale (7 derniers jours)</h6>
                  <small class="text-secondary">Messages, interventions créées et résolues.</small>
                </div>
              </div>
              <canvas id="globalChart" style="width:100%;height:320px;"></canvas>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="card-soft h-100">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                  <h6 class="mb-1">Répartition des plaintes par type</h6>
                  <small class="text-secondary">Aperçu rapide des catégories les plus signalées.</small>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-dark-custom table-striped align-middle mb-0">
                  <thead>
                    <tr>
                      <th>Catégorie</th>
                      <th>Nombre</th>
                      <th>Module</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Propreté &amp; déchets</td>
                      <td>210</td>
                      <td><span class="status-pill status-blue">Intervention</span></td>
                    </tr>
                    <tr>
                      <td>Éclairage public</td>
                      <td>145</td>
                      <td><span class="status-pill status-blue">Intervention</span></td>
                    </tr>
                    <tr>
                      <td>Propositions citoyennes</td>
                      <td>96</td>
                      <td><span class="status-pill status-green">Communication</span></td>
                    </tr>
                    <tr>
                      <td>Événements participatifs</td>
                      <td>61</td>
                      <td><span class="status-pill status-yellow">Événements</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>

            </div>
          </div>
        </div>
      </section>

      <!-- DERNIÈRES ACTIONS TOUS MODULES -->
      <section>
        <div class="card-soft">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <h6 class="mb-1">Dernières actions sur la plateforme</h6>
              <small class="text-secondary">
                Mélange d’actions récentes venant des 6 modules.
              </small>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-dark-custom table-striped align-middle mb-0">
              <thead>
                <tr>
                  <th>Module</th>
                  <th>Action</th>
                  <th>Utilisateur</th>
                  <th>Détails</th>
                  <th>Date</th>
                  <th>Statut</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Communication</td>
                  <td>Nouvelle plainte</td>
                  <td>Ayoub</td>
                  <td>Nid de poule signalé Rue X…</td>
                  <td>13/11/2025 10:32</td>
                  <td><span class="status-pill status-green">Reçue</span></td>
                </tr>
                <tr>
                  <td>Intervention</td>
                  <td>Ticket assigné</td>
                  <td>Service voirie</td>
                  <td>Réparation trottoir Avenue Y…</td>
                  <td>13/11/2025 09:54</td>
                  <td><span class="status-pill status-yellow">En cours</span></td>
                </tr>
                <tr>
                  <td>Événements</td>
                  <td>Nouvel événement</td>
                  <td>Admin</td>
                  <td>Réunion publique – Budget participatif</td>
                  <td>12/11/2025 18:10</td>
                  <td><span class="status-pill status-green">Publié</span></td>
                </tr>
                <tr>
                  <td>Sondages</td>
                  <td>Lancement sondage</td>
                  <td>Maram</td>
                  <td>Priorités 2026 pour le quartier…</td>
                  <td>12/11/2025 15:27</td>
                  <td><span class="status-pill status-blue">Actif</span></td>
                </tr>
                <tr>
                  <td>Sponsors</td>
                  <td>Nouvel accord</td>
                  <td>Entreprise Z</td>
                  <td>Sponsoring “Nettoyons notre ville”</td>
                  <td>11/11/2025 11:03</td>
                  <td><span class="status-pill status-green">Confirmé</span></td>
                </tr>
                <tr>
                  <td>Utilisateurs</td>
                  <td>Compte créé</td>
                  <td>Invité123</td>
                  <td>Citoyen – Quartier Centre</td>
                  <td>11/11/2025 08:45</td>
                  <td><span class="status-pill status-green">Actif</span></td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
      </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer d-flex justify-content-between">
      <span>VoiceCitoyen – Backoffice général</span>
      <span>Utilisateurs · Communication · Interventions · Événements · Sondages · Sponsors</span>
    </footer>
  </div>

  <!-- JS (Bootstrap + Chart.js) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <script>
    // Graphique global (exemple)
    const ctx = document.getElementById("globalChart");
    const globalChart = new Chart(ctx, {
      type: "line",
      data: {
        labels: ["Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim"],
        datasets: [
          {
            label: "Messages",
            data: [120, 180, 150, 210, 230, 190, 170],
            borderColor: "#60a5fa",
            backgroundColor: "rgba(96,165,250,0.12)",
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 4,
            pointBackgroundColor: "#93c5fd",
            pointBorderColor: "#111827",
            pointBorderWidth: 2
          },
          {
            label: "Interventions créées",
            data: [25, 30, 28, 35, 40, 32, 29],
            borderColor: "#4ade80",
            backgroundColor: "rgba(74,222,128,0.10)",
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointBackgroundColor: "#bbf7d0",
            pointBorderColor: "#111827",
            pointBorderWidth: 2
          }
        ]
      },
      options: {
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: "#020617",
            borderColor: "rgba(148,163,184,0.5)",
            borderWidth: 1,
            titleColor: "#e5e7eb",
            bodyColor: "#f9fafb",
            displayColors: false,
            padding: 10
          }
        },
        scales: {
          y: {
            grid: { color: "rgba(30,64,175,0.3)" },
            ticks: { color: "#e5e7eb" }
          },
          x: {
            grid: { display: false },
            ticks: { color: "#e5e7eb" }
          }
        }
      }
    });
  </script>
    <script>
      // Load and toggle Events / Participants into the internal panel
      (function(){
        const panel = document.getElementById('evenementsPanel');
        const content = document.getElementById('evenementsPanelContent');
        const btnEvents = document.getElementById('btnShowEvents');
        const btnParts = document.getElementById('btnShowParticipants');

        function setActiveButton(activeBtn){
          [btnEvents, btnParts].forEach(b=> b.classList.remove('active'));
          if(activeBtn) activeBtn.classList.add('active');
        }

        async function loadUrlIntoContent(url){
          content.innerHTML = '<div class="d-flex justify-content-center align-items-center" style="min-height:120px"><div class="spinner-border text-light" role="status"></div></div>';
          try{
            const r = await fetch(url, { credentials: 'same-origin' });
            if(!r.ok) throw new Error('HTTP '+r.status);
            const html = await r.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // Cherche d'abord une table spécifique (participants-table) ou une table générique
            let tableEl = doc.querySelector('.participants-table') || doc.querySelector('.table') || null;

            // Si la page contient une .panel qui contient la table, prioriser la table dans la panel
            if(!tableEl){
              const panelNode = doc.querySelector('.panel') || doc.querySelector('.container');
              if(panelNode){
                tableEl = panelNode.querySelector('.participants-table') || panelNode.querySelector('table') || null;
              }
            }

            if(tableEl){
              // injecte uniquement la table dans un conteneur responsive
              content.innerHTML = '<div class="table-responsive">' + tableEl.outerHTML + '</div>';
            } else {
              // fallback : injecte le contenu principal
              const node = doc.querySelector('.panel') || doc.querySelector('.container') || doc.body;
              content.innerHTML = node ? node.innerHTML : html;
            }
          }catch(e){
            content.innerHTML = '<div class="alert alert-danger">Impossible de charger : '+(e.message||e)+'</div>';
          }
        }

        // sidebar link opener
        document.querySelectorAll('.sidebar-link[data-action="openEvenements"]').forEach(function(link){
          link.addEventListener('click', function(e){
            e.preventDefault();
            // show panel and scroll
            panel.style.display = '';
            panel.scrollIntoView({behavior:'smooth', block:'start'});
            // set active state on sidebar
            document.querySelectorAll('.sidebar-link').forEach(l=>l.classList.remove('active'));
            this.classList.add('active');
            // default load events
            setActiveButton(btnEvents);
            loadUrlIntoContent('/techflow-mvc/public/evenements.php');
          });
        });

        if(btnEvents) btnEvents.addEventListener('click', function(){ setActiveButton(this); loadUrlIntoContent('/techflow-mvc/public/evenements.php'); });
        if(btnParts) btnParts.addEventListener('click', function(){ setActiveButton(this); loadIntoModal('/techflow-mvc/public/?url=participants_list', 'Participants'); });
      })();
    </script>
  <!-- Remote content modal -->
  <div class="modal fade" id="remoteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content bg-dark text-light">
        <div class="modal-header border-0">
          <h5 class="modal-title" id="remoteModalLabel">Chargement…</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body" style="min-height:240px;">
          <div class="d-flex justify-content-center align-items-center"><div class="spinner-border text-light" role="status"><span class="visually-hidden">Chargement...</span></div></div>
        </div>
      </div>
    </div>
  </div>

 <style>
/* =================================================
   BACKDROP (fond arrière)
================================================= */
.modal-backdrop.show {
  background: linear-gradient(
    135deg,
    rgba(12, 29, 67, 0.95),
    rgba(2, 6, 23, 0.95)
  ) !important;
  backdrop-filter: blur(14px);
  z-index: 12040 !important;
}

/* =================================================
   MODAL (OPAQUE & CLAIR)
================================================= */
#remoteModal { z-index: 12050 !important; }
#remoteModal .modal-dialog {
  max-width: 1200px;
}

#remoteModal .modal-content {
  background: #2c185bff !important;
  border-radius: 22px;
  border: none;
  overflow: hidden;
  box-shadow:
    0 30px 60px rgba(0,0,0,0.35);
}

/* Improve text visibility for injected fragments */
#remoteModal .modal-content,
#remoteModal .modal-body {
  color: #0f172a !important;
  font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif !important;
  font-size: 15px !important;
  line-height: 1.45 !important;
}

#remoteModal .modal-body h1, #remoteModal .modal-body h2, #remoteModal .modal-body h3, #remoteModal .modal-body h4, #remoteModal .modal-body h5 {
  color: #0b1220 !important;
}

#remoteModal label { color: #374151 !important; font-weight:600 !important; }
#remoteModal .error-msg, #remoteModal .field-error { color: #b91c1c !important; }

#remoteModal input, #remoteModal select, #remoteModal textarea {
  background: #ffffff !important;
  color: #0f172a !important;
  border: 1px solid #e6e9ef !important;
  box-shadow: none !important;
}

#remoteModal .muted { color: #6b7280 !important; }

#remoteModal .modal-dialog { max-width: 1200px; }

/* =================================================
   HEADER
================================================= */
#remoteModal .modal-header {
  background: linear-gradient(90deg,#07203a,#0b3b6f);
  color: #ffffff;
  padding: 24px 28px;
  border: none;
  /* round only top corners to create the "card" look */
  border-top-left-radius: 22px;
  border-top-right-radius: 22px;
}

#remoteModal .modal-title {
  font-size: 1.9rem;
  font-weight: 800;
  letter-spacing: -0.02em;
}

#remoteModal .btn-close {
  width: 44px;
  height: 44px;
  background: rgba(0,0,0,0.45) !important;
  border-radius: 50% !important;
  opacity: 1 !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  box-shadow: 0 6px 18px rgba(2,6,23,0.45) !important;
  border: none !important;
}
#remoteModal .btn-close::before, #remoteModal .btn-close::after { display:none !important; }

#remoteModal .modal-body {
  padding: 20px;
  background: linear-gradient(180deg,#fbfdff,#ffffff);
}

/* inner white card to mimic the screenshot */
#remoteModal .modal-body > .modal-inner-card { 
  background: #ffffff; 
  border-radius: 12px; 
  padding: 26px; 
  box-shadow: 0 18px 40px rgba(2,6,23,0.08); 
  border: 1px solid rgba(2,6,23,0.04);
}

/* Pop-in animation for the inner card */
@keyframes modalPopIn {
  from { opacity: 0; transform: translateY(10px) scale(0.995); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}
#remoteModal .modal-body > .modal-inner-card.pop-in {
  animation: modalPopIn 320ms cubic-bezier(0.2,0,0,1) both;
}

/* small helper to keep form elements visible */
#remoteModal .modal-body .form-table input, #remoteModal .modal-body .form-table textarea { background: #fff !important; }

/* Ensure injected front fragments (forms/cards) are visible inside the remote modal */
#remoteModal .container,
#remoteModal .card,
#remoteModal .modal-form-panel,
#remoteModal .form-card,
#remoteModal .card-soft {
  background: #ffffff !important;
  color: #0f172a !important;
  padding: 16px !important;
  border-radius: 12px !important;
  box-shadow: 0 10px 30px rgba(2,6,23,0.08) !important;
}

#remoteModal input,
#remoteModal select,
#remoteModal textarea {
  background: #ffffff !important;
  color: #0f172a !important;
  border: 1px solid #e6e9ef !important;
}

/* prevent modal body from growing off-screen */
#remoteModal .modal-body { max-height: calc(100vh - 180px); overflow:auto; }

/* widen modal slightly for forms */
#remoteModal .modal-dialog { max-width: 980px; }

/* =================================================
   TABLEAU - VISIBILITÉ MAXIMALE
================================================= */
#remoteModal table {
  width: 100%;
  background: #ffffff;
  border-collapse: separate;
  border-spacing: 0;
  border-radius: 14px;
  overflow: hidden;
  border: 1px solid #cbd5e1;
}

/* HEADER TABLE */
#remoteModal table thead {
  background: #1e293b;
}

#remoteModal table thead th {
  color: #ebe7e7ff;
  padding: 14px 16px;
  font-size: 0.9rem;
  font-weight: 700;
  text-transform: uppercase;
  border-bottom: 2px solid #334155;
}

/* CELLULES */
#remoteModal table tbody td {
  padding: 14px 16px;
  font-size: 0.95rem;
  color: #0f172a;
  border-bottom: 1px solid #e2e8f0;
}

/* LIGNES ALTERNÉES */
#remoteModal table tbody tr:nth-child(even) {
  background: #f8fafc;
}

/* HOVER */
#remoteModal table tbody tr:hover {
  background: #e0e7ff;
}

/* BORDURES COLONNES */
#remoteModal table th,
#remoteModal table td {
  border-right: 1px solid #e2e8f0;
}

#remoteModal table th:last-child,
#remoteModal table td:last-child {
  border-right: none;
}

/* =================================================
   BOUTONS DANS TABLEAU
================================================= */
#remoteModal table .btn {
  padding: 6px 12px;
  font-size: 0.8rem;
  border-radius: 8px;
  border: none;
}

#remoteModal .btn-edit {
  background: #2563eb;
  color: #ffffff;
}

#remoteModal .btn-delete {
  background: #dc2626;
  color: #ffffff;
}

/* =================================================
  Events table colors (inside remote modal)
  Ensure the same accent/row coloring as in the back list
================================================= */
#remoteModal .events-table{ width:100%; border-collapse:separate; }
#remoteModal .events-table thead th{ background: linear-gradient(90deg,#0b3b6f,#0b2338); color: #fff; padding:12px 14px; font-weight:700 }
#remoteModal .events-table tbody td{ background:#fff; color:#0f172a; padding:12px 14px }
#remoteModal .events-table tbody tr{ transition: transform .12s ease, box-shadow .12s ease; border-left:6px solid transparent }
#remoteModal .events-table tbody tr:hover{ transform: translateX(6px); box-shadow: 0 8px 20px rgba(2,6,23,0.6) }
#remoteModal .events-table tbody tr:nth-child(3n+1){ border-left-color: rgba(54,92,245,0.95) }
#remoteModal .events-table tbody tr:nth-child(3n+2){ border-left-color: rgba(34,197,94,0.95) }
#remoteModal .events-table tbody tr:nth-child(3n){   border-left-color: rgba(236,72,153,0.95) }
#remoteModal .events-table tbody tr td:first-child{ position:relative }
#remoteModal .events-table tbody tr td:first-child::before{ content:''; display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:10px; vertical-align:middle }
#remoteModal .events-table tbody tr:nth-child(3n+1) td:first-child::before{ background: rgba(54,92,245,0.95) }
#remoteModal .events-table tbody tr:nth-child(3n+2) td:first-child::before{ background: rgba(34,197,94,0.95) }
#remoteModal .events-table tbody tr:nth-child(3n) td:first-child::before{ background: rgba(236,72,153,0.95) }


/* =================================================
   FOOTER
================================================= */
#remoteModal .modal-footer {
  padding: 20px 30px;
  border-top: 1px solid #e2e8f0;
}

/* =================================================
   RESPONSIVE
================================================= */
@media (max-width: 768px) {
  #remoteModal .modal-body {
    padding: 20px;
  }

  #remoteModal table thead {
    display: none;
  }

  #remoteModal table tr {
    display: block;
    margin-bottom: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px;
  }

  #remoteModal table td {
    display: flex;
    justify-content: space-between;
    padding: 10px;
    border: none;
  }
}
</style>


  <script>
    (function(){
      var modalEl = document.getElementById('remoteModal');
      var bsModal = new bootstrap.Modal(modalEl, { backdrop: 'static' });
      var modalTitle = modalEl.querySelector('.modal-title');
      var modalBody = modalEl.querySelector('.modal-body');

      function loadIntoModal(url, title){
        modalTitle.textContent = title || 'Détails';
        modalBody.innerHTML = '<div class="d-flex justify-content-center align-items-center"><div class="spinner-border text-light" role="status"><span class="visually-hidden">Chargement...</span></div></div>';
        bsModal.show();
        fetch(url, { credentials: 'same-origin' })
          .then(function(r){ if(!r.ok) throw new Error('HTTP '+r.status); return r.text(); })
          .then(function(html){
            try{
              var parser = new DOMParser();
              var doc = parser.parseFromString(html, 'text/html');
              var container = doc.querySelector('.container') || doc.querySelector('.panel') || doc.querySelector('body');
              // wrap fetched content inside an inner white card to match design
              modalBody.innerHTML = '<div class="modal-inner-card">' + (container ? container.innerHTML : html) + '</div>';
              // trigger pop-in animation
              try{
                var inner = modalBody.querySelector('.modal-inner-card');
                if(inner){ inner.classList.remove('pop-in'); void inner.offsetWidth; inner.classList.add('pop-in'); }
              }catch(e){}
              // remember source URL so relative fetches inside modal resolve correctly
              try{ modalBody.dataset.modalSource = String(url); }catch(e){}

              // Execute scripts from the fetched document so event handlers run
              // Use all scripts in the document (not only inside the selected container)
              var scripts = doc.querySelectorAll('script');
              scripts.forEach(function(s){
                try{
                  var newScript = document.createElement('script');
                  if(s.src){
                    newScript.src = s.src;
                    newScript.async = false;
                  } else {
                    newScript.textContent = s.textContent;
                  }
                  modalBody.appendChild(newScript);
                }catch(err){ console.error('exec script', err); }
              });

              // Fallback: delegate click for Participants button inside modal to ensure it loads table
              (function(){
                if(modalBody._participantsHooked) return; modalBody._participantsHooked = true;
                modalBody.addEventListener('click', function(ev){
                  var btn = ev.target.closest ? ev.target.closest('#evBtnParticipants') : null;
                  if(!btn) return;
                  ev.preventDefault();
                  var swap = modalBody.querySelector('#evSwapContent');
                  if(!swap) return;
                  swap.innerHTML = '<div class="d-flex justify-content-center align-items-center" style="min-height:120px"><div class="spinner-border text-light" role="status"></div></div>';
                  (function(){
                    var base = modalBody.dataset.modalSource || window.location.href;
                    var candidates = [
                      // explicit absolute locations (preferred)
                      '/techflow-mvc/public/api/participants.php?action=list',
                      '/techflow-mvc/public/?url=participants_list',
                      // relative attempts resolved from the modal source
                      (function(){ try{ return new URL('participants.php', base).href }catch(e){ return 'participants.php'; } })(),
                      (function(){ try{ return new URL('api/participants.php?action=list', base).href }catch(e){ return '/api/participants.php?action=list'; } })(),
                      '/participants.php'
                    ];
                    function tryNext(i, tried){
                      tried = tried || [];
                      if(i>=candidates.length){
                        console.warn('Participants load failed, tried URLs:', tried);
                        swap.innerHTML = '<div class="alert alert-danger">Impossible de charger participants (404). URLs essayées:<br><small>'+tried.join('<br>')+'</small></div>';
                        return;
                      }
                      var url = candidates[i];
                      tried.push(url);
                      fetch(url, { credentials: 'same-origin' }).then(function(r){
                        if(!r.ok) { throw new Error('HTTP '+r.status); }
                        // If this candidate looks like API JSON (has action= or ends with /api/... ), parse JSON
                        if(url.indexOf('/api/')!==-1 || url.indexOf('?action=')!==-1 || url.indexOf('action=')!==-1){
                          return r.json().then(function(j){ if(!j.success) throw new Error(j.message||'Erreur API'); return {type:'json',data:j}; });
                        }
                        return r.text().then(function(t){ return {type:'html',data:t}; });
                      }).then(function(result){
                        if(result.type==='json'){
                          var rows = result.data.data || [];
                          var html = '<div class="table-responsive"><table class="participants-table table table-dark-custom table-striped align-middle mb-0"><thead><tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Statut</th><th>Inscrit le</th><th>Actions</th></tr></thead><tbody>';
                          if(rows.length===0){ html += '<tr><td colspan="6" class="text-secondary">Aucun participant en base.</td></tr>'; }
                          else { rows.forEach(function(p){ function esc(s){ return String(s||'').replace(/[&<>"'`]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;','\'':'&#39;','`':'&#96;'}[c]; }); }
                            html += '<tr data-id="'+(p.id||'')+'">'+ '<td>'+esc(p.name)+'</td>' + '<td>'+esc(p.email)+'</td>' + '<td>'+esc(p.phone)+'</td>' + '<td>'+esc(p.statut)+'</td>' + '<td>'+esc(p.created_at)+'</td>' + '<td><a class="btn btn-sm btn-outline-primary" href="#">Modifier</a> <a class="btn btn-sm btn-outline-danger" href="#">Supprimer</a></td>' + '</tr>'; }); }
                          html += '</tbody></table></div>';
                          swap.innerHTML = html;
                        } else {
                          var doc = new DOMParser().parseFromString(result.data, 'text/html');
                          var table = doc.querySelector('.participants-table') || doc.querySelector('table');
                          if(table) swap.innerHTML = '<div class="table-responsive">' + table.outerHTML + '</div>';
                          else swap.innerHTML = doc.querySelector('.container') ? doc.querySelector('.container').innerHTML : result.data;
                        }
                      }).catch(function(){ tryNext(i+1, tried); });
                    }
                    tryNext(0, []);
                  })();
                });
              })();

            }catch(e){ modalBody.textContent = 'Erreur lors du rendu.'; }
          })
          .catch(function(err){
            modalBody.innerHTML = '<div class="alert alert-danger">Impossible de charger la page : '+err.message+'</div>';
          });
      }
      // expose to global so injected scripts and inline onclick can call it
      try{ window.loadIntoModal = loadIntoModal; }catch(e){}
      // listen for modal-related messages from injected content
      try{
        window.addEventListener('message', function(ev){
          try{
            var data = typeof ev.data === 'string' ? JSON.parse(ev.data) : ev.data;
            if(!data) return;
            if(data.type === 'modal-close'){
              bsModal.hide();
              return;
            }
            if(data.type === 'participant_deleted' || data.type === 'participant_updated' || data.type === 'participant_added' || data.type === 'event_deleted'){
              bsModal.hide();
              // refresh page to update lists
              try{ window.location.reload(); }catch(e){}
            }
          }catch(e){}
        }, false);
      }catch(e){}

      document.querySelectorAll('.modal-link[data-modal-url]').forEach(function(link){
        link.addEventListener('click', function(e){
          e.preventDefault();
          var url = this.getAttribute('data-modal-url');
          var title = this.textContent.trim();
          loadIntoModal(url, title);
        });
      });
    })();
  </script>
</body>
</html>
