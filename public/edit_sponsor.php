<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../app/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim((string)($_POST['name'] ?? ''));
$type = trim((string)($_POST['type'] ?? ''));
$valueRaw = $_POST['value'] ?? null;
$start = trim((string)($_POST['start_date'] ?? ''));
$end = trim((string)($_POST['end_date'] ?? ''));

$errors = [];
if ($id <= 0) $errors['id'] = 'Identifiant invalide.';
if ($name === '') $errors['name'] = 'Le nom est requis.';
if ($type === '') $errors['type'] = 'Le type est requis.';

$value = null;
if ($valueRaw !== null && $valueRaw !== '') {
    if (!is_numeric($valueRaw)) $errors['value'] = 'Valeur invalide.';
    else $value = (float)$valueRaw;
}

try { $d1 = new DateTime($start); } catch (Exception $e) { $d1 = null; }
try { $d2 = new DateTime($end); } catch (Exception $e) { $d2 = null; }
if (!$d1) $errors['start_date'] = 'Date début invalide.';
if (!$d2) $errors['end_date'] = 'Date fin invalide.';
if ($d1 && $d2 && $d1 > $d2) $errors['end_date'] = 'Date fin doit être après la date début.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

try {
    $db = DatabaseConfig::getConnection();
    $sql = "UPDATE sponsors SET `name` = :name, `type` = :type, `value` = :value, start_date = :start, end_date = :end, updated_at = NOW() WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    $stmt->bindValue(':type', $type, PDO::PARAM_STR);
    if ($value === null) $stmt->bindValue(':value', null, PDO::PARAM_NULL); else $stmt->bindValue(':value', $value);
    $stmt->bindValue(':start', $d1->format('Y-m-d'));
    $stmt->bindValue(':end', $d2->format('Y-m-d'));
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    error_log('edit_sponsor.php error: '.$e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    exit;
}

?>
