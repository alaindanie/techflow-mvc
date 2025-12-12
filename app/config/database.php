<?php
class DatabaseConfig {
    public static $host = 'localhost';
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
            die("Erreur de connexion: " . $e->getMessage());
        }
    }
}
?>