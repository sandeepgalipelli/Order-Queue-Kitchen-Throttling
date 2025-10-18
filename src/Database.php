<?php
/**
 * Database Connection Helper Class
 * 
 * Provides a singleton pattern for database connections
 * Supports both PDO and MySQLi
 */

class Database
{
    private static ?PDO $pdoInstance = null;
    private static ?mysqli $mysqliInstance = null;
    
    /**
     * Get PDO instance (singleton)
     * 
     * @return PDO
     * @throws PDOException
     */
    public static function getPDO(): PDO
    {
        if (self::$pdoInstance === null) {
            $host = getenv('DB_HOST') ?: 'mysql';
            $port = getenv('DB_PORT') ?: '3306';
            $database = getenv('DB_DATABASE') ?: 'myapp';
            $username = getenv('DB_USERNAME') ?: 'root';
            $password = getenv('DB_PASSWORD') ?: 'root_password';
            
            $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false,
            ];
            
            self::$pdoInstance = new PDO($dsn, $username, $password, $options);
        }
        
        return self::$pdoInstance;
    }
    
    /**
     * Get MySQLi instance (singleton)
     * 
     * @return mysqli
     * @throws Exception
     */
    public static function getMySQLi(): mysqli
    {
        if (self::$mysqliInstance === null) {
            $host = getenv('DB_HOST') ?: 'mysql';
            $username = getenv('DB_USERNAME') ?: 'root';
            $password = getenv('DB_PASSWORD') ?: 'root_password';
            $database = getenv('DB_DATABASE') ?: 'myapp';
            $port = (int)(getenv('DB_PORT') ?: '3306');
            
            self::$mysqliInstance = new mysqli($host, $username, $password, $database, $port);
            
            if (self::$mysqliInstance->connect_error) {
                throw new Exception('MySQLi Connection Error: ' . self::$mysqliInstance->connect_error);
            }
            
            self::$mysqliInstance->set_charset('utf8mb4');
        }
        
        return self::$mysqliInstance;
    }
    
    /**
     * Execute a query and return all results (PDO)
     * 
     * @param string $query
     * @param array $params
     * @return array
     */
    public static function fetchAll(string $query, array $params = []): array
    {
        $pdo = self::getPDO();
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Execute a query and return one result (PDO)
     * 
     * @param string $query
     * @param array $params
     * @return array|false
     */
    public static function fetchOne(string $query, array $params = [])
    {
        $pdo = self::getPDO();
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    /**
     * Execute an INSERT/UPDATE/DELETE query (PDO)
     * 
     * @param string $query
     * @param array $params
     * @return int Number of affected rows
     */
    public static function execute(string $query, array $params = []): int
    {
        $pdo = self::getPDO();
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
    
    /**
     * Get the last inserted ID (PDO)
     * 
     * @return string
     */
    public static function lastInsertId(): string
    {
        return self::getPDO()->lastInsertId();
    }
    
    /**
     * Close all connections
     */
    public static function closeAll(): void
    {
        self::$pdoInstance = null;
        
        if (self::$mysqliInstance !== null) {
            self::$mysqliInstance->close();
            self::$mysqliInstance = null;
        }
    }
}

