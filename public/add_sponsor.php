<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../app/config/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$name = trim((string)($_POST['nom'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['tel'] ?? ''));
$typeRaw = trim((string)($_POST['type'] ?? ''));
$valueRaw = $_POST['valeur'] ?? null;
$startDate = trim((string)($_POST['dateDebut'] ?? ''));
$endDate = trim((string)($_POST['dateFin'] ?? ''));

// Normalize type to avoid accent mismatches (client used accents)
$norm = strtolower($typeRaw);
$norm = str_replace(["é","è","ê","ë","à"], ['e','e','e','e','a'], $norm);
$norm = trim($norm);
// map common labels to DB enum values
$typeMap = [
    'financiere' => 'financiere',
    'financiere (financiere)' => 'financiere',
    'financière' => 'financiere',
    'materielle' => 'materielle',
    'matérielle' => 'materielle',
    'service' => 'service',
    'mixte' => 'mixte'
];

$type = $typeMap[$norm] ?? ($typeMap[str_replace(' ', '', $norm)] ?? null);

// Validation
if ($name === '' || !preg_match('/^[A-Za-zÀ-ÖØ-öø-ÿ\s\-\.]{2,150}$/u', $name)) {
    $errors['nom'] = 'Nom invalide (lettres, espaces, tirets autorisés, 2-150 caractères).';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Email invalide.';
}

if (!preg_match('/^\d{8}$/', $phone)) {
    $errors['tel'] = 'Le téléphone doit contenir exactement 8 chiffres.';
}

if ($type === null) {
    $errors['type'] = 'Type de contribution invalide.';
}

$value = null;
if ($valueRaw !== null && $valueRaw !== '') {
    if (!is_numeric($valueRaw)) {
        $errors['valeur'] = 'Valeur invalide.';
    } else {
        $value = (float)$valueRaw;
        if ($value < 0) $errors['valeur'] = 'La valeur doit être positive.';
    }
}

if ($type === 'financiere' || $type === 'mixte') {
    if ($value === null || $value <= 1) {
        $errors['valeur'] = 'Montant obligatoire et supérieur à 1 TND pour les contributions financières.';
    }
}

// Dates
try {
    $d1 = new DateTime($startDate);
} catch (Exception $e) {
    $d1 = null;
}
try {
    $d2 = new DateTime($endDate);
} catch (Exception $e) {
    $d2 = null;
}

if (!$d1) $errors['debut'] = 'Date début invalide.';
if (!$d2) $errors['fin'] = 'Date fin invalide.';
if ($d1 && $d2 && $d1 > $d2) $errors['fin'] = 'La date fin doit être après la date début.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

// Insert into DB
try {
    $db = DatabaseConfig::getConnection();

    $sql = "INSERT INTO sponsors
        (`name`, `email`, `phone`, `type`, `value`, `start_date`, `end_date`, `notes`, `created_at`)
        VALUES (:name, :email, :phone, :type, :value, :start, :end, :notes, NOW())";

    $stmt = $db->prepare($sql);
    $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindValue(':type', $type, PDO::PARAM_STR);
    if ($value === null) {
        $stmt->bindValue(':value', null, PDO::PARAM_NULL);
    } else {
        $stmt->bindValue(':value', $value);
    }
    $stmt->bindValue(':start', $d1->format('Y-m-d'));
    $stmt->bindValue(':end', $d2->format('Y-m-d'));
    $stmt->bindValue(':notes', null, PDO::PARAM_NULL);

    $stmt->execute();
    $insertId = (int)$db->lastInsertId();

    echo json_encode(['success' => true, 'id' => $insertId]);
    exit;

} catch (PDOException $e) {
    http_response_code(500);
    error_log('DB Error add_sponsor: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur lors de l\'insertion.']);
    exit;
}

?>
