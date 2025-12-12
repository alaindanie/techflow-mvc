<?php
require_once __DIR__ . '/../app/config/database.php';
header('Content-Type: application/json; charset=utf-8');

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['success'=>false,'error'=>'Méthode non autorisée']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$title = trim($_POST['title'] ?? '');
$location = trim($_POST['location'] ?? '');

if($id <= 0) { echo json_encode(['success'=>false,'error'=>'ID invalide']); exit; }
if($title === '') { echo json_encode(['success'=>false,'error'=>'Le titre est requis']); exit; }

try{
    $pdo = DatabaseConfig::getConnection();
    $sql = "UPDATE problems SET title = :title, location = :location WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title'=>$title,
        ':location'=>$location,
        ':id'=>$id
    ]);

    echo json_encode(['success'=>true]);
} catch(Exception $e){
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>'Erreur DB: '. $e->getMessage()]);
}
