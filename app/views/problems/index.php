<?php include 'layouts/header-back.php'; ?>

<div class="dashboard-stats">
    <div class="stat-card">
        <h3>Utilisateurs</h3>
        <p class="stat-number"><?= $stats['total_users'] ?></p>
    </div>
    <div class="stat-card">
        <h3>Événements</h3>
        <p class="stat-number"><?= $stats['total_events'] ?></p>
    </div>
    <div class="stat-card">
        <h3>Interventions</h3>
        <p class="stat-number"><?= $stats['total_interventions'] ?></p>
    </div>
</div>

<!-- Contenu supplémentaire du dashboard -->

<?php include 'layouts/footer-back.php'; ?>