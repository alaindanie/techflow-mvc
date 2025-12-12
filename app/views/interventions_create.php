<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Nouvelle intervention</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #0b1120; color: #fff; font-family: system-ui, sans-serif; }
    .container { max-width: 600px; margin: 40px auto; }
    .card { background: #181e2a; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.18); }
    label { font-weight: 500; margin-top: 12px; }
    .form-control, .form-select { background: #232b3d; color: #fff; border: 1px solid #222c3c; }
    .form-control:focus, .form-select:focus { border: 1.5px solid #2563eb; background: #232b3d; color: #fff; }
    .btn-primary { background: #2563eb; border: none; }
    .btn-primary:hover { background: #1d4ed8; }
  </style>
</head>
<body>
  <div class="container">
    <div class="card p-4">
      <h2 class="mb-4">Nouvelle intervention</h2>
      <form method="post" action="?url=interventions/create">
        <div class="mb-3">
          <label for="date">Date</label>
          <input type="date" class="form-control" id="date" name="date" required>
        </div>
        <div class="mb-3">
          <label for="description">Description</label>
          <input type="text" class="form-control" id="description" name="description" required>
        </div>
        <div class="mb-3">
          <label for="duree">Durée estimée</label>
          <input type="text" class="form-control" id="duree" name="duree" placeholder="ex: 2h" required>
        </div>
        <div class="mb-3">
          <label for="problem_id">ID Plainte</label>
          <input type="number" class="form-control" id="problem_id" name="problem_id" required>
        </div>
        <div class="mb-3">
          <label for="status">Statut</label>
          <select class="form-select" id="status" name="status" required>
            <option value="En cours">En cours</option>
            <option value="Terminée">Terminée</option>
            <option value="Annulée">Annulée</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
      </form>
    </div>
  </div>
</body>
</html>
