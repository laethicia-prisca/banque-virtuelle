<?php
/**
 * Application Configuration
 * 
 * Global configuration settings for the Virtual Banking Application
 */

// Error reporting - Set to false in production
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Session configuration
ini_set('session.cookie_httponly', 1);  // Prevent JavaScript access to session cookie
ini_set('session.use_only_cookies', 1);  // Only use cookies for sessions
ini_set('session.cookie_secure', 0);     // Set to 1 if using HTTPS
ini_set('session.cookie_samesite', 'Strict'); // CSRF protection

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application settings
define('APP_NAME', 'Banque Virtuelle');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/virtual-banking/public/');
define('ADMIN_EMAIL', 'admin@banquevirtuelle.com');

// Timezone et localisation
date_default_timezone_set('Europe/Paris');
setlocale(LC_TIME, 'fr_FR.utf8', 'fra');

// Pagination
define('RECORDS_PER_PAGE', 10);

// Transaction settings
define('MIN_DEPOSIT', 10.00);
define('MIN_WITHDRAW', 10.00);
define('MIN_TRANSFER', 1.00);
define('MAX_DAILY_TRANSFER', 50000.00);

// Security settings
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes in seconds
define('CSRF_TOKEN_EXPIRE', 3600); // 1 hour

// Include database configuration
require_once __DIR__ . '/database.php';

/**
 * Autoload classes
 */
spl_autoload_register(function ($class) {
    $directories = [
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/controllers/',
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    if (empty($_SESSION['csrf_token']) || empty($_SESSION['csrf_token_time'])) {
        return false;
    }
    
    // Check if token has expired
    if (time() - $_SESSION['csrf_token_time'] > CSRF_TOKEN_EXPIRE) {
        unset($_SESSION['csrf_token']);
        unset($_SESSION['csrf_token_time']);
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize input data
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper
 */
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Please login to access this page.';
        redirect('login.php');
    }
}

/**
 * Require admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $_SESSION['error'] = 'Access denied. Admin privileges required.';
        redirect('index.php');
    }
}

/**
 * Formater la monnaie
 */
function formatCurrency($amount) {
    return number_format($amount, 0, ',', ' ') . ' MGA';
}

/**
 * Formater la date
 */
function formatDate($date) {
    return strftime('%d %B %Y à %H:%M', strtotime($date));
}

/**
 * Generate account number
 */
function generateAccountNumber() {
    return 'ACC' . time() . rand(1000, 9999);
}

/**
 * Generate transaction reference
 */
function generateTransactionRef() {
    return 'TXN' . date('Ymd') . strtoupper(bin2hex(random_bytes(6)));
}

/**
 * Flash message helpers
 */
function setFlash($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlash() {
    if (isset($_SESSION['flash_message'])) {
        $flash = [
            'type' => $_SESSION['flash_type'] ?? 'info',
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_type'], $_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone
 */
function validatePhone($phone) {
    return preg_match('/^[\+]?[(]?[0-9]{1,3}[)]?[-\s\.]?[(]?[0-9]{1,4}[)]?[-\s\.]?[0-9]{1,4}[-\s\.]?[0-9]{1,9}$/', $phone);
}
