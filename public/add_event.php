<?php
ini_set('display_errors', 0); // Désactivez en production
error_reporting(E_ALL);

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/utils/validation.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

// Récupération et nettoyage des données
$title = sanitizeString($_POST['title'] ?? '');
$description = sanitizeString($_POST['description'] ?? '');
$location = sanitizeString($_POST['location'] ?? '');
$event_date = sanitizeString($_POST['event_date'] ?? '');
$capacity = isset($_POST['capacity']) && $_POST['capacity'] !== '' ? (int)$_POST['capacity'] : null;

// Validation des champs
$errors = [];

if ($error = validateRequired($title, 'titre')) $errors[] = $error;
if ($error = validateLength($title, 3, 200, 'titre')) $errors[] = $error;
if ($error = validateRequired($location, 'lieu')) $errors[] = $error;
if ($error = validateLength($location, 3, 255, 'lieu')) $errors[] = $error;
if ($description && $error = validateLength($description, 0, 1000, 'description')) $errors[] = $error;
if ($event_date && $error = validateDate($event_date, 'date de l\'événement')) $errors[] = $error;
if ($capacity !== null && $error = validatePositiveInt($capacity, 'capacité')) $errors[] = $error;

if (!empty($errors)) {
    echo json_encode(['success' => false, 'error' => implode(' ', $errors)]);
    exit;
}

try {
    // ✅ Création manuelle de la connexion (sans getConnection)
    $pdo = new PDO(
        'mysql:host=' . DatabaseConfig::$host . ';dbname=' . DatabaseConfig::$dbname,
        DatabaseConfig::$username,
        DatabaseConfig::$password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $sql = "INSERT INTO events (title, description, location, event_date, created_by) 
            VALUES (:title, :description, :location, :event_date, NULL)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':location' => $location,
        ':event_date' => $event_date ?: null
    ]);

    $eventId = $pdo->lastInsertId();

    if ($capacity !== null) {
        // Ajouter la colonne capacity si elle n'existe pas
        try {
            $pdo->exec("ALTER TABLE events ADD COLUMN IF NOT EXISTS capacity INT DEFAULT NULL");
        } catch (Exception $e) {
            // Ignorer si la colonne existe déjà
        }
        $pdo->prepare("UPDATE events SET capacity = :cap WHERE id = :id")
            ->execute([':cap' => $capacity, ':id' => $eventId]);
    }

    echo json_encode(['success' => true, 'id' => $eventId]);

} catch (Exception $e) {
    error_log("Erreur ajout événement : " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Impossible d\'enregistrer l\'événement.']);
}