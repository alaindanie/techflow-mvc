<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: /techflow-mvc/public/login.php');
    exit;
}

// Données simulées pour les problèmes
$userProblems = [
    [
        'id' => 1,
        'title' => 'Éclairage public défectueux',
        'description' => 'Le lampadaire rue de la Paix ne fonctionne plus depuis 3 jours',
        'location' => 'Rue de la Paix, 75001 Paris',
        'status' => 'in_progress',
        'urgency' => 'Moyenne',
        'created_at' => '2024-01-15 14:30:00'
    ],
    [
        'id' => 2,
        'title' => 'Déchets non collectés',
        'description' => 'Les poubelles de la rue Victor Hugo nont pas été collectées cette semaine',
        'location' => 'Rue Victor Hugo, 75016 Paris',
        'status' => 'pending',
        'urgency' => 'Basse',
        'created_at' => '2024-01-14 09:15:00'
    ],
    [
        'id' => 3,
        'title' => 'Nid de poule dangereux',
        'description' => 'Grand nid de poule au croisement des rues principale et secondaire',
        'location' => 'Croisement Main St/Secondary St',
        'status' => 'resolved',
        'urgency' => 'Haute',
        'created_at' => '2024-01-10 16:45:00'
    ]
];

// Traductions des statuts
$statusTranslations = [
    'pending' => 'En attente',
    'in_progress' => 'En cours',
    'resolved' => 'Résolu'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord Citoyen - TechFlow</title>
    <style>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #0b1120;
            color: var(--white);
            line-height: 1.5;
        }

        .header {
            background: rgba(15, 23, 42, 0.95);
            border-bottom: 1px solid rgba(30, 64, 175, 0.7);
            padding: 1rem 0;
            backdrop-filter: blur(12px);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .logo-text {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }

        .btn-outline {
            background: transparent;
            color: var(--white);
            border-color: rgba(255, 255, 255, 0.7);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .btn-primary {
            background: var(--blue-600);
            color: var(--white);
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .dashboard-content {
            padding: 2rem 0;
        }

        .welcome-card {
            background: rgba(15, 23, 42, 0.95);
            padding: 2rem;
            border-radius: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--green-500);
        }

        .stat-label {
            color: var(--blue-100);
            font-size: 0.9rem;
        }

        .problems-list {
            margin-top: 2rem;
        }

        .problem-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
        }

        .problem-status {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .status-pending { background: rgba(59, 130, 246, 0.2); color: #bfdbfe; }
        .status-in-progress { background: rgba(245, 158, 11, 0.2); color: #fde68a; }
        .status-resolved { background: rgba(34, 197, 94, 0.2); color: #bbf7d0; }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-inner">
                <div class="logo">
                    <span class="logo-text">TechFlow Solidarité</span>
                </div>
                <div class="user-info">
                    <span>Bonjour, <?= htmlspecialchars($_SESSION['user_email'] ?? 'Citoyen') ?>!</span>
                    <a href="/techflow-mvc/public/logout.php" class="btn btn-outline">Déconnexion</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container dashboard-content">
        <div class="welcome-card">
            <h1>Tableau de Bord Citoyen</h1>
            <p>Bienvenue dans votre espace personnel, <?= htmlspecialchars($_SESSION['user_email'] ?? 'Citoyen') ?> !</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?= count($userProblems) ?></div>
                    <div class="stat-label">Problèmes signalés</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= count(array_filter($userProblems, fn($p) => $p['status'] === 'in_progress')) ?></div>
                    <div class="stat-label">Problèmes en cours</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= count(array_filter($userProblems, fn($p) => $p['status'] === 'resolved')) ?></div>
                    <div class="stat-label">Problèmes résolus</div>
                </div>
            </div>
        </div>

        <?php if (!empty($userProblems)): ?>
        <div class="problems-list">
            <h2>Vos problèmes signalés</h2>
            <?php foreach ($userProblems as $problem): ?>
            <div class="problem-item">
                <span class="problem-status status-<?= str_replace('_', '-', $problem['status']) ?>">
                    <?= $statusTranslations[$problem['status']] ?>
                </span>
                <h3><?= htmlspecialchars($problem['title']) ?></h3>
                <p><?= htmlspecialchars($problem['description']) ?></p>
                <p><small>Lieu: <?= htmlspecialchars($problem['location']) ?> | 
                Urgence: <?= $problem['urgency'] ?> | 
                Date: <?= date('d/m/Y', strtotime($problem['created_at'])) ?></small></p>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="welcome-card">
            <h2>Vous n'avez pas encore signalé de problème</h2>
            <p>Utilisez le formulaire de signalement pour rapporter un problème dans votre quartier.</p>
            <a href="/techflow-mvc/public/#signaler" class="btn btn-primary">Signaler un problème</a>
        </div>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="/techflow-mvc/public/" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">
                ← Retour à l'accueil
            </a>
        </div>
    </main>
</body>
</html>