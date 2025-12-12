<?php
include __DIR__ . "/../layouts/header.php";
?>
<section class="section">
  <div class="container">
    <h2>Attribuer l'événement: <?= htmlspecialchars($event['titre']) ?></h2>
    <form method="POST" action="/techflow/public/index.php?action=assign&id=<?= $event['id'] ?>">
      <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
      <label>Choisir un intervenant :</label><br>
      <select name="user_id">
        <option value="1">Jean Dupont</option>
        <option value="2">Alex Martin</option>
      </select><br><br>
      <button class="btn btn-primary" type="submit">Attribuer</button>
    </form>
  </div>
</section>
<?php include __DIR__ . "/../layouts/footer.php"; ?>
