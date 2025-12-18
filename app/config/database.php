<?php
class DatabaseConfig {
    public static $host = 'localhost';
    // Database name. Restored to 'techflow' (contains application tables).
    public static $dbname = 'techflow';
    public static $username = 'root';
    public static $password = '';
    
    public static function getConnection() {
        try {
            $conn = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$dbname,
                self::$username,
                self::$password
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch(PDOException $e) {
            // Log error to storage/db_errors.log and rethrow so callers can handle it
            $logPath = __DIR__ . '/../../storage/db_errors.log';
            $msg = '[' . date('Y-m-d H:i:s') . '] Erreur de connexion: ' . $e->getMessage() . PHP_EOL;
            @file_put_contents($logPath, $msg, FILE_APPEND | LOCK_EX);
            throw $e;
        }
    }
}
?>