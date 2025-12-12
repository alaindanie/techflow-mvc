<?php
// Partial: participants_table.php
// shows users with registration count and optional list of events they are registered to

$candidates = [
    __DIR__ . '/../../config/database.php',
    __DIR__ . '/../../../app/config/database.php',
    __DIR__ . '/../../config/Database.php'
];
$dbIncluded = false;
foreach($candidates as $c){ if(file_exists($c)){ require_once $c; $dbIncluded = true; break; } }

$participants = [];
if(!$dbIncluded){
    echo '<div class="alert alert-danger">Impossible d\'inclure la configuration DB. Vérifiez `app/config/database.php`.</div>';
} else {
    try{
        $pdo = DatabaseConfig::getConnection();
        $sql = "SELECT u.id, u.name, u.email, u.phone, u.role, u.created_at, 
                       COALESCE(ep.reg_count,0) AS registrations, ep.events_list
                FROM users u
                LEFT JOIN (
                    SELECT p.user_id, COUNT(*) AS reg_count, GROUP_CONCAT(e.title SEPARATOR ' | ') AS events_list
                    FROM event_participants p
                    LEFT JOIN events e ON e.id = p.event_id
                    GROUP BY p.user_id
                ) ep ON ep.user_id = u.id
                ORDER BY u.created_at DESC";
        $stmt = $pdo->query($sql);
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $ex){
        echo '<div class="alert alert-danger">Erreur DB: '.htmlspecialchars($ex->getMessage()).'</div>';
        $participants = [];
    }
}
?>
<div class="participants-table-wrapper" style="width:100%;overflow-x:auto;">
<table class="participants-table">
  <caption style="caption-side:top; text-align:left; padding-bottom:18px">
    <div style="display:flex;gap:12px;align-items:center;justify-content:space-between;width:100%;flex-wrap:wrap;">
      <button class="btn-action btn-sort" onclick="exportParticipantsCSV()" style="background:linear-gradient(90deg,#6d6be7,#6a5eea);color:#fff;font-weight:700;padding:12px 22px;border-radius:12px;font-size:1.08rem;border:none;box-shadow:0 2px 8px rgba(80,80,120,0.08);margin-left:auto;">Exporter CSV</button>
    </div>
  </caption>
  <thead>
    <tr><th>Nom</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Inscriptions</th><th>Inscrit le</th><th>Actions</th></tr>
  </thead>
  <tbody id="participants-body">
  <?php if(empty($participants)): ?>
    <tr class="empty-row"><td colspan="7">Aucun participant</td></tr>
  <?php else: foreach($participants as $p): ?>
    <?php
      $created = $p['created_at'] ?? null;
      $createdLabel = '—';
      if (!empty($created) && $created !== '0000-00-00 00:00:00') {
          try { $createdLabel = (new DateTime($created))->format('d/m/Y H:i'); } catch(Exception $e) { $createdLabel = '—'; }
      }
    ?>
    <tr data-id="<?= (int)$p['id'] ?>" data-events="<?= htmlspecialchars($p['events_list'] ?? '') ?>">
      <td class="name-cell"><?= htmlspecialchars($p['name']) ?></td>
      <td class="email-cell"><?= htmlspecialchars($p['email']) ?></td>
      <td class="phone-cell"><?= htmlspecialchars($p['phone'] ?: '—') ?></td>
      <td class="role-cell"><?= htmlspecialchars($p['role']) ?></td>
      <td class="reg-cell"><?= (int)$p['registrations'] ?></td>
      <td class="created-cell"><?= $createdLabel ?></td>
      <td class="actions-cell" style="display:flex;gap:10px;justify-content:center;align-items:center;min-width:170px;">
        <button class="btn-action btn-edit" data-id="<?= (int)$p['id'] ?>" onclick="editParticipant(<?= (int)$p['id'] ?>)">Modifier</button>
        <button class="btn-action btn-delete" data-id="<?= (int)$p['id'] ?>" onclick="deleteParticipant(<?= (int)$p['id'] ?>)">Supprimer</button>
      </td>
    </tr>
  <?php endforeach; endif; ?>
  </tbody>
</table>
</div>
