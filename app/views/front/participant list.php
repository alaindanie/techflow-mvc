<?php
require_once __DIR__ . '/../../config/database.php';

// Récupérer le terme de recherche
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
  $pdo = DatabaseConfig::getConnection();
  // Si une recherche est effectuée, filtrer les résultats
    if ($searchQuery !== '') {
     $sql = "SELECT id, name, email, tel, metier, statut, created_at 
        FROM participants 
        WHERE name LIKE :search 
          OR email LIKE :search 
          OR tel LIKE :search 
        ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $searchParam = '%' . $searchQuery . '%';
    $stmt->bindParam(':search', $searchParam, PDO::PARAM_STR);
    $stmt->execute();
  } else {
    $stmt = $pdo->query("SELECT id, name, email, tel, metier, statut, created_at FROM participants ORDER BY created_at DESC");
  }
  $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
  // keep diagnostics for the view so the page can show helpful error info
  $participants = [];
  $dbError = $e->getMessage();
}

$participantCount = count($participants);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Voir les participants</title>
  
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 40px 20px;
    }

    .container {
      max-width: 1100px;
      margin: 0 auto;
    }

    .card {
      background: #ffffff;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
      margin-bottom: 30px;
      color: #1a202c;
    }

    .form-card h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 10px;
    }

    .form-card .subtitle {
        color: #718096;
        font-size: 0.95rem;
        margin-bottom: 30px;
    }

    .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
    .page-header h1{margin:0;font-size:1.6rem}

    .controls{display:flex;gap:12px;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap}
    .search-form{flex:1;min-width:220px;display:flex;gap:8px}
    .search-input{
      flex:1;
      padding:10px 12px;
      border-radius:10px;
      border:1px solid #e2e8f0;
      background: #fff;
      color: #1a202c;
      box-shadow: 0 6px 18px rgba(2,6,23,0.04);
    }
    .search-input::placeholder { color: #a0aec0; }
    .search-btn{ padding:10px 16px;border-radius:10px;border:none;background:linear-gradient(90deg,#2563eb,#1d4ed8);color:#fff;cursor:pointer;font-weight:600 }
    .clear-btn{ padding:10px 16px;border-radius:10px;border:1px solid rgba(148,163,184,0.15);background:transparent;color:#1a202c;cursor:pointer }
    .controls-right{display:flex;gap:8px;align-items:center}
    .count-badge{background:#f1f5f9;padding:8px 12px;border-radius:999px;color:#1a202c;font-weight:700}

    /* Table (light card style) */
    .participants-table{width:100%;border-collapse:separate;border-spacing:0 12px;table-layout:fixed}
    .participants-table thead th{font-weight:700;padding:10px 12px;text-align:left;color:#1a202c}
    .participants-table td{padding:10px 12px;border:0;color:#1a202c;vertical-align:middle;white-space:normal;word-break:break-word}
    .participants-table tbody tr{background:#fff;border-radius:12px;box-shadow:0 6px 20px rgba(20,24,40,0.06);border:1px solid rgba(20,24,40,0.04)}
    .participants-table tr td:first-child{font-weight:600}
    .participants-table thead th { background: transparent; }

    /* status badge */
    .participant-badge { padding: .25rem .45rem; border-radius: .45rem; font-size: .8rem; color: #fff; display:inline-block }
    .participant-badge.actif { background: linear-gradient(90deg,#10b981,#34d399); }
    .participant-badge.inactif { background: linear-gradient(90deg,#6b7280,#9ca3af); }
    .empty-row td{color:#718096;text-align:center;padding:18px}

    .btn{display:inline-block;padding:8px 12px;border-radius:8px;background:linear-gradient(90deg,#2563eb,#1d4ed8);color:#fff;text-decoration:none}
    .btn.secondary{background:transparent;border:1px solid rgba(0,0,0,0.06);color:#1a202c}
    .btn-edit{background:linear-gradient(90deg,#10b981,#059669);color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;font-size:0.9rem;font-weight:600;margin-left:4px;margin-right:0}
    .btn-delete{background:linear-gradient(90deg,#ef4444,#dc2626);color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;font-size:0.9rem;font-weight:600}

    /* Actions column: give more space and align buttons; show delete then edit (edit on the right) */
    .participants-table td:last-child{width:180px;display:flex;justify-content:flex-end;gap:8px;white-space:nowrap}
    .participants-table td:last-child .btn-delete{order:1}
    .participants-table td:last-child .btn-edit{order:2}

    @media (max-width:800px){
      .participants-table thead{display:none}
      .participants-table tbody td{display:block;padding:10px}
      .participants-table tbody tr{margin-bottom:10px}
      .controls{flex-direction:column;align-items:stretch}
      .controls-right{justify-content:space-between}
      .search-form{flex-direction:column}
    }

    .search-active { background: rgba(37, 99, 235, 0.06); padding: 8px 12px; border-radius: 8px; color: #1a202c; font-size: 14px; margin-left: 8px; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Participants</h1>
    <div class="controls">
      <form class="search-form" method="GET" action="">
        <input 
          name="search" 
          class="search-input" 
          placeholder="Rechercher par nom, email, téléphone..." 
          value="<?php echo htmlspecialchars($searchQuery); ?>"
        />
        <button type="submit" class="search-btn">Accueil</button>
        <?php if ($searchQuery !== ''): ?>
          <a href="?" class="clear-btn">Effacer</a>
        <?php endif; ?>
      </form>
      <div class="controls-right">
        <span class="count-badge">
          <?php echo $participantCount; ?> inscrit<?php echo $participantCount > 1 ? 's' : ''; ?>
        </span>
        <a id="addParticipantBtnFront" class="btn secondary" href="?url=participant form">Ajouter</a>
        <a class="btn" href="#" id="downloadPdfParticipants">Télécharger PDF</a>
        <a class="btn secondary" href="#" onclick="exportParticipantsCSV();return false;">Exporter CSV</a>
       </div>
    </div>

    <?php if ($searchQuery !== ''): ?>
      <div class="search-active">
        🔍 Résultats pour : <strong><?php echo htmlspecialchars($searchQuery); ?></strong>
      </div>
    <?php endif; ?>

    <div class="card">
        <?php if (!empty($dbError)): ?>
          <div class="alert alert-danger" role="alert">Erreur base de données : <?= htmlspecialchars($dbError) ?></div>
          <div style="font-size:0.9rem;color:#ddd;margin-bottom:8px">Vérifiez `app/config/database.php` (hôte, nom de la base, utilisateur, mot de passe) et que le serveur MySQL est démarré.</div>
        <?php endif; ?>
        <?php require_once __DIR__ . '/participants_table.php'; ?>
    </div>
  </div>

  <script>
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

    // Modale d'édition
    let editModal = null;
    function setFormError(formOrModal, message){
      const form = formOrModal.tagName === 'FORM' ? formOrModal : (formOrModal.querySelector ? (formOrModal.querySelector('form')||formOrModal) : formOrModal);
      let e = form.querySelector('.form-error');
      if(!e){ e = document.createElement('div'); e.className = 'form-error'; e.style.color='#991b1b'; e.style.background='#fff4f4'; e.style.padding='8px 10px'; e.style.borderRadius='6px'; e.style.marginBottom='10px'; e.style.border='1px solid rgba(153,27,27,0.12)'; form.parentNode.insertBefore(e, form); }
      e.textContent = message || 'Erreur serveur';
    }
    function clearFormError(formOrModal){ const form = formOrModal.tagName === 'FORM' ? formOrModal : (formOrModal.querySelector ? (formOrModal.querySelector('form')||formOrModal) : formOrModal); const e = form.querySelector('.form-error'); if(e) e.remove(); }
    function clearFieldErrors(formOrModal){
      const form = formOrModal.tagName === 'FORM' ? formOrModal : (formOrModal.querySelector ? (formOrModal.querySelector('form')||formOrModal) : formOrModal);
      Array.from(form.querySelectorAll('.field-error')).forEach(n => n.remove());
    }

    function showFieldErrors(formOrModal, errors){
      if(!errors) return;
      const form = formOrModal.tagName === 'FORM' ? formOrModal : (formOrModal.querySelector ? (formOrModal.querySelector('form')||formOrModal) : formOrModal);
      try{
        clearFieldErrors(form);
        for(const key in errors){
          const input = form.querySelector('[name="'+key+'"]');
          if(input){
            const el = document.createElement('div');
            el.className = 'field-error';
            el.style.color = '#991b1b';
            el.style.fontSize = '0.9rem';
            el.style.marginTop = '6px';
            el.textContent = errors[key];
            input.insertAdjacentElement('afterend', el);
          }
        }
      }catch(e){ console.error('showFieldErrors', e); }
    }
    function createEditModal() {
      if(document.getElementById('editParticipantModal')) return;
      const modal = document.createElement('div');
      modal.id = 'editParticipantModal';
      modal.style.position = 'fixed';
      modal.style.top = '0';
      modal.style.left = '0';
      modal.style.width = '100vw';
      modal.style.height = '100vh';
      modal.style.background = 'rgba(0,0,0,0.25)';
      modal.style.display = 'flex';
      modal.style.alignItems = 'center';
      modal.style.justifyContent = 'center';
      modal.style.zIndex = '9999';
      modal.innerHTML = `
        <div style="background:#fff;padding:32px 28px 18px 28px;border-radius:18px;min-width:340px;max-width:95vw;box-shadow:0 8px 40px 0 rgba(80,80,120,0.18);position:relative;">
          <h3 style="margin-top:0;margin-bottom:18px;font-size:1.3rem;">Modifier le participant</h3>
          <form id="editParticipantForm">
            <input type="hidden" name="id" />
            <div style="margin-bottom:12px;"><label>Nom<br><input name="name" type="text" style="width:100%;padding:8px 10px;border-radius:7px;border:1px solid #ddd;"></label></div>
            <div style="margin-bottom:12px;"><label>Email<br><input name="email" type="email" style="width:100%;padding:8px 10px;border-radius:7px;border:1px solid #ddd;"></label></div>
            <div style="margin-bottom:12px;"><label>Téléphone<br><input name="tel" type="text" style="width:100%;padding:8px 10px;border-radius:7px;border:1px solid #ddd;"></label></div>
            <div style="margin-bottom:12px;"><label>Métier<br><input name="metier" type="text" style="width:100%;padding:8px 10px;border-radius:7px;border:1px solid #ddd;"></label></div>
            <div style="margin-bottom:12px;"><label>Date inscription<br><input name="date_inscription" type="date" style="width:100%;padding:8px 10px;border-radius:7px;border:1px solid #ddd;"></label></div>
            <div style="margin-bottom:12px;"><label>Statut<br><input name="statut" type="text" style="width:100%;padding:8px 10px;border-radius:7px;border:1px solid #ddd;"></label></div>
            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:18px;">
              <button type="button" id="cancelEditBtn" style="background:#eee;color:#23263a;padding:8px 18px;border-radius:8px;border:none;font-weight:600;">Annuler</button>
              <button type="submit" style="background:linear-gradient(90deg,#6d6be7,#6a5eea);color:#fff;padding:8px 18px;border-radius:8px;border:none;font-weight:600;">Enregistrer</button>
            </div>
          </form>
          <button id="closeEditModalBtn" style="position:absolute;top:10px;right:12px;background:none;border:none;font-size:1.5rem;color:#888;cursor:pointer;">&times;</button>
        </div>
      `;
      document.body.appendChild(modal);
      editModal = modal;
      
      // Fermeture modale
      document.getElementById('closeEditModalBtn').onclick = closeEditModal;
      document.getElementById('cancelEditBtn').onclick = function(e){ e.preventDefault(); closeEditModal(); };
      document.getElementById('editParticipantModal').onclick = function(e){ if(e.target === this) closeEditModal(); };
      document.getElementById('editParticipantForm').onsubmit = submitEditParticipant;
    }

    function closeEditModal() {
      if(editModal) { document.body.removeChild(editModal); editModal = null; }
    }

    function editParticipant(id, btnEl){
      createEditModal();
      // Pré-remplir les champs
      const form = document.getElementById('editParticipantForm');
      form.id.value = id;
      if(btnEl){
        form.name.value = btnEl.getAttribute('data-name') || '';
        form.email.value = btnEl.getAttribute('data-email') || '';
        form.tel.value = btnEl.getAttribute('data-tel') || '';
        form.metier.value = btnEl.getAttribute('data-metier') || '';
        form.date_inscription.value = btnEl.getAttribute('data-date_inscription') || '';
        form.statut.value = btnEl.getAttribute('data-statut') || '';
      }
    }

    async function submitEditParticipant(e){
      e.preventDefault();
      const form = e.target;
      const id = form.id.value;
      const name = form.name.value;
      const email = form.email.value;
      const tel = form.tel.value;
      const metier = form.metier.value;
      const date_inscription = form.date_inscription.value;
      const statut = form.statut.value;
      try{
        clearFormError(form);
        clearFormError(form);
        clearFieldErrors(form);
        const res = await fetch('?url=participants/edit', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({id, name, email, tel, metier, date_inscription, statut})
        });
        const json = await res.json();
        if(json.success){
          closeEditModal();
          window.location.reload();
        } else {
          if(json.errors){ showFieldErrors(form, json.errors); }
          else setFormError(form, json.error || 'Erreur lors de la modification');
        }
      }catch(e){
        setFormError(form, 'Erreur réseau: ' + (e.message||e));
      }
    }

    // Delete participant via modal with optional 'force' checkbox
    let deleteParticipantModal = null;
    function deleteParticipant(id){
      createDeleteParticipantModal(id);
    }

    function createDeleteParticipantModal(id){
      if(document.getElementById('deleteParticipantModal')) return;
      const modal = document.createElement('div');
      modal.id = 'deleteParticipantModal';
      modal.style.position = 'fixed';
      modal.style.top = '0';
      modal.style.left = '0';
      modal.style.width = '100vw';
      modal.style.height = '100vh';
      modal.style.background = 'rgba(0,0,0,0.25)';
      modal.style.display = 'flex';
      modal.style.alignItems = 'center';
      modal.style.justifyContent = 'center';
      modal.style.zIndex = '9999';
      const row = document.querySelector('tr[data-id="'+id+'"]');
      const title = row ? row.querySelector('.name-cell').textContent.trim() : ('#'+id);
      modal.innerHTML = `
        <div style="background:#fff;padding:24px 20px;border-radius:14px;min-width:320px;max-width:92vw;position:relative;">
          <h3 style="margin-top:0;margin-bottom:12px;color:#b91c1c">Confirmer la suppression</h3>
          <p style="margin:0 0 12px">Voulez-vous vraiment supprimer le participant « ${title} » ?</p>
          <label style="display:flex;align-items:center;gap:8px;margin-bottom:14px"><input type="checkbox" id="forceDeleteCheckbox"> <span>Supprimer définitivement toutes les données liées (force)</span></label>
          <div style="display:flex;justify-content:flex-end;gap:10px;">
            <button id="cancelDeleteBtn" style="background:#eee;color:#23263a;padding:8px 14px;border-radius:8px;border:none;font-weight:600;">Annuler</button>
            <button id="confirmDeleteBtn" style="background:linear-gradient(90deg,#ef4444,#f59e0b);color:#fff;padding:8px 14px;border-radius:8px;border:none;font-weight:700;">Supprimer</button>
          </div>
          <button id="closeDeleteModalX" style="position:absolute;top:8px;right:10px;background:none;border:none;font-size:1.4rem;color:#888;cursor:pointer;">&times;</button>
        </div>
      `;
      document.body.appendChild(modal);
      deleteParticipantModal = modal;
      document.getElementById('cancelDeleteBtn').onclick = function(e){ e.preventDefault(); closeDeleteParticipantModal(); };
      document.getElementById('closeDeleteModalX').onclick = closeDeleteParticipantModal;
      modal.onclick = function(e){ if(e.target === this) closeDeleteParticipantModal(); };
      document.getElementById('confirmDeleteBtn').onclick = function(){
        const force = !!document.getElementById('forceDeleteCheckbox').checked;
        performDeleteParticipant(id, force);
      };
    }

    function closeDeleteParticipantModal(){
      if(deleteParticipantModal){ document.body.removeChild(deleteParticipantModal); deleteParticipantModal = null; }
    }

    async function performDeleteParticipant(id, force){
      try{
        const res = await fetch('?url=participants/delete', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify({ id: id, force: force ? 1 : 0 })
        });
        if(!res.ok){
          const txt = await res.text();
          console.error('Erreur serveur: ' + res.status + ' ' + txt);
          return;
        }
        const json = await res.json();
        if(json.success){
          closeDeleteParticipantModal();
          const row = document.querySelector('tr[data-id="'+id+'"]');
          if(row) row.remove();
          const countEl = document.querySelector('.count-badge');
          if(countEl){
            const currentCount = parseInt(countEl.textContent) || 0;
            const newCount = Math.max(0, currentCount - 1);
            countEl.textContent = newCount + ' inscrit' + (newCount > 1 ? 's' : '');
          }
          if(json.anonymized){
            console.info('Suppression bloquée par des dépendances ; participant anonymisé.');
          } else {
            console.info('Participant supprimé avec succès.');
          }
        } else {
          if(force && json.diagnostics){
            let msg = 'Erreur lors de la suppression forcée. Détails:\n';
            for(const t in json.diagnostics.remaining_child_counts){ msg += t + ': ' + json.diagnostics.remaining_child_counts[t] + '\n'; }
            console.error(msg);
            console.error('Deletion diagnostics:', json.diagnostics);
          } else {
            console.error(json.error || 'Erreur lors de la suppression');
          }
        }
      }catch(err){
        console.error('performDeleteParticipant error:', err);
        console.error('Erreur réseau: ' + err.message);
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
  <script>
    // Open the participant create form inside the central remote modal when available
    (function(){
      try{
        var addBtn = document.getElementById('addParticipantBtnFront');
        if(!addBtn) return;
        addBtn.addEventListener('click', function(e){
          e.preventDefault();
          var href = addBtn.getAttribute('href');
          try{ if(typeof loadIntoModal === 'function' && document.getElementById('remoteModal')){ return loadIntoModal(href, 'Ajouter un participant'); } }catch(err){}
          window.location.href = href;
        });
      }catch(e){/* ignore */}
    })();
  </script>
</body>
</html>