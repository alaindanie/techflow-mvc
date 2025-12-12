<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backoffice Admin - TechFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0b1120;
            --light: #f8fafc;
        }
        body {
            background: var(--dark);
            color: var(--light);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .sidebar {
            background: #1e293b;
            min-height: 100vh;
            padding: 0;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            border-left: 4px solid transparent;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #334155;
            color: white;
            border-left-color: var(--primary);
        }
        .card-custom {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .stat-card {
            background: linear(135deg, #1e293b, #334155);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0;
        }
        .stat-label {
            color: #94a3b8;
            font-size: 0.9rem;
        }
        .table-custom {
            background: #1e293b;
            color: white;
            border-radius: 8px;
            overflow: hidden;
        }
        .table-custom th {
            background: #334155;
            border: none;
            padding: 15px;
            font-weight: 600;
        }
        .table-custom td {
            border-color: #374151;
            padding: 12px 15px;
            vertical-align: middle;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-pending { background: var(--warning); color: white; }
        .status-in-progress { background: var(--primary); color: white; }
        .status-resolved { background: var(--success); color: white; }
        .btn-admin {
            background: var(--primary);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            color: white;
            font-weight: 500;
        }
        .btn-admin:hover {
            background: #1d4ed8;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-4">
                    <h4 class="text-white mb-4">🏢 TechFlow Admin</h4>
                    <ul class="nav nav-pills flex-column w-100">
                        <li class="nav-item">
                            <a href="/techflow-mvc/public/?url=admin" class="nav-link active">
                                📊 Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/techflow-mvc/public/?url=admin/users" class="nav-link">
                                👥 Utilisateurs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                📝 Signalements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                📅 Événements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                📊 Statistiques
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a href="/techflow-mvc/public/logout.php" class="nav-link text-danger">
                                🚪 Déconnexion
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9 col-lg-10 ml-sm-auto px-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3">Tableau de bord administrateur</h1>
                    <div class="text-muted">
                        Connecté en tant que <strong><?= htmlspecialchars($_SESSION['user']['email'] ?? 'Admin') ?></strong>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-2 col-md-4 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number text-primary">1,254</div>
                            <div class="stat-label">Utilisateurs</div>
                            <small class="text-muted">+32 ce mois</small>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number text-warning">842</div>
                            <div class="stat-label">Messages</div>
                            <small class="text-muted">+18 aujourd'hui</small>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number text-info">37</div>
                            <div class="stat-label">Interventions</div>
                            <small class="text-danger">12 en retard</small>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number text-success">5</div>
                            <div class="stat-label">Événements</div>
                            <small class="text-muted">2 cette semaine</small>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number text-purple">3</div>
                            <div class="stat-label">Sondages</div>
                            <small class="text-success">+1 nouveau</small>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number text-orange">9</div>
                            <div class="stat-label">Sponsors</div>
                            <small class="text-warning">3 en négociation</small>
                        </div>
                    </div>
                </div>
                <!-- Participants list (synchronisé avec la page publique) -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card-custom p-3">
                            <h5 class="mb-3">Liste des participants</h5>
                            <?php
                                // include participants partial (path relative to this file)
                                $participantsPartial = __DIR__ . '/../partials/participants_table.php';
                                if(file_exists($participantsPartial)){
                                    require_once $participantsPartial;
                                } else {
                                    echo '<div class="alert alert-warning">Partial participants introuvable: '.htmlspecialchars($participantsPartial).'</div>';
                                }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-12">
                        <div class="card-custom">
                            <div class="card-header bg-transparent border-bottom">
                                <h5 class="mb-0">Activité récente</h5>
                            </div>
                            <div class="card-body">
                                <p>Tableau d'activité en cours de développement...</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Events list (synchronisé avec la page d'accueil) -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card-custom p-3">
                            <h5 class="mb-3">Liste des événements</h5>
                            <?php
                            // Récupérer les événements depuis la base pour afficher les mêmes que sur la page publique
                            // include database config (robust paths)
                            $dbIncluded = false;
                            $candidates = [
                                __DIR__ . '/../../config/database.php', // expected
                                __DIR__ . '/../../../app/config/database.php',
                                __DIR__ . '/../../config/Database.php'
                            ];
                            foreach($candidates as $c){ if(file_exists($c)){ require_once $c; $dbIncluded = true; break; } }
                            $events = [];
                            if(!$dbIncluded){
                                echo '<div class="alert alert-danger">Impossible d\'inclure la configuration DB. Vérifiez le chemin de `app/config/database.php`.</div>';
                            } else {
                                try{
                                    $pdo = DatabaseConfig::getConnection();
                                    $stmt = $pdo->query("SELECT e.id, e.title, e.location, e.event_date, u.name AS creator_name FROM events e LEFT JOIN users u ON e.created_by = u.id ORDER BY e.event_date DESC, e.id DESC");
                                    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                } catch(Exception $ex) {
                                    echo '<div class="alert alert-danger">Erreur de connexion DB: '.htmlspecialchars($ex->getMessage()).'</div>';
                                    $events = [];
                                }
                            }
                            if(empty($events)){
                                echo '<p class="text-muted">Aucun événement en base.</p>';
                            } else {
                                echo '<div class="table-responsive"><table class="table table-custom mb-0"><thead><tr><th>Titre</th><th>Lieu</th><th>Date</th><th>Créé par</th></tr></thead><tbody>';
                                foreach($events as $ev){
                                    echo '<tr>';
                                    echo '<td>'.htmlspecialchars($ev['title']).'</td>';
                                    echo '<td>'.htmlspecialchars($ev['location'] ?? '—').'</td>';
                                    echo '<td class="text-muted">'.($ev['event_date'] ? htmlspecialchars($ev['event_date']) : '—').'</td>';
                                    echo '<td class="text-muted">'.htmlspecialchars($ev['creator_name'] ?? '—').'</td>';
                                    echo '</tr>';
                                }
                                echo '</tbody></table></div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>