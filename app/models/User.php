<?php
/**
 * User Model
 * 
 * Handles all user-related database operations
 * Implements authentication, registration, and profile management
 */

class User {
    private $conn;
    private $table = 'users';
    
    // User properties
    public $id;
    public $username;
    public $email;
    public $password;
    public $full_name;
    public $phone;
    public $address;
    public $role;
    public $status;
    public $created_at;
    public $updated_at;
    public $last_login;
    
    /**
     * Constructor
     */
    public function __construct() {
        $database = Database::getInstance();
        $this->conn = $database->getConnection();
    }
    
    /**
     * Register new user
     * 
     * @return bool|int User ID on success, false on failure
     */
    public function register() {
        // Check if username exists
        if ($this->usernameExists($this->username)) {
            return false;
        }
        
        // Check if email exists
        if ($this->emailExists($this->email)) {
            return false;
        }
        
        $query = "INSERT INTO {$this->table} 
                  (username, email, password, full_name, phone, address, role, status) 
                  VALUES (:username, :email, :password, :full_name, :phone, :address, :role, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        // Hash password
        $hashed_password = password_hash($this->password, PASSWORD_BCRYPT);
        
        // Bind parameters
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':full_name', $this->full_name);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':role', $this->role);
        $stmt->bindParam(':status', $this->status);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }
    
    /**
     * Login user
     * 
     * @param string $username Username or email
     * @param string $password Password
     * @return array|false User data on success, false on failure
     */
    public function login($username, $password) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE (username = :username1 OR email = :username2) 
                  AND status = 'active' 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username1', $username);
        $stmt->bindParam(':username2', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Update last login
                $this->updateLastLogin($user['id']);
                
                // Remove password from returned data
                unset($user['password']);
                return $user;
            }
        }
        
        return false;
    }
    
    /**
     * Get user by ID
     * 
     * @param int $id User ID
     * @return array|false User data or false
     */
    public function getUserById($id) {
        $query = "SELECT id, username, email, full_name, phone, address, role, status, created_at, last_login 
                  FROM {$this->table} 
                  WHERE id = :id 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Get user by username
     * 
     * @param string $username Username
     * @return array|false User data or false
     */
    public function getUserByUsername($username) {
        $query = "SELECT * FROM {$this->table} WHERE username = :username LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Get all users with pagination
     * 
     * @param int $page Page number
     * @param int $limit Records per page
     * @param string $search Search term
     * @return array Users data
     */
    public function getAllUsers($page = 1, $limit = 10, $search = '') {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT id, username, email, full_name, phone, role, status, created_at, last_login 
                  FROM {$this->table} 
                  WHERE role = 'user'";
        
        if (!empty($search)) {
            $query .= " AND (username LIKE :search OR email LIKE :search OR full_name LIKE :search)";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        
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
     * Get total users count
     * 
     * @param string $search Search term
     * @return int Total count
     */
    public function getTotalUsers($search = '') {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE role = 'user'";
        
        if (!empty($search)) {
            $query .= " AND (username LIKE :search OR email LIKE :search OR full_name LIKE :search)";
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
     * Update user profile
     * 
     * @return bool Success status
     */
    public function updateProfile() {
        $query = "UPDATE {$this->table} 
                  SET full_name = :full_name, 
                      phone = :phone, 
                      address = :address,
                      email = :email
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':full_name', $this->full_name);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Update password
     * 
     * @param int $user_id User ID
     * @param string $new_password New password
     * @return bool Success status
     */
    public function updatePassword($user_id, $new_password) {
        $query = "UPDATE {$this->table} SET password = :password WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Update user status (Admin only)
     * 
     * @param int $user_id User ID
     * @param string $status New status
     * @return bool Success status
     */
    public function updateStatus($user_id, $status) {
        $query = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Delete user (Admin only)
     * 
     * @param int $user_id User ID
     * @return bool Success status
     */
    public function deleteUser($user_id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id AND role = 'user'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Check if username exists
     * 
     * @param string $username Username
     * @return bool
     */
    public function usernameExists($username) {
        $query = "SELECT id FROM {$this->table} WHERE username = :username LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Check if email exists
     * 
     * @param string $email Email
     * @return bool
     */
    public function emailExists($email) {
        $query = "SELECT id FROM {$this->table} WHERE email = :email LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Update last login timestamp
     * 
     * @param int $user_id User ID
     * @return bool Success status
     */
    private function updateLastLogin($user_id) {
        $query = "UPDATE {$this->table} SET last_login = NOW() WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Get user statistics
     * 
     * @return array Statistics data
     */
    public function getUserStats() {
        $query = "SELECT 
                    COUNT(CASE WHEN status = 'active' THEN 1 END) as active_users,
                    COUNT(CASE WHEN status = 'suspended' THEN 1 END) as suspended_users,
                    COUNT(*) as total_users,
                    COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) as new_today
                  FROM {$this->table} 
                  WHERE role = 'user'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch();
    }
}
