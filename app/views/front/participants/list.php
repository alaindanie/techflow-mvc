<?php
require_once __DIR__ . '/../../../config/database.php';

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
  $participants = [];
}

$participantCount = count($participants);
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
    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 32px;
      margin-bottom: 28px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.2);
      animation: slideUp 0.5s ease;
      max-width: 100%;
      overflow-x: auto;
      color: #23263a;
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

    /* Controls */
    .controls{display:flex;gap:12px;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap}
    .search-form{flex:1;min-width:220px;display:flex;gap:8px}
    .search-input{
      flex:1;
      padding:10px 12px;
      border-radius:10px;
      border:1px solid rgba(255,255,255,0.06);
      background:rgba(255,255,255,0.02);
      color:#232323 !important;
    }
    .search-btn{
      padding:10px 16px;
      border-radius:10px;
      border:none;
      background:linear-gradient(90deg,#2563eb,#1d4ed8);
      color:#fff;
      cursor:pointer;
      font-weight:600;
    }
    .search-btn:hover{opacity:0.9}
    .clear-btn{
      padding:10px 16px;
      border-radius:10px;
      border:1px solid rgba(255,255,255,0.2);
      background:transparent;
      color:#fff;
      cursor:pointer;
      font-weight:600;
    }
    .clear-btn:hover{background:rgba(255,255,255,0.1)}
    .controls-right{display:flex;gap:8px;align-items:center}
    .count-badge{background:rgba(255,255,255,0.06);padding:8px 12px;border-radius:999px;color:#fff;font-weight:700}

    /* Table */
    .participants-table{width:100%;border-collapse:separate;border-spacing:0 8px}
    .participants-table thead th{font-weight:700;padding:12px 16px;text-align:left;color:#232323}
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
    .participants-table td{padding:12px 16px;border:0;color:#23263a;vertical-align:middle}
    .participants-table tr td:first-child{font-weight:600}
    .empty-row td {
      color: #b0b3c7;
    }
    .empty-row td{color:#666;text-align:center;padding:18px}

    .btn{display:inline-block;padding:8px 12px;border-radius:8px;background:linear-gradient(90deg,#2563eb,#1d4ed8);color:#fff;text-decoration:none}
    .btn.secondary{background:transparent;border:1px solid rgba(255,255,255,0.2);color:#fff}
    .btn-edit{background:linear-gradient(90deg,#10b981,#059669);color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;font-size:0.9rem;font-weight:600;margin-right:4px}
    .btn-edit:hover{background:linear-gradient(90deg,#059669,#047857)}
    .btn-delete{background:linear-gradient(90deg,#ef4444,#dc2626);color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;font-size:0.9rem;font-weight:600}
    .btn-delete:hover{background:linear-gradient(90deg,#dc2626,#b91c1c)}

    @media (max-width:800px){
      .participants-table thead{display:none}
      .participants-table tbody td{display:block;padding:10px}
      .participants-table tbody tr{margin-bottom:10px}
      .controls{flex-direction:column;align-items:stretch}
      .controls-right{justify-content:space-between}
      .search-form{flex-direction:column}
    }

    .participants-table thead th,
    .participants-table td {
      color: #232323 !important;
    }

    .search-active {
      background: rgba(37, 99, 235, 0.1);
      padding: 8px 12px;
      border-radius: 8px;
      color: #fff;
      font-size: 14px;
      margin-left: 8px;
    }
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
        <button type="submit" class="search-btn">Rechercher</button>
        <?php if ($searchQuery !== ''): ?>
          <a href="?" class="clear-btn">Effacer</a>
        <?php endif; ?>
      </form>
      <div class="controls-right">
        <span class="count-badge">
          <?php echo $participantCount; ?> inscrit<?php echo $participantCount > 1 ? 's' : ''; ?>
        </span>
        <a class="btn secondary" href="participant_register.php">Ajouter</a>
        <a class="btn" href="?">Rafraîchir</a>
      </div>
    </div>

    <?php if ($searchQuery !== ''): ?>
      <div class="search-active">
        🔍 Résultats pour : <strong><?php echo htmlspecialchars($searchQuery); ?></strong>
      </div>
    <?php endif; ?>

    <div class="card">
      <?php require_once __DIR__ . '/../partials/participants_table.php'; ?>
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
        const res = await fetch('edit_participant.php', {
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
        const res = await fetch('delete_participant.php', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({id: id, force: force})
        });
        if(!res.ok){
          const txt = await res.text();
          alert('Erreur serveur: ' + res.status + ' ' + txt);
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
            alert('Suppression bloquée par des dépendances ; participant anonymisé.');
          } else {
            alert('Participant supprimé avec succès.');
          }
        } else {
          if(force && json.diagnostics){
            let msg = 'Erreur lors de la suppression forcée. Détails:\n';
            for(const t in json.diagnostics.remaining_child_counts){ msg += t + ': ' + json.diagnostics.remaining_child_counts[t] + '\n'; }
            alert(msg);
            console.error('Deletion diagnostics:', json.diagnostics);
          } else {
            alert(json.error || 'Erreur lors de la suppression');
          }
        }
      }catch(err){
        console.error('performDeleteParticipant error:', err);
        alert('Erreur réseau: ' + err.message);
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