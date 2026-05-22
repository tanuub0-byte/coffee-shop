<?php
// ============================================================================
// COFFEE HAVEN - Configuration File
// PHP 8+ Compatible | MariaDB/MySQL
// ============================================================================

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aurelia_coffee');

// Site Configuration
define('SITE_NAME', 'AURÉLIA COFFEE LOUNGE');
define('SITE_URL', 'http://localhost/coffee-shop');
define('ADMIN_EMAIL', 'admin@aureliacoffee.com');

// Payment Configuration
define('STRIPE_PUBLIC_KEY', 'pk_test_your_stripe_public_key');
define('STRIPE_SECRET_KEY', 'sk_test_your_stripe_secret_key');
define('PAYPAL_CLIENT_ID', 'your_paypal_sandbox_client_id');
define('PAYPAL_SECRET', 'your_paypal_sandbox_secret');
define('PAYPAL_MODE', 'sandbox');

// Currency Configuration
define('CURRENCY', '₹');
define('CURRENCY_NAME', 'INR');

// Tax & Shipping
define('TAX_RATE', 18);
define('SHIPPING_CHARGE', 50.00);

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection with PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch(PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die("Connection failed. Please check your database configuration.");
}

// ============================================================================
// HELPER FUNCTIONS
// ============================================================================

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    if(!headers_sent()) {
        header("Location: " . $url);
        exit();
    } else {
        echo "<script>window.location.href='" . $url . "';</script>";
        exit();
    }
}

function indianNumberFormat($number) {
    $number = number_format($number, 2, '.', '');
    $parts = explode('.', $number);
    $intPart = $parts[0];
    $decPart = isset($parts[1]) ? '.' . $parts[1] : '.00';
    
    if(strlen($intPart) > 3) {
        $lastThree = substr($intPart, -3);
        $remaining = substr($intPart, 0, -3);
        $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
        $intPart = $remaining . ',' . $lastThree;
    }
    
    return $intPart . $decPart;
}

function formatPrice($price) {
    return CURRENCY . indianNumberFormat($price);
}

function formatPriceIndian($price) {
    return formatPrice($price);
}

// Include helper functions file if exists
if(file_exists(__DIR__ . '/includes/functions.php')) {
    require_once __DIR__ . '/includes/functions.php';
}
?>
