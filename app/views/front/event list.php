<?php
// Events listing view — controller must provide `$events` (fallback if missing)
if (!isset($events)) {
  // fallback: load from EventModel when view accessed directly
  $events = [];
  try {
    require_once __DIR__ . '/../../Models/EventModel.php';
    $m = new EventModel();
    $events = $m->getAll();
  } catch (Exception $e) {
    $events = [];
    $events_error = $e->getMessage();
  }
}
// $events_error may be set by controller on DB error
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Événements — Liste</title>
  <a href="index.php" class="search-btn">Accueil</a>

  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style><?php if(defined('APP_ROOT')) { include APP_ROOT . '/app/asset/event-list.css'; } else { echo "/* event-list.css not found (APP_ROOT undefined) */"; } ?></style>
</head>
<body>
  <div class="container">
    <h1 style="text-align:center;color:#fff;margin-bottom:18px">🎉 Événements</h1>
    <div style="margin-bottom:12px;text-align:right">
      <a href="?url=event form" style="color:#0f172a;background:linear-gradient(90deg,#60a5fa,#38bdf8);padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:700">+ Ajouter un événement</a>
    </div>
    <div class="card">
      
      <?php if (isset($events_error)): ?>
        <div style="background:rgba(153,27,27,0.2);color:#fca5a5;padding:10px;border-radius:8px;margin-bottom:12px">Erreur DB: <?= htmlspecialchars($events_error) ?></div>
      <?php endif; ?>
      <div style="margin-bottom:8px;color:#94a3b8">Nombre d'événements trouvés: <?= count($events) ?></div>
      <div class="table-wrapper">
        <table class="table" id="eventsTable">
          <thead>
            <tr><th>Titre</th><th>Lieu</th><th>Date</th><th>Inscriptions</th><th>Actions</th></tr>
          </thead>
          <tbody>
          <?php foreach($events as $ev): ?>
            <tr data-event-id="<?= (int)$ev['id'] ?>" data-description="<?= htmlspecialchars($ev['description'] ?? '') ?>" data-capacity="<?= (int)($ev['capacity'] ?? 0) ?>">
              <td><?= htmlspecialchars($ev['title'] ?? '') ?></td>
              <td><?= htmlspecialchars($ev['location'] ?? '') ?></td>
              <td class="muted"><?= $ev['event_date'] ? htmlspecialchars($ev['event_date']) : '—' ?></td>
              <td><?= (int)($ev['participant_count'] ?? 0) ?></td>
              <td class="actions" data-event-id="<?= (int)$ev['id'] ?>">
                <!-- Actions: modifier / supprimer / pdf -->
                <a class="btn-edit" href="?url=events/form&id=<?= (int)$ev['id'] ?>">Modifier</a>
                <a class="btn-delete" href="?url=events/confirm_delete&id=<?= (int)$ev['id'] ?>">Supprimer</a>
                <a class="btn-pdf" href="#" data-event-id="<?= (int)$ev['id'] ?>" aria-label="Télécharger le PDF de l'événement">
                  <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                    <path d="M6 2h7l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" />
                    <path d="M13 2v6h6" opacity="0.9" />
                    <path d="M8 13h8M8 17h8" stroke="#fff" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                  </svg>
                  <span>Télécharger PDF</span>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script><?php if(defined('APP_ROOT')) { include APP_ROOT . '/app/asset/js/eventsf.js'; } else { echo "// eventsf.js not found (APP_ROOT undefined)"; } ?></script>

  <!-- jsPDF (UMD) from CDN for client-side PDF downloads -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script>
    (function(){
      // create PDF with jsPDF
      function downloadPdfForRow(row){
        var id = row.getAttribute('data-event-id');
        var title = row.querySelector('td:nth-child(1)').innerText.trim();
        var location = row.querySelector('td:nth-child(2)').innerText.trim();
        var date = row.querySelector('td:nth-child(3)').innerText.trim();
        var participants = row.querySelector('td:nth-child(4)').innerText.trim();
        var description = row.getAttribute('data-description') || '';
        var capacity = row.getAttribute('data-capacity') || '';

        var { jsPDF } = window.jspdf;
        var doc = new jsPDF({ unit: 'pt', format: 'a4' });
        var left = 40, y = 60, lineHeight = 18;
        doc.setFontSize(18); doc.text(title || 'Événement', left, y); y += 28;
        doc.setFontSize(11);
        doc.text('Date: ' + (date || '—'), left, y); y += lineHeight;
        doc.text('Lieu: ' + (location || '—'), left, y); y += lineHeight;
        doc.text('Capacité: ' + (capacity || '—'), left, y); y += lineHeight;
        doc.text("Inscriptions: " + participants, left, y); y += (lineHeight + 6);
        if (description){
          doc.setFontSize(12);
          var split = doc.splitTextToSize(description, 500);
          doc.text(split, left, y);
        }
        var filename = 'event-' + id + '.pdf';
        doc.save(filename);
      }

      document.addEventListener('click', function(e){
        var btn = e.target.closest && e.target.closest('a.btn-pdf');
        if(!btn) return;
        e.preventDefault();
        var id = btn.getAttribute('data-event-id');
        var row = document.querySelector('tr[data-event-id="' + id + '"]');
        if (row) downloadPdfForRow(row);
      }, false);
    })();
  </script>
</body>
</html>