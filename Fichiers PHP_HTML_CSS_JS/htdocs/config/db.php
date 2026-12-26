<?php
/**
 * Configuration et connexion à la base de données MySQL
 */

class DB {
    private static $host = "sql113.byethost11.com";
    private static $db = "b11_41190595_db";
    private static $user = "b11_41190595";
    private static $pass = "passer";
    private static $charset = "utf8mb4";
    
    private static $pdo = null;

    /**
     * Établit une connexion PDO à la base de données
     * @return PDO
     */
    public static function connect() {
        if (self::$pdo === null) {
            try {
                $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db . ";charset=" . self::$charset;
                self::$pdo = new PDO(
                    $dsn,
                    self::$user,
                    self::$pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                die("Erreur de connexion à la base de données: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }

    /**
     * Retourne une instance unique de connexion
     * @return PDO
     */
    public static function getInstance() {
        return self::connect();
    }

    /**
     * Ferme la connexion
     */
    public static function disconnect() {
        self::$pdo = null;
    }
}
?>