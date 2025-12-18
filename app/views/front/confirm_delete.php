<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
?>
<div style="padding:18px;max-width:420px;margin:0 auto;color:#cbd5e1;font-family:Inter,system-ui,Arial,sans-serif;">
  <h3 style="margin-top:0;color:#fecaca">Confirmer la suppression</h3>
  <p>Voulez-vous vraiment supprimer l'événement <strong>#<?= $id ?: '—' ?></strong> ?</p>
  <form id="confirmDeleteForm" method="post" action="?url=events/delete">
    <input type="hidden" name="id" value="<?= $id ?>" />
    <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px">
      <button type="button" id="cancelBtn" style="background:transparent;border:1px solid rgba(255,255,255,0.06);color:#94a3b8;padding:8px 12px;border-radius:8px">Annuler</button>
      <button type="submit" style="background:linear-gradient(90deg,#f87171,#fb7185);border:none;color:white;padding:8px 12px;border-radius:8px">Supprimer</button>
    </div>
  </form>

  <script>
    (function(){
      const f = document.getElementById('confirmDeleteForm');
      const cancel = document.getElementById('cancelBtn');
      if(cancel) cancel.addEventListener('click', function(){
        // if inside modal, ask parent to close; otherwise try to hide bootstrap remote modal, then go back
        try{ if(window.parent && window.parent !== window) { window.parent.postMessage(JSON.stringify({type:'modal-close'}), '*'); return; } }catch(e){}
        try{ var modalEl = document.getElementById('remoteModal'); if(modalEl){ var bs = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl); bs.hide(); return; } }catch(er){}
        if(window.history && window.history.length>1) window.history.back();
      });

      f.addEventListener('submit', async function(e){
        e.preventDefault();
        const btn = f.querySelector('button[type=submit]'); if(btn) btn.disabled = true;
        const fd = new FormData(f);
        try{
          const res = await fetch(f.getAttribute('action'), { method: f.getAttribute('method') || 'POST', body: fd, headers: {'X-Requested-With':'XMLHttpRequest','Accept':'application/json'} });
          const json = await res.json().catch(()=>null);
          if(res.ok && json && json.success){
            // notify parent (modal loader listens for message)
            try{ if(window.parent && window.parent !== window){ window.parent.postMessage(JSON.stringify({type:'event_deleted', id: json.id || <?= $id ?>}), '*'); return; } }catch(e){}
            // If in same window and remoteModal exists, hide it and reload without redirecting
            try{ var modalEl = document.getElementById('remoteModal'); if(modalEl){ var bs = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl); bs.hide(); window.location.reload(); return; } }catch(err){}
            // fallback: redirect
            window.location.href = '?url=events';
          } else {
            const err = json && json.error ? json.error : 'Erreur lors de la suppression';
            alert(err);
          }
        }catch(err){ alert('Erreur réseau: '+(err.message||err)); }
        finally{ if(btn) btn.disabled = false; }
      });
    })();
  </script>
</div>
