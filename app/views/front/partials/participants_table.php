<?php
// Simple participants table partial used by front and back views.
// If $participants is not provided, fetch latest participants from the DB.
if (!isset($participants)) {
    require_once __DIR__ . '/../../../config/database.php';
    $pdo = DatabaseConfig::getConnection();
    try {
        $stmt = $pdo->query('SELECT id, name, email, tel, statut, created_at FROM participants ORDER BY created_at DESC LIMIT 200');
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $participants = [];
    }
}
?>
<table class="participants-table" style="width:100%;border-collapse:collapse">
  <thead>
    <tr>
      <th>Nom</th>
      <th>Email</th>
      <th>Téléphone</th>
      <th>Statut</th>
      <th>Inscrit le</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($participants)): ?>
      <tr><td colspan="6" style="text-align:center;color:#666;padding:12px">Aucun participant trouvé.</td></tr>
    <?php else: foreach ($participants as $p): ?>
      <tr data-id="<?= (int)$p['id'] ?>">
        <td class="name-cell"><?= htmlspecialchars($p['name'] ?? '') ?></td>
        <td><?= htmlspecialchars($p['email'] ?? '') ?></td>
        <td><?= htmlspecialchars($p['tel'] ?? '') ?></td>
        <td><?= htmlspecialchars($p['statut'] ?? '') ?></td>
        <td><?= htmlspecialchars($p['created_at'] ?? '') ?></td>
        <td>
          <button class="btn-edit" onclick="editParticipant(<?= (int)$p['id'] ?>, this)"
                  data-name="<?= htmlspecialchars($p['name'] ?? '') ?>"
                  data-email="<?= htmlspecialchars($p['email'] ?? '') ?>"
                  data-tel="<?= htmlspecialchars($p['tel'] ?? '') ?>"
                  data-metier="<?= htmlspecialchars($p['metier'] ?? '') ?>"
                  data-date_inscription="<?= htmlspecialchars($p['created_at'] ?? '') ?>"
                  data-statut="<?= htmlspecialchars($p['statut'] ?? '') ?>">
            Modifier
          </button>
          <button class="btn-delete" onclick="deleteParticipant(<?= (int)$p['id'] ?>)">
            Supprimer
          </button>
        </td>
      </tr>
    <?php endforeach; endif; ?>
  </tbody>
</table>
