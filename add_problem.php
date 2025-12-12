<?php
require_once __DIR__ . '/app/config/database.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

// Validate inputs
$title = trim($_POST['title'] ?? '');
$category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$category_input = trim($_POST['category_input'] ?? '');
$user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$user_input = trim($_POST['user_input'] ?? '');
$location = trim($_POST['location'] ?? '');
$description = trim($_POST['description'] ?? '');
$urgency = trim($_POST['urgence'] ?? 'moyen');

if ($title === '' ) {
    echo json_encode(['success' => false, 'error' => 'Le titre est requis']);
    exit;
}

// If no numeric category_id provided, try to resolve by category_input (name), create if necessary
if ($category_id === false || $category_id === null) {
    if ($category_input === '') {
        echo json_encode(['success' => false, 'error' => 'Catégorie invalide']);
        exit;
    }
    // we'll resolve/create the category later inside the try block
}


if (($user_id === false || $user_id === null) && $user_input === '') {
    echo json_encode(['success' => false, 'error' => 'Utilisateur invalide']);
    exit;
}

try {
    $pdo = DatabaseConfig::getConnection();

    // Resolve category: if numeric id provided, validate it; otherwise resolve by name or create
    if ($category_id && $category_id > 0) {
        $s = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
        $s->execute([':id' => $category_id]);
        if ($s->fetchColumn() == 0) {
            echo json_encode(['success' => false, 'error' => 'Catégorie introuvable']);
            exit;
        }
    } else {
        // try to find by name (case-insensitive)
        $s = $pdo->prepare('SELECT id FROM categories WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $s->execute([':name' => $category_input]);
        $found = $s->fetchColumn();
        if ($found) {
            $category_id = (int)$found;
        } else {
            // create new category with default values
            $ins = $pdo->prepare('INSERT INTO categories (name, description, icon) VALUES (:name, :desc, :icon)');
            $ins->execute([':name' => $category_input, ':desc' => '', ':icon' => '']);
            $category_id = (int)$pdo->lastInsertId();
        }
    }


    // Résoudre l'utilisateur : id numérique ou nom
    if ($user_id && $user_id > 0) {
        $s2 = $pdo->prepare('SELECT COUNT(*) FROM users WHERE id = :id');
        $s2->execute([':id' => $user_id]);
        if ($s2->fetchColumn() == 0) {
            echo json_encode(['success' => false, 'error' => 'Utilisateur introuvable']);
            exit;
        }
    } else {
        // Chercher par nom (case-insensible)
        $s2 = $pdo->prepare('SELECT id FROM users WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $s2->execute([':name' => $user_input]);
        $found = $s2->fetchColumn();
        if ($found) {
            $user_id = (int)$found;
        } else {
            // Créer un nouvel utilisateur minimal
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

    $sql = "INSERT INTO problems (user_id, category_id, title, description, location, urgency, status, is_public) VALUES (:user_id, :category_id, :title, :description, :location, :urgency, :status, :is_public)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':user_id' => $user_id,
        ':category_id' => $category_id,
        ':title' => $title,
        ':description' => $description,
        ':location' => $location,
        ':urgency' => $urgency,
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
