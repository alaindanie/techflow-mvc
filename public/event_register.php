<?php
require_once __DIR__ . '/../app/config/database.php';

$event_id = isset($_GET['event_id']) ? (int)$_GET['event_id'] : null;
$view_only = isset($_GET['view']) && $_GET['view'] == '1';

try {
    $pdo = new PDO('mysql:host='.DatabaseConfig::$host.';dbname='.DatabaseConfig::$dbname, DatabaseConfig::$username, DatabaseConfig::$password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

    // Ensure tables exist (same as events.php)
    $pdo->exec("CREATE TABLE IF NOT EXISTS events (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        location VARCHAR(255),
        event_date DATETIME,
        capacity INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS event_registrations (
        id INT PRIMARY KEY AUTO_INCREMENT,
        event_id INT NOT NULL,
        user_id INT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_registration (event_id, email),
        FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    if ($event_id) {
        $stmt = $pdo->prepare('SELECT * FROM events WHERE id = :id');
        $stmt->execute([':id' => $event_id]);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $event = null;
    }

    // If view only, fetch registrations
    $registrations = [];
    if ($view_only && $event_id) {
        $r = $pdo->prepare('SELECT name,email,phone,created_at FROM event_registrations WHERE event_id = :eid ORDER BY created_at DESC');
        $r->execute([':eid' => $event_id]);
        $registrations = $r->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    die('Erreur DB: ' . $e->getMessage());
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title><?= $event ? htmlspecialchars($event['title']) : 'Inscription' ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f4f6fb;color:#0b1220;padding:20px}
    .card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 6px 18px rgba(11,17,32,0.06);margin-bottom:12px}
    input,button{padding:8px 10px;border-radius:6px;border:1px solid #ddd}
    .btn{background:#0d47a1;color:#fff;border:none;padding:8px 12px;border-radius:8px}
  </style>
</head>
<body>
  <?php if (!$event): ?>
    <div class="card"><p>Événement introuvable. <a href="events.php">Retour à la liste</a></p></div>
  <?php else: ?>
    <div class="card">
      <h2><?= htmlspecialchars($event['title']) ?></h2>
      <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
      <p><strong>Lieu:</strong> <?= htmlspecialchars($event['location']) ?> - <strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?></p>
      <p><strong>Places:</strong> <?= $event['capacity'] ?? '∞' ?></p>
    </div>

    <?php if ($view_only): ?>
      <div class="card">
        <h3>Inscriptions (<?= count($registrations) ?>)</h3>
        <?php if (empty($registrations)): ?>
          <p>Aucune inscription pour l'instant.</p>
        <?php else: ?>
          <ul>
            <?php foreach($registrations as $reg): ?>
              <li><?= htmlspecialchars($reg['name']) ?> — <?= htmlspecialchars($reg['email']) ?> — <?= htmlspecialchars($reg['phone']) ?> (<?= $reg['created_at'] ?>)</li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <p><a href="events.php">Retour</a></p>
      </div>
    <?php else: ?>

      <div class="card">
        <h3>S'inscrire à cet événement</h3>
        <form id="regForm" method="post" action="add_event_registration.php">
          <input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>">
          <label>Nom complet<br><input type="text" name="name" required></label><br>
          <label>Email<br><input type="email" name="email" required></label><br>
          <label>Téléphone<br><input type="tel" name="phone"></label><br>
          <button class="btn" type="submit">S'inscrire</button>
        </form>
        <p style="margin-top:10px"><a href="events.php">Retour</a></p>
      </div>

    <?php endif; ?>
  <?php endif; ?>

</body>
</html>
