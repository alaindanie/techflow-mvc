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

// Edit participant helpers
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
  // If a remote bootstrap modal is available, prefer loading the server-side edit fragment into it
  try{
    if(typeof window.loadIntoModal === 'function' && document.getElementById('remoteModal')){
      return window.loadIntoModal('/techflow-mvc/public/?url=participants/edit&id='+encodeURIComponent(id), 'Modifier participant');
    }
  }catch(e){}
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
  try{
    if(typeof window.loadIntoModal === 'function' && document.getElementById('remoteModal')){
      return window.loadIntoModal('/techflow-mvc/public/?url=participants/confirm_delete&id='+encodeURIComponent(id), 'Confirmer suppression');
    }
  }catch(e){}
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
