<?php
require_once __DIR__ . '/../app/config/database.php';
header('Content-Type: application/json; charset=utf-8');
try{
    // Accept either JSON body or form-encoded POST
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    if (!$data) {
        // fallback to $_POST (form submission)
        $data = $_POST;
    }
    if (!$data) throw new Exception('Invalid request: missing id or email');

    // Allow test calls by email: if email provided, resolve to id
    if (empty($data['id']) && !empty($data['email'])) {
        $tmpPdo = DatabaseConfig::getConnection();
        $s = $tmpPdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $s->execute([':email' => $data['email']]);
        $row = $s->fetch(PDO::FETCH_ASSOC);
        if (!$row) throw new Exception('User not found for provided email');
        $id = (int)$row['id'];
    } else {
        if (empty($data['id'])) throw new Exception('Invalid request: missing id');
        $id = (int)$data['id'];
    }

    $pdo = DatabaseConfig::getConnection();

    // Known child tables referencing users.id — keep explicit list for reliability
    $childTables = [
        'event_participants' => 'user_id',
        'event_registrations' => 'user_id',
        // add other known tables here if present in your schema
    ];

    $pdo->beginTransaction();

    $deletedCounts = [];
    // First, remove rows from known child tables
    foreach ($childTables as $table => $col) {
        // ensure identifiers are safe (no backticks allowed in array keys)
        $safeTable = str_replace('`','',$table);
        $safeCol = str_replace('`','',$col);
        try {
            $d = $pdo->prepare("DELETE FROM `$safeTable` WHERE `$safeCol` = :id");
            $d->execute([':id' => $id]);
            $deletedCounts[$safeTable] = $d->rowCount();
        } catch (Exception $inner) {
            // ignore per-table delete errors for now, we'll provide diagnostics below
            $deletedCounts[$safeTable] = 'error';
        }
    }

    // Next, attempt to delete any other FK-referencing rows discovered dynamically
    $sql = "SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE
            WHERE REFERENCED_TABLE_SCHEMA = :db AND REFERENCED_TABLE_NAME = 'users' AND REFERENCED_COLUMN_NAME = 'id'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':db' => DatabaseConfig::$dbname]);
    $refs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($refs as $ref) {
        $table = $ref['TABLE_NAME'];
        $col = $ref['COLUMN_NAME'];
        if (strtolower($table) === 'users') continue;
        $safeTable = str_replace('`','',$table);
        $safeCol = str_replace('`','',$col);
        // Skip tables already handled
        if (isset($deletedCounts[$safeTable])) continue;
        try {
            $d = $pdo->prepare("DELETE FROM `$safeTable` WHERE `$safeCol` = :id");
            $d->execute([':id' => $id]);
            $deletedCounts[$safeTable] = $d->rowCount();
        } catch (Exception $inner) {
            $deletedCounts[$safeTable] = 'error';
        }
    }

    // Finally delete the user
    $delUser = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $delUser->execute([':id' => $id]);
    $userDeleted = $delUser->rowCount();

    if ($userDeleted === 0) {
        // nothing deleted — maybe user didn't exist
        $pdo->rollBack();
        throw new Exception('User not found or already deleted');
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'deleted_child_counts' => $deletedCounts, 'user_deleted' => $userDeleted]);
}catch(Exception $e){
    if(isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    http_response_code(400);
    // Provide additional diagnostics for FK deletion issues when possible
    $err = $e->getMessage();
    $diagnostics = [];
    try {
        // If it's a referential integrity error, collect remaining child counts
        if (strpos($err, '23000') !== false || stripos($err, 'foreign key') !== false || strpos($err, '1451') !== false) {
            $pdo2 = DatabaseConfig::getConnection();
            $counts = [];
            foreach (['event_participants','event_registrations','comments','votes'] as $t) {
                try {
                    $c = $pdo2->prepare("SELECT COUNT(*) as c FROM `$t` WHERE `user_id` = :id");
                    $c->execute([':id' => $data['id'] ?? $id]);
                    $row = $c->fetch(PDO::FETCH_ASSOC);
                    $counts[$t] = (int)($row['c'] ?? 0);
                } catch (Exception $x) {
                    $counts[$t] = 'error';
                }
            }
            $diagnostics['remaining_child_counts'] = $counts;

            // Perform a forced delete: temporarily disable FK checks and remove any referencing rows, then delete the user
            try {
                // Use a separate connection to run force steps
                $pdof = DatabaseConfig::getConnection();
                $pdof->exec('SET FOREIGN_KEY_CHECKS=0');

                // Delete from known child tables first
                foreach (['event_participants','event_registrations','comments','votes'] as $t) {
                    try {
                        $stmtDel = $pdof->prepare("DELETE FROM `$t` WHERE `user_id` = :id");
                        $stmtDel->execute([':id' => $data['id'] ?? $id]);
                        $diagnostics['force_deleted'][$t] = $stmtDel->rowCount();
                    } catch (Exception $ix) {
                        $diagnostics['force_deleted'][$t] = 'error';
                    }
                }

                // Also delete from any other tables discovered in information_schema
                $refStmt = $pdof->prepare("SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE
                    WHERE REFERENCED_TABLE_SCHEMA = :db AND REFERENCED_TABLE_NAME = 'users' AND REFERENCED_COLUMN_NAME = 'id'");
                $refStmt->execute([':db' => DatabaseConfig::$dbname]);
                $refRows = $refStmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($refRows as $r) {
                    $tname = $r['TABLE_NAME'];
                    $col = $r['COLUMN_NAME'];
                    if (strtolower($tname) === 'users') continue;
                    try {
                        $stmtDel = $pdof->prepare("DELETE FROM `" . str_replace('`','',$tname) . "` WHERE `" . str_replace('`','',$col) . "` = :id");
                        $stmtDel->execute([':id' => $data['id'] ?? $id]);
                        $diagnostics['force_deleted'][$tname] = ($diagnostics['force_deleted'][$tname] ?? 0) + $stmtDel->rowCount();
                    } catch (Exception $ix) {
                        $diagnostics['force_deleted'][$tname] = ($diagnostics['force_deleted'][$tname] ?? 'error');
                    }
                }

                // Delete the user record
                try {
                    $del = $pdof->prepare('DELETE FROM users WHERE id = :id');
                    $del->execute([':id' => $data['id'] ?? $id]);
                    $diagnostics['force_user_deleted'] = $del->rowCount();
                } catch (Exception $ux) {
                    $diagnostics['force_user_error'] = $ux->getMessage();
                }

                $pdof->exec('SET FOREIGN_KEY_CHECKS=1');

                echo json_encode(['success' => true, 'forced' => true, 'diagnostics' => $diagnostics, 'note' => 'Performed forced deletion (FK checks temporarily disabled).']);
                return;
            } catch (Exception $fx) {
                $diagnostics['force_error'] = $fx->getMessage();
            }
        }
    } catch (Exception $ignore) {}

    echo json_encode(['success'=>false,'error'=>$err,'diagnostics'=>$diagnostics]);
}
