<?php
require_once __DIR__ . '/../app/config/database.php';
header('Content-Type: application/json; charset=utf-8');

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['success'=>false,'error'=>'Méthode non autorisée']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$location = trim($_POST['location'] ?? '');
$event_date = trim($_POST['event_date'] ?? '');
$capacity = isset($_POST['capacity']) && $_POST['capacity'] !== '' ? (int)$_POST['capacity'] : null;

if($id <= 0) { echo json_encode(['success'=>false,'error'=>'ID invalide']); exit; }
if($title === '') { echo json_encode(['success'=>false,'error'=>'Le titre est requis']); exit; }

try{
    $pdo = DatabaseConfig::getConnection();
    $sql = "UPDATE events SET title = :title, description = :description, location = :location, event_date = :event_date WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title'=>$title,
        ':description'=>$description,
        ':location'=>$location,
        ':event_date'=>$event_date ?: null,
        ':id'=>$id
    ]);

    if($capacity !== null){
        try{
            $pdo->exec("ALTER TABLE events ADD COLUMN IF NOT EXISTS capacity INT DEFAULT NULL");
        }catch(Exception $e){}
        $pdo->prepare("UPDATE events SET capacity = :cap WHERE id = :id")->execute([':cap'=>$capacity, ':id'=>$id]);
    }

    echo json_encode(['success'=>true]);
} catch(Exception $e){
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>'Erreur DB: '. $e->getMessage()]);
}
