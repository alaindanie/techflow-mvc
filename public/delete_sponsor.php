<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../app/config/database.php';

// Accept JSON or form-encoded POST
$raw = file_get_contents('php://input');
$data = $_POST;
if (!$data && $raw) {
    $json = json_decode($raw, true);
    if (is_array($json)) $data = $json;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$id = isset($data['id']) ? (int)$data['id'] : 0;
if ($id <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Identifiant invalide']);
    exit;
}

try {
    $db = DatabaseConfig::getConnection();
    $stmt = $db->prepare('DELETE FROM sponsors WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    error_log('delete_sponsor.php error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    exit;
}

?>
