<?php
/**
 * SIMPLE CONNECTION TEST
 * This file tests basic connectivity without complex logic
 */

// Enable error display
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Connection Test</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .info { color: blue; }
        h1 { color: #014421; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🔧 Admin Panel Connection Test</h1>";

// Test 1: PHP Version
echo "<div class='box'>";
echo "<h3>1. PHP Version</h3>";
$php_version = phpversion();
if (version_compare($php_version, '7.0.0', '>=')) {
    echo "<p class='success'>✓ PHP Version: $php_version (OK)</p>";
} else {
    echo "<p class='error'>✗ PHP Version: $php_version (Too old, need 7.0+)</p>";
}
echo "</div>";

// Test 2: Config File
echo "<div class='box'>";
echo "<h3>2. Configuration File</h3>";
if (file_exists('../config.php')) {
    echo "<p class='success'>✓ config.php found</p>";
    require_once '../config.php';
    echo "<p class='info'>Database: " . DB_NAME . "</p>";
    echo "<p class='info'>Host: " . DB_HOST . "</p>";
} else {
    echo "<p class='error'>✗ config.php NOT FOUND</p>";
    echo "<p>Expected location: " . dirname(__FILE__) . "/../config.php</p>";
    die("</div></body></html>");
}
echo "</div>";

// Test 3: Database Connection
echo "<div class='box'>";
echo "<h3>3. Database Connection</h3>";
try {
    $test_conn = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, 
        DB_USER, 
        DB_PASS
    );
    $test_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Database connected successfully</p>";
    
    // Test query
    $stmt = $test_conn->query("SELECT COUNT(*) as count FROM users");
    $count = $stmt->fetch()['count'];
    echo "<p class='info'>Total users in database: $count</p>";
    
} catch(PDOException $e) {
    echo "<p class='error'>✗ Database connection failed</p>";
    echo "<p class='error'>Error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Common fixes:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure MySQL is running in XAMPP</li>";
    echo "<li>Check if database 'aurelia_coffee' exists in phpMyAdmin</li>";
    echo "<li>Verify credentials in config.php</li>";
    echo "</ul>";
}
echo "</div>";

// Test 4: Admin User Check
echo "<div class='box'>";
echo "<h3>4. Admin User Check</h3>";
try {
    $stmt = $pdo->query("SELECT * FROM users WHERE role = 'admin' LIMIT 1");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p class='success'>✓ Admin user found</p>";
        echo "<p class='info'>Email: " . htmlspecialchars($admin['email']) . "</p>";
        echo "<p class='info'>Name: " . htmlspecialchars($admin['name']) . "</p>";
    } else {
        echo "<p class='error'>✗ No admin user found</p>";
        echo "<p><strong>Creating default admin...</strong></p>";
        
        $default_pass = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin', 'admin@aureliacoffee.com', $default_pass, 'admin']);
        
        echo "<p class='success'>✓ Default admin created!</p>";
        echo "<p class='info'>Email: admin@aureliacoffee.com</p>";
        echo "<p class='info'>Password: admin123</p>";
    }
} catch(PDOException $e) {
    echo "<p class='error'>✗ Error: " . $e->getMessage() . "</p>";
}
echo "</div>";

// Test 5: Session
echo "<div class='box'>";
echo "<h3>5. Session Status</h3>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p class='success'>✓ Session is active</p>";
    if (isset($_SESSION['user_id'])) {
        echo "<p class='info'>Logged in as: " . htmlspecialchars($_SESSION['user_name'] ?? 'Unknown') . "</p>";
        echo "<p class='info'>Role: " . htmlspecialchars($_SESSION['role'] ?? 'Unknown') . "</p>";
    } else {
        echo "<p class='info'>Not logged in</p>";
    }
} else {
    echo "<p class='error'>✗ Session not active</p>";
}
echo "</div>";

// Test 6: File Permissions
echo "<div class='box'>";
echo "<h3>6. Required Files</h3>";
$required_files = [
    'login.php' => 'Admin login page',
    'index.php' => 'Admin dashboard',
    'includes/sidebar.php' => 'Sidebar navigation',
    'includes/topbar.php' => 'Top navigation'
];

$all_exist = true;
foreach ($required_files as $file => $description) {
    if (file_exists($file)) {
        echo "<p class='success'>✓ $file ($description)</p>";
    } else {
        echo "<p class='error'>✗ $file NOT FOUND ($description)</p>";
        $all_exist = false;
    }
}

if ($all_exist) {
    echo "<p class='success'><strong>All required files exist!</strong></p>";
}
echo "</div>";

// Final Instructions
echo "<div class='box' style='background: #e8f5e9;'>";
echo "<h3>✅ Next Steps</h3>";
echo "<ol>";
echo "<li>If all tests passed, go to: <a href='login.php'><strong>Admin Login Page</strong></a></li>";
echo "<li>Use credentials: <code>admin@aureliacoffee.com</code> / <code>admin123</code></li>";
echo "<li>After login, you'll see the admin dashboard</li>";
echo "</ol>";
echo "</div>";

echo "<div class='box' style='background: #fff3e0;'>";
echo "<h3>🔗 Quick Links</h3>";
echo "<ul>";
echo "<li><a href='login.php'>Admin Login</a></li>";
echo "<li><a href='debug.php'>Full Debug Tool</a></li>";
echo "<li><a href='../index.php'>Back to Website</a></li>";
echo "<li><a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>";
echo "</ul>";
echo "</div>";

echo "</body></html>";
?>
