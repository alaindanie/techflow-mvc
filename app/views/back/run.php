<?php
// Simple admin migration runner view
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Exécuter les migrations</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>body{font-family:Inter,system-ui,Arial,sans-serif;background:#f7fafc;padding:28px} .card{background:#fff;border-radius:12px;padding:18px;max-width:900px;margin:0 auto;box-shadow:0 6px 20px rgba(15,23,42,0.06)} button{background:#2563eb;color:#fff;padding:10px 14px;border:0;border-radius:8px;cursor:pointer} pre{background:#0f172a;color:#fff;padding:12px;border-radius:8px;overflow:auto}</style>
</head>
<body>
  <div class="card">
    <h2>Runner des migrations</h2>
    <?php if(empty($isAdmin)): ?>
      <div style="color:#821313;background:#fff4f4;padding:10px;border-radius:8px;margin-bottom:12px">Accès refusé — vous devez être administrateur.</div>
    <?php else: ?>
      <p>Les fichiers SQL présents dans le dossier <strong>migrations/</strong> seront exécutés dans l'ordre alphabétique.</p>
      <div style="margin-bottom:12px"><button id="runBtn">Exécuter les migrations</button></div>
      <div id="out"></div>
    <?php endif; ?>
  </div>

  <script>
    document.getElementById('runBtn')?.addEventListener('click', async function(){
      if(!confirm('Exécuter toutes les migrations SQL ? Assurez-vous d\'avoir une sauvegarde.')) return;
      const out = document.getElementById('out');
      out.innerHTML = '<pre>Exécution...</pre>';
      try{
        const res = await fetch('?url=migrations/execute', { method: 'POST', headers: {'X-Requested-With':'XMLHttpRequest'} });
        const json = await res.json();
        let html = '<h3>Résultats</h3><pre>' + JSON.stringify(json, null, 2) + '</pre>';
        out.innerHTML = html;
      }catch(e){ out.innerHTML = '<pre>Erreur réseau: '+e.message+'</pre>'; }
    });
  </script>
</body>
</html>