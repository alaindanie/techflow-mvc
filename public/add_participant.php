<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$metier = trim($_POST['metier'] ?? '');

$errors = [];

if (empty($nom)) {
    $errors[] = "Le champ « Nom » est obligatoire.";
}
if (empty($prenom)) {
    $errors[] = "Le champ « Prénom » est obligatoire.";
}
if (empty($email)) {
    $errors[] = "Le champ « Email » est obligatoire.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "L'email n'est pas valide.";
}
if (empty($metier)) {
    $errors[] = "Le champ « Métier » est obligatoire.";
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'error' => implode(' ', $errors)]);
    exit;
}

// Données valides → insertion
try {
    require_once __DIR__ . '/../app/config/database.php';
    $pdo = new PDO(
        'mysql:host=' . DatabaseConfig::$host . ';dbname=' . DatabaseConfig::$dbname,
        DatabaseConfig::$username,
        DatabaseConfig::$password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $name = trim(($prenom ? $prenom . ' ' : '') . $nom);
    $tel = trim($_POST['tel'] ?? '');
    $date_inscription = !empty($_POST['date']) ? $_POST['date'] : null;
    $statut = $_POST['statut'] ?? 'actif';
    $event_id = $_POST['event_id'] ?? null;

    $pdo->prepare("
        INSERT INTO participants (name, email, metier, tel, date_inscription, statut, created_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ")->execute([$name, $email, $metier, $tel, $date_inscription, $statut]);

    $participant_id = $pdo->lastInsertId();

    if ($event_id && is_numeric($event_id)) {
        $pdo->prepare("
            INSERT INTO participant_events (participant_id, event_id, registered_at)
            VALUES (?, ?, NOW())
        ")->execute([$participant_id, (int)$event_id]);
    }

    echo json_encode(['success' => true, 'message' => 'Participant ajouté avec succès !']);

} catch (Exception $e) {
    error_log("Erreur ajout participant : " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Impossible d\'enregistrer le participant.']);
}