<?php
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'error'=>'Methode non autorisée']);
    exit;
}

require_once __DIR__ . '/../app/config/database.php';

$event_id = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if (!$event_id || !$name || !$email) {
    echo json_encode(['success'=>false,'error'=>'Champs requis manquants']);
    exit;
}

try {
    $pdo = new PDO('mysql:host='.DatabaseConfig::$host.';dbname='.DatabaseConfig::$dbname, DatabaseConfig::$username, DatabaseConfig::$password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

    // Ensure tables exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS events (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        location VARCHAR(255),
        event_date DATETIME,
        capacity INT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS event_registrations (
        id INT PRIMARY KEY AUTO_INCREMENT,
        event_id INT NOT NULL,
        user_id INT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_registration (event_id, email),
        FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Find or create user by email
    $userId = null;
    $u = $pdo->prepare('SELECT id FROM users WHERE email = :email');
    $u->execute([':email'=>$email]);
    $row = $u->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $userId = $row['id'];
    } else {
        // Create a lightweight user (password random) with role participant
        $pw = bin2hex(random_bytes(8));
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (name,email,password,phone,role,is_active,created_at) VALUES (:name,:email,:password,:phone,:role,1,NOW())');
        $ins->execute([':name'=>$name,':email'=>$email,':password'=>$hash,':phone'=>$phone,':role'=>'participant']);
        $userId = $pdo->lastInsertId();
    }

    // Insert registration (ignore duplicate via unique key)
    $stmt = $pdo->prepare('INSERT INTO event_registrations (event_id,user_id,name,email,phone) VALUES (:eid,:uid,:name,:email,:phone)');
    $stmt->execute([':eid'=>$event_id,':uid'=>$userId,':name'=>$name,':email'=>$email,':phone'=>$phone]);

    echo json_encode(['success'=>true]);
    exit;

} catch (PDOException $e) {
    // If duplicate registration, return success-like message
    if (strpos($e->getMessage(), 'unique_registration') !== false || strpos($e->getMessage(), 'Duplicate entry') !== false) {
        echo json_encode(['success'=>false,'error'=>'Vous êtes déjà inscrit à cet événement']);
        exit;
    }
    echo json_encode(['success'=>false,'error'=>'Erreur SQL: '.$e->getMessage()]);
    exit;
}
