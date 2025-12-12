<?php
class DashboardController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index() {
        // 🔥 CONNEXION AUTOMATIQUE - SAUTE LA VÉRIFICATION
        if (!isset($_SESSION['user'])) {
            // Connecte automatiquement en admin
            $_SESSION['user'] = [
                'id' => 1,
                'email' => 'admin@techflow.fr',
                'first_name' => 'Admin',
                'role' => 'admin'
            ];
        }

        $user = $_SESSION['user'];
        $role = $user['role'] ?? 'citizen';

        // Charger les données pour le dashboard
        require_once '../app/models/Model.php';
        $model = new Model();
        
        $stats = $model->getDashboardStats();
        $recentProblems = $model->getRecentProblems(5);
        $recentUsers = $model->getRecentUsers(5);
        $recentSponsors = $model->getRecentSponsors(6);
        $totalSponsors = $model->getTotalSponsors();
        $allSponsors = $model->getAllSponsors();

        // Afficher le tableau de bord unique
        $this->renderDashboard($user, $stats, $recentProblems, $recentUsers, $recentSponsors, $totalSponsors, $allSponsors);
    }

    private function renderDashboard($user, $stats, $recentProblems, $recentUsers, $recentSponsors = [], $totalSponsors = 0, $allSponsors = []) {
        $firstName = htmlspecialchars($user['first_name'] ?? 'Utilisateur');
        $role = $user['role'];
        $roleLabel = $role === 'admin' ? 'Administrateur' : 'Agent';
        
        ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Backoffice – VoiceCitoyen</title>

  <!-- Bootstrap 5 -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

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

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI",
        sans-serif;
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
    .card-soft {
    padding: 1.2rem 1.4rem !important;  /* top,right,bottom,left */
    padding-left: 1rem !important;      /* 🔥 réduit l'espace à gauche */
}

.kpi-card {
    gap: 0.7rem !important;             /* rapproche l'icône du texte */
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
      background: linear-gradient(
        90deg,
        rgba(15, 23, 42, 0.96),
        rgba(15, 23, 42, 0.85)
      );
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
      padding: 1.1rem 1.2rem;
      border: 1px solid rgba(148, 163, 184, 0.25);
      box-shadow: 0 18px 45px rgba(15, 23, 42, 0.8);
    }

    .kpi-card {
      display: flex;
      gap: 0.9rem;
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

    .kpi-trend.text-success { color: #4ade80 !important; }
    .kpi-trend.text-danger  { color: #f97373 !important; }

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

    /* Participants table specific styling */
    .participants-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 12px;
      background: transparent;
      font-size: 0.9rem;
    }
    .participants-table thead th, .participants-table tbody td {
      padding: 10px 12px;
      border-bottom: 1px solid rgba(255,255,255,0.04);
      text-align: left;
      color: var(--text-main);
    }
    .participants-table thead th { color: var(--text-muted); text-transform: uppercase; font-size: 0.78rem }
    .participants-table tbody tr:hover { background: rgba(255,255,255,0.02) }
    .participants-table .actions-cell button { margin-right: 8px }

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

    /* logo + profil */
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

    /* Boutons d'action */
    .btn-action {
      font-size: 0.75rem;
      padding: 0.3rem 0.6rem;
      border-radius: 0.4rem;
      border: none;
      cursor: pointer;
      transition: all 0.2s;
    }

    .btn-add {
      background: rgba(34, 197, 94, 0.2);
      color: #bbf7d0;
      border: 1px solid rgba(34, 197, 94, 0.4);
    }

    .btn-add:hover {
      background: rgba(34, 197, 94, 0.3);
    }

    .btn-edit {
      background: rgba(59, 130, 246, 0.2);
      color: #bfdbfe;
      border: 1px solid rgba(59, 130, 246, 0.4);
    }

    .btn-edit:hover {
      background: rgba(59, 130, 246, 0.3);
    }

    .btn-delete {
      background: rgba(239, 68, 68, 0.2);
      color: #fca5a5;
      border: 1px solid rgba(239, 68, 68, 0.4);
    }

    .btn-delete:hover {
      background: rgba(239, 68, 68, 0.3);
    }

    .btn-sort {
      background: rgba(168, 85, 247, 0.2);
      color: #d8b4fe;
      border: 1px solid rgba(168, 85, 247, 0.4);
    }

    .btn-sort:hover {
      background: rgba(168, 85, 247, 0.3);
    }

    .action-buttons {
      display: flex;
      gap: 0.3rem;
      flex-wrap: wrap;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }

    .section-title {
      font-size: 1.2rem;
      font-weight: 600;
    }

    /* Navigation par onglets */
    .tab-navigation {
      display: flex;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
      border-bottom: 1px solid rgba(148, 163, 184, 0.3);
      padding-bottom: 0.5rem;
    }

    .tab-button {
      background: transparent;
      border: none;
      color: var(--text-muted);
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      cursor: pointer;
      transition: all 0.2s;
      font-size: 0.9rem;
    }

    .tab-button.active {
      background: rgba(59, 130, 246, 0.2);
      color: #bfdbfe;
    }

    .tab-button:hover:not(.active) {
      background: rgba(55, 65, 81, 0.3);
      color: var(--text-main);
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }

    @media (max-width: 992px) {
      .sidebar { display: none; }
      .main-wrapper { margin-left: 0; }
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
        <li>
          <a href="#" class="sidebar-link" onclick="showDashboard()">
            <span class="icon-pill blue">🏠</span>
            <span>tableau tecflow</span>
          </a>
        </li>

        <li>
          <a href="#" class="sidebar-link" onclick="showEvenements()">
            <span class="icon-pill pink">📅</span>
            <span>Événements</span>
          </a>
        </li>
        
        <!-- Autres liens -->
        <li>
          <a href="#" id="sidebar-problems-link" class="sidebar-link" onclick="showProblems()">
            <span class="icon-pill">👤</span>
            <span>Problème</span>
          </a>
        </li>
        <li>
    
        <li>
          <a href="#" class="sidebar-link">
            <span class="icon-pill green">🛠</span>
            <span>Interventions</span>
          </a>
        </li>
  
        <li>
          <a href="#" id="sidebar-sponsors-link" class="sidebar-link" onclick="showSponsors()">
            <span class="icon-pill teal">🤝</span>
            <span>Sponsors</span>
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
          <!-- ton logo -->
          <img src="../../assets/image/logosite.png" alt="Logo VoiceCitoyen">
        </div>
        <div>
          <div class="header-title" id="pageTitle">Dashboard global</div>
          <div class="badge-pill mt-1" id="pageSubtitle">
            Vue d'ensemble : Utilisateurs, Plaintes, Interventions, Événements, Sondages, Sponsors
          </div>
        </div>
      </div>

      <!-- Droite : recherche + profil -->
      <div class="d-flex align-items-center gap-3">
        <div class="d-none d-md-flex align-items-center">
          <input class="search-input" placeholder="Rechercher une plainte, un utilisateur..." />
        </div>

        <div class="profile-mini">
          <div class="profile-avatar">
            <img src="ay.png.jpg" alt="Admin">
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
      <!-- DASHBOARD GLOBAL (page par défaut) -->
      <div id="dashboardPage" class="page-content">
        <!-- HERO -->
        <section class="mb-4">
          <h1 class="hero-title">Suivi centralisé de toute la plateforme</h1>
          <p class="hero-subtitle">
            Sur ce dashboard, vous avez un aperçu rapide de l'activité de chaque module :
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
                    <div class="kpi-trend text-success">+18 aujourd'hui</div>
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
                    <div id="kpiSponsorsCount" class="kpi-value"><?php echo number_format((int)($stats['total_sponsors'] ?? $totalSponsors)); ?></div>
                    <div class="kpi-trend text-success"><?php echo ((int)($totalSponsors) > 0) ? ((int)$totalSponsors . ' au total') : '—'; ?></div>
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
                  Mélange d'actions récentes venant des 6 modules.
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
                    <td>daniel</td>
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
                    <td>Aain</td>
                    <td>Priorités 2026 pour le quartier…</td>
                    <td>12/11/2025 15:27</td>
                    <td><span class="status-pill status-blue">Actif</span></td>
                  </tr>
                  <tr>
                    <td>Sponsors</td>
                    <td>Nouvel accord</td>
                    <td>Entreprise Z</td>
                    <td>Sponsoring "Nettoyons notre ville"</td>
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
      </div>

      <!-- PAGE ÉVÉNEMENTS -->
      <div id="evenementsPage" class="page-content" style="display: none;">
        <!-- HERO -->
        <section class="mb-4">
          <h1 class="hero-title">Gestion des Événements</h1>
          <p class="hero-subtitle">
            Gérez tous les événements de votre plateforme : création, modification, suppression et suivi des participants.
          </p>
        </section>

        <!-- Navigation par onglets -->
        <div class="tab-navigation">
          <button class="tab-button active" onclick="openTab('evenementsTab')">Événements</button>
          <button class="tab-button" onclick="openTab('participantsTab')">Participants</button>
        </div>

        <!-- Onglet Événements -->
        <div id="evenementsTab" class="tab-content active">
          <div class="card-soft">
            <div class="section-header">
              <h6 class="section-title">Liste des Événements</h6>
              <div class="action-buttons">
                <button class="btn-action btn-add" onclick="ajouterEvenement()">Ajouter</button>
                <button class="btn-action btn-sort" onclick="trierEvenements()">Trier</button>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-dark-custom table-striped align-middle mb-0">
                <caption style="caption-side:top; text-align:left; padding-bottom:8px">
                  <div style="display:flex;gap:8px;align-items:center;">
                    <input id="eventSearch" oninput="filterEvents()" placeholder="Rechercher (titre, lieu, statut, participant)" style="padding:6px 10px;border-radius:6px;border:1px solid rgba(255,255,255,0.06);background:transparent;color:var(--text-main);width:360px" />
                    <button class="btn-action btn-sort" onclick="exportEventsCSV()" style="margin-left:auto">Exporter CSV</button>
                  </div>
                </caption>
                <thead>
                  <tr>
                    <th>Nom</th>
                    <th>Date</th>
                    <th>Lieu</th>
                    <th>Participants</th>
                    <th>Statut</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                // Charger les événements depuis la base de données
                try {
                    require_once __DIR__ . '/../config/database.php';
                    $pdo = DatabaseConfig::getConnection();
                    $sql = "SELECT e.*, u.name AS creator_name, COALESCE(ep.cnt,0) AS participant_count, COALESCE(ep.users_list,'') AS users_list
                        FROM events e
                        LEFT JOIN users u ON e.created_by = u.id
                        LEFT JOIN (
                          SELECT p.event_id, COUNT(*) AS cnt, GROUP_CONCAT(CONCAT(usr.name) SEPARATOR ' | ') AS users_list
                          FROM event_participants p
                          JOIN users usr ON usr.id = p.user_id
                          GROUP BY p.event_id
                        ) ep ON ep.event_id = e.id
                        ORDER BY e.event_date DESC, e.id DESC";
                    $stmt = $pdo->query($sql);
                    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $ex) {
                    $events = [];
                }

                if (empty($events)) : ?>
                  <tr><td colspan="6">Aucun événement</td></tr>
                <?php else:
                    foreach ($events as $ev): ?>
                    <tr data-event-id="<?= (int)$ev['id'] ?>"
                        data-title="<?= htmlspecialchars($ev['title'] ?? '') ?>"
                        data-location="<?= htmlspecialchars($ev['location'] ?? '') ?>"
                        data-status="<?= htmlspecialchars($ev['status'] ?? '') ?>"
                        data-participants="<?= (int)($ev['participant_count'] ?? 0) ?>">
                      <td><?= htmlspecialchars($ev['title'] ?? '') ?></td>
                      <td><?= $ev['event_date'] ? htmlspecialchars($ev['event_date']) : '' ?></td>
                      <td><?= htmlspecialchars($ev['location'] ?? '') ?></td>
                      <td><?= (int)($ev['participant_count'] ?? 0) ?></td>
                      <td>
                        <span class="status-pill <?= (isset($ev['status']) && $ev['status'] === 'published') ? 'status-green' : 'status-yellow' ?>">
                          <?= htmlspecialchars($ev['status'] ?? '—') ?>
                        </span>
                      </td>
                      <td>
                        <div class="action-buttons">
                          <button class="btn-action btn-edit" onclick="modifierEvenement(<?= (int)$ev['id'] ?>)">Modifier</button>
                          <button class="btn-action btn-delete" onclick="supprimerEvenement(<?= (int)$ev['id'] ?>)">Supprimer</button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Onglet Participants -->
        <div id="participantsTab" class="tab-content">
          <div class="card-soft">
            <div class="section-header">
              <h6 class="section-title">Liste des Participants</h6>
              <div class="action-buttons">
                <button class="btn-action btn-add" onclick="ajouterParticipant()">Ajouter</button>
                <button class="btn-action btn-sort" onclick="trierParticipants()">Trier</button>
              </div>
            </div>

            <div class="table-responsive">
              <?php
              // Include participants partial which builds the participants table from DB
              $partialPath = __DIR__ . '/../views/partials/participants_table.php';
              if (file_exists($partialPath)) {
                  include $partialPath;
              } else {
                  echo '<div class="alert alert-warning">Le fichier des participants est introuvable.</div>';
              }
              ?>
            </div>
          </div>
        </div>
      </div>

      <!-- PAGE PROBLÈMES -->
      <div id="problemsPage" class="page-content" style="display: none;">
        <!-- HERO -->
        <section class="mb-4">
          <h1 class="hero-title">Gestion des Problèmes</h1>
          <p class="hero-subtitle">
            Consultez et gérez tous les problèmes signalés par les utilisateurs de la plateforme.
          </p>
        </section>

        <!-- PROBLÈMES SIGNALÉS -->
        <section id="problemsSection" class="mb-4">
          <div class="card-soft">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div>
                <h6 class="mb-1">Problèmes signalés</h6>
                <small class="text-secondary">Derniers problèmes signalés par les utilisateurs.</small>
              </div>
              <div class="action-buttons">
                <button class="btn-action btn-sort" onclick="trierProblems()">Trier</button>
                <button class="btn-action btn-add" onclick="exportProblemsCSV()">Exporter CSV</button>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-dark-custom table-striped align-middle mb-0">
                <thead>
                  <tr>
                    <th>Titre</th>
                    <th>Catégorie</th>
                    <th>Utilisateur</th>
                    <th>Lieu</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($recentProblems)): ?>
                    <tr><td colspan="7">Aucun problème signalé récemment</td></tr>
                  <?php else: foreach ($recentProblems as $pr): ?>
                    <tr data-problem-id="<?= (int)($pr['id'] ?? 0) ?>">
                      <td><?= htmlspecialchars($pr['title'] ?? '') ?></td>
                      <td><?= htmlspecialchars($pr['category_name'] ?? ($pr['category_id'] ?? '—')) ?></td>
                      <td><?= htmlspecialchars($pr['first_name'] ?? $pr['name'] ?? '—') ?></td>
                      <td><?= htmlspecialchars($pr['location'] ?? '—') ?></td>
                      <td><?= isset($pr['created_at']) ? htmlspecialchars((new DateTime($pr['created_at']))->format('d/m/Y H:i')) : '—' ?></td>
                      <td><span class="status-pill <?= ($pr['status'] ?? '') === 'résolu' ? 'status-green' : 'status-yellow' ?>"><?= htmlspecialchars($pr['status'] ?? '—') ?></span></td>
                      <td>
                        <div class="action-buttons">
                          
                          <button class="btn-action btn-edit" onclick="modifierProbleme(<?= (int)($pr['id'] ?? 0) ?>)">Modifier</button>
                          <button class="btn-action btn-delete" onclick="supprimerProbleme(<?= (int)($pr['id'] ?? 0) ?>)">Supprimer</button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </section>
      </div>
    </main>

      <!-- PAGE SPONSORS -->
      <div id="sponsorsPage" class="page-content" style="display: none; padding-top: 1rem;">
        <section class="mb-4">
          <h1 class="hero-title">Gestion des Sponsors</h1>
          <p class="hero-subtitle">Liste complète des sponsors enregistrés et leur contribution.</p>
        </section>

        <section>
          <div class="card-soft">
            <div class="section-header">
              <h6 class="section-title">Tous les sponsors</h6>
              <div class="action-buttons">
                <a href="/techflow-mvc/public/indexsponsor.php" class="btn-action btn-add">Ajouter un sponsor</a>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-dark-custom table-striped align-middle mb-0">
                <thead>
                  <tr>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Valeur</th>
                    <th>Période</th>
                    <th>Ajouté le</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($allSponsors)): ?>
                    <tr><td colspan="5">Aucun sponsor enregistré.</td></tr>
                  <?php else: foreach ($allSponsors as $sp): ?>
                    <tr data-sponsor-id="<?= (int)$sp['id'] ?>">
                      <td><?php echo htmlspecialchars($sp['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                      <td><?php echo htmlspecialchars($sp['type'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
                      <td><?php echo ($sp['value'] !== null && $sp['value'] !== '') ? number_format((float)$sp['value'],0,'.',' ') . ' TND' : '—'; ?></td>
                      <td><?php echo ($sp['start_date'] ? htmlspecialchars($sp['start_date']) : '—') . ' → ' . ($sp['end_date'] ? htmlspecialchars($sp['end_date']) : '—'); ?></td>
                      <td><?php echo isset($sp['created_at']) ? (new DateTime($sp['created_at']))->format('d/m/Y H:i') : '—'; ?></td>
                      <td>
                        <div class="action-buttons">
                          <button class="btn-action btn-edit" onclick="editSponsor(<?= (int)$sp['id'] ?>)">Modifier</button>
                          <button class="btn-action btn-delete" onclick="deleteSponsor(<?= (int)$sp['id'] ?>)">Supprimer</button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </section>
      </div>

    <!-- FOOTER -->
    <footer class="footer d-flex justify-content-between">
      <span>VoiceCitoyen – Backoffice général</span>
      <span> Problème · Communication · Interventions · Événements · Sondages · Sponsors</span>
    </footer>
  </div>

  <!-- JS (Bootstrap + Chart.js) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <script>
    // Graphique global (exemple)
    const ctx = document.getElementById("globalChart");
    if (ctx) {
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
    }

    // Navigation entre pages
    function showDashboard() {
      document.getElementById('dashboardPage').style.display = 'block';
      document.getElementById('evenementsPage').style.display = 'none';
      document.getElementById('problemsPage').style.display = 'none';
      document.getElementById('pageTitle').textContent = 'Dashboard global';
      document.getElementById('pageSubtitle').textContent = 'Vue d\'ensemble : Utilisateurs, Plaintes, Interventions, Événements, Sondages, Sponsors';

      // Mettre à jour la navigation
      document.querySelectorAll('.sidebar-link').forEach(link => {
        link.classList.remove('active');
      });
      event.target.classList.add('active');
    }

    function showEvenements() {
      document.getElementById('dashboardPage').style.display = 'none';
      document.getElementById('evenementsPage').style.display = 'block';
      document.getElementById('problemsPage').style.display = 'none';
      document.getElementById('pageTitle').textContent = 'Gestion des Événements';
      document.getElementById('pageSubtitle').textContent = 'Création, modification et suivi des événements et participants';

      // Mettre à jour la navigation
      document.querySelectorAll('.sidebar-link').forEach(link => {
        link.classList.remove('active');
      });
      event.target.classList.add('active');
    }

    function showProblems() {
      document.getElementById('dashboardPage').style.display = 'none';
      document.getElementById('evenementsPage').style.display = 'none';
      document.getElementById('problemsPage').style.display = 'block';
      document.getElementById('pageTitle').textContent = 'Gestion des Problèmes';
      document.getElementById('pageSubtitle').textContent = 'Consultez et gérez tous les problèmes signalés par les utilisateurs de la plateforme';
      // update sidebar active state
      document.querySelectorAll('.sidebar-link').forEach(link => link.classList.remove('active'));
      const link = document.getElementById('sidebar-problems-link');
      if (link) link.classList.add('active');
    }

    function showSponsors() {
      document.getElementById('dashboardPage').style.display = 'none';
      document.getElementById('evenementsPage').style.display = 'none';
      document.getElementById('problemsPage').style.display = 'none';
      document.getElementById('sponsorsPage').style.display = 'block';
      document.getElementById('pageTitle').textContent = 'Gestion des Sponsors';
      document.getElementById('pageSubtitle').textContent = 'Liste et gestion des sponsors enregistrés';
      // update sidebar active state
      document.querySelectorAll('.sidebar-link').forEach(link => link.classList.remove('active'));
      const link = document.getElementById('sidebar-sponsors-link');
      if (link) link.classList.add('active');
    }

    // Toast helper (simple, self-contained)
    function showToast(message, type = 'info', timeout = 3500) {
      let container = document.getElementById('toast-container');
      if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.position = 'fixed';
        container.style.top = '1rem';
        container.style.right = '1rem';
        container.style.zIndex = 99999;
        document.body.appendChild(container);
      }

      const toast = document.createElement('div');
      toast.className = 'toast-item';
      toast.style.marginTop = '0.5rem';
      toast.style.padding = '0.6rem 0.9rem';
      toast.style.borderRadius = '6px';
      toast.style.color = '#fff';
      toast.style.boxShadow = '0 4px 10px rgba(2,6,23,0.6)';
      toast.style.fontSize = '0.95rem';
      toast.style.maxWidth = '320px';
      toast.style.opacity = '0';
      toast.style.transition = 'opacity 220ms ease, transform 220ms ease';

      if (type === 'success') { toast.style.background = '#16a34a'; }
      else if (type === 'error') { toast.style.background = '#dc2626'; }
      else { toast.style.background = '#0f172a'; }

      toast.textContent = message;
      container.appendChild(toast);
      // trigger animation
      requestAnimationFrame(()=>{ toast.style.opacity = '1'; toast.style.transform = 'translateY(0)'; });
      setTimeout(()=>{
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-6px)';
        setTimeout(()=>toast.remove(), 300);
      }, timeout);
    }

    // Edit sponsor: prompt for simple inline edit and send to server
    async function editSponsor(id) {
      const row = document.querySelector('tr[data-sponsor-id="' + id + '"]');
      if (!row) return showToast('Sponsor introuvable', 'error');

      const currentName = row.children[0]?.textContent.trim() || '';
      const currentType = row.children[1]?.textContent.trim() || '';
      const currentValueText = row.children[2]?.textContent.trim() || '';
      const currentPeriod = row.children[3]?.textContent.trim() || '';

      const name = prompt('Nom du sponsor', currentName);
      if (name === null) return;
      const type = prompt('Type (financiere, materielle, mixte)', currentType) || currentType;
      let value = prompt('Valeur (nombre, sans unité) ou vide', currentValueText && currentValueText !== '—' ? currentValueText.replace(/[^0-9\-\.]/g,'') : '') ;
      if (value === null) return;
      value = value === '' ? '' : value.replace(/\s+/g,'').replace(',', '.');
      const start = prompt('Date de début (YYYY-MM-DD) ou vide', (currentPeriod.split('→')[0]||'').trim()) ;
      if (start === null) return;
      const end = prompt('Date de fin (YYYY-MM-DD) ou vide', (currentPeriod.split('→')[1]||'').trim()) ;
      if (end === null) return;

      const fd = new FormData();
      fd.append('id', id);
      fd.append('name', name);
      fd.append('type', type);
      fd.append('value', value);
      fd.append('start_date', start);
      fd.append('end_date', end);

      try {
        const res = await fetch('/techflow-mvc/public/edit_sponsor.php', { method: 'POST', body: fd });
        const txt = await res.text();
        let data;
        try { data = JSON.parse(txt); } catch (e) { console.error('edit_sponsor response:', txt); showToast('Erreur serveur', 'error'); return; }
        if (data.success) {
          showToast('Sponsor mis à jour', 'success');
          // update row inline if updated sponsor returned
          const s = data.sponsor || {};
          row.children[0].textContent = s.name || name;
          row.children[1].textContent = s.type || type;
          row.children[2].textContent = (s.value !== undefined && s.value !== null && s.value !== '') ? (Number(s.value).toLocaleString() + ' TND') : '—';
          row.children[3].textContent = ((s.start_date || start) ? (s.start_date || start) : '—') + ' → ' + ((s.end_date || end) ? (s.end_date || end) : '—');
        } else {
          showToast('Erreur: ' + (data.error || 'serveur'), 'error');
        }
      } catch (e) {
        console.error(e);
        showToast('Erreur réseau / serveur', 'error');
      }
    }

    // Delete sponsor
    async function deleteSponsor(id) {
      if (!confirm(`Voulez-vous supprimer le sponsor #${id} ?`)) return;
      try {
        const res = await fetch('/techflow-mvc/public/delete_sponsor.php', { method: 'POST', body: JSON.stringify({ id: id }), headers: { 'Content-Type':'application/json' } });
        const txt = await res.text();
        let data;
        try { data = JSON.parse(txt); } catch (e) { console.error('delete_sponsor response:', txt); showToast('Erreur serveur', 'error'); return; }
        if (data.success) {
          showToast('Sponsor supprimé', 'success');
          const row = document.querySelector('tr[data-sponsor-id="' + id + '"]');
          if (row) row.remove();
          // update KPI count if present
          const kpi = document.getElementById('kpiSponsorsCount');
          if (kpi) {
            const n = parseInt(kpi.textContent.replace(/\D/g,'')) || 0;
            const newN = Math.max(0, n - 1);
            kpi.textContent = newN.toLocaleString();
          }
        } else {
          showToast('Erreur: ' + (data.error || 'serveur'), 'error');
        }
      } catch (e) {
        console.error(e);
        showToast('Erreur réseau / serveur', 'error');
      }
    }

    // Navigation par onglets
    function openTab(tabName) {
      // Masquer tous les onglets
      document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
      });
      
      // Désactiver tous les boutons d'onglets
      document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active');
      });
      
      // Activer l'onglet sélectionné
      document.getElementById(tabName).classList.add('active');
      event.target.classList.add('active');
    }

    // Fonctions pour les événements
    async function ajouterEvenement() {
      const title = prompt('Titre de l\'événement');
      if (!title) return;
      const location = prompt('Lieu (facultatif)') || '';
      const event_date = prompt('Date & heure (YYYY-MM-DD HH:MM:SS) ou vide') || '';
      const description = prompt('Description (court)') || '';
      const capacity = prompt('Capacité (laisser vide si non)') || '';

      const fd = new FormData();
      fd.append('title', title);
      fd.append('location', location);
      fd.append('event_date', event_date);
      fd.append('description', description);
      if (capacity !== '') fd.append('capacity', capacity);

      try {
        const res = await fetch('add_event.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
          alert('Événement créé');
          window.location.reload();
        } else {
          alert('Erreur: ' + (data.error || 'serveur'));
        }
      } catch (e) {
        alert('Erreur réseau / serveur');
      }
    }

    async function modifierEvenement(id) {
      const row = document.querySelector('tr[data-event-id="' + id + '"]');
      if (!row) return alert('Événement introuvable');
      const title = prompt('Titre', row.children[0].textContent.trim());
      if (title === null) return;
      const date = prompt('Date & heure (YYYY-MM-DD HH:MM:SS)', row.children[1].textContent.trim());
      if (date === null) return;
      const location = prompt('Lieu', row.children[2].textContent.trim());
      if (location === null) return;

      const fd = new FormData();
      fd.append('id', id);
      fd.append('title', title);
      fd.append('event_date', date);
      fd.append('location', location);

      try {
        const res = await fetch('edit_event.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
          alert('Événement mis à jour');
          window.location.reload();
        } else {
          alert('Erreur: ' + (data.error || 'serveur'));
        }
      } catch (e) {
        alert('Erreur réseau / serveur');
      }
    }

    async function supprimerEvenement(id) {
      if (!confirm(`Êtes-vous sûr de vouloir supprimer l'événement #${id} ?`)) return;
      try {
        const res = await fetch('delete_event.php', { method: 'POST', body: JSON.stringify({ id: id }) , headers: { 'Content-Type': 'application/json' } });
        const data = await res.json();
        if (data.success) {
          alert('Événement supprimé');
          const row = document.querySelector('tr[data-event-id="' + id + '"]');
          if (row) row.remove();
        } else {
          alert('Erreur: ' + (data.error || 'serveur'));
        }
      } catch (e) {
        alert('Erreur réseau / serveur');
      }
    }

    function trierEvenements() {
      // Tri simple par date (colonne 1)
      const tbody = document.querySelector('#evenementsTab table tbody');
      if (!tbody) return alert('Table introuvable');
      const rows = Array.from(tbody.querySelectorAll('tr'));
      rows.sort((a,b)=>{
        const da = Date.parse(a.children[1].textContent.trim()) || 0;
        const db = Date.parse(b.children[1].textContent.trim()) || 0;
        return da - db;
      });
      rows.forEach(r=>tbody.appendChild(r));
    }

    function trierProblems() {
      const tbody = document.querySelector('#problemsSection table tbody');
      if (!tbody) return alert('Table des problèmes introuvable');
      const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => !r.classList.contains('empty-row'));
      rows.sort((a,b)=>{
        // sort by date column (index 4)
        const da = Date.parse(a.children[4]?.textContent.trim()) || 0;
        const db = Date.parse(b.children[4]?.textContent.trim()) || 0;
        return db - da; // newest first
      });
      rows.forEach(r=>tbody.appendChild(r));
    }

    function exportProblemsCSV() {
      const tbody = document.querySelector('#problemsSection table tbody');
      if (!tbody) return alert('Table des problèmes introuvable');
      const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => !r.classList.contains('empty-row'));
      if (rows.length === 0) return alert('Aucune ligne à exporter');
      const headers = ['Titre','Catégorie','Utilisateur','Lieu','Date','Statut'];
      const csv = [headers.join(',')];
      rows.forEach(r=>{
        const title = '"' + (r.children[0]?.textContent.trim().replace(/"/g,'""') || '') + '"';
        const cat = '"' + (r.children[1]?.textContent.trim().replace(/"/g,'""') || '') + '"';
        const user = '"' + (r.children[2]?.textContent.trim().replace(/"/g,'""') || '') + '"';
        const loc = '"' + (r.children[3]?.textContent.trim().replace(/"/g,'""') || '') + '"';
        const date = '"' + (r.children[4]?.textContent.trim().replace(/"/g,'""') || '') + '"';
        const status = '"' + (r.children[5]?.textContent.trim().replace(/"/g,'""') || '') + '"';
        csv.push([title,cat,user,loc,date,status].join(','));
      });
      const csvContent = csv.join('\r\n');
      const blob = new Blob(["\uFEFF" + csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url; a.download = 'problems_export_' + (new Date()).toISOString().slice(0,10) + '.csv';
      document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
    }

    // Client-side filter for events table (title, location, status, participants)
    function filterEvents() {
      const q = (document.getElementById('eventSearch')?.value || '').trim().toLowerCase();
      const tbody = document.querySelector('#evenementsTab table tbody');
      if (!tbody) return;
      const rows = Array.from(tbody.querySelectorAll('tr'));
      rows.forEach(row => {
        // skip header/empty rows
        if (row.closest('thead')) return;
        const title = (row.getAttribute('data-title') || row.children[0]?.textContent || '').toLowerCase();
        const date = (row.children[1]?.textContent || '').toLowerCase();
        const location = (row.getAttribute('data-location') || row.children[2]?.textContent || '').toLowerCase();
        const participants = (row.getAttribute('data-participants') || row.children[3]?.textContent || '').toLowerCase();
        const status = (row.getAttribute('data-status') || row.children[4]?.textContent || '').toLowerCase();
        const visible = !q || title.includes(q) || location.includes(q) || status.includes(q) || participants.includes(q) || date.includes(q);
        row.style.display = visible ? '' : 'none';
      });
    }

    // Export currently visible events to CSV
    function exportEventsCSV() {
      const tbody = document.querySelector('#evenementsTab table tbody');
      if (!tbody) return alert('Table des événements introuvable');
      const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => r.style.display !== 'none');
      if (rows.length === 0) return alert('Aucune ligne à exporter');

      const headers = ['Nom','Date','Lieu','Participants','Statut'];
      const csv = [headers.join(',')];
      rows.forEach(r => {
        // skip possible empty template rows
        if (r.classList.contains('empty-row')) return;
        const title = '"' + (r.getAttribute('data-title') || r.children[0]?.textContent || '').trim().replace(/"/g,'""') + '"';
        const date = '"' + (r.children[1]?.textContent.trim().replace(/"/g,'""') || '') + '"';
        const location = '"' + (r.getAttribute('data-location') || r.children[2]?.textContent || '').trim().replace(/"/g,'""') + '"';
        const participants = (r.getAttribute('data-participants') || r.children[3]?.textContent || '').trim();
        const status = '"' + (r.getAttribute('data-status') || r.children[4]?.textContent || '').trim().replace(/"/g,'""') + '"';
        csv.push([title,date,location,participants,status].join(','));
      });

      const csvContent = csv.join('\r\n');
      const blob = new Blob(["\uFEFF" + csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'events_export_' + (new Date()).toISOString().slice(0,10) + '.csv';
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    }

    // Fonctions pour les problèmes
    async function modifierProbleme(id) {
      const row = document.querySelector('tr[data-problem-id="' + id + '"]');
      if (!row) return alert('Problème introuvable');
      const currentTitle = row.children[0]?.textContent.trim() || '';
      const currentLocation = row.children[3]?.textContent.trim() || '';

      const title = prompt('Titre du problème', currentTitle);
      if (title === null) return;
      const location = prompt('Lieu', currentLocation);
      if (location === null) return;

      const fd = new FormData();
      fd.append('id', id);
      fd.append('title', title);
      fd.append('location', location);

      try {
        const res = await fetch('edit_problem.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
          alert('Problème mis à jour');
          window.location.reload();
        } else {
          alert('Erreur: ' + (data.error || 'serveur'));
        }
      } catch (e) {
        alert('Erreur réseau / serveur');
      }
    }

    async function supprimerProbleme(id) {
      if (!confirm(`Êtes-vous sûr de vouloir supprimer le problème #${id} ?`)) return;
      try {
        const res = await fetch('?url=problems/delete', { method: 'POST', body: JSON.stringify({ id: id }), headers: { 'Content-Type': 'application/json' } });
        const data = await res.json();
        if (data.success) {
          alert('Problème supprimé');
          const row = document.querySelector('tr[data-problem-id="' + id + '"]');
          if (row) row.remove();
        } else {
          alert('Erreur: ' + (data.error || 'serveur'));
        }
      } catch (e) {
        alert('Erreur réseau / serveur');
      }
    }

    // Fonctions pour les participants
    async function ajouterParticipant() {
      const name = prompt('Nom complet');
      if (!name) return;
      const email = prompt('Email');
      if (!email) return;
      const phone = prompt('Téléphone (facultatif)') || '';

      const fd = new FormData();
      fd.append('name', name);
      fd.append('email', email);
      fd.append('phone', phone);

      try {
        const res = await fetch('add_participant.php', { method: 'POST', body: fd });
        const txt = await res.text();
        let data;
        try { data = JSON.parse(txt); } catch (e) { console.error('add_participant non-JSON:', txt); alert('Erreur serveur (voir console)'); return; }
        if (data.success) {
          alert('Participant ajouté');
          window.location.reload();
        } else {
          alert('Erreur: ' + (data.error || 'serveur'));
        }
      } catch (e) {
        console.error(e);
        alert('Erreur réseau / serveur');
      }
    }

    async function modifierParticipant(id) {
      const row = document.querySelector('tr[data-id="' + id + '"]');
      if (!row) return alert('Participant introuvable');
      const currentName = row.querySelector('.name-cell') ? row.querySelector('.name-cell').textContent.trim() : '';
      const currentEmail = row.querySelector('.email-cell') ? row.querySelector('.email-cell').textContent.trim() : '';
      const currentPhone = row.querySelector('.phone-cell') ? row.querySelector('.phone-cell').textContent.trim() : '';

      const name = prompt('Nom complet', currentName);
      if (name === null) return;
      const email = prompt('Email', currentEmail);
      if (email === null) return;
      const phone = prompt('Téléphone', currentPhone);
      if (phone === null) return;

      const fd = new FormData();
      fd.append('id', id);
      fd.append('name', name);
      fd.append('email', email);
      fd.append('phone', phone);

      try {
        const res = await fetch('edit_participant.php', { method: 'POST', body: fd });
        const txt = await res.text();
        let data;
        try { data = JSON.parse(txt); } catch (e) { console.error('edit_participant non-JSON:', txt); alert('Erreur serveur (voir console)'); return; }
        if (data.success) {
          alert('Participant mis à jour');
          window.location.reload();
        } else {
          alert('Erreur: ' + (data.error || 'serveur'));
        }
      } catch (e) {
        console.error(e);
        alert('Erreur réseau / serveur');
      }
    }

    async function supprimerParticipant(id) {
      if (!confirm(`Voulez-vous supprimer le participant #${id} ?`)) return;
      try {
        const res = await fetch('delete_participant.php', { method: 'POST', body: JSON.stringify({ id: id }), headers: { 'Content-Type':'application/json' } });
        const txt = await res.text();
        let data;
        try { data = JSON.parse(txt); } catch (e) { console.error('delete_participant non-JSON:', txt); alert('Erreur serveur (voir console)'); return; }
        if (data.success) {
          alert('Participant supprimé');
          const row = document.querySelector('tr[data-id="' + id + '"]');
          if (row) row.remove();
        } else {
          alert('Erreur: ' + (data.error || 'serveur'));
        }
      } catch (e) {
        console.error(e);
        alert('Erreur réseau / serveur');
      }
    }

    function trierParticipants() {
      alert('Tri des participants: utilisez le panneau Participants pour des tris avancés.');
    }

    // Client-side filter for participants table (name, email, phone)
    function filterParticipants() {
      const q = (document.getElementById('participantSearch')?.value || '').trim().toLowerCase();
      const tbody = document.querySelector('#participants-body');
      if (!tbody) return;
      const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => !r.classList.contains('empty-row'));
      rows.forEach(row => {
        const name = (row.querySelector('.name-cell')?.textContent || '').toLowerCase();
        const email = (row.querySelector('.email-cell')?.textContent || '').toLowerCase();
        const phone = (row.querySelector('.phone-cell')?.textContent || '').toLowerCase();
        const events = (row.getAttribute('data-events') || '').toLowerCase();
        const visible = !q || name.includes(q) || email.includes(q) || phone.includes(q) || events.includes(q);
        row.style.display = visible ? '' : 'none';
      });
    }

    // Export currently visible participants to CSV
    function exportParticipantsCSV() {
      const tbody = document.querySelector('#participants-body');
      if (!tbody) return alert('Table des participants introuvable');
      const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => r.style.display !== 'none' && !r.classList.contains('empty-row'));
      if (rows.length === 0) return alert('Aucune ligne à exporter');

      const headers = ['Nom','Email','Téléphone','Rôle','Inscriptions','Inscrit le'];
      const csv = [headers.join(',')];
      rows.forEach(r => {
        const cells = [
          '"' + (r.querySelector('.name-cell')?.textContent.trim().replace(/"/g,'""') || '') + '"',
          '"' + (r.querySelector('.email-cell')?.textContent.trim().replace(/"/g,'""') || '') + '"',
          '"' + (r.querySelector('.phone-cell')?.textContent.trim().replace(/"/g,'""') || '') + '"',
          '"' + (r.querySelector('.role-cell')?.textContent.trim().replace(/"/g,'""') || '') + '"',
          (r.querySelector('.reg-cell')?.textContent.trim() || '0'),
          '"' + (r.querySelector('.created-cell')?.textContent.trim().replace(/"/g,'""') || '') + '"'
        ];
        csv.push(cells.join(','));
      });

      const csvContent = csv.join('\r\n');
      const blob = new Blob(["\uFEFF" + csvContent], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'participants_export_' + (new Date()).toISOString().slice(0,10) + '.csv';
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    }

    // Backwards-compatible wrappers used by the participants partial
    function editParticipant(id) { modifierParticipant(id); }
    function deleteParticipant(id) { supprimerParticipant(id); }
  </script>
</body>
</html>
        <?php
    }

    public function probleme() {
        // Check if the form was submitted via POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Retrieve form data
            $titre = $_POST['titre'] ?? '';
            $categorie = $_POST['categorie'] ?? '';
            $utilisateur = $_POST['utilisateur'] ?? '';
            $lieu = $_POST['lieu'] ?? '';
            $date = $_POST['date'] ?? '';

            // Validate the data (basic validation)
            if (!empty($titre) && !empty($categorie) && !empty($utilisateur) && !empty($lieu) && !empty($date)) {
                // Connect to the database
                $db = new mysqli('localhost', 'root', '', 'techflow'); // Update credentials if needed

                // Check for connection errors
                if ($db->connect_error) {
                    die("Connection failed: " . $db->connect_error);
                }

                // Prepare the SQL query
                $stmt = $db->prepare("INSERT INTO problems (titre, categorie, utilisateur, lieu, date) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $titre, $categorie, $utilisateur, $lieu, $date);

                // Execute the query
                if ($stmt->execute()) {
                    // Redirect to a success page or dashboard
                    header("Location: /dashboard");
                    exit;
                } else {
                    // Handle query failure
                    echo "Erreur lors de l'insertion dans la base de données.";
                }

                // Close the statement and connection
                $stmt->close();
                $db->close();
            } else {
                echo "Veuillez remplir tous les champs.";
            }
        } else {
            // Redirect if the request method is not POST
            header("Location: /");
            exit;
        }
    }
}