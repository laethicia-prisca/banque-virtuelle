<?php
/**
 * Transaction Model
 * 
 * Handles all transaction-related database operations
 * Manages deposits, withdrawals, and transfers with ACID properties
 */

class Transaction {
    private $conn;
    private $table = 'transactions';
    
    // Transaction properties
    public $id;
    public $transaction_ref;
    public $from_account_id;
    public $to_account_id;
    public $transaction_type;
    public $amount;
    public $balance_before;
    public $balance_after;
    public $description;
    public $status;
    public $created_at;
    public $created_by;
    
    /**
     * Constructor
     */
    public function __construct() {
        $database = Database::getInstance();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Process deposit transaction
     * 
     * @param int $account_id Account ID
     * @param float $amount Amount to deposit
     * @param string $description Description
     * @param int $user_id User ID who initiated
     * @return bool|string Transaction reference on success, false on failure
     */
    public function deposit($account_id, $amount, $description, $user_id) {
        try {
            // Start transaction
            $this->conn->beginTransaction();
            
            // Get account
            $accountModel = new Account();
            $account = $accountModel->getAccountById($account_id);
            
            if (!$account || $account['status'] !== 'active') {
                throw new Exception('Account not found or inactive');
            }
            
            if ($amount < MIN_DEPOSIT) {
                throw new Exception('Minimum deposit amount is ' . formatCurrency(MIN_DEPOSIT));
            }
            
            // Get balance before
            $balance_before = $account['balance'];
            $balance_after = $balance_before + $amount;
            
            // Update account balance
            $update_query = "UPDATE accounts SET balance = :balance WHERE id = :id";
            $stmt = $this->conn->prepare($update_query);
            $stmt->bindParam(':balance', $balance_after);
            $stmt->bindParam(':id', $account_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Create transaction record
            $transaction_ref = generateTransactionRef();
            $insert_query = "INSERT INTO {$this->table} 
                            (transaction_ref, to_account_id, transaction_type, amount, balance_before, balance_after, description, status, created_by) 
                            VALUES (:transaction_ref, :to_account_id, 'deposit', :amount, :balance_before, :balance_after, :description, 'completed', :created_by)";
            
            $stmt = $this->conn->prepare($insert_query);
            $stmt->bindParam(':transaction_ref', $transaction_ref);
            $stmt->bindParam(':to_account_id', $account_id, PDO::PARAM_INT);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':balance_before', $balance_before);
            $stmt->bindParam(':balance_after', $balance_after);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':created_by', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Commit transaction
            $this->conn->commit();
            
            return $transaction_ref;
            
        } catch (Exception $e) {
            // Rollback on error
            $this->conn->rollBack();
            error_log("Deposit Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Process withdrawal transaction
     * 
     * @param int $account_id Account ID
     * @param float $amount Amount to withdraw
     * @param string $description Description
     * @param int $user_id User ID who initiated
     * @return bool|string Transaction reference on success, false on failure
     */
    public function withdraw($account_id, $amount, $description, $user_id) {
        try {
            // Start transaction
            $this->conn->beginTransaction();
            
            // Get account
            $accountModel = new Account();
            $account = $accountModel->getAccountById($account_id);
            
            if (!$account || $account['status'] !== 'active') {
                throw new Exception('Account not found or inactive');
            }
            
            if ($amount < MIN_WITHDRAW) {
                throw new Exception('Minimum withdrawal amount is ' . formatCurrency(MIN_WITHDRAW));
            }
            
            // Get balance before
            $balance_before = $account['balance'];
            $balance_after = $balance_before - $amount;
            
            // Check sufficient funds
            if ($balance_after < 0) {
                throw new Exception('Insufficient funds');
            }
            
            // Update account balance
            $update_query = "UPDATE accounts SET balance = :balance WHERE id = :id";
            $stmt = $this->conn->prepare($update_query);
            $stmt->bindParam(':balance', $balance_after);
            $stmt->bindParam(':id', $account_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Create transaction record
            $transaction_ref = generateTransactionRef();
            $insert_query = "INSERT INTO {$this->table} 
                            (transaction_ref, from_account_id, transaction_type, amount, balance_before, balance_after, description, status, created_by) 
                            VALUES (:transaction_ref, :from_account_id, 'withdraw', :amount, :balance_before, :balance_after, :description, 'completed', :created_by)";
            
            $stmt = $this->conn->prepare($insert_query);
            $stmt->bindParam(':transaction_ref', $transaction_ref);
            $stmt->bindParam(':from_account_id', $account_id, PDO::PARAM_INT);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':balance_before', $balance_before);
            $stmt->bindParam(':balance_after', $balance_after);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':created_by', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Commit transaction
            $this->conn->commit();
            
            return $transaction_ref;
            
        } catch (Exception $e) {
            // Rollback on error
            $this->conn->rollBack();
            error_log("Withdrawal Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Process transfer transaction
     * 
     * @param int $from_account_id Source account ID
     * @param string $to_account_number Destination account number
     * @param float $amount Amount to transfer
     * @param string $description Description
     * @param int $user_id User ID who initiated
     * @return bool|string Transaction reference on success, false on failure
     */
    public function transfer($from_account_id, $to_account_number, $amount, $description, $user_id) {
        try {
            // Start transaction
            $this->conn->beginTransaction();
            
            // Get source account
            $accountModel = new Account();
            $from_account = $accountModel->getAccountById($from_account_id);
            
            if (!$from_account || $from_account['status'] !== 'active') {
                throw new Exception('Source account not found or inactive');
            }
            
            // Get destination account
            $to_account = $accountModel->getAccountByNumber($to_account_number);
            
            if (!$to_account || $to_account['status'] !== 'active') {
                throw new Exception('Destination account not found or inactive');
            }
            
            // Check if transferring to same account
            if ($from_account_id == $to_account['id']) {
                throw new Exception('Cannot transfer to the same account');
            }
            
            if ($amount < MIN_TRANSFER) {
                throw new Exception('Minimum transfer amount is ' . formatCurrency(MIN_TRANSFER));
            }
            
            // Check sufficient funds
            if ($from_account['balance'] < $amount) {
                throw new Exception('Insufficient funds');
            }
            
            // Calculate new balances
            $from_balance_before = $from_account['balance'];
            $from_balance_after = $from_balance_before - $amount;
            
            $to_balance_before = $to_account['balance'];
            $to_balance_after = $to_balance_before + $amount;
            
            // Update source account balance
            $update_query = "UPDATE accounts SET balance = :balance WHERE id = :id";
            $stmt = $this->conn->prepare($update_query);
            $stmt->bindParam(':balance', $from_balance_after);
            $stmt->bindParam(':id', $from_account_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Update destination account balance
            $stmt = $this->conn->prepare($update_query);
            $stmt->bindParam(':balance', $to_balance_after);
            $stmt->bindParam(':id', $to_account['id'], PDO::PARAM_INT);
            $stmt->execute();
            
            // Create transaction record
            $transaction_ref = generateTransactionRef();
            $insert_query = "INSERT INTO {$this->table} 
                            (transaction_ref, from_account_id, to_account_id, transaction_type, amount, balance_before, balance_after, description, status, created_by) 
                            VALUES (:transaction_ref, :from_account_id, :to_account_id, 'transfer', :amount, :balance_before, :balance_after, :description, 'completed', :created_by)";
            
            $stmt = $this->conn->prepare($insert_query);
            $stmt->bindParam(':transaction_ref', $transaction_ref);
            $stmt->bindParam(':from_account_id', $from_account_id, PDO::PARAM_INT);
            $stmt->bindParam(':to_account_id', $to_account['id'], PDO::PARAM_INT);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':balance_before', $from_balance_before);
            $stmt->bindParam(':balance_after', $from_balance_after);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':created_by', $user_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Commit transaction
            $this->conn->commit();
            
            return $transaction_ref;
            
        } catch (Exception $e) {
            // Rollback on error
            $this->conn->rollBack();
            error_log("Transfer Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get transaction by ID
     * 
     * @param int $id Transaction ID
     * @return array|false Transaction data or false
     */
    public function getTransactionById($id) {
        $query = "SELECT t.*, 
                         fa.account_number as from_account_number,
                         ta.account_number as to_account_number,
                         u.full_name as created_by_name
                  FROM {$this->table} t
                  LEFT JOIN accounts fa ON t.from_account_id = fa.id
                  LEFT JOIN accounts ta ON t.to_account_id = ta.id
                  LEFT JOIN users u ON t.created_by = u.id
                  WHERE t.id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Get transactions by account ID
     * 
     * @param int $account_id Account ID
     * @param int $limit Number of records
     * @return array Transactions data
     */
    public function getTransactionsByAccountId($account_id, $limit = 10) {
        $query = "SELECT t.*, 
                         fa.account_number as from_account_number,
                         ta.account_number as to_account_number
                  FROM {$this->table} t
                  LEFT JOIN accounts fa ON t.from_account_id = fa.id
                  LEFT JOIN accounts ta ON t.to_account_id = ta.id
                  WHERE t.from_account_id = :from_account_id OR t.to_account_id = :to_account_id
                  ORDER BY t.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':from_account_id', $account_id, PDO::PARAM_INT);
        $stmt->bindParam(':to_account_id', $account_id, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get all transactions with pagination
     * 
     * @param int $page Page number
     * @param int $limit Records per page
     * @param string $search Search term
     * @param string $type Transaction type filter
     * @return array Transactions data
     */
    public function getAllTransactions($page = 1, $limit = 10, $search = '', $type = '') {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT t.*, 
                         fa.account_number as from_account_number,
                         ta.account_number as to_account_number,
                         COALESCE(fu.full_name, 'System') as from_user,
                         COALESCE(tu.full_name, 'External') as to_user
                  FROM {$this->table} t
                  LEFT JOIN accounts fa ON t.from_account_id = fa.id
                  LEFT JOIN accounts ta ON t.to_account_id = ta.id
                  LEFT JOIN users fu ON fa.user_id = fu.id
                  LEFT JOIN users tu ON ta.user_id = tu.id
                  WHERE 1=1";
        
        if (!empty($search)) {
            $query .= " AND (t.transaction_ref LIKE :search OR t.description LIKE :search)";
        }
        
        if (!empty($type)) {
            $query .= " AND t.transaction_type = :type";
        }
        
        $query .= " ORDER BY t.created_at DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $search_param = "%{$search}%";
            $stmt->bindParam(':search', $search_param);
        }
        
        if (!empty($type)) {
            $stmt->bindParam(':type', $type);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get total transactions count
     * 
     * @param string $search Search term
     * @param string $type Transaction type filter
     * @return int Total count
     */
    public function getTotalTransactions($search = '', $type = '') {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        
        if (!empty($search)) {
            $query .= " AND (transaction_ref LIKE :search OR description LIKE :search)";
        }
        
        if (!empty($type)) {
            $query .= " AND transaction_type = :type";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if (!empty($search)) {
            $search_param = "%{$search}%";
            $stmt->bindParam(':search', $search_param);
        }
        
        if (!empty($type)) {
            $stmt->bindParam(':type', $type);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        
        return $result['total'];
    }
    
    /**
     * Get transaction statistics
     * 
     * @return array Statistics data
     */
    public function getTransactionStats() {
        $query = "SELECT 
                    COUNT(*) as total_transactions,
                    SUM(CASE WHEN transaction_type = 'deposit' THEN amount ELSE 0 END) as total_deposits,
                    SUM(CASE WHEN transaction_type = 'withdraw' THEN amount ELSE 0 END) as total_withdrawals,
                    SUM(CASE WHEN transaction_type = 'transfer' THEN amount ELSE 0 END) as total_transfers,
                    COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) as today_transactions,
                    SUM(CASE WHEN DATE(created_at) = CURDATE() THEN amount ELSE 0 END) as today_volume
                  FROM {$this->table}";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Get recent transactions (last 7 days)
     * 
     * @return array Transaction data grouped by date
     */
    public function getRecentTransactions() {
        $query = "SELECT 
                    DATE(created_at) as transaction_date,
                    COUNT(*) as count,
                    SUM(amount) as total_amount
                  FROM {$this->table}
                  WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                  GROUP BY DATE(created_at)
                  ORDER BY transaction_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}
