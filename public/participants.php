<?php
require_once __DIR__ . '/../app/config/database.php';
try {
    $pdo = new PDO('mysql:host='.DatabaseConfig::$host.';dbname='.DatabaseConfig::$dbname, DatabaseConfig::$username, DatabaseConfig::$password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query("SELECT id,name,email,phone,role,created_at FROM users ORDER BY created_at DESC");
    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $participants = [];
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Voir les participants</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{
      font-family:Inter,system-ui,Arial,sans-serif;
      background:linear-gradient(120deg, #6d6be7 0%, #6a5eea 100%);
      color:#23263a;
      padding:30px;
    }
    .container{max-width:1100px;margin:0 auto}
    .card{
      background:#fff;
      border-radius:28px;
      box-shadow:0 8px 40px 0 rgba(80,80,120,0.13);
      padding:32px 48px 24px 48px;
      margin-top:0;
      max-width:100%;
      overflow-x:auto;
      color:#23263a;
    }

    /* Controls */
    .controls{display:flex;gap:12px;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap}
    .search-input{
      flex:1;
      min-width:220px;
      padding:10px 12px;
      border-radius:10px;
      border:1px solid rgba(255,255,255,0.06);
      background:rgba(255,255,255,0.02);
      color:#232323 !important;
    }
    .controls-right{display:flex;gap:8px;align-items:center}
    .count-badge{background:rgba(255,255,255,0.06);padding:8px 12px;border-radius:999px;color:#fff;font-weight:700}

    /* Table */
    .participants-table{width:100%;border-collapse:separate;border-spacing:0 8px}
    .participants-table thead th{font-weight:700;padding:12px 16px;text-align:left;color:rgba(255,255,255,0.9)}
    .participants-table td {
      color: #23263a;
    }
    .participants-table tbody tr {
      background: #fff;
      box-shadow: 0 2px 8px rgba(80,80,120,0.04);
      border-radius: 10px;
      border: 1.5px solid #232323;
    }
    .participants-table td {
      border-bottom: 1px solid #232323;
    }
    .participants-table td{padding:12px 16px;border:0;color:rgba(255,255,255,0.95);vertical-align:middle}
    .participants-table tr td:first-child{font-weight:600}
    .empty-row td {
      color: #b0b3c7;
    }
    .empty-row td{color:rgba(255,255,255,0.6);text-align:center;padding:18px}

    .btn{display:inline-block;padding:8px 12px;border-radius:8px;background:linear-gradient(90deg,#2563eb,#1d4ed8);color:#fff;text-decoration:none}
    .btn.secondary{background:transparent;border:1px solid rgba(255,255,255,0.06)}

    @media (max-width:800px){
      .participants-table thead{display:none}
      .participants-table tbody td{display:block;padding:10px}
      .participants-table tbody tr{margin-bottom:10px}
      .controls{flex-direction:column;align-items:stretch}
      .controls-right{justify-content:space-between}
    }

    .participants-table thead th,
    .participants-table td,
    .participants-table tbody tr,
    .participants-table tbody td,
    .participants-table thead th {
      color: #232323 !important;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Participants</h1>
    <div class="controls">
      <input id="search" class="search-input" placeholder="Rechercher par nom, email, téléphone..." />
      <div class="controls-right">
        <span id="count" class="count-badge">0</span>
        <a class="btn secondary" href="participant_register.php">Ajouter</a>
        <a id="refreshBtn" class="btn">Rafraîchir</a>
      </div>
    </div>

    <div class="card">
      <?php require_once __DIR__ . '/../app/views/partials/participants_table.php'; ?>
    </div>
  </div>

  <script>
    // Client-side search + count update
    const searchEl = document.getElementById('search');
    const tbody = document.getElementById('participants-body');
    const countEl = document.getElementById('count');
    const refreshBtn = document.getElementById('refreshBtn');

    function updateCount(){
      const rows = tbody.querySelectorAll('tr');
      let visible = 0;
      rows.forEach(r => { if(r.style.display !== 'none') visible++; });
      countEl.textContent = visible + ' inscrit' + (visible>1 ? 's' : '');
    }

    function filterRows(q){
      q = q.trim().toLowerCase();
      const rows = tbody.querySelectorAll('tr');
      rows.forEach(r => {
        if(r.classList.contains('empty-row')) return;
        const txt = r.textContent.toLowerCase();
        r.style.display = q === '' || txt.indexOf(q) !== -1 ? '' : 'none';
      });
      updateCount();
    }

    searchEl.addEventListener('input', e => filterRows(e.target.value));
    refreshBtn.addEventListener('click', () => window.location.reload());

    // initial count
    updateCount();

    // show event list tooltip on row hover (if available)
    tbody.addEventListener('mouseenter', function(e){
      const tr = e.target.closest('tr');
      if(!tr) return;
      const events = tr.getAttribute('data-events');
      if(events){ tr.title = 'Inscriptions: ' + events; }
    }, true);

    // Listen for postMessage from iframe after a successful registration
    window.addEventListener('message', function(e){
      try{
        var data = typeof e.data === 'string' ? JSON.parse(e.data) : e.data;
        if(data && data.type === 'participant_added'){
          // reload to show the new participant
          window.location.reload();
        }
      }catch(err){/* ignore */}
    }, false);

    // Edit participant (simple prompts)
    async function editParticipant(id){
      const row = document.querySelector('tr[data-id="'+id+'"]');
      if(!row) return alert('Participant introuvable');
      const currentName = row.querySelector('.name-cell').textContent.trim();
      const currentEmail = row.querySelector('.email-cell').textContent.trim();
      const currentPhone = row.querySelector('.phone-cell').textContent.trim();

      const name = prompt('Nom', currentName);
      if(name === null) return; // cancel
      const email = prompt('Email', currentEmail);
      if(email === null) return;
      const phone = prompt('Téléphone', currentPhone === '—' ? '' : currentPhone);
      if(phone === null) return;

      try{
        const res = await fetch('edit_participant.php', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({id, name, email, phone})
        });
        const json = await res.json();
        if(json.success){
          window.location.reload();
        } else {
          alert(json.error || 'Erreur lors de la modification');
        }
      }catch(e){
        alert('Erreur réseau');
      }
    }

    async function deleteParticipant(id){
      if(!confirm('Confirmer la suppression du participant ?')) return;

      // Ask whether user wants a hard delete (remove dependencies) or allow fallback anonymization
      const doForce = confirm('Supprimer définitivement toutes les données liées à ce participant ?\nOK = suppression complète (force). Annuler = suppression standard (anonymisation si nécessaire).');

      try{
        const res = await fetch('delete_participant.php', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({id, force: doForce})
        });
        const json = await res.json();
        if(json.success){
          // If backend performed a hard delete (user_deleted > 0) or anonymization, remove row from DOM
          const row = document.querySelector('tr[data-id="'+id+'"]');
          if(row) {
            row.parentNode.removeChild(row);
          }
          updateCount();
          // Inform the user
          if(json.anonymized) {
            alert('Suppression complète bloquée par des dépendances ; utilisateur anonymisé. La ligne a été supprimée de la vue.');
          } else {
            alert('Participant supprimé avec succès.');
          }
        } else {
          // If force was requested, provide detailed diagnostics
          if(doForce && json.diagnostics){
            let msg = 'Erreur lors de la suppression forcée. Tables restantes:\n';
            for(const t in json.diagnostics.remaining_child_counts){
              msg += t + ': ' + json.diagnostics.remaining_child_counts[t] + '\n';
            }
            alert(msg + '\nVoir la console pour plus de détails.');
            console.error('Deletion diagnostics:', json.diagnostics);
          } else {
            alert(json.error || 'Erreur lors de la suppression');
          }
        }
      }catch(e){
        alert('Erreur réseau');
      }
    }

    function exportParticipantsCSV() {
      const rows = document.querySelectorAll('.participants-table tr');
      let csv = '';
      rows.forEach((row, i) => {
        let cells = Array.from(row.querySelectorAll(i === 0 ? 'th' : 'td'));
        let line = cells.map(cell => '"' + cell.textContent.replace(/"/g, '""') + '"').join(',');
        csv += line + '\n';
      });
      const blob = new Blob([csv], { type: 'text/csv' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'participants.csv';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
    }
  </script>
</body>
</html>