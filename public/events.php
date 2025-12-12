<?php
require_once __DIR__ . '/../app/config/database.php';

$pdo = DatabaseConfig::getConnection();

// Fetch events with creator name, participant count and participant user names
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
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Événements — Gestion</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #fff;
      font-family: 'Inter', system-ui, Arial, sans-serif;
      min-height: 100vh;
      padding: 20px;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 16px;
    }

    h1 {
      margin-bottom: 32px;
      font-size: 2.5rem;
      font-weight: 700;
      text-align: center;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    /* Card styling */
    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 32px;
      margin-bottom: 28px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.2);
      animation: slideUp 0.5s ease;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .card h2 {
      color: #1f2937;
      font-size: 1.5rem;
      margin-bottom: 24px;
      font-weight: 700;
    }

    /* Form styling */
    .form-table {
      width: 100%;
    }

    .form-table tr {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 20px;
    }

    .form-table tr td {
      display: flex;
      flex-direction: column;
    }

    .form-table tr td[colspan="2"] {
      grid-column: 1 / -1;
    }

    .form-table label {
      display: block;
      font-weight: 600;
      color: #374151;
      margin-bottom: 8px;
      font-size: 0.9rem;
    }

    .form-table input {
      width: 100%;
      padding: 12px 16px;
      border-radius: 10px;
      border: 2px solid #e5e7eb;
      background: #fff;
      color: #1f2937;
      font-size: 0.95rem;
      font-family: inherit;
      transition: all 0.3s ease;
      outline: none;
    }

    .form-table input:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-table button[type="submit"] {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }

    .form-table button[type="submit"]:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    }

    /* Message */
    .muted {
      color: #6b7280;
      font-size: 0.9rem;
      margin-top: 12px;
      padding: 10px;
      border-radius: 8px;
      background: #f3f4f6;
    }

    /* Table styling */
    .table-wrapper {
      overflow-x: auto;
      border-radius: 12px;
    }

    .table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      font-size: 0.92rem;
    }

    .table thead th {
      background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
      color: #374151;
      padding: 14px 16px;
      text-align: left;
      font-size: 0.85rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      border-bottom: 2px solid #d1d5db;
    }

    .table thead th:first-child {
      border-radius: 10px 0 0 0;
    }

    .table thead th:last-child {
      border-radius: 0 10px 0 0;
    }

    .table tbody td {
      padding: 16px;
      color: #1f2937;
      border-bottom: 1px solid #e5e7eb;
      background: #fff;
      vertical-align: top;
    }

    .table tbody tr:hover td {
      background: #f9fafb;
    }

    .table tbody tr:last-child td:first-child {
      border-radius: 0 0 0 10px;
    }

    .table tbody tr:last-child td:last-child {
      border-radius: 0 0 10px 0;
    }

    .table .muted {
      color: #6b7280;
      font-size: 12px;
      margin-top: 6px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 360px;
      padding: 0;
      background: transparent;
    }

    /* Action buttons */
    .actions {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .btn-edit,
    .btn-delete,
    .btn-view {
      font-size: 0.85rem;
      padding: 8px 14px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      display: inline-block;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.2s ease;
    }

    .btn-edit {
      background: linear-gradient(135deg, #dbeafe, #bfdbfe);
      color: #1e40af;
    }

    .btn-edit:hover {
      background: linear-gradient(135deg, #bfdbfe, #93c5fd);
      transform: translateY(-1px);
    }

    .btn-delete {
      background: linear-gradient(135deg, #fee2e2, #fecaca);
      color: #991b1b;
    }

    .btn-delete:hover {
      background: linear-gradient(135deg, #fecaca, #fca5a5);
      transform: translateY(-1px);
    }

    .btn-view {
      background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
      color: #3730a3;
    }

    .btn-view:hover {
      background: linear-gradient(135deg, #c7d2fe, #a5b4fc);
      transform: translateY(-1px);
    }

    /* Responsive */
    @media (max-width: 800px) {
      .form-table tr {
        grid-template-columns: 1fr;
      }

      h1 {
        font-size: 2rem;
      }

      .card {
        padding: 24px 20px;
      }

      .table thead {
        display: none;
      }

      .table tbody td {
        display: block;
        padding: 10px;
        text-align: left;
      }

      .table tbody tr {
        margin-bottom: 16px;
        display: block;
        border-radius: 10px;
        overflow: hidden;
      }

      .actions {
        flex-direction: column;
      }

      .btn-edit,
      .btn-delete,
      .btn-view {
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>🎉 Événements</h1>

    <div class="card">
      <h2>Ajouter un événement</h2>
      <form id="eventForm" class="form-table">
        <table class="form-table">
          <tr>
            <td>
              <label for="title">Titre</label>
              <input id="title" name="title" required>
            </td>
            <td>
              <label for="event_date">Date & Heure</label>
              <input id="event_date" name="event_date" type="datetime-local">
            </td>
          </tr>
          <tr>
            <td>
              <label for="location">Lieu</label>
              <input id="location" name="location">
            </td>
            <td>
              <label for="capacity">Capacité (optionnelle)</label>
              <input id="capacity" name="capacity" type="number" min="0">
            </td>
          </tr>
          <tr>
            <td colspan="2">
              <label for="description">Description</label>
              <input id="description" name="description">
            </td>
          </tr>
          <tr>
            <td colspan="2">
              <button type="submit">Créer l'événement</button>
            </td>
          </tr>
        </table>
      </form>
      <div id="msg" class="muted" style="margin-top:8px;display:none"></div>
    </div>

    <div class="card">
      <h2>Liste des événements</h2>
      <div class="table-wrapper">
        <table class="table" id="eventsTable">
          <thead>
            <tr><th>Titre</th><th>Lieu</th><th>Date</th><th>Créé par</th><th>Inscriptions</th><th>Actions</th></tr>
          </thead>
          <tbody>
          <?php foreach($events as $ev): ?>
            <tr data-event-id="<?= $ev['id'] ?>">
              <td><?= htmlspecialchars($ev['title']) ?></td>
              <td><?= htmlspecialchars($ev['location'] ?? '') ?></td>
              <td class="muted"><?= $ev['event_date'] ? htmlspecialchars($ev['event_date']) : '' ?></td>
              <td class="muted"><?= htmlspecialchars($ev['creator_name'] ?? '') ?></td>
              <td>
                <?= (int)($ev['participant_count'] ?? 0) ?>
                <?php if(!empty($ev['users_list'])): ?>
                  <div class="muted" style="font-size:12px;margin-top:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:360px;">
                    <?= htmlspecialchars($ev['users_list']) ?>
                  </div>
                <?php endif; ?>
              </td>
              <td class="actions">
                <a class="btn-edit" href="#" onclick="editEvent(<?= $ev['id'] ?>);return false;">Modifier</a>
                <a class="btn-delete" href="#" onclick="deleteEvent(<?= $ev['id'] ?>);return false;">Supprimer</a>
                <a class="btn-view" href="event_register.php?event_id=<?= $ev['id'] ?>&view=1">Voir</a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
    const form = document.getElementById('eventForm');
    const msg = document.getElementById('msg');
    
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      msg.style.display = 'block';
      msg.textContent = 'Enregistrement...';
      const fd = new FormData(form);
      
      try {
        const res = await fetch('add_event.php', { method: 'POST', body: fd });
        const data = await res.json();
        if (data.success) {
          msg.textContent = 'Événement créé.';
          // simple reload to refresh table
          setTimeout(() => window.location.reload(), 700);
        } else {
          msg.textContent = data.error || 'Erreur serveur';
        }
      } catch (err) { 
        msg.textContent = 'Erreur réseau'; 
      }
    });

    async function editEvent(id) {
      // read current row values
      const row = document.querySelector('tr[data-event-id="'+id+'"]');
      if (!row) return alert('Événement introuvable');
      const title = prompt('Titre', row.children[0].textContent.trim());
      if (title === null) return; // cancelled
      const loc = prompt('Lieu', row.children[1].textContent.trim());
      if (loc === null) return;
      const date = prompt('Date (YYYY-MM-DD HH:MM:SS) ou vide', row.children[2].textContent.trim());
      if (date === null) return;
      const description = prompt('Description (court texte)', '');
      if (description === null) return;
      const capacityInput = prompt('Capacité (laisser vide si illimitée)', '');
      if (capacityInput === null) return;

      const fd = new FormData();
      fd.append('id', id);
      fd.append('title', title);
      fd.append('location', loc);
      fd.append('event_date', date);
      fd.append('description', description);
      if (capacityInput !== '') fd.append('capacity', capacityInput);

      try {
        const res = await fetch('edit_event.php', { method: 'POST', body: fd });
        let data;
        try {
          data = await res.json();
        } catch (parseErr) {
          const txt = await res.text();
          throw new Error('Réponse serveur inattendue: ' + txt);
        }
        if (res.ok && data.success) {
          alert('Événement mis à jour');
          window.location.reload();
        } else {
          alert('Erreur: '+(data.error||('Code: '+res.status)));
        }
      } catch (err) { 
        alert('Erreur réseau / serveur: '+ err.message); 
      }
    }

    async function deleteEvent(id) {
      if (!confirm('Confirmer la suppression de cet événement ?')) return;
      try {
        const res = await fetch('delete_event.php', { 
          method: 'POST', 
          headers: {'Content-Type':'application/json'}, 
          body: JSON.stringify({ id: id }) 
        });
        const data = await res.json();
        if (data.success) {
          alert('Événement supprimé');
          // remove row
          const row = document.querySelector('tr[data-event-id="'+id+'"]');
          if (row) row.remove();
        } else {
          alert('Erreur: '+(data.error||'serveur'));
        }
      } catch (err) { 
        alert('Erreur réseau'); 
      }
    }
  </script>
</body>
</html>