<?php
require_once __DIR__ . '/../app/config/database.php';
header('Content-Type: text/html; charset=utf-8');
try{
    $pdo = new PDO('mysql:host='.DatabaseConfig::$host.';dbname='.DatabaseConfig::$dbname, DatabaseConfig::$username, DatabaseConfig::$password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

    // helper to check table exists
    $checkTable = function($name) use ($pdo){
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = :db AND table_name = :tbl");
        $stmt->execute([':db'=>DatabaseConfig::$dbname, ':tbl'=>$name]);
        return (bool)$stmt->fetchColumn();
    };

    $tables = ['users','events','event_participants','event_registrations'];
    $present = [];
    foreach($tables as $t) $present[$t] = $checkTable($t);

    echo "<h2>DB Status for database: " . htmlspecialchars(DatabaseConfig::$dbname) . "</h2>";
    echo "<ul>";
    foreach($present as $t=>$ok){
        echo "<li>Table <strong>".htmlspecialchars($t)."</strong>: ".($ok?'<span style="color:green">present</span>':'<span style="color:orange">missing</span>')."</li>";
    }
    echo "</ul>";

    if($present['users']){
        $c = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        echo "<p>Users count: <strong>".intval($c)."</strong></p>";
        echo "<h3>Recent users</h3>";
        $rows = $pdo->query('SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
        if($rows){
            echo "<table border=0 cellpadding=6 cellspacing=0 style='border-collapse:collapse'><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>";
            foreach($rows as $r){
                echo "<tr><td>".htmlspecialchars($r['id'])."</td><td>".htmlspecialchars($r['name'])."</td><td>".htmlspecialchars($r['email'])."</td><td>".htmlspecialchars($r['role'])."</td><td>".htmlspecialchars($r['created_at'])."</td></tr>";
            }
            echo "</table>";
        }
    }

    // check event participants table name and counts
    $epName = $present['event_participants'] ? 'event_participants' : ($present['event_registrations'] ? 'event_registrations' : null);
    if($epName){
        $c = $pdo->query('SELECT COUNT(*) FROM `'. $epName .'`')->fetchColumn();
        echo "<p>Participants per events table (<strong>".htmlspecialchars($epName)."</strong>): <strong>".intval($c)."</strong></p>";
    } else {
        echo "<p>No event participants table found.</p>";
    }

}catch(Exception $e){
    echo "<p style='color:red'>Error: ".htmlspecialchars($e->getMessage())."</p>";
}
