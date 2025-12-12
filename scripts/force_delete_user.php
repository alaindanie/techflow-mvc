<?php
require_once __DIR__ . '/../app/config/database.php';

// CLI/HTTP helper: get id from CLI arg or GET/POST and optional dry flag
$id = null;
$dry = false;
if (php_sapi_name() === 'cli') {
    $id = $argv[1] ?? null;
    $dry = isset($argv[2]) && in_array(strtolower($argv[2]), ['dry','--dry','true','1']);
} else {
    $id = $_REQUEST['id'] ?? null;
    $dry = !empty($_REQUEST['dry']);
}

if (!$id) {
    echo "Usage (CLI): php scripts/force_delete_user.php <user_id> [dry]\n";
    echo "  example: php scripts/force_delete_user.php 4 dry\n";
    echo "Usage (HTTP): GET/POST to scripts/force_delete_user.php?id=<user_id>&dry=1\n";
    exit(1);
}

$id = (int)$id;

try{
    $pdo = DatabaseConfig::getConnection();
    echo "Starting force delete for user id=$id\n";

    // Discover FK constraints referencing users.id
    $sql = "SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE
            WHERE REFERENCED_TABLE_SCHEMA = :db AND REFERENCED_TABLE_NAME = 'users' AND REFERENCED_COLUMN_NAME = 'id'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':db' => DatabaseConfig::$dbname]);
    $refs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $deletedCounts = [];

    if (!$dry) {
        $pdo->beginTransaction();
    } else {
        echo "DRY RUN: no changes will be made. Showing counts and statements that would run.\n";
    }

    foreach ($refs as $ref) {
        $table = $ref['TABLE_NAME'];
        $col = $ref['COLUMN_NAME'];
        if (strtolower($table) === 'users') continue;
        $safeTable = str_replace('`','',$table);
        $safeCol = str_replace('`','',$col);
        // Count affected rows
        $countStmt = $pdo->prepare("SELECT COUNT(*) as c FROM `$safeTable` WHERE `$safeCol` = :id");
        $countStmt->execute([':id' => $id]);
        $row = $countStmt->fetch(PDO::FETCH_ASSOC);
        $cnt = (int)($row['c'] ?? 0);
        $deletedCounts[$safeTable] = $cnt;
        if ($dry) {
            echo "Would delete from $safeTable where $safeCol = $id (rows: $cnt)\n";
            continue;
        }

        echo "Deleting from $safeTable where $safeCol = $id ... ";
        $d = $pdo->prepare("DELETE FROM `$safeTable` WHERE `$safeCol` = :id");
        $d->execute([':id' => $id]);
        $actual = $d->rowCount();
        echo "deleted: $actual\n";
    }

    // Finally delete the user
    // Check user exists
    $uCheck = $pdo->prepare('SELECT COUNT(*) as c FROM users WHERE id = :id');
    $uCheck->execute([':id' => $id]);
    $uRow = $uCheck->fetch(PDO::FETCH_ASSOC);
    $exists = (int)($uRow['c'] ?? 0);
    if ($dry) {
        echo "Would delete user id=$id (exists: $exists)\n";
        echo "DRY RUN Summary:\n" . json_encode(['deleted_child_counts' => $deletedCounts, 'user_exists' => $exists], JSON_PRETTY_PRINT) . "\n";
        exit(0);
    }

    echo "Deleting user row... ";
    $delUser = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $delUser->execute([':id' => $id]);
    $userDeleted = $delUser->rowCount();
    echo "user_deleted: $userDeleted\n";

    if ($userDeleted === 0) {
        $pdo->rollBack();
        echo "No user deleted (user not found). Aborting.\n";
        exit(1);
    }

    $pdo->commit();
    echo "Force delete completed successfully. Summary:\n" . json_encode(['deleted_child_counts' => $deletedCounts, 'user_deleted' => $userDeleted], JSON_PRETTY_PRINT) . "\n";
    exit(0);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo "Error during force delete: " . $e->getMessage() . "\n";
    // provide remaining child counts for diagnostics
    try {
        $pdo2 = DatabaseConfig::getConnection();
        $diagnostics = [];
        if (isset($refs) && is_array($refs)){
            foreach ($refs as $r) {
                $t = $r['TABLE_NAME'];
                $c = $r['COLUMN_NAME'];
                $safeT = str_replace('`','',$t);
                $q = $pdo2->prepare("SELECT COUNT(*) as c FROM `$safeT` WHERE `$c` = :id");
                $q->execute([':id' => $id]);
                $row = $q->fetch(PDO::FETCH_ASSOC);
                $diagnostics[$safeT] = (int)($row['c'] ?? 0);
            }
        }
        echo "Diagnostics remaining child counts: " . json_encode($diagnostics, JSON_PRETTY_PRINT) . "\n";
    } catch (Exception $inner) {
        echo "Diagnostics error: " . $inner->getMessage() . "\n";
    }
    exit(2);
}
