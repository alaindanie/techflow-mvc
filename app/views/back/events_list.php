<?php

if (!isset($events)) {
  $events = [];
  try {
    require_once __DIR__ . '/../../Models/EventModel.php';
    $m = new EventModel();
    $events = $m->getAll();
  } catch (Exception $e) {
    $events = [];
  }
}
?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
  <h3 style="margin:0;color:#0f172a;font-size:1.05rem;font-weight:700">Liste des événements</h3>
  <a id="addEventBtn" href="/techflow-mvc/public/?url=events/form" class="btn-add-event" style="text-decoration:none"> 
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" style="vertical-align:middle;margin-right:8px;fill:#fff"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
    <span>Ajouter un événement</span>
    
  </a>
</div>

<div class="table-responsive">
  <table class="events-table table table-dark-custom table-striped align-middle mb-0">
    <thead>
      <tr><th>Nom</th><th>Date</th><th>Lieu</th><th>Participants</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (empty($events)): ?>
        <tr><td colspan="5" class="text-secondary">Aucun événement en base.</td></tr>
      <?php else: foreach ($events as $ev): ?>
        <tr data-id="<?= (int)($ev['id'] ?? 0) ?>">
          <td><?= htmlspecialchars($ev['title'] ?? '') ?></td>
          <td><?= htmlspecialchars($ev['event_date'] ?? '') ?></td>
          <td><?= htmlspecialchars($ev['location'] ?? '') ?></td>
          <td><?= (int)($ev['participant_count'] ?? 0) ?></td>
          <td class="actions" data-event-id="<?= (int)$ev['id'] ?>">
            <a class="btn-edit" href="/techflow-mvc/public/?url=events/edit&id=<?= (int)$ev['id'] ?>">Modifier</a>
            <a class="btn-delete" href="/techflow-mvc/public/?url=events/confirm_delete&id=<?= (int)$ev['id'] ?>">Supprimer</a>
            <a class="btn-pdf" href="#" data-event-id="<?= (int)$ev['id'] ?>" aria-label="Télécharger PDF de l'événement">
              <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M6 2h7l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/><path d="M13 2v6h6" opacity="0.9"/><path d="M8 13h8M8 17h8" stroke="#fff" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
              <span>PDF</span>
            </a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<style>
  /* Actions styling */
  .actions{display:flex;gap:8px;justify-content:flex-end}
  .actions a{display:inline-flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.92rem}
  .btn-edit{background:linear-gradient(90deg,#38bdf8,#60a5fa);color:#020617}
  .btn-delete{background:linear-gradient(90deg,#f87171,#fca5a5);color:#991b1b}

  /* PDF button for backoffice */
  .btn-pdf{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:8px;background:linear-gradient(90deg,#ef4444,#f97316);color:#fff;text-decoration:none;font-weight:700}
  .btn-pdf svg{width:16px;height:16px;flex:0 0 16px;fill:#fff}
  .btn-pdf:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(0,0,0,0.25)}

  /* Styles pour les formulaires chargés dans la modale backoffice */
  .modal .form-card { background:#0f172a;color:#e6eef8;border-radius:12px;padding:18px;box-shadow:0 20px 60px rgba(2,6,23,0.6); }
  .modal .form-card label{display:block;color:#cbd5e1;margin-bottom:6px;font-weight:600}
  .modal .form-card input,.modal .form-card textarea,.modal .form-card select{width:100%;padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);background:rgba(255,255,255,0.03);color:#e6eef8}
  .modal .form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:14px}
  .modal .btn-primary{background:linear-gradient(90deg,#365cf5,#22c55e);border:none;color:#fff}

  /* Add event button style */
  .btn-add-event{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:12px;background:linear-gradient(90deg,#0ea5e9,#2563eb);color:#fff;font-weight:700;box-shadow:0 10px 30px rgba(37,99,235,0.12)}
  .btn-add-event:hover{transform:translateY(-2px);box-shadow:0 16px 40px rgba(37,99,235,0.18)}

  /* Events table styling */
  .events-table{width:100%;border-collapse:collapse;font-size:0.95rem}
  .events-table thead th{background:linear-gradient(90deg,#f8fafc,#eef2ff);color:#0f172a;padding:12px 14px;text-align:left;border-bottom:2px solid rgba(15,23,42,0.06);font-weight:700}
  .events-table tbody td{background:#fff;color:#0f172a;padding:12px 14px;border-bottom:1px solid rgba(2,6,23,0.04);vertical-align:middle}
  .events-table tbody tr:hover td{background:linear-gradient(90deg,#fbfdff,#f1f5f9)}
  .events-table .text-secondary{color:#6b7280}
  @media (max-width:900px){ .events-table thead{display:none} .events-table tbody td{display:block;padding:10px} .events-table tbody tr{margin-bottom:14px;border-radius:10px;overflow:hidden;background:#fff} }
</style>

<script>
  // Modal loader: fetch remote HTML and inject into modal
  function createModal(){
    if(document.getElementById('ajaxModal')) return document.getElementById('ajaxModal');
    const modal = document.createElement('div');
    modal.id = 'ajaxModal';
    Object.assign(modal.style,{position:'fixed',top:0,left:0,width:'100vw',height:'100vh',background:'rgba(0,0,0,0.5)',display:'flex',alignItems:'center',justifyContent:'center',zIndex:99999});
    modal.innerHTML = '<div id="ajaxModalCard" style="background:#0f172a;color:#e2e8f0;border-radius:12px;max-width:1200px;width:94%;max-height:90vh;overflow:auto;padding:18px;position:relative;box-shadow:0 30px 60px rgba(2,6,23,0.6)"><button id="ajaxModalClose" style="position:absolute;right:12px;top:12px;border:0;background:transparent;font-size:20px;cursor:pointer;color:#94a3b8">&times;</button><div id="ajaxModalContent" style="margin:0 auto;max-width:880px;"></div></div>';
    document.body.appendChild(modal);
    modal.querySelector('#ajaxModalClose').addEventListener('click', closeModal);
    modal.addEventListener('click', function(e){ if(e.target===modal) closeModal(); });
    // ensure centered (in case styles are overridden)
    try{ ensureCentering(); }catch(e){}
    return modal;
  }

  function closeModal(){ const m = document.getElementById('ajaxModal'); if(m) m.remove(); }

  async function openModalWithUrl(url){
    try{
      const modal = createModal();
      const contentEl = modal.querySelector('#ajaxModalContent');
      contentEl.innerHTML = '<div style="padding:40px;text-align:center;color:#cbd5e1">Chargement…</div>';
      const res = await fetch(url, { headers: {'X-Requested-With':'XMLHttpRequest'} });
      const txt = await res.text();
      const parser = new DOMParser();
      const doc = parser.parseFromString(txt, 'text/html');
      const preferred = doc.querySelector('.form-card') || doc.querySelector('.card') || doc.body || doc;
      contentEl.innerHTML = preferred.innerHTML || txt;

      // Inject lightweight modal form styles so forms render correctly when head CSS isn't present
      (function(){
        const styleId = 'ajaxModalFormStyles';
        if(!document.getElementById(styleId)){
          const s = document.createElement('style'); s.id = styleId;
          s.textContent = `
            /* Modal form base */
            #ajaxModalCard { border-radius:12px; }
            #ajaxModalContent, #ajaxModalCard .form-card { color: #3776c9ff; }
            /* Center and compact form */
            #ajaxModalContent { margin: 0 auto; padding: 6px 2px; }
            #ajaxModalContent .form-table, #ajaxModalContent form { width:100%; max-width:560px; margin:0 auto; }
            #ajaxModalContent .form-row, #ajaxModalContent .form-table tr { display:block; margin-bottom:10px; }
            #ajaxModalContent label { color:#cbd5e1; display:block; margin-bottom:6px; font-weight:600; font-size:0.95rem }
            #ajaxModalContent input, #ajaxModalContent textarea, #ajaxModalContent select { width:100% !important; box-sizing:border-box; padding:8px 10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background:transparent; color:#e2e8f0; font-size:0.95rem }
            #ajaxModalContent input[type="datetime-local"], #ajaxModalContent input[type="date"] { padding:7px 10px; }
            #ajaxModalContent .field-error, #ajaxModalContent .form-error, #ajaxModalContent .error-msg { color:#fecaca; margin-top:6px; font-size:0.9rem }
            #ajaxModalContent .actions { display:flex; justify-content:flex-end; gap:8px; margin-top:12px }
            #ajaxModalContent button { cursor:pointer; border-radius:8px; padding:8px 12px }
            /* buttons matching backoffice style inside modal */
            #ajaxModalContent .btn-primary{ background: linear-gradient(90deg,#365cf5,#22c55e); color:#fff; border:none; padding:8px 12px; border-radius:8px }
            #ajaxModalContent .btn{ background: linear-gradient(90deg,#0ea5e9,#2563eb); color:#fff; border:none; padding:8px 12px; border-radius:8px }
            #ajaxModalContent .btn.secondary{ background: transparent; color:#e6eef8; border:1px solid rgba(255,255,255,0.06) }
            /* Small, centered header */
            #ajaxModalContent h2, #ajaxModalContent h3, #ajaxModalContent h5 { margin:0 0 10px; text-align:left }
          `;
          document.head.appendChild(s);
        }
      })();

      // re-execute inline scripts
      Array.from(doc.querySelectorAll('script')).forEach(s=>{
        const ns = document.createElement('script');
        if(s.src){ ns.src = s.src; ns.async = false; }
        ns.textContent = s.textContent;
        contentEl.appendChild(ns);
      });

      // handle forms inside modal (expect JSON responses)
      contentEl.querySelectorAll('form').forEach(f=>{
        // skip forms that already bind their own AJAX handler (forms loaded with their own scripts)
        try{ if(f.dataset && f.dataset.ajaxHandled === '1') return; }catch(e){}
        f.addEventListener('submit', async function(ev){
          ev.preventDefault();
          const btn = f.querySelector('button[type=submit]'); if(btn) btn.disabled = true;
          const fd = new FormData(f);
          const action = f.getAttribute('action') || url;
          try{
            const r = await fetch(action, { method: f.getAttribute('method') || 'POST', body: fd, headers: {'X-Requested-With':'XMLHttpRequest'} });
            const j = await r.json().catch(()=>null);
            if(r.ok && j && j.success){
              // Special handling for created/updated events: show success message inside modal for creates
              var isEventCreate = (action && action.indexOf('events/create')!==-1) || (action && action.indexOf('?url=events/create')!==-1) || !!j.created;
              if(isEventCreate){
                // show a styled success card inside modal instead of redirecting
                contentEl.innerHTML = ''+
                  '<div class="form-card" style="padding:20px;background:#052047;color:#e6f3ff;border-radius:12px;text-align:center">'+
                    '<h3 style="margin-bottom:8px;color:#dff6ff">Événement créé avec succès</h3>'+
                    '<p style="color:#e6eef8;margin-bottom:14px">L\'événement a été enregistré.</p>'+
                    '<div class="form-actions" style="display:flex;gap:8px;justify-content:center">'+
                      '<button id="closeSuccess" class="btn-primary" style="padding:8px 14px;border-radius:8px;border:none;cursor:pointer">Fermer</button>'+
                      '<button id="addAnother" class="btn" style="padding:8px 14px;border-radius:8px;">Ajouter un autre</button>'+
                      '<button id="refreshList" class="btn secondary" style="padding:8px 14px;border-radius:8px;">Rafraîchir la liste</button>'+
                    '</div>'+
                  '</div>';
                // wire buttons
                setTimeout(function(){
                  var closeBtn = contentEl.querySelector('#closeSuccess'); if(closeBtn) closeBtn.addEventListener('click', function(){ closeModal(); });
                  var addBtn = contentEl.querySelector('#addAnother'); if(addBtn) addBtn.addEventListener('click', function(){ openModalWithUrl(action); });
                  var refBtn = contentEl.querySelector('#refreshList'); if(refBtn) refBtn.addEventListener('click', function(){ try{ window.location.reload(); }catch(e){} });
                }, 30);
                return;
              }
              // if event deleted/updated, try to update DOM via id
              if(j.id){
                const row = document.querySelector('tr[data-id="'+j.id+'"]');
                if(row && j.updated){
                  if(j.updated.title) row.querySelectorAll('td')[0].textContent = j.updated.title;
                  if(j.updated.location) row.querySelectorAll('td')[1].textContent = j.updated.location;
                  if(j.updated.event_date) row.querySelectorAll('td')[2].textContent = j.updated.event_date;
                }
                if(j.deleted){ const row2 = document.querySelector('tr[data-id="'+j.id+'"]'); if(row2) row2.remove(); }
              }
              closeModal();
            } else {
              // show per-field errors when available, otherwise display top-level error
              if(j && j.errors){
                // clear previous field errors
                Array.from(f.querySelectorAll('.field-error')).forEach(n=>n.remove());
                Array.from(f.querySelectorAll('.input-error')).forEach(i=>i.classList.remove('input-error'));
                Object.keys(j.errors).forEach(k=>{
                  const input = f.querySelector('[name="'+k+'"]');
                  const msg = j.errors[k];
                  if(input){
                    input.classList.add('input-error');
                    let el = input.parentElement.querySelector('.field-error');
                    if(!el){ el = document.createElement('div'); el.className = 'field-error'; input.insertAdjacentElement('afterend', el); }
                    el.textContent = msg;
                  }
                });
              } else {
                const err = j && j.errors ? (Array.isArray(j.errors)? j.errors.join('\n') : JSON.stringify(j.errors)) : 'Erreur lors de l\'envoi';
                let top = f.querySelector('.form-error'); if(!top){ top = document.createElement('div'); top.className='form-error'; top.style.color='#fecaca'; top.style.marginBottom='10px'; f.insertAdjacentElement('afterbegin', top); }
                top.textContent = err;
              }
            }
          }catch(er){ alert('Erreur réseau: '+(er.message||er)); }
          finally{ if(btn) btn.disabled = false; }
        });
      });

    }catch(err){ closeModal(); alert('Impossible de charger : '+(err.message||err)); }
  }

  // Intercept clicks on Modifier / Supprimer to open modal via AJAX
  document.addEventListener('click', function(e){
    const a = e.target.closest && e.target.closest('a.btn-edit, a.btn-delete');
    if(!a) return;
    const href = a.getAttribute('href') || a.dataset.href;
    if(!href) return;
    e.preventDefault();
    // If the global bootstrap remote modal loader exists, prefer it to avoid creating a second modal
    try{
      if(typeof window.loadIntoModal === 'function' && document.getElementById('remoteModal')){
        return window.loadIntoModal(href, a.textContent.trim() || 'Détails');
      }
    }catch(e){}
    openModalWithUrl(href);
  });

  // Add button: open create-event form in modal
  (function(){
    const btn = document.getElementById('addEventBtn');
    if(!btn) return;
    btn.addEventListener('click', function(e){
      e.preventDefault();
      const href = btn.getAttribute('href');
      try{
        if(typeof window.loadIntoModal === 'function' && document.getElementById('remoteModal')){
          return window.loadIntoModal(href, 'Créer un événement');
        }
      }catch(e){}
      openModalWithUrl(href);
    });
  })();

  // Ensure modal centering helper: aligns AJAX modal and Bootstrap remote modal
  function ensureCentering(){
    try{
      var ajax = document.getElementById('ajaxModal');
      if(ajax){ ajax.style.display = 'flex'; ajax.style.alignItems = 'center'; ajax.style.justifyContent = 'center'; var card = ajax.querySelector('#ajaxModalCard'); if(card){ card.style.margin = 'auto'; card.style.top = 'auto'; card.style.transform = 'none'; }}
    }catch(e){}
    try{
      var remote = document.getElementById('remoteModal');
      if(remote){ var dlg = remote.querySelector('.modal-dialog'); if(dlg){ dlg.classList.add('modal-dialog-centered'); dlg.style.display = 'flex'; dlg.style.alignItems = 'center'; }}
    }catch(e){}
  }

  // call on DOM ready and when bootstrap remote modal shows
  document.addEventListener('DOMContentLoaded', ensureCentering);
  try{ var remoteModalEl = document.getElementById('remoteModal'); if(remoteModalEl){ remoteModalEl.addEventListener('shown.bs.modal', ensureCentering); } }catch(e){}

  // Note: server-rendered forms loaded into the modal should return JSON {success:true, id:..., updated:{...}} when appropriate.
</script>

<!-- jsPDF for client-side PDF downloads -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
  (function(){
    function downloadEventPdfFromRow(row){
      try{
        var id = row.getAttribute('data-id') || row.getAttribute('data-event-id');
        var cells = row.querySelectorAll('td');
        var title = (cells[0] && cells[0].textContent.trim()) || '';
        var date = (cells[1] && cells[1].textContent.trim()) || '';
        var location = (cells[2] && cells[2].textContent.trim()) || '';
        var participants = (cells[3] && cells[3].textContent.trim()) || '';
        var { jsPDF } = window.jspdf;
        var doc = new jsPDF({ unit: 'pt', format: 'a4' });
        var left = 40, y = 60, lh = 18;
        doc.setFontSize(18); doc.text(title || 'Événement', left, y); y += 28;
        doc.setFontSize(12);
        doc.text('Date: ' + (date || '—'), left, y); y += lh;
        doc.text('Lieu: ' + (location || '—'), left, y); y += lh;
        doc.text('Participants: ' + (participants || '0'), left, y); y += (lh + 6);
        var filename = 'event-' + (id || 'unknown') + '.pdf';
        doc.save(filename);
      }catch(err){ console.error('downloadEventPdfFromRow', err); alert('Erreur lors de la génération du PDF'); }
    }

    document.addEventListener('click', function(e){
      var btn = e.target.closest && e.target.closest('a.btn-pdf');
      if(!btn) return;
      e.preventDefault();
      var id = btn.getAttribute('data-event-id');
      var row = document.querySelector('tr[data-id="'+id+'"]') || document.querySelector('tr[data-event-id="'+id+'"]');
      if(row) downloadEventPdfFromRow(row);
    }, false);
  })();
</script>
