<?php
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/utils/validation.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

// Récupération et nettoyage des données
$title = sanitizeString($_POST['title'] ?? '');
$category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$category_input = sanitizeString($_POST['category_input'] ?? '');
$user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$user_input = sanitizeString($_POST['user_input'] ?? '');
$location = sanitizeString($_POST['location'] ?? '');
$description = sanitizeString($_POST['description'] ?? '');
$urgence = sanitizeString($_POST['urgence'] ?? 'moyen'); // ← cohérent avec le nom du champ HTML

// Validation des champs
$errors = [];

if ($error = validateRequired($title, 'titre')) $errors[] = $error;
if ($error = validateLength($title, 3, 200, 'titre')) $errors[] = $error;
if ($error = validateRequired($location, 'lieu')) $errors[] = $error;
if ($error = validateLength($location, 3, 255, 'lieu')) $errors[] = $error;
if ($error = validateRequired($description, 'description')) $errors[] = $error;
if ($error = validateLength($description, 10, 1000, 'description')) $errors[] = $error;
// 🔥 Correction : la colonne est 'élevé', pas 'critique', mais votre HTML envoie 'critique'
// Donc ajoutez 'critique' à la validation :
if ($error = validateInArray($urgence, ['faible', 'moyen', 'élevé', 'critique'], 'urgence')) $errors[] = $error;

if (!empty($errors)) {
    echo json_encode(['success' => false, 'error' => implode(' ', $errors)]);
    exit;
}

if ($category_id === false || $category_id === null) {
    if ($category_input === '') {
        echo json_encode(['success' => false, 'error' => 'Catégorie invalide']);
        exit;
    }
}

if (($user_id === false || $user_id === null) && $user_input === '') {
    echo json_encode(['success' => false, 'error' => 'Utilisateur invalide']);
    exit;
}

try {
    $pdo = DatabaseConfig::getConnection();

    // Résolution de la catégorie
    if ($category_id && $category_id > 0) {
        $s = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
        $s->execute([':id' => $category_id]);
        if ($s->fetchColumn() == 0) {
            echo json_encode(['success' => false, 'error' => 'Catégorie introuvable']);
            exit;
        }
    } else {
        $s = $pdo->prepare('SELECT id FROM categories WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $s->execute([':name' => $category_input]);
        $found = $s->fetchColumn();
        if ($found) {
            $category_id = (int)$found;
        } else {
            $ins = $pdo->prepare('INSERT INTO categories (name, description, icon) VALUES (:name, :desc, :icon)');
            $ins->execute([':name' => $category_input, ':desc' => '', ':icon' => '']);
            $category_id = (int)$pdo->lastInsertId();
        }
    }

    // Résolution de l'utilisateur
    if ($user_id && $user_id > 0) {
        $s2 = $pdo->prepare('SELECT COUNT(*) FROM users WHERE id = :id');
        $s2->execute([':id' => $user_id]);
        if ($s2->fetchColumn() == 0) {
            echo json_encode(['success' => false, 'error' => 'Utilisateur introuvable']);
            exit;
        }
    } else {
        $s2 = $pdo->prepare('SELECT id FROM users WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $s2->execute([':name' => $user_input]);
        $found = $s2->fetchColumn();
        if ($found) {
            $user_id = (int)$found;
        } else {
            $ins = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)');
            $ins->execute([
                ':name' => $user_input,
                ':email' => uniqid('user_').'@example.com',
                ':password' => password_hash('password', PASSWORD_DEFAULT),
                ':role' => 'citoyen'
            ]);
            $user_id = (int)$pdo->lastInsertId();
        }
    }

    // 🔥 CORRECTION PRINCIPALE ICI : utiliser "urgence" partout
    $sql = "INSERT INTO problems (user_id, category_id, title, description, location, urgence, status, is_public) 
            VALUES (:user_id, :category_id, :title, :description, :location, :urgence, :status, :is_public)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':user_id' => $user_id,
        ':category_id' => $category_id,
        ':title' => $title,
        ':description' => $description,
        ':location' => $location,
        ':urgence' => $urgence,  // ← correspond à la colonne réelle en base
        ':status' => 'signalé',
        ':is_public' => 1
    ]);

    echo json_encode(['success' => true, 'message' => 'Problème ajouté avec succès', 'id' => $pdo->lastInsertId()]);
    exit;

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur SQL : ' . $e->getMessage()]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur: ' . $e->getMessage()]);
    exit;
}
?>