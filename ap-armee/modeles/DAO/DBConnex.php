<?php
/**
 * ═══════════════════════════════════════════════════════════════════════════════
 * DATABASE CONNECTION CLASS
 * ═══════════════════════════════════════════════════════════════════════════════
 * 
 * Manages the database connection using PDO with singleton pattern
 */

class DBConnex {
    private static ?DBConnex $instance = null;
    private PDO $pdo;
    
    private function __construct() {
        // Database configuration
        $host = 'localhost';
        $db = 'aparmee';
        $user = 'root';
        $password = '';
        $charset = 'utf8mb4';
        
        try {
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $this->pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            throw new Exception('Unable to connect to database');
        }
    }
    
    /**
     * Get the singleton instance of the database connection
     * @return DBConnex
     */
    public static function getInstance(): DBConnex {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Get the PDO instance
     * @return PDO
     */
    public function getPDO(): PDO {
        return $this->pdo;
    }
    
    /**
     * Execute a query
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     */
    public function query(string $sql, array $params = []): PDOStatement {
        if (empty($params)) {
            return $this->pdo->query($sql);
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    /**
     * Prepare a statement
     * @param string $sql
     * @return PDOStatement
     */
    public function prepare(string $sql): PDOStatement {
        return $this->pdo->prepare($sql);
    }
    
    /**
     * Close the connection (optional)
     */
    public function disconnect(): void {
        $this->pdo = null;
    }
}
?>
