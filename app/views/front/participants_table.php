<?php
if (!isset($participants)) $participants = [];
?>
<table class="participants-table">
  <thead>
    <tr>
      <th>Nom</th>
      <th>Email</th>
      <th>Téléphone</th>
          <button class="btn-delete" type="button" onclick="deleteParticipant(<?= $id ?>)">Supprimer</button>
      <th>Statut</th>
      <th>Inscrit le</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($participants)): ?>
      <tr class="empty-row"><td colspan="7">Aucun participant en base.</td></tr>
    <?php else: foreach ($participants as $p): ?>
      <?php
        $id = (int)($p['id'] ?? 0);
        $name = htmlspecialchars($p['name'] ?? '');
        $email = htmlspecialchars($p['email'] ?? '');
        $tel = htmlspecialchars($p['tel'] ?? $p['phone'] ?? '');
        $metier = htmlspecialchars($p['metier'] ?? '');
        $statRaw = trim(strtolower((string)($p['statut'] ?? '')));
        $statLabel = htmlspecialchars($p['statut'] ?? '');
        $statClass = 'participant-badge ' . (strpos($statRaw,'inact')!==false ? 'inactif' : 'actif');
        $created = htmlspecialchars($p['created_at'] ?? '');
      ?>
      <tr data-id="<?= $id ?>">
        <td class="name-cell"><?= $name ?></td>
        <td><?= $email ?></td>
        <td><?= $tel ?></td>
        <td><?= $metier ?></td>
        <td><span class="<?= $statClass ?>"><?= $statLabel ?></span></td>
        <td><?= $created ?></td>
        <td>
          <button class="btn-edit" type="button" onclick="editParticipant(<?= $id ?>, this)"
            data-name="<?= $name ?>"
            data-email="<?= $email ?>"
            data-tel="<?= $tel ?>"
            data-metier="<?= $metier ?>"
            data-date_inscription="<?= $created ?>"
            data-statut="<?= $statLabel ?>"
          >Modifier</button>
          <button class="btn-delete" type="button" onclick="deleteParticipant(<?= $id ?>)">Supprimer</button>
        </td>
      </tr>
    <?php endforeach; endif; ?>
  </tbody>
</table>
