<?php
require_once __DIR__ . '/../app/config/database.php';
header('Content-Type: application/json; charset=utf-8');

$input = file_get_contents('php://input');
$data = json_decode($input, true);
if(!$data || !isset($data['id'])){
    echo json_encode(['success'=>false,'error'=>'Données invalides']);
    exit;
}
$id = (int)$data['id'];
if($id <= 0){ echo json_encode(['success'=>false,'error'=>'ID invalide']); exit; }

try{
    $pdo = DatabaseConfig::getConnection();
    $stmt = $pdo->prepare('DELETE FROM problems WHERE id = :id');
    $stmt->execute([':id'=>$id]);
    echo json_encode(['success'=>true]);
} catch(Exception $e){
    echo json_encode(['success'=>false,'error'=>'Erreur DB: '. $e->getMessage()]);
}
