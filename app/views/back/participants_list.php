<?php
require_once __DIR__ . '/../../config/database.php';

if (!isset($participants)) {
  try {
    $pdo = DatabaseConfig::getConnection();
    $stmt = $pdo->query("SELECT id, name, email, tel, metier, statut, created_at FROM participants ORDER BY created_at DESC");
    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (Exception $e) {
    $participants = [];
    $dbError = $e->getMessage();
  }
}
?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
  <h3 style="margin:0;color:#0f172a;font-size:1.05rem;font-weight:700">Liste des participants</h3>
  <a id="addParticipantBtn" href="?url=participants/create" class="btn-add-participant" style="text-decoration:none">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" style="vertical-align:middle;margin-right:8px;fill:#fff"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
    <span>Ajouter un participant</span>
  </a>
</div>

<div class="table-responsive">
  <style>
    /* Amélioration visuelle pour affichage dans la modale */
    .participants-table .btn{
      border-radius:8px;
      padding:6px 10px;
      font-size:0.85rem;
      min-width:78px;
      border: none;
      color: #fff;
    }
    /* Use explicit edit/delete classes so modal CSS can target them */
    .participants-table .btn-edit{ background: #2563eb; color: #ffffff; }
    .participants-table .btn-delete{ background: #dc2626; color: #ffffff; }
    .participants-table .btn-pdf{ background: linear-gradient(90deg,#ef4444,#f97316); color:#fff; padding:6px 10px; border-radius:8px; font-weight:700; display:inline-flex; gap:8px; align-items:center }
    .participants-table .btn-pdf svg{ width:14px; height:14px; flex:0 0 14px; fill:#fff }
    /* Actions layout: Modifier left, Supprimer right */
    .participants-table .actions{ display:flex; align-items:center; gap:8px; }
    .participants-table .actions .p-delete{ margin-left:auto; }
    .participant-badge{ font-weight:600; padding:6px 8px; border-radius:999px; font-size:0.78rem }
    .participants-table td{ vertical-align:middle }
    .table-responsive{ padding:12px 8px }
    .btn-add-participant{ display:inline-flex; align-items:center; gap:8px; padding:10px 16px; border-radius:12px; background: linear-gradient(90deg,#06b6d4,#0ea5e9); color:#fff; font-weight:700; box-shadow:0 10px 30px rgba(6,182,212,0.12) }
    .btn-add-participant:hover{ transform:translateY(-2px); box-shadow:0 16px 40px rgba(6,182,212,0.18) }
  </style>
  <table class="participants-table table table-dark-custom table-striped align-middle mb-0">
    <thead>
      <tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Métier</th><th>Statut</th><th>Inscrit le</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (empty($participants)): ?>
        <tr><td colspan="7" class="text-secondary">Aucun participant en base.</td></tr>
      <?php else: foreach ($participants as $p): ?>
        <?php
          $pid = (int)($p['id'] ?? 0);
          $name = htmlspecialchars($p['name'] ?? '');
          $email = htmlspecialchars($p['email'] ?? '');
          $phone = htmlspecialchars($p['phone'] ?? '');
          $metier = htmlspecialchars($p['metier'] ?? '');
          $statutRaw = trim(strtolower((string)($p['statut'] ?? '')));
          $statutLabel = htmlspecialchars($p['statut'] ?? '');
          $statutClass = 'participant-badge';
          if (strpos($statutRaw, 'act') !== false) $statutClass .= ' active';
          else if (strpos($statutRaw, 'pend') !== false || strpos($statutRaw, 'att') !== false) $statutClass .= ' pending';
          else if (strpos($statutRaw, 'suppr') !== false || strpos($statutRaw, 'inact') !== false || strpos($statutRaw, 'ban') !== false) $statutClass .= ' removed';
        ?>
        <tr data-id="<?= $pid ?>">
          <td><?= $name ?></td>
          <td><?= $email ?></td>
          <td><?= $phone ?></td>
          <td><?= $metier ?></td>
          <td><span class="<?= $statutClass ?>"><?= $statutLabel ?></span></td>
          <td><?= htmlspecialchars($p['created_at'] ?? '') ?></td>
          <td>
            <div class="actions">
              <a class="btn btn-sm btn-edit p-edit" href="/techflow-mvc/public/?url=participants/edit&id=<?= urlencode($pid) ?>" onclick="event.preventDefault(); (function(){ var url='/techflow-mvc/public/?url=participants/edit&id='+encodeURIComponent(<?= $pid ?>); if(typeof loadIntoModal==='function'){ loadIntoModal(url, 'Modifier participant'); } else { window.location.href = url; } })();">Modifier</a>
              <a class="btn btn-sm btn-delete p-delete" href="#" onclick="event.preventDefault(); (function(){ try{ if(typeof loadIntoModal === 'function' && document.getElementById('remoteModal')){ loadIntoModal('/techflow-mvc/public/?url=participants/confirm_delete&id='+encodeURIComponent(<?= $pid ?>), 'Confirmer suppression'); return; } }catch(e){} try{ var host = window.location.hostname || ''; var skip = host==='localhost' || host==='127.0.0.1' || host==='::1'; if(!skip){ if(!confirm('Supprimer ce participant ?')) return; } }catch(e){} var f=document.createElement('form'); f.method='POST'; f.action='/techflow-mvc/public/?url=participants/delete'; var i=document.createElement('input'); i.type='hidden'; i.name='id'; i.value='<?= $pid ?>'; f.appendChild(i); document.body.appendChild(f); f.submit(); })();">Supprimer</a>
              <a class="btn btn-sm btn-pdf p-pdf" href="#" onclick="event.preventDefault(); downloadParticipantPdf(<?= $pid ?>);" aria-label="Télécharger PDF participant">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M6 2h7l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/><path d="M13 2v6h6" opacity="0.9"/></svg>
                PDF
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<!-- Event handlers provided inline via `onclick` attributes to avoid duplicate binding when injected into modal -->
<script>
  // Si ce fragment est injecté dans la modale AJAX, ajuster sa largeur et forcer le centrage
  (function(){
    function ensureCenteringAndWidth(){
      try{
        var card = document.getElementById('ajaxModalCard');
        if(card){
          card.style.maxWidth = '1200px';
          card.style.width = '94%';
          // ensure parent modal is centered
          var modal = document.getElementById('ajaxModal');
          if(modal){
            modal.style.display = 'flex';
            modal.style.alignItems = 'center';
            modal.style.justifyContent = 'center';
          }
        } else {
          // si la modale utilise un autre id (remoteModal), essayer de la trouver
          var remote = document.getElementById('remoteModal') || document.querySelector('.modal-dialog');
          if(remote){
            // if passed the dialog element, select the dialog container
            var dlg = remote.classList && remote.classList.contains('modal-dialog') ? remote : (document.getElementById('remoteModal') ? document.getElementById('remoteModal').querySelector('.modal-dialog') : null);
            if(dlg){ dlg.style.maxWidth = '1200px'; dlg.style.width = '94%'; dlg.classList.add('modal-dialog-centered'); dlg.style.display = 'flex'; dlg.style.alignItems = 'center'; }
          }
        }
      }catch(e){ /* ignore */ }
    }

    // run now
    ensureCenteringAndWidth();
    // also observe DOM for the ajax modal insertion (in case it's added later)
    try{
      var obs = new MutationObserver(function(){ ensureCenteringAndWidth(); });
      obs.observe(document.body, { childList:true, subtree:true });
      // disconnect after a short time to avoid infinite observation
      setTimeout(function(){ try{ obs.disconnect(); }catch(e){} }, 3000);
    }catch(e){}

    // re-apply when bootstrap remote modal is shown
    try{
      var rm = document.getElementById('remoteModal');
      if(rm){ rm.addEventListener('shown.bs.modal', ensureCenteringAndWidth); }
    }catch(e){}
    // Bind add participant button to open form in modal
    try{
      var addBtn = document.getElementById('addParticipantBtn');
      if(addBtn){
        addBtn.addEventListener('click', function(e){
          e.preventDefault();
          var href = addBtn.getAttribute('href');
          try{ if(typeof loadIntoModal === 'function' && document.getElementById('remoteModal')){ return loadIntoModal(href, 'Ajouter un participant'); } }catch(err){}
          // fallback: navigate
          window.location.href = href;
        });
      }
    }catch(e){}
  })();
</script>
<!-- jsPDF CDN + downloader for participant -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
  function downloadParticipantPdf(id){
    try{
      var row = document.querySelector('tr[data-id="'+id+'"]');
      if(!row){ alert('Participant introuvable'); return; }
      var cells = row.querySelectorAll('td');
      var name = (cells[0] && cells[0].textContent.trim()) || '';
      var email = (cells[1] && cells[1].textContent.trim()) || '';
      var phone = (cells[2] && cells[2].textContent.trim()) || '';
      var metier = (cells[3] && cells[3].textContent.trim()) || '';
      var statut = (cells[4] && cells[4].textContent.trim()) || '';
      var inscrit = (cells[5] && cells[5].textContent.trim()) || '';
      var { jsPDF } = window.jspdf;
      var doc = new jsPDF({ unit:'pt', format:'a4' });
      var left = 40, y = 60, lh = 18;
      doc.setFontSize(20); doc.text(name || 'Participant', left, y); y += 30;
      doc.setFontSize(12);
      doc.text('Email: ' + email, left, y); y += lh;
      doc.text('Téléphone: ' + phone, left, y); y += lh;
      doc.text('Métier: ' + metier, left, y); y += lh;
      doc.text('Statut: ' + statut, left, y); y += lh;
      doc.text('Inscrit le: ' + inscrit, left, y); y += lh + 6;
      var filename = 'participant-' + id + '.pdf';
      doc.save(filename);
    }catch(err){ console.error('downloadParticipantPdf', err); alert('Erreur génération PDF'); }
  }
</script>
