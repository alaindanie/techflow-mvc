<?php
// Events form — controller should provide `$events` if needed
if (!isset($events)) { $events = []; }
// If editing and $event not provided, load from model
if (!isset($event) || empty($event)) {
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
  if ($id > 0) {
    try {
      require_once __DIR__ . '/../../Models/EventModel.php';
      $m = new EventModel();
      $event = $m->find($id);
    } catch (Exception $e) { $event = null; }
  }
  // Session-backed form errors / old values (used when server redirects back)
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
  $form_errors = $_SESSION['form_errors'] ?? [];
  $form_old = $_SESSION['form_old'] ?? [];
  unset($_SESSION['form_errors'], $_SESSION['form_old']);
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Événements — Gestion</title>
  <a href="index.php" class="search-btn">Accueil</a>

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

    /* Validation errors */
    .input-error { border-color: #e53e3e !important; box-shadow: 0 0 0 4px rgba(229,62,62,0.06) !important; }
    .error-msg { color: #991b1b; font-size: 0.85rem; margin-top: 6px; display: block; }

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
  <h1>🎉 Gestion des événements</h1>

  <?php
    $isEdit = isset($event) && !empty($event['id']);
    $formAction = $isEdit
      ? '/techflow-mvc/public/?url=events/edit'
      : '/techflow-mvc/public/?url=events/create';
  ?>

  <!-- ===== STYLE INTÉGRÉ ===== -->
  <style>
    .container {
      max-width: 1100px;
      margin: auto;
      padding: 28px;
      background: #f8fafc;
    }

    h1 {
      color: #1e293b;
      margin-bottom: 22px;
    }

    .card {
      background: #ffffff;
      border-radius: 18px;
      padding: 28px;
      box-shadow: 0 15px 35px rgba(0,0,0,.08);
    }

    .form-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 16px;
    }

    .form-table label {
      display: block;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
    }

    .form-table input,
    .form-table textarea {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 2px solid #e5e7eb;
      font-size: .95rem;
      transition: all .25s ease;
    }

    .form-table input:focus,
    .form-table textarea:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 4px rgba(37,99,235,.15);
      outline: none;
    }

    .actions {
      text-align: center;
      padding-top: 10px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #2563eb, #1e40af);
      color: #fff;
      padding: 14px 34px;
      border-radius: 999px;
      border: none;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 10px 25px rgba(37,99,235,.4);
      transition: transform .2s ease, box-shadow .2s ease;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 16px 35px rgba(37,99,235,.5);
    }

    .btn-primary:disabled {
      opacity: .6;
      cursor: not-allowed;
    }

    .msg {
      display: none;
      margin-top: 14px;
      padding: 12px;
      border-radius: 10px;
      font-weight: 600;
      text-align: center;
    }

    .msg.success {
      display: block;
      background: #dcfce7;
      color: #166534;
    }

    .msg.error {
      display: block;
      background: #fee2e2;
      color: #7f1d1d;
    }
  </style>

  <div class="card">
    <form id="eventForm" method="POST" action="<?= htmlspecialchars($formAction) ?>" novalidate>

      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int)$event['id'] ?>">
      <?php endif; ?>

      <table class="form-table">
        <tr>
          <td>
            <label for="title">Titre</label>
            <input id="title" name="title" required
              placeholder="Ex : Conférence Tech"
              value="<?= htmlspecialchars($form_old['title'] ?? $event['title'] ?? '') ?>">
          </td>

          <td>
            <label for="event_date">Date & heure</label>
            <input id="event_date" name="event_date" type="datetime-local"
              value="<?= isset($form_old['event_date'])
                ? str_replace(' ', 'T', $form_old['event_date'])
                : (isset($event['event_date']) ? str_replace(' ', 'T', $event['event_date']) : '') ?>">
          </td>
        </tr>

        <tr>
          <td>
            <label for="location">Lieu</label>
            <input id="location" name="location"
              placeholder="Ex : Tunis"
              value="<?= htmlspecialchars($form_old['location'] ?? $event['location'] ?? '') ?>">
          </td>

          <td>
            <label for="capacity">Capacité</label>
            <input id="capacity" name="capacity" type="number" min="0"
              placeholder="Ex : 100"
              value="<?= htmlspecialchars($form_old['capacity'] ?? $event['capacity'] ?? '') ?>">
          </td>
        </tr>

        <tr>
          <td colspan="2">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"
              placeholder="Décrivez l'événement"><?= htmlspecialchars($form_old['description'] ?? $event['description'] ?? '') ?></textarea>
          </td>
        </tr>

        <tr>
          <td colspan="2" class="actions">
            <button type="submit" class="btn-primary">
              <?= $isEdit ? "Mettre à jour l’événement" : "Créer l’événement" ?>
            </button>
          </td>
        </tr>
      </table>

      <div id="msg" class="msg"></div>
    </form>
  </div>
</div>

<script>
(function(){
  const form = document.getElementById('eventForm');
  const msg  = document.getElementById('msg');
  if (!form) return;

  form.addEventListener('submit', async function(e){
    e.preventDefault();

    msg.className = 'msg';
    msg.textContent = '';

    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      });

      const data = await res.json();

      if (res.ok && data.success) {
        msg.classList.add('success');
        msg.textContent = '✅ Événement enregistré avec succès';
        form.reset();
        return;
      }

      msg.classList.add('error');
      msg.textContent = '❌ Erreur lors de la validation';

    } catch (e) {
      msg.classList.add('error');
      msg.textContent = '❌ Erreur serveur';
    } finally {
      btn.disabled = false;
    }
  });
})();
</script>

  </body>
</html>