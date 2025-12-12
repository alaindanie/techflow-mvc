<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - TechFlow</title>
  <link rel="stylesheet" href="/techflow-mvc/public/assets/css/style.css">
  <style>
    body { font-family: Arial, Helvetica, sans-serif; color: #e6eef8; background:#0b1220; }
    .container { max-width:1100px; margin:24px auto; }
    h1 { font-size:1.4rem; }
    .row { display:flex; gap:12px; }
    .card { background:#0f1724; padding:12px; border-radius:8px; flex:1 }
    a.btn { color:#cfe6ff; text-decoration:none; padding:6px 10px; background:#1e293b; border-radius:6px }
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard - TechFlow</title>
    <link rel="stylesheet" href="/techflow-mvc/public/assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg:#0b1220; --card:#0f1724; --muted:#9ca3af; --text:#e6eef8; }
        body { margin:0; font-family:Inter, system-ui, Arial; background:var(--bg); color:var(--text); }
        .main-wrapper{padding:18px; max-width:1200px; margin:0 auto}
        .card-soft{background:var(--card); border-radius:12px; padding:14px; border:1px solid rgba(148,163,184,0.08)}
        .sidebar-link{color:var(--muted); text-decoration:none; display:block; padding:8px 10px}
        .sidebar{width:220px; position:fixed; left:0; top:0; bottom:0; padding:20px}
        .content-wrap{margin-left:240px; padding:20px}
        .action-buttons button{margin-left:6px}
    </style>
</head>
<body>
<?php
// Connexion DB
require_once __DIR__ . '/../../config/database.php';
try {
        $pdo = DatabaseConfig::getConnection();
} catch (Exception $ex) {
        $pdo = null;
}

// Récupérer événements, participants et interventions (si possible)
$events = [];
$users = [];
$interventions = [];
if ($pdo) {
        try {
                $sql = "SELECT e.id, e.title, e.location, e.event_date, e.created_by, u.name AS creator_name,
                                             COALESCE(ep.cnt,0) AS participant_count
                                FROM events e
                                LEFT JOIN users u ON u.id = e.created_by
                                LEFT JOIN (SELECT p.event_id, COUNT(*) AS cnt FROM event_participants p GROUP BY p.event_id) ep ON ep.event_id = e.id
                                ORDER BY e.event_date DESC, e.id DESC";
                $stmt = $pdo->query($sql);
                $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $stmt = $pdo->query("SELECT id, name, email, phone, created_at FROM users ORDER BY created_at DESC LIMIT 200");
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $sql = "SELECT i.id, i.title, i.description, i.status, i.scheduled_date, i.created_at,
                                             p.title AS problem_title, u.name AS agent_name
                                FROM interventions i
                                LEFT JOIN problems p ON i.problem_id = p.id
                                LEFT JOIN users u ON i.agent_id = u.id
                                ORDER BY i.created_at DESC LIMIT 50";
                $stmt = $pdo->query($sql);
                $interventions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
                // ignore and let arrays empty
        }
}
?>

<div class="sidebar">
    <div style="font-weight:700; margin-bottom:12px">VOICECITOYEN – BACKOFFICE</div>
    <nav>
        <a href="#" class="sidebar-link" onclick="showDashboard(this); return false;">🏠 Dashboard global</a>
        <a href="#" class="sidebar-link" onclick="showEvenements(this); return false;">📅 Événements</a>
        <a href="#" class="sidebar-link" onclick="showInterventions(this); return false;">🔧 Interventions</a>
        <a href="#" class="sidebar-link">👤 Utilisateurs</a>
    </nav>
</div>

<div class="content-wrap">
    <header style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <div>
            <h2 id="pageTitle">Dashboard global</h2>
            <div id="pageSubtitle" style="color:var(--muted);font-size:0.95rem">Vue d'ensemble : Utilisateurs, Plaintes, Interventions, Événements</div>
        </div>
        <div style="text-align:right">
            <div style="font-weight:600">Equipe TechFlow</div>
            <div style="color:var(--muted)">Administrateur global</div>
        </div>
    </header>

    <main>
        <section style="display:flex;gap:14px;margin-bottom:16px">
            <div class="card-soft" style="flex:1;min-height:320px">
                <h5>Activité globale (7 derniers jours)</h5>
                <canvas id="globalChart" style="width:100%;height:260px"></canvas>
            </div>

            <div class="card-soft" style="width:360px">
                <h6>Répartition des plaintes par type</h6>
                <table class="table table-dark-custom" style="width:100%">
                    <thead><tr><th>Catégorie</th><th>Nombre</th><th>Module</th></tr></thead>
                    <tbody>
                        <tr><td>Propreté &amp; déchets</td><td>210</td><td><span class="status-pill status-blue">Intervention</span></td></tr>
                        <tr><td>Éclairage public</td><td>145</td><td><span class="status-pill status-blue">Intervention</span></td></tr>
                        <tr><td>Propositions citoyennes</td><td>96</td><td><span class="status-pill status-green">Communication</span></td></tr>
                        <tr><td>Événements participatifs</td><td>61</td><td><span class="status-pill status-yellow">Événements</span></td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Events + Participants + Interventions -->
        <section>
            <div class="card-soft">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                    <h5 id="sectionTitle">Gestion des Événements</h5>
                    <div>
                        <button class="btn btn-sm btn-outline-light" onclick="openTab('evenementsTab', this)">Événements</button>
                        <button class="btn btn-sm btn-outline-light" onclick="openTab('participantsTab', this)">Participants</button>
                        <button class="btn btn-sm btn-outline-light" onclick="openTab('interventionsTab', this)">Interventions</button>
                    </div>
                </div>

                <div id="evenementsTab" class="tab-content active">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                        <div style="font-weight:600">Liste des Événements</div>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-success" onclick="ajouterEvenement()">Ajouter</button>
                            <button class="btn btn-sm btn-secondary" onclick="window.open('/techflow-mvc/public/export_events.php','_blank')">Exporter CSV</button>
                            <button class="btn btn-sm btn-secondary" onclick="window.open('/techflow-mvc/public/export_events_pdf.php','_blank')">Exporter PDF</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-dark-custom">
                            <thead><tr><th>Nom</th><th>Date</th><th>Lieu</th><th>Participants</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php if (empty($events)): ?>
                                    <tr><td colspan="5" style="color:var(--muted)">Aucun événement en base.</td></tr>
                                <?php else:
                                    foreach ($events as $ev): ?>
                                        <tr data-event-id="<?= (int)$ev['id'] ?>">
                                            <td><?= htmlspecialchars($ev['title']) ?></td>
                                            <td><?= htmlspecialchars($ev['event_date'] ?? '—') ?></td>
                                            <td><?= htmlspecialchars($ev['location'] ?? '—') ?></td>
                                            <td><?= (int)($ev['participant_count'] ?? 0) ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" onclick="modifierEvenement(<?= (int)$ev['id'] ?>)">Modifier</button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="supprimerEvenement(<?= (int)$ev['id'] ?>)">Supprimer</button>
                                            </td>
                                        </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="participantsTab" class="tab-content" style="display:none;margin-top:12px">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                        <div style="font-weight:600">Liste des Participants</div>
                        <div class="action-buttons">
                            <button class="btn btn-sm btn-success" onclick="ajouterParticipant()">Ajouter</button>
                            <button class="btn btn-sm btn-secondary" onclick="window.open('/techflow-mvc/public/export_participants.php','_blank')">Exporter CSV</button>
                            <button class="btn btn-sm btn-secondary" onclick="window.open('/techflow-mvc/public/export_participants_pdf.php','_blank')">Exporter PDF</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-dark-custom">
                            <thead><tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Inscrit le</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php if (empty($users)): ?>
                                    <tr><td colspan="5" style="color:var(--muted)">Aucun participant en base.</td></tr>
                                <?php else:
                                    foreach ($users as $u): ?>
                                        <tr data-user-id="<?= (int)$u['id'] ?>">
                                            <td><?= htmlspecialchars($u['name']) ?></td>
                                            <td><?= htmlspecialchars($u['email']) ?></td>
                                            <td><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
                                            <td><?= htmlspecialchars($u['created_at'] ?? '—') ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" onclick="modifierParticipant(<?= (int)$u['id'] ?>)">Modifier</button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="supprimerParticipant(<?= (int)$u['id'] ?>)">Supprimer</button>
                                            </td>
                                        </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </section>
    </main>

</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Chart init (simple demo data)
    (function(){
        const ctx = document.getElementById('globalChart');
        if (!ctx) return;
        const data = {
            labels: ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'],
            datasets: [{ label:'Messages', data:[120,180,150,210,230,190,170], borderColor:'#60a5fa', backgroundColor:'rgba(96,165,250,0.12)', tension:0.4 },
                                 { label:'Interventions', data:[25,30,28,35,40,32,29], borderColor:'#4ade80', backgroundColor:'rgba(74,222,128,0.10)', tension:0.4 }]
        };
        new Chart(ctx, { type:'line', data: data, options:{ plugins:{ legend:{display:false} } } });
    })();

    // Navigation functions (receive clicked element)
    function showDashboard(el){
        document.getElementById('evenementsTab').style.display='block';
        document.getElementById('participantsTab').style.display='none';
        document.getElementById('pageTitle').textContent='Dashboard global';
        document.getElementById('pageSubtitle').textContent='Vue d\'ensemble : Utilisateurs, Plaintes, Interventions, Événements';
        document.querySelectorAll('.sidebar-link').forEach(l=>l.classList.remove('active')); if(el) el.classList.add('active');
    }
    function showEvenements(el){
        document.getElementById('evenementsTab').style.display='block';
        document.getElementById('participantsTab').style.display='none';
        document.getElementById('interventionsTab').style.display='none';
        document.getElementById('pageTitle').textContent='Gestion des Événements';
        document.getElementById('pageSubtitle').textContent='Création, modification et suivi des événements et participants';
        document.getElementById('sectionTitle').textContent='Gestion des Événements';
        document.querySelectorAll('.sidebar-link').forEach(l=>l.classList.remove('active')); if(el) el.classList.add('active');
    }
    function showInterventions(el){
        document.getElementById('evenementsTab').style.display='none';
        document.getElementById('participantsTab').style.display='none';
        document.getElementById('interventionsTab').style.display='block';
        document.getElementById('pageTitle').textContent='Gestion des Interventions';
        document.getElementById('pageSubtitle').textContent='Suivi et gestion des interventions sur les problèmes signalés';
        document.getElementById('sectionTitle').textContent='Gestion des Interventions';
        document.querySelectorAll('.sidebar-link').forEach(l=>l.classList.remove('active')); if(el) el.classList.add('active');
    }
    function openTab(tabName, el){
        document.getElementById('evenementsTab').style.display='none';
        document.getElementById('participantsTab').style.display='none';
        document.getElementById('interventionsTab').style.display='none';
        if(tabName==='evenementsTab'){
            document.getElementById('evenementsTab').style.display='block';
        } else if(tabName==='participantsTab'){
            document.getElementById('participantsTab').style.display='block';
        } else if(tabName==='interventionsTab'){
            document.getElementById('interventionsTab').style.display='block';
        }
        // mark active button if provided
        if(el && el.tagName){
            document.querySelectorAll('.tab-button').forEach(b=>b.classList.remove('active'));
            el.classList.add('active');
        }
    }

    // Event/participant actions (stubs)
    function ajouterEvenement(){ alert('Ajout événement — à implémenter'); }
    function modifierEvenement(id){ alert('Modifier événement '+id); }
    function supprimerEvenement(id){ if(confirm('Supprimer événement #'+id+' ?')) alert('Supprimé : '+id); }
    function ajouterParticipant(){ alert('Ajout participant — à implémenter'); }
    function modifierParticipant(id){ alert('Modifier participant '+id); }
    function supprimerParticipant(id){ if(confirm('Supprimer participant #'+id+' ?')) alert('Supprimé : '+id); }
</script>
</body>
</html>