<?php
// Simple page to register a participant (client-side form + AJAX)
// Fetch events to allow registering participant directly to an event (optional)
$events = [];
try{
  require_once __DIR__ . '/../app/config/database.php';
  $pdo = new PDO('mysql:host='.DatabaseConfig::$host.';dbname='.DatabaseConfig::$dbname, DatabaseConfig::$username, DatabaseConfig::$password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query("SELECT id, title, event_date FROM events ORDER BY event_date ASC LIMIT 50");
  $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch(Exception $e){
  // ignore — page will work without events
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un participant</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        max-width: 900px;
        margin: 0 auto;
    }

    .form-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        margin-bottom: 30px;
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

    .msg {
        display: none;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 24px;
        font-weight: 500;
        font-size: 0.92rem;
    }

    .msg.success {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }

    .msg.error {
        background: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }

    .form-row {
        margin-bottom: 22px;
    }

    label {
        display: block;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="date"],
    select {
        width: 100%;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        color: #2d3748;
        font-size: 0.95rem;
        font-family: 'Inter', sans-serif;
        transition: all 0.2s ease;
        outline: none;
    }

    input::placeholder {
        color: #a0aec0;
    }

    input:hover,
    select:hover {
        border-color: #cbd5e0;
    }

    input:focus,
    select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%23718096' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        padding-right: 40px;
    }

    .btn-submit {
        width: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #ffffff;
        border: 0;
        padding: 14px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 10px;
    }

    .btn-submit:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-submit:active:not(:disabled) {
        transform: translateY(0);
    }

    /* List card styling to match your events page */
    .list-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }

    .list-card h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 25px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #f7fafc;
    }

    th {
        padding: 14px 16px;
        text-align: left;
        font-weight: 600;
        font-size: 0.85rem;
        color: #4a5568;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e2e8f0;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #f0f0f0;
        color: #2d3748;
        font-size: 0.92rem;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    .badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-actif {
        background: #d4edda;
        color: #155724;
    }

    .badge-inactif {
        background: #f8d7da;
        color: #721c24;
    }

    @media (max-width: 768px) {
        body {
            padding: 20px 15px;
        }

        .form-card {
            padding: 28px 22px;
        }

        .form-card h2 {
            font-size: 1.4rem;
        }

        .list-card {
            padding: 20px;
            overflow-x: auto;
        }

        table {
            min-width: 600px;
        }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="form-card">
      <h2>Ajouter un participant</h2>
      <p class="subtitle">Remplissez le formulaire ci-dessous pour créer un nouveau compte participant.</p>

      <div id="message" class="msg"></div>

      <form id="participantForm">
        <div class="form-row">
          <label for="nom">Nom *</label>
          <input type="text" id="nom" name="nom" required placeholder="Entrez le nom">
        </div>

        <div class="form-row">
          <label for="prenom">Prénom *</label>
          <input type="text" id="prenom" name="prenom" required placeholder="Entrez le prénom">
        </div>

        <div class="form-row">
          <label for="email">Email *</label>
          <input type="email" id="email" name="email" required placeholder="exemple@email.com">
        </div>

        <!-- 🔴 CHAMP "MÉTIER" À LA PLACE DU MOT DE PASSE -->
        <div class="form-row">
          <label for="metier">MÉTIER *</label>
          <select id="metier" name="metier" required>
            <option value="">-- Sélectionnez un métier --</option>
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
          <label for="tel">Téléphone</label>
          <input type="tel" id="tel" name="tel" placeholder="+216 XX XXX XXX">
        </div>

        <div class="form-row">
          <label for="date">Date d'inscription</label>
          <input type="date" id="date" name="date">
        </div>

        <div class="form-row">
          <label for="statut">Statut</label>
          <select id="statut" name="statut">
            <option value="actif">Actif</option>
            <option value="inactif">Inactif</option>
          </select>
        </div>

        <?php if(!empty($events)): ?>
        <div class="form-row">
          <label for="event_id">Inscrire à l'événement</label>
          <select id="event_id" name="event_id">
            <option value="">-- Aucun événement --</option>
            <?php foreach($events as $ev): ?>
              <option value="<?= (int)$ev['id'] ?>"><?= htmlspecialchars($ev['title']) ?><?= !empty($ev['event_date']) ? ' — '.date('d/m/Y', strtotime($ev['event_date'])) : '' ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <button type="submit" class="btn-submit">Créer le participant</button>
      </form>
    </div>
  </div>

  <script>
    const form = document.getElementById('participantForm');
    const msg = document.getElementById('message');

    function showMessage(text, type='success'){
      msg.textContent = text;
      msg.className = 'msg ' + (type === 'success' ? 'success' : 'error');
      msg.style.display = 'block';
      if(type === 'success') setTimeout(()=>{ msg.style.display='none' }, 4000);
    }

    form.addEventListener('submit', async (e)=>{
      e.preventDefault();
      msg.style.display = 'none';

      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;
      
      // Disable button during submission
      submitBtn.disabled = true;
      submitBtn.textContent = 'Envoi en cours...';

      const data = new FormData(form);
      
      // Validation côté client
      const nom = data.get('nom')?.trim();
      const prenom = data.get('prenom')?.trim();
      const email = data.get('email')?.trim();
      const metier = data.get('metier')?.trim();
      
      if(!nom || !prenom || !email || !metier){
        showMessage('✗ Veuillez remplir tous les champs requis (Nom, Prénom, Email, Métier)', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
        return;
      }

      // Log data for debugging
      console.log('Données envoyées:', {
        nom: nom,
        prenom: prenom,
        email: email,
        metier: metier,
        tel: data.get('tel'),
        date: data.get('date'),
        statut: data.get('statut'),
        event_id: data.get('event_id')
      });

      // Combine prénom + nom into 'name' (as expected by backend)
      try {
        const combinedName = ((prenom ? prenom + ' ' : '') + (nom ? nom : '')).trim();
        if (combinedName) data.set('name', combinedName);
      } catch (e) {
        console.warn('Could not set combined name:', e);
      }

      try{
        const res = await fetch('add_participant.php', {
          method: 'POST',
          body: data
        });
        
        const responseText = await res.text();
        console.log('Réponse brute du serveur:', responseText);
        
        if(!res.ok){
          throw new Error('Erreur serveur: ' + res.status);
        }
        
        let json;
        try {
          json = JSON.parse(responseText);
        } catch(e) {
          console.error('Erreur de parsing JSON:', e);
          showMessage('✗ Erreur: Réponse du serveur invalide', 'error');
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
          return;
        }
        
        if(json.success){
          showMessage('✓ Participant ajouté avec succès !', 'success');
          form.reset();
          // Notify parent window (e.g., if in iframe)
          try{
            if(window.parent && window.parent !== window){
              window.parent.postMessage(JSON.stringify({type:'participant_added'}), '*');
            }
          }catch(e){}
        } else {
          showMessage('✗ ' + (json.error || 'Erreur lors de l\'ajout'), 'error');
        }
      } catch(err){
        console.error('Erreur réseau:', err);
        showMessage('✗ Erreur réseau : ' + err.message, 'error');
      } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      }
    });
  </script>

</body>
</html>