<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: /techflow-mvc/public/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Agent Dashboard - TechFlow</title>
    <style>
        body { font-family: Arial, sans-serif; background: #0b1120; color: white; margin: 0; padding: 20px; }
        .header { background: #1e293b; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; }
        .card { background: #1e293b; padding: 2rem; border-radius: 10px; margin-bottom: 1rem; }
        .btn { background: #10b981; color: white; padding: 10px 20px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Tableau de Bord Agent</h1>
        <p>Bienvenu, <?= $_SESSION['user_email'] ?? 'Agent' ?></p>
        <a href="/techflow-mvc/public/logout.php" class="btn">Déconnexion</a>
    </div>
    
    <div class="card">
        <h2>Gestion des tickets</h2>
        <p>Interface agent pour résoudre les problèmes</p>
    </div>
</body>
</html>