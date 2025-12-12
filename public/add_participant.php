<?php
require_once __DIR__ . '/../app/config/database.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$role = trim($_POST['role'] ?? 'participant');

if ($name === '' || $email === '') {
    echo json_encode(['success' => false, 'error' => 'Nom et email requis']);
    exit;
}

try {
    $pdo = DatabaseConfig::getConnection();

    // Check if email exists
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($existing) {
        echo json_encode(['success' => false, 'error' => 'Email déjà utilisé']);
        exit;
    }

    // Create user. Password set to random string (participant accounts can be managed later)
    $random = bin2hex(random_bytes(6));
    $hash = password_hash($random, PASSWORD_DEFAULT);
    $ins = $pdo->prepare('INSERT INTO users (name, email, password, phone, role, created_at) VALUES (:name, :email, :password, :phone, :role, NOW())');
    $ins->execute([':name' => $name, ':email' => $email, ':password' => $hash, ':phone' => $phone, ':role' => $role]);
    $id = $pdo->lastInsertId();

    echo json_encode(['success' => true, 'id' => (int)$id]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur DB: ' . $e->getMessage()]);
}
