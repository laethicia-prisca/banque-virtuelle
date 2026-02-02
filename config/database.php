<?php
/**
 * Database Configuration
 * 
 * PDO database connection configuration for MySQL
 * Implements singleton pattern for single database connection
 */

class Database {
    // Database credentials - CHANGE THESE FOR PRODUCTION
    private $host = 'localhost';
    private $db_name = 'virtual_banking';
    private $username = 'root';
    private $password = '';  // Default XAMPP password is empty
    private $charset = 'utf8mb4';
    
    // PDO connection instance
    private $conn = null;
    private static $instance = null;
    
    /**
     * Private constructor to prevent multiple instances
     */
    private function __construct() {
        // Constructor is private for singleton pattern
    }
    
    /**
     * Get singleton database instance
     * 
     * @return Database Single instance of Database class
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Get PDO database connection
     * 
     * @return PDO|null Database connection or null on failure
     */
    public function getConnection() {
        if ($this->conn !== null) {
            return $this->conn;
        }
        
        try {
            // Create DSN (Data Source Name)
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            
            // PDO options for better security and error handling
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Throw exceptions on errors
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Fetch associative arrays
                PDO::ATTR_EMULATE_PREPARES   => false,                    // Use real prepared statements
                PDO::ATTR_PERSISTENT         => false,                    // Don't use persistent connections
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$this->charset} COLLATE utf8mb4_unicode_ci"
            ];
            
            // Create new PDO connection
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch (PDOException $e) {
            // Log error (in production, log to file instead of displaying)
            error_log("Database Connection Error: " . $e->getMessage());
            
            // Display user-friendly error in development
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                die("Database Connection Failed: " . $e->getMessage());
            } else {
                die("Database connection failed. Please contact administrator.");
            }
        }
        
        return $this->conn;
    }
    
    /**
     * Close database connection
     */
    public function closeConnection() {
        $this->conn = null;
    }
    
    /**
     * Prevent cloning of singleton instance
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization of singleton instance
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
