<?php
require_once __DIR__ . '/../app/config/database.php';

// Fetch recent sponsors to display in the sidebar
try {
  $db = DatabaseConfig::getConnection();
  $stmt = $db->prepare('SELECT id, `name`, `type`, `value`, `start_date`, `end_date`, created_at FROM sponsors ORDER BY created_at DESC LIMIT 50');
  $stmt->execute();
  $sponsors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
  $sponsors = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter un Sponsor</title>
  <style>
    :root {
      --blue-950: #03104b;
      --blue-900: #0b1120;
      --blue-800: #111827;
      --blue-700: #1dafd8;
      --blue-500: #3b82f6;
      --white: #ffffff;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: radial-gradient(circle at top left, #1e293b 0, #16335c 55%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: var(--white);
      overflow-x: hidden;
      position: relative;
    }

    /* Header Styles */
    header {
      background: rgba(3, 16, 75, 0.85);
      backdrop-filter: blur(10px);
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      border-bottom: 1px solid rgba(59, 130, 246, 0.3);
      position: relative;
      z-index: 10;
    }

    .logo-container {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .logo {
      height: 50px;
      width: auto;
      filter: drop-shadow(0 0 8px rgba(59, 130, 246, 0.5));
    }

    .logo-text {
      font-size: 1.5rem;
      font-weight: 700;
      background: linear-gradient(135deg, #3b82f6, #1dafd8);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 2px 10px rgba(59, 130, 246, 0.3);
    }

    .nav-links {
      display: flex;
      gap: 1.5rem;
    }

    .nav-links a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
      padding: 0.5rem 0.8rem;
      border-radius: 0.5rem;
    }

    .nav-links a:hover {
      color: #3b82f6;
      background: rgba(59, 130, 246, 0.1);
    }

    /* Main Content Styles */
    main {
      flex: 1;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding: 40px 0;
      overflow-y: auto;
      position: relative;
    }

    /* Footer Styles */
    footer {
      background: rgba(3, 16, 75, 0.85);
      backdrop-filter: blur(10px);
      padding: 2rem;
      text-align: center;
      border-top: 1px solid rgba(59, 130, 246, 0.3);
      margin-top: auto;
      position: relative;
      z-index: 10;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .footer-logo {
      height: 40px;
      width: auto;
      filter: drop-shadow(0 0 5px rgba(59, 130, 246, 0.4));
    }

    .footer-links {
      display: flex;
      justify-content: center;
      gap: 2rem;
      flex-wrap: wrap;
    }

    .footer-links a {
      color: rgba(255, 255, 255, 0.7);
      text-decoration: none;
      transition: color 0.3s;
    }

    .footer-links a:hover {
      color: #3b82f6;
    }

    .copyright {
      color: rgba(255, 255, 255, 0.6);
      font-size: 0.9rem;
      margin-top: 1rem;
    }

    /* couche animée globale (halo qui tourne) */
    body::before {
      content: "";
      position: fixed;
      inset: -40%;
      background:
        radial-gradient(circle at 10% 20%, rgba(37, 176, 235, 0.6), transparent 55%),
        radial-gradient(circle at 90% 80%, rgba(59, 130, 246, 0.5), transparent 55%),
        radial-gradient(circle at 50% 120%, rgba(0, 157, 255, 0.9), transparent 60%);
      opacity: 0.4;
      filter: blur(12px);
      z-index: -2;
      animation: spinBg 40s linear infinite;
    }

    /* orbs floues animées */
    .bg-orbs {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: -1;
    }

    .orb {
      position: absolute;
      border-radius: 999px;
      filter: blur(50px);
      opacity: 0.23;
    }

    .orb-1 {
      width: 280px;
      height: 280px;
      background: #3b82f6;
      top: 5%;
      left: 10%;
      animation: orb1 22s ease-in-out infinite;
    }

    .orb-2 {
      width: 320px;
      height: 320px;
      background: #22d3ee;
      bottom: -5%;
      right: 5%;
      animation: orb2 26s ease-in-out infinite;
    }

    .orb-3 {
      width: 220px;
      height: 220px;
      background: #4f46e5;
      left: 45%;
      bottom: 15%;
      animation: orb3 18s ease-in-out infinite;
    }

    /* petit carré soft en arrière-plan (comme ta capture) */
    .bg-shape {
      position: fixed;
      width: 260px;
      height: 260px;
      border-radius: 2.5rem;
      border: 1px solid rgba(148, 163, 184, 0.4);
      left: 18%;
      bottom: 16%;
      opacity: 0.25;
      backdrop-filter: blur(10px);
      animation: floatSquare 14s ease-in-out infinite alternate;
      z-index: -1;
    }

    .card-wrapper {
      width: 100%;
      max-width: 1100px;
      padding: 1.5rem;
      display: flex;
      gap: 1.6rem;
      align-items: flex-start;
    }

    .card {
      background: #1c1143;
      border-radius: 1.6rem;
      box-shadow:
        0 26px 80px rgba(3, 130, 204, 0.9),
        0 0 0 1px rgb(4, 169, 219);
      border-top: 4px solid #2563eb;
      padding: 2.7rem 2.5rem 2.3rem;
      position: relative;
      overflow: hidden;
      animation: cardFloat 10s ease-in-out infinite alternate;
    }

    /* liseré animé autour de la card */
    .card::before {
      content: "";
      position: absolute;
      inset: -2px;
      border-radius: 1.7rem;
      background: conic-gradient(
        from 120deg,
        rgba(59,130,246,0.0),
        rgba(59,130,246,0.8),
        rgba(59,130,246,0.0),
        rgba(59,130,246,0.6),
        rgba(59,130,246,0.0)
      );
      opacity: 0.45;
      z-index: -1;
      animation: borderSpin 18s linear infinite;
    }

    @media (max-width: 640px) {
      .card-wrapper {
        padding: 1rem;
        flex-direction: column;
      }
      .card {
        padding: 2rem 1.6rem;
      }
      
      header {
        padding: 1rem;
        flex-direction: column;
        gap: 1rem;
      }
      
      .nav-links {
        gap: 1rem;
      }
      
      .footer-links {
        flex-direction: column;
        gap: 1rem;
      }
    }

    .card h1 {
      text-align: center;
      margin-bottom: 1.8rem;
      font-size: 1.9rem;
    }

    /* Sponsor list column */
    .sponsor-list {
      width: 360px;
      max-width: 40%;
      background: rgba(255,255,255,0.03);
      border-radius: 1rem;
      padding: 1rem;
      border: 1px solid rgba(255,255,255,0.04);
      box-shadow: 0 12px 30px rgba(2,6,23,0.6);
      overflow: auto;
      height: fit-content;
    }

    .sponsor-item {
      display: flex;
      gap: 0.8rem;
      padding: 0.8rem;
      align-items: center;
      border-radius: 0.8rem;
      transition: background 0.15s ease;
    }
    .sponsor-item:hover { background: rgba(255,255,255,0.02); }
    .sponsor-avatar { width:48px; height:48px; border-radius:8px; background:#111827; display:inline-block; }
    .sponsor-meta { font-size:0.95rem; }
    .sponsor-name { font-weight:700; }
    .sponsor-type { color: rgba(255,255,255,0.7); font-size:0.88rem; }

    form label {
      font-weight: 500;
      display: block;
      margin-top: 0.9rem;
      color: #e5e7eb;
      font-size: 0.95rem;
    }

    form input,
    form select {
      width: 100%;
      padding: 0.7rem 0.85rem;
      margin-top: 0.35rem;
      border-radius: 0.8rem;
      border: 1px solid rgba(148, 163, 184, 0.75);
      outline: none;
      font-size: 0.95rem;
      background: #1e293b;
      color: var(--white);
      transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, transform 0.1s ease;
    }

    form input::placeholder {
      color: rgba(148, 163, 184, 0.9);
    }

    form input:focus,
    form select:focus {
      border-color: var(--blue-500);
      box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.65);
      background: #020617;
      transform: translateY(-1px);
    }

    .disabledField {
      background: rgba(30, 64, 175, 0.18);
      cursor: not-allowed;
    }

    .error {
      color: #f97373;
      font-size: 0.8rem;
      margin-top: 0.25rem;
      min-height: 0.9rem;
    }

    #message {
      text-align: center;
      color: #22c55e;
      margin-top: 0.9rem;
      font-weight: 500;
      font-size: 0.95rem;
    }

    .submit-btn {
      width: 100%;
      margin-top: 1.8rem;
      padding: 0.9rem;
      background: linear-gradient(135deg, #4520ab, #1d7cf8);
      border: none;
      color: var(--white);
      border-radius: 999px;
      font-size: 1rem;
      cursor: pointer;
      font-weight: 600;
      letter-spacing: 0.01em;
      transition: background 0.25s ease, transform 0.12s ease, box-shadow 0.25s ease;
      box-shadow: 0 18px 40px rgba(37, 99, 235, 0.55);
    }

    .submit-btn:hover {
      background: linear-gradient(135deg, #60a5fa, #2563eb);
      transform: translateY(-2px);
      box-shadow: 0 22px 55px rgba(37, 99, 235, 0.75);
    }

    .submit-btn:active {
      transform: translateY(0);
      box-shadow: 0 12px 25px rgba(37, 99, 235, 0.7);
    }

    /* big success popup */
    .custom-alert {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.85);
      z-index: 50;
      align-items: center;
      justify-content: center;
    }

    .alert-content {
      background: #020617;
      padding: 2.4rem 2rem;
      border-radius: 1.5rem;
      text-align: center;
      border-top: 6px solid #22c55e;
      box-shadow: 0 24px 70px rgba(15, 23, 42, 1);
      max-width: 420px;
      width: 90%;
      animation: popIn 0.35s ease-out;
    }

    .alert-icon {
      font-size: 3rem;
      margin-bottom: 1rem;
      color: #22c55e;
    }

    .alert-title {
      font-size: 1.7rem;
      margin-bottom: 0.5rem;
      color: #bbf7d0;
    }

    .alert-message {
      font-size: 1.02rem;
      color: #e5e7eb;
      margin-bottom: 1.5rem;
    }

    .alert-button {
      background: #22c55e;
      color: #020617;
      border: none;
      padding: 0.85rem 2.4rem;
      border-radius: 999px;
      cursor: pointer;
      font-weight: 600;
      font-size: 0.98rem;
      transition: 0.25s;
      box-shadow: 0 16px 40px rgba(34, 197, 94, 0.4);
    }

    .alert-button:hover {
      background: #16a34a;
      transform: scale(1.03);
      box-shadow: 0 20px 50px rgba(34, 197, 94, 0.55);
    }

    @keyframes popIn {
      0% { transform: scale(0.7); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }

    @keyframes spinBg {
      0% { transform: rotate(0deg) scale(1); }
      100% { transform: rotate(360deg) scale(1.05); }
    }

    @keyframes orb1 {
      0%   { transform: translate(0, 0) scale(1); }
      50%  { transform: translate(70px, 40px) scale(1.15); }
      100% { transform: translate(0, 0) scale(1); }
    }

    @keyframes orb2 {
      0%   { transform: translate(0, 0) scale(1); }
      50%  { transform: translate(-60px, -40px) scale(1.2); }
      100% { transform: translate(0, 0) scale(1); }
    }

    @keyframes orb3 {
      0%   { transform: translate(0, 0) scale(1); }
      50%  { transform: translate(-40px, 40px) scale(1.1); }
      100% { transform: translate(0, 0) scale(1); }
    }

    @keyframes floatSquare {
      0%   { transform: translateY(0) scale(1); }
      50%  { transform: translateY(-18px) scale(1.03); }
      100% { transform: translateY(0) scale(1); }
    }

    @keyframes cardFloat {
      0%   { transform: translateY(0); }
      50%  { transform: translateY(-6px); }
      100% { transform: translateY(0); }
    }

    @keyframes borderSpin {
      0%   { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <!-- Header with Logo -->
  <header>
    <div class="logo-container">
      <!-- Replace with your actual logo path -->
      <img src="logosite.png" alt="Logo" class="logo">
      <div class="logo-text">SponsorManager</div>
    </div>
    <nav class="nav-links">
      <a href="home">Accueil</a>
    
    </nav>
  </header>

  <!-- orbs animés -->
  <div class="bg-orbs">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
  </div>

  <!-- carré flou -->
  <div class="bg-shape"></div>

  <!-- Main Content -->
  <main>
    <div class="card-wrapper">
      <div class="card">
        <h1>Ajouter un Sponsor</h1>

        <form id="sponsorForm" method="post" novalidate>
          <label>Nom Sponsor</label>
          <input type="text" id="nom" name="nom" placeholder="Nom du sponsor" required="">
          <p class="error" id="errNom"></p>

          <label>Email</label>
          <input type="email" id="email" name="email" placeholder="exemple@mail.com" required="">
          <p class="error" id="errEmail"></p>

          <label>Téléphone</label>
          <input type="tel" id="tel" name="tel" maxlength="8" placeholder="8 chiffres" required="">
          <p class="error" id="errTel"></p>

          <label>Type de Contribution</label>
          <select id="type" name="type">
            <option value="financière">Financière</option>
            <option value="matérielle">Matérielle</option>
            <option value="service">Service</option>
            <option value="mixte">Mixte (Financière + Service)</option>
          </select>

          <label>Montant / Valeur (TND)</label>
          <input type="number" id="valeur" name="valeur" min="0" placeholder="Montant en TND">
          <p class="error" id="errValeur"></p>

          <label>Date Début</label>
          <input type="date" id="dateDebut" name="dateDebut" required="">
          <p class="error" id="errDebut"></p>

          <label>Date Fin</label>
          <input type="date" id="dateFin" name="dateFin" required="">
          <p class="error" id="errFin"></p>

          <button type="submit" class="submit-btn">Enregistrer</button>
        </form>

        <p id="message"></p>
        </div>

        <aside class="sponsor-list" aria-label="Liste des sponsors">
          <h2 style="margin-bottom:0.6rem;font-size:1.05rem">Sponsors</h2>
          <?php if (!empty($sponsors)): ?>
            <?php foreach ($sponsors as $sp): ?>
              <div class="sponsor-item">
                <div class="sponsor-avatar"></div>
                <div class="sponsor-meta">
                  <div class="sponsor-name"><?php echo htmlspecialchars($sp['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
                  <div class="sponsor-type">Contribution: <?php echo htmlspecialchars($sp['type'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?><?php echo $sp['value'] !== null && $sp['value'] !== '' ? ' — ' . number_format((float)$sp['value'], 0, '.', ' ') . ' TND' : ''; ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div id="sponsorPlaceholder" style="margin-top:0.6rem;color:rgba(255,255,255,0.7);font-size:0.92rem">Les sponsors récents apparaîtront ici.</div>
          <?php endif; ?>
        </aside>
      </div>
    </main>
  </main>

  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div>
        <!-- Replace with your actual logo path -->
        <img src="logosite.png" alt="Logo" class="footer-logo">
      </div>
      <div class="footer-links">
        <a href="#">Accueil</a>
        <a href="#">À propos</a>
        <a href="#">Services</a>
        <a href="#">Sponsors</a>
        <a href="#">Contact</a>
      </div>
      <div class="copyright">
        © 2023 SponsorManager. Tous droits réservés.
      </div>
    </div>
  </footer>

  <!-- popup succès -->
  <div class="custom-alert" id="customAlert">
    <div class="alert-content">
      <div class="alert-icon">✔</div>
      <div class="alert-title">Succès !</div>
      <div class="alert-message">Sponsor ajouté avec succès.</div>
      <button class="alert-button" onclick="closeAlert()">Continuer</button>
    </div>
  </div>

  <script>
    const typeSelect = document.getElementById("type");
    const valeurInput = document.getElementById("valeur");
    const sponsorForm = document.getElementById("sponsorForm");
    const customAlert = document.getElementById("customAlert");

    function updateMontantField() {
      const type = typeSelect.value;
      if (type === "financière" || type === "mixte") {
        valeurInput.disabled = false;
        valeurInput.classList.remove("disabledField");
      } else {
        valeurInput.disabled = true;
        valeurInput.value = "";
        valeurInput.classList.add("disabledField");
      }
    }

    function showAlert() {
      customAlert.style.display = "flex";
    }

    function closeAlert() {
      customAlert.style.display = "none";
      clearForm();
    }

    function clearForm() {
      sponsorForm.reset();
      document.getElementById("errNom").innerText = "";
      document.getElementById("errEmail").innerText = "";
      document.getElementById("errTel").innerText = "";
      document.getElementById("errValeur").innerText = "";
      document.getElementById("errDebut").innerText = "";
      document.getElementById("errFin").innerText = "";
      document.getElementById("message").innerText = "";
      updateMontantField();
    }

    typeSelect.addEventListener("change", updateMontantField);
    updateMontantField();

    sponsorForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      // reset erreurs
      document.getElementById("errNom").innerText = "";
      document.getElementById("errEmail").innerText = "";
      document.getElementById("errTel").innerText = "";
      document.getElementById("errValeur").innerText = "";
      document.getElementById("errDebut").innerText = "";
      document.getElementById("errFin").innerText = "";
      document.getElementById("message").innerText = "";

      const formData = new FormData(sponsorForm);

      // send to server
      try {
        const res = await fetch('add_sponsor.php', {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
          // show validation errors if present
          if (data && data.errors) {
            Object.keys(data.errors).forEach(k => {
              const el = document.getElementById('err' + k.charAt(0).toUpperCase() + k.slice(1));
              if (el) el.innerText = data.errors[k];
            });
          } else if (data && data.message) {
            document.getElementById('message').innerText = data.message;
          } else {
            document.getElementById('message').innerText = 'Une erreur serveur est survenue.';
          }
          return;
        }

        // success
        showAlert();
        // optionally append to sponsor list
        try {
          const name = formData.get('nom');
          const type = formData.get('type');
          const valeur = formData.get('valeur');
          const item = document.createElement('div');
          item.className = 'sponsor-item';
          item.innerHTML = `<div class="sponsor-avatar"></div><div class="sponsor-meta"><div class="sponsor-name">${escapeHtml(name)}</div><div class="sponsor-type">Contribution: ${escapeHtml(type)}${valeur? ' — ' + Number(valeur).toLocaleString() + ' TND' : ''}</div></div>`;
          const list = document.querySelector('.sponsor-list');
          if (list) list.insertBefore(item, document.getElementById('sponsorPlaceholder'));
        } catch (e) {}

      } catch (err) {
        document.getElementById('message').innerText = 'Impossible de contacter le serveur.';
        console.error(err);
      }
    });

    function escapeHtml(str) {
      return String(str).replace(/[&<>"'`]/g, function (m) { return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;', '`':'&#96;'})[m]; });
    }

    customAlert.addEventListener("click", function (e) {
      if (e.target === customAlert) closeAlert();
    });

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && customAlert.style.display === "flex") {
        closeAlert();
      }
    });
  </script>
</body>
</html>