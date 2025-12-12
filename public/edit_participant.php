<?php
require_once __DIR__ . '/../app/config/database.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

// Accept both application/json POST bodies and form-encoded POST
$input = file_get_contents('php://input');
$body = json_decode($input, true);
if (!is_array($body)) {
    $body = $_POST;
}

$id = isset($body['id']) ? (int)$body['id'] : 0;
$name = trim($body['name'] ?? '');
$email = trim($body['email'] ?? '');
$phone = trim($body['phone'] ?? '');
$role = trim($body['role'] ?? 'citoyen');

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'ID invalide']);
    exit;
}

try {
    $pdo = DatabaseConfig::getConnection();

    // If email provided, ensure it's not used by another user
    if ($email !== '') {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
        $stmt->execute([':email' => $email, ':id' => $id]);
        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            echo json_encode(['success' => false, 'error' => 'Email déjà utilisé par un autre utilisateur']);
            exit;
        }
    }

    $sql = 'UPDATE users SET name = :name, email = :email, phone = :phone, role = :role WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $name, ':email' => $email, ':phone' => $phone, ':role' => $role, ':id' => $id]);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur DB: ' . $e->getMessage()]);
}
