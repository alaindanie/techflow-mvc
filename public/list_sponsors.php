<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../app/config/database.php';

// Params
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

// enforce sane bounds
if ($limit <= 0) $limit = 50;
if ($limit > 200) $limit = 200;
if ($offset < 0) $offset = 0;

try {
    $db = DatabaseConfig::getConnection();

    // total count
    $countStmt = $db->query('SELECT COUNT(*) AS cnt FROM sponsors');
    $total = (int)$countStmt->fetchColumn();

    $stmt = $db->prepare('SELECT id, `name`, `type`, `value`, `start_date`, `end_date`, `created_at` FROM sponsors ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $sponsors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'total' => $total, 'count' => count($sponsors), 'sponsors' => $sponsors]);
    exit;

} catch (PDOException $e) {
    http_response_code(500);
    error_log('list_sponsors.php error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    exit;
}

?>
