<?php
require_once __DIR__ . '/../app/config/database.php';

// Usage (CLI): php scripts/force_delete_participants.php CONFIRM [dry]
// Usage (HTTP): POST to scripts/force_delete_participants.php with `confirm=CONFIRM` and optional `dry=1`

$CONFIRM_STRING = 'CONFIRM_DELETE_ALL_PARTICIPANTS';

$confirm = null;
$dry = false;
if (php_sapi_name() === 'cli') {
    $confirm = $argv[1] ?? null;
    $dry = isset($argv[2]) && in_array(strtolower($argv[2]), ['dry','--dry','true','1']);
} else {
    $confirm = $_REQUEST['confirm'] ?? null;
    $dry = !empty($_REQUEST['dry']);
}

if ($confirm !== $CONFIRM_STRING) {
    echo "To run this destructive action you must pass the exact confirmation string:\n";
    echo "  $CONFIRM_STRING\n";
    echo "Usage (CLI): php scripts/force_delete_participants.php $CONFIRM_STRING [dry]\n";
    echo "Usage (HTTP): POST confirm=$CONFIRM_STRING to scripts/force_delete_participants.php (optional dry=1)\n";
    exit(1);
}

try {
    $pdo = DatabaseConfig::getConnection();

    // Default role filter: delete users who are NOT admin/agent
    $roleCondition = "role NOT IN ('admin','agent')";

    // Count targeted users
    $countSql = "SELECT COUNT(*) as c FROM users WHERE $roleCondition";
    $cnt = (int)$pdo->query($countSql)->fetch(PDO::FETCH_ASSOC)['c'];
    if ($cnt === 0) {
        echo "No users matched the participant filter ($roleCondition). Nothing to do.\n";
        exit(0);
    }

    echo "Targeted users to remove: $cnt\n";

    // Find FK references to users.id
    $sql = "SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE
            WHERE REFERENCED_TABLE_SCHEMA = :db AND REFERENCED_TABLE_NAME = 'users' AND REFERENCED_COLUMN_NAME = 'id'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':db' => DatabaseConfig::$dbname]);
    $refs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($dry) {
        echo "DRY RUN: no changes will be made. Showing counts that would be deleted.\n";
        foreach ($refs as $ref) {
            $t = $ref['TABLE_NAME']; $c = $ref['COLUMN_NAME'];
            $q = $pdo->prepare("SELECT COUNT(*) as c FROM `$t` WHERE `$c` IN (SELECT id FROM users WHERE $roleCondition)");
            $q->execute();
            $r = $q->fetch(PDO::FETCH_ASSOC);
            echo "Would delete from $t where $c in targeted users: " . ((int)$r['c'] ?? 0) . "\n";
        }
        echo "Would delete $cnt rows from users table where $roleCondition\n";
        exit(0);
    }

    echo "Beginning transaction to delete child rows and users...\n";
    $pdo->beginTransaction();

    foreach ($refs as $ref) {
        $t = $ref['TABLE_NAME']; $c = $ref['COLUMN_NAME'];
        if (strtolower($t) === 'users') continue;
        echo "Deleting from $t where $c references targeted users... ";
        $del = $pdo->prepare("DELETE FROM `$t` WHERE `$c` IN (SELECT id FROM users WHERE $roleCondition)");
        $del->execute();
        $affected = $del->rowCount();
        echo "deleted: $affected\n";
    }

    echo "Deleting users rows... ";
    $d = $pdo->prepare("DELETE FROM users WHERE $roleCondition");
    $d->execute();
    $deletedUsers = $d->rowCount();
    echo "users_deleted: $deletedUsers\n";

    $pdo->commit();
    echo "Force delete of participants completed successfully.\n";
    exit(0);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo "Error during force delete: " . $e->getMessage() . "\n";
    // Provide simple diagnostics counts
    try {
        if (!isset($refs)) {
            $stmt2 = $pdo->prepare("SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE
                WHERE REFERENCED_TABLE_SCHEMA = :db AND REFERENCED_TABLE_NAME = 'users' AND REFERENCED_COLUMN_NAME = 'id'");
            $stmt2->execute([':db' => DatabaseConfig::$dbname]);
            $refs = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        }
        $diag = [];
        foreach ($refs as $r) {
            $t = $r['TABLE_NAME']; $c = $r['COLUMN_NAME'];
            $q = $pdo->prepare("SELECT COUNT(*) as c FROM `$t` WHERE `$c` IN (SELECT id FROM users WHERE $roleCondition)");
            $q->execute();
            $row = $q->fetch(PDO::FETCH_ASSOC);
            $diag[$t] = (int)($row['c'] ?? 0);
        }
        echo "Diagnostics remaining child counts: " . json_encode($diag, JSON_PRETTY_PRINT) . "\n";
    } catch (Exception $inner) {
        echo "Diagnostics error: " . $inner->getMessage() . "\n";
    }
    exit(2);
}

?>
