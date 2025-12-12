<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Liste des interventions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #0b1120; color: #fff; font-family: system-ui, sans-serif; }
    .container { max-width: 900px; margin: 40px auto; }
    .card { background: #181e2a; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.18); margin-bottom: 24px; }
    .card-header { background: #1e4e8c; color: #fff; font-weight: 600; border-radius: 12px 12px 0 0; }
    .status-badge { display: inline-block; padding: 4px 12px; border-radius: 12px; color: #fff; font-size: 0.85rem; font-weight: 600; margin-bottom: 10px; }
    .status-en-cours { background-color: #f0ad4e; }
    .status-terminee { background-color: #28a745; }
    .status-annulee { background-color: #dc3545; }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="mb-4">Liste des interventions</h1>
    <!-- Exemple statique, à remplacer par une boucle PHP sur vos interventions -->
    <div class="card mb-3">
      <div class="card-header">Intervention #1</div>
      <div class="card-body">
        <span class="status-badge status-en-cours">En cours</span>
        <p><strong>Date :</strong> 2025-11-12</p>
        <p><strong>Description :</strong> Réparation moteur défaillant</p>
        <p><strong>Durée estimée :</strong> 2h</p>
        <p><strong>ID Plainte :</strong> 101</p>
      </div>
      <div class="card-footer text-end">
        <button class="btn btn-sm btn-outline-primary">Modifier</button>
        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
      </div>
    </div>
    <div class="card mb-3">
      <div class="card-header">Intervention #2</div>
      <div class="card-body">
        <span class="status-badge status-terminee">Terminée</span>
        <p><strong>Date :</strong> 2025-11-10</p>
        <p><strong>Description :</strong> Inspection freinage</p>
        <p><strong>Durée estimée :</strong> 1h30</p>
        <p><strong>ID Plainte :</strong> 102</p>
      </div>
      <div class="card-footer text-end">
        <button class="btn btn-sm btn-outline-primary">Modifier</button>
        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
      </div>
    </div>
    <div class="card mb-3">
      <div class="card-header">Intervention #3</div>
      <div class="card-body">
        <span class="status-badge status-annulee">Annulée</span>
        <p><strong>Date :</strong> 2025-11-08</p>
        <p><strong>Description :</strong> Reportée suite météo</p>
        <p><strong>Durée estimée :</strong> 3h</p>
        <p><strong>ID Plainte :</strong> 103</p>
      </div>
      <div class="card-footer text-end">
        <button class="btn btn-sm btn-outline-primary">Modifier</button>
        <button class="btn btn-sm btn-outline-danger">Supprimer</button>
      </div>
    </div>
  </div>
</body>
</html>
