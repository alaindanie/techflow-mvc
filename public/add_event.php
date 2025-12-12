<?php
require_once __DIR__ . '/../app/config/database.php';
header('Content-Type: application/json; charset=utf-8');

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$location = trim($_POST['location'] ?? '');
$event_date = trim($_POST['event_date'] ?? '');
$capacity = isset($_POST['capacity']) && $_POST['capacity'] !== '' ? (int)$_POST['capacity'] : null;

if($title === ''){
    echo json_encode(['success'=>false, 'error'=>'Le titre est requis']);
    exit;
}

try{
    $pdo = DatabaseConfig::getConnection();
    $sql = "INSERT INTO events (title, description, location, event_date, created_by) VALUES (:title, :description, :location, :event_date, NULL)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':location' => $location,
        ':event_date' => $event_date ?: null
    ]);

    $eventId = $pdo->lastInsertId();
    // If capacity column exists, update it
    if($capacity !== null){
        // try to add capacity column safely
        try{
            $pdo->exec("ALTER TABLE events ADD COLUMN IF NOT EXISTS capacity INT DEFAULT NULL");
        }catch(Exception $e){}
        $pdo->prepare("UPDATE events SET capacity = :cap WHERE id = :id")->execute([':cap'=>$capacity, ':id'=>$eventId]);
    }

    echo json_encode(['success'=>true, 'id'=>$eventId]);
} catch (Exception $e){
    echo json_encode(['success'=>false, 'error'=>'Erreur DB: '. $e->getMessage()]);
}
