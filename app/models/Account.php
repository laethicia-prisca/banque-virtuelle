<?php
/**
 * Account Model
 * 
 * Handles all account-related database operations
 * Manages account balances, transactions, and account information
 */

class Account {
    private $conn;
    private $table = 'accounts';
    
    // Account properties
    public $id;
    public $user_id;
    public $account_number;
    public $account_type;
    public $balance;
    public $currency;
    public $status;
    public $created_at;
    public $updated_at;
    
    /**
     * Constructor
     */
    public function __construct() {
        $database = Database::getInstance();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Create new account
     * 
     * @return bool|int Account ID on success, false on failure
     */
    public function create() {
        $query = "INSERT INTO {$this->table} 
                  (user_id, account_number, account_type, balance, currency, status) 
                  VALUES (:user_id, :account_number, :account_type, :balance, :currency, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        // Generate account number if not provided
        if (empty($this->account_number)) {
            $this->account_number = generateAccountNumber();
        }
        
        // Set default values
        if (empty($this->balance)) {
            $this->balance = 0.00;
        }
        if (empty($this->currency)) {
            $this->currency = 'USD';
        }
        if (empty($this->status)) {
            $this->status = 'active';
        }
        
        $stmt->bindParam(':user_id', $this->user_id, PDO::PARAM_INT);
        $stmt->bindParam(':account_number', $this->account_number);
        $stmt->bindParam(':account_type', $this->account_type);
        $stmt->bindParam(':balance', $this->balance);
        $stmt->bindParam(':currency', $this->currency);
        $stmt->bindParam(':status', $this->status);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Get account by ID
     * 
     * @param int $id Account ID
     * @return array|false Account data or false
     */
    public function getAccountById($id) {
        $query = "SELECT a.*, u.username, u.full_name, u.email 
                  FROM {$this->table} a
                  JOIN users u ON a.user_id = u.id
                  WHERE a.id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Get account by account number
     * 
     * @param string $account_number Account number
     * @return array|false Account data or false
     */
    public function getAccountByNumber($account_number) {
        $query = "SELECT a.*, u.username, u.full_name, u.email, u.status as user_status 
                  FROM {$this->table} a
                  JOIN users u ON a.user_id = u.id
                  WHERE a.account_number = :account_number 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':account_number', $account_number);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Get accounts by user ID
     * 
     * @param int $user_id User ID
     * @return array Accounts data
     */
    public function getAccountsByUserId($user_id) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get primary account for user
     * 
     * @param int $user_id User ID
     * @return array|false Primary account data or false
     */
    public function getPrimaryAccount($user_id) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE user_id = :user_id AND status = 'active'
                  ORDER BY created_at ASC 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Get all accounts with pagination
     * 
     * @param int $page Page number
     * @param int $limit Records per page
     * @param string $search Search term
     * @return array Accounts data
     */
    public function getAllAccounts($page = 1, $limit = 10, $search = '') {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT a.*, u.username, u.full_name, u.email 
                  FROM {$this->table} a
                  JOIN users u ON a.user_id = u.id";
        
        if (!empty($search)) {
            $query .= " WHERE (a.account_number LIKE :search OR u.username LIKE :search OR u.full_name LIKE :search)";
        }
        
        $query .= " ORDER BY a.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $search_param = "%{$search}%";
            $stmt->bindParam(':search', $search_param);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get total accounts count
     * 
     * @param string $search Search term
     * @return int Total count
     */
    public function getTotalAccounts($search = '') {
        $query = "SELECT COUNT(*) as total 
                  FROM {$this->table} a
                  JOIN users u ON a.user_id = u.id";
        
        if (!empty($search)) {
            $query .= " WHERE (a.account_number LIKE :search OR u.username LIKE :search OR u.full_name LIKE :search)";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $search_param = "%{$search}%";
            $stmt->bindParam(':search', $search_param);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        
        return $result['total'];
    }
    
    /**
     * Update account balance
     * 
     * @param int $account_id Account ID
     * @param float $amount Amount to add (positive) or subtract (negative)
     * @return bool Success status
     */
    public function updateBalance($account_id, $amount) {
        // Get current balance first
        $account = $this->getAccountById($account_id);
        
        if (!$account) {
            return false;
        }
        
        $new_balance = $account['balance'] + $amount;
        
        // Prevent negative balance
        if ($new_balance < 0) {
            return false;
        }
        
        $query = "UPDATE {$this->table} 
                  SET balance = :balance 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':balance', $new_balance);
        $stmt->bindParam(':id', $account_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Update account status
     * 
     * @param int $account_id Account ID
     * @param string $status New status
     * @return bool Success status
     */
    public function updateStatus($account_id, $status) {
        $query = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $account_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Delete account
     * 
     * @param int $account_id Account ID
     * @return bool Success status
     */
    public function deleteAccount($account_id) {
        // Check if account has balance
        $account = $this->getAccountById($account_id);
        
        if ($account && $account['balance'] > 0) {
            return false; // Cannot delete account with balance
        }
        
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $account_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Get account statistics
     * 
     * @return array Statistics data
     */
    public function getAccountStats() {
        $query = "SELECT 
                    COUNT(*) as total_accounts,
                    COUNT(CASE WHEN status = 'active' THEN 1 END) as active_accounts,
                    COUNT(CASE WHEN status = 'frozen' THEN 1 END) as frozen_accounts,
                    COUNT(CASE WHEN status = 'closed' THEN 1 END) as closed_accounts,
                    SUM(balance) as total_balance,
                    AVG(balance) as average_balance
                  FROM {$this->table}";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Check if account number exists
     * 
     * @param string $account_number Account number
     * @return bool
     */
    public function accountNumberExists($account_number) {
        $query = "SELECT id FROM {$this->table} WHERE account_number = :account_number LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':account_number', $account_number);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Get total balance for user
     * 
     * @param int $user_id User ID
     * @return float Total balance
     */
    public function getTotalBalanceByUser($user_id) {
        $query = "SELECT SUM(balance) as total FROM {$this->table} 
                  WHERE user_id = :user_id AND status = 'active'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['total'] ?? 0.00;
    }
}
