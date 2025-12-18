<?php
// The controller should provide `$events` (fallback empty)
if (!isset($events)) $events = [];
// Session-backed form errors / old values (controller stores these on non-AJAX validation failures)
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
$form_errors = $_SESSION['form_errors'] ?? [];
$form_old = $_SESSION['form_old'] ?? [];
$form_success = $_SESSION['form_success'] ?? null;
// Clear one-time session values
unset($_SESSION['form_errors'], $_SESSION['form_old'], $_SESSION['form_success']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter un participant</title>
<a href="index.php" class="search-btn">Accueil</a>

<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ================= RESET ================= */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* ================= BASE ================= */
body {
  font-family: 'Inter', -apple-system, system-ui, sans-serif;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
  background-attachment: fixed;
  min-height: 100vh;
  padding: 60px 20px;
  color: #0f172a;
  position: relative;
  overflow-x: hidden;
}

body::before {
  content: '';
  position: fixed;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
  animation: rotate 30s linear infinite;
  pointer-events: none;
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.container {
  max-width: 900px;
  margin: auto;
  position: relative;
  z-index: 1;
}

/* ================= PAGE HEADER ================= */
.page-header {
  text-align: center;
  margin-bottom: 40px;
  animation: fadeInDown 0.8s ease;
}

.page-header h1 {
  font-size: 2.5rem;
  font-weight: 700;
  color: white;
  text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
  margin-bottom: 8px;
}

.page-header p {
  color: rgba(255, 255, 255, 0.9);
  font-size: 1.1rem;
}

/* ================= CARD ================= */
.card {
  background: rgba(255, 255, 255, 0.98);
  backdrop-filter: blur(20px);
  border-radius: 24px;
  padding: 40px;
  margin-bottom: 30px;
  box-shadow: 
    0 25px 50px rgba(0, 0, 0, 0.2),
    0 10px 30px rgba(102, 126, 234, 0.15),
    0 0 0 1px rgba(255, 255, 255, 0.5) inset;
  border: 1px solid rgba(255, 255, 255, 0.3);
  animation: fadeInUp 0.8s ease;
  animation-delay: 0.2s;
  animation-fill-mode: backwards;
}

@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.card-header {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 32px;
  padding-bottom: 24px;
  border-bottom: 2px solid #e5e7eb;
}

.card-icon {
  width: 56px;
  height: 56px;
  background: linear-gradient(135deg, #667eea, #764ba2);
  border-radius: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.8rem;
  box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

.card-info {
  flex: 1;
}

.card-title {
  font-size: 1.75rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 4px;
}

.card-subtitle {
  font-size: 0.95rem;
  color: #64748b;
}

/* ================= FORM ================= */
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  margin-bottom: 24px;
}

.form-row {
  margin-bottom: 24px;
}

.form-row.full-width {
  grid-column: 1 / -1;
}

label {
  display: block;
  font-weight: 600;
  margin-bottom: 10px;
  font-size: 0.9rem;
  color: #334155;
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

label .required {
  color: #ef4444;
  margin-left: 4px;
}

input,
select {
  width: 100%;
  padding: 14px 18px;
  border-radius: 12px;
  border: 2px solid #e5e7eb;
  font-size: 0.95rem;
  font-family: inherit;
  transition: all 0.3s ease;
  background: white;
  color: #1e293b;
}

input:hover,
select:hover {
  border-color: #cbd5e1;
}

input:focus,
select:focus {
  border-color: #667eea;
  box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
  outline: none;
  background: #fafbff;
}

input::placeholder {
  color: #94a3b8;
}

select {
  cursor: pointer;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%2364748b' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 18px center;
  padding-right: 50px;
}

/* ================= BUTTON ================= */
.btn-submit {
  width: 100%;
  padding: 16px;
  border-radius: 12px;
  border: none;
  font-weight: 700;
  font-size: 1.05rem;
  cursor: pointer;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  box-shadow: 0 8px 20px rgba(102, 126, 234, 0.35);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  margin-top: 16px;
}

.btn-submit:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 30px rgba(102, 126, 234, 0.45);
}

.btn-submit:active {
  transform: translateY(-1px);
}

/* ================= MESSAGE ================= */
.message {
  padding: 16px 20px;
  border-radius: 12px;
  margin-bottom: 24px;
  font-weight: 500;
  display: none;
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.message.success {
  background: linear-gradient(135deg, #d1fae5, #a7f3d0);
  color: #065f46;
  border: 1px solid #34d399;
}

.message.error {
  background: linear-gradient(135deg, #fee2e2, #fecaca);
  color: #991b1b;
  border: 1px solid #f87171;
}

/* ================= INFO BOXES ================= */
  .info-boxes {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  margin-top: 32px;
}

.info-box {
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.08));
  border: 1px solid rgba(102, 126, 234, 0.2);
  border-radius: 12px;
  padding: 16px;
  text-align: center;
}

.info-box-icon {
  font-size: 1.5rem;
  margin-bottom: 8px;
}

.info-box-label {
  font-size: 0.8rem;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  font-weight: 600;
}

.info-box-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: #667eea;
  margin-top: 4px;
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
  body {
    padding: 30px 15px;
  }

  .page-header h1 {
    font-size: 2rem;
  }

  .card {
    padding: 28px 20px;
  }

  .card-header {
    flex-direction: column;
    text-align: center;
  }

  .card-title {
    font-size: 1.4rem;
  }

  .form-grid {
    grid-template-columns: 1fr;
    gap: 20px;
  }

  .info-boxes {
    grid-template-columns: 1fr;
    gap: 12px;
  }
}
}

/* ================= MODAL-SCOPED ADJUSTMENTS ================ */
/* These rules improve appearance when this view is injected into the backoffice modal */
#ajaxModalContent .card, #remoteModal .modal-inner-card .card {
  max-width: 880px;
  margin: 0 auto;
  padding: 22px;
  border-radius: 12px;
  box-shadow: 0 12px 30px rgba(2,6,23,0.06);
  border: 1px solid rgba(2,6,23,0.04);
  background: #ffffff;
}
#ajaxModalContent .card-header, #remoteModal .modal-inner-card .card-header { padding-bottom:12px; border-bottom:1px solid #eef2f7 }
#ajaxModalContent .btn-submit, #remoteModal .modal-inner-card .btn-submit { background: linear-gradient(90deg,#06b6d4,#2563eb); color:#fff; box-shadow:0 10px 30px rgba(6,182,212,0.08) }
#ajaxModalContent .field-error, #remoteModal .modal-inner-card .field-error { color:#b91c1c; margin-top:8px }
#ajaxModalContent .input-error, #remoteModal .modal-inner-card .input-error { border-color:#e53e3e !important; box-shadow:0 6px 18px rgba(229,62,62,0.06) !important }
#ajaxModalContent .form-grid { gap: 16px }

</style>
</head>

<body>

<div class="container">

  <!-- Page Header -->
  <div class="page-header">
    <h1>👥 Nouveau Participant</h1>
    <p>Ajoutez un nouveau participant à votre système</p>
  </div>

  <!-- Form Card -->
  <div class="card">
    <div class="card-header">
      <div class="card-icon">✨</div>
      <div class="card-info">
        <div class="card-title">Informations du participant</div>
        <div class="card-subtitle">Tous les champs marqués d'un * sont obligatoires</div>
      </div>
    </div>

    <!-- Message -->
    <div id="message" class="message"></div>

    <!-- Form -->
    <form id="participantForm" method="POST" action="?url=participants/store" novalidate>
      <div class="form-grid">
        <div class="form-row">
          <label>Nom <span class="required">*</span></label>
          <input type="text" name="nom" placeholder="Ex: Dupont" required>
        </div>

        <div class="form-row">
          <label>Prénom <span class="required">*</span></label>
          <input type="text" name="prenom" placeholder="Ex: Jean" required>
        </div>

        <div class="form-row">
          <label>Email <span class="required">*</span></label>
          <input type="email" name="email" placeholder="exemple@email.com" required>
        </div>

        <div class="form-row">
          <label>Téléphone</label>
          <input type="tel" name="tel" placeholder="+216 XX XXX XXX">
        </div>

        <div class="form-row">
          <label>Métier <span class="required">*</span></label>
          <select name="metier" required>
            <option value="">-- Sélectionnez --</option>
            <option value="Etudiant">Étudiant</option>
            <option value="Professeur">Professeur</option>
            <option value="Ingenieur">Ingénieur</option>
            <option value="Medecin">Médecin</option>
            <option value="Journaliste">Journaliste</option>
            <option value="Entrepreneur">Entrepreneur</option>
            <option value="Autre">Autre</option>
          </select>
        </div>

        <div class="form-row">
          <label>Statut</label>
          <select name="statut">
            <option value="actif">Actif</option>
            <option value="inactif">Inactif</option>
          </select>
        </div>

        <div class="form-row full-width">
          <label>Date d'inscription</label>
          <input type="date" name="date">
        </div>
      </div>

      <button type="submit" class="btn-submit">
        ✓ Créer le participant
      </button>

<script>
(function(){
  const form = document.getElementById('participantForm');
  const msg = document.getElementById('message');
  if(!form) return;

  function clearFieldErrors(){
    Array.from(form.querySelectorAll('.field-error')).forEach(n=>n.remove());
    Array.from(form.querySelectorAll('.input-error')).forEach(i=>i.classList.remove('input-error'));
  }

  form.addEventListener('submit', async function(e){
    e.preventDefault();
    clearFieldErrors();
    if(msg){ msg.style.display='none'; msg.textContent=''; }
    const btn = form.querySelector('button[type="submit"]'); if(btn) btn.disabled = true;
    try{
      const fd = new FormData(form);
      const res = await fetch(form.getAttribute('action'), { method: 'POST', body: fd, headers: {'X-Requested-With':'XMLHttpRequest','Accept':'application/json'} });
      const json = await res.json().catch(()=>null);
      if(res.ok && json && json.success){
        // If loaded inside a parent modal, notify parent to refresh and close modal
        try{
          if(window.parent && window.parent !== window){
            window.parent.postMessage(JSON.stringify({ type: 'participant_added', id: json.id || null }), '*');
            return;
          }
        }catch(e){}
        // show success message then reset
        if(msg){ msg.className='message success'; msg.style.display='block'; msg.textContent='Participant créé.'; }
        form.reset();
        setTimeout(()=>{ if(msg) msg.style.display='none'; }, 2200);
        return;
      }

      if(json && json.errors){
        if(msg){ msg.className='message error'; msg.style.display='block'; msg.textContent='Veuillez corriger les erreurs.'; }
        Object.keys(json.errors).forEach(k=>{
          const input = form.querySelector('[name="'+k+'"]');
          if(input){ input.classList.add('input-error'); let el = input.parentElement.querySelector('.field-error'); if(!el){ el = document.createElement('div'); el.className='field-error'; input.insertAdjacentElement('afterend', el); } el.textContent = json.errors[k]; }
        });
        return;
      }

      // fallback: show generic error
      if(msg){ msg.className='message error'; msg.style.display='block'; msg.textContent = (json && json.error) ? json.error : 'Erreur lors de l\'envoi'; }
    }catch(err){ if(msg){ msg.className='message error'; msg.style.display='block'; msg.textContent = 'Erreur réseau: '+(err.message||err); } }
    finally{ if(btn) btn.disabled = false; }
  });

  // focus first input when loaded (and if any input-error exists focus it)
  document.addEventListener('DOMContentLoaded', function(){
    try{ const firstErr = form.querySelector('.input-error'); if(firstErr){ firstErr.focus(); return; } const first = form.querySelector('input,select,textarea'); if(first) first.focus(); }catch(e){}
  });
})();
</script>

</body>
</html>