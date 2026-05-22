<?php
/**
 * ADMIN PANEL DEBUG TOOL
 * Use this file to diagnose admin panel issues
 * Access: http://localhost/coffee-shop/admin/debug.php
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Admin Panel Debug Tool</h1>";
echo "<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;} .info{color:blue;} pre{background:#f4f4f4;padding:10px;border-radius:5px;}</style>";

// Test 1: Check if config.php exists
echo "<h2>1. Checking config.php</h2>";
if(file_exists('../config.php')) {
    echo "<p class='success'>✓ config.php exists</p>";
    require_once '../config.php';
} else {
    echo "<p class='error'>✗ config.php NOT FOUND</p>";
    die("Cannot proceed without config.php");
}

// Test 2: Check database connection
echo "<h2>2. Database Connection</h2>";
try {
    $test_pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    echo "<p class='success'>✓ Database connection successful</p>";
    echo "<p class='info'>Database: " . DB_NAME . "</p>";
} catch(PDOException $e) {
    echo "<p class='error'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test 3: Check if users table exists
echo "<h2>3. Checking Users Table</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $count = $stmt->fetch()['count'];
    echo "<p class='success'>✓ Users table exists with {$count} users</p>";
} catch(PDOException $e) {
    echo "<p class='error'>✗ Users table error: " . $e->getMessage() . "</p>";
}

// Test 4: Check for admin users
echo "<h2>4. Checking Admin Users</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, email, role FROM users WHERE role = 'admin'");
    $admins = $stmt->fetchAll();
    
    if(count($admins) > 0) {
        echo "<p class='success'>✓ Found " . count($admins) . " admin user(s)</p>";
        echo "<table border='1' cellpadding='10' style='border-collapse:collapse;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
        foreach($admins as $admin) {
            echo "<tr>";
            echo "<td>{$admin['id']}</td>";
            echo "<td>{$admin['name']}</td>";
            echo "<td>{$admin['email']}</td>";
            echo "<td>{$admin['role']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='error'>✗ No admin users found in database</p>";
        echo "<p class='info'>Creating default admin user...</p>";
        
        // Create default admin
        $default_password = password_hash('admin123', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin', 'admin@aureliacoffee.com', $default_password, 'admin']);
        echo "<p class='success'>✓ Default admin created: admin@aureliacoffee.com / admin123</p>";
    }
} catch(PDOException $e) {
    echo "<p class='error'>✗ Error checking admins: " . $e->getMessage() . "</p>";
}

// Test 5: Check session
echo "<h2>5. Session Status</h2>";
if(session_status() === PHP_SESSION_ACTIVE) {
    echo "<p class='success'>✓ Session is active</p>";
    echo "<p class='info'>Session ID: " . session_id() . "</p>";
    
    if(isset($_SESSION['user_id'])) {
        echo "<p class='success'>✓ User is logged in</p>";
        echo "<pre>";
        print_r([
            'user_id' => $_SESSION['user_id'],
            'user_name' => $_SESSION['user_name'] ?? 'Not set',
            'user_email' => $_SESSION['user_email'] ?? 'Not set',
            'role' => $_SESSION['role'] ?? 'Not set'
        ]);
        echo "</pre>";
    } else {
        echo "<p class='error'>✗ No user logged in</p>";
    }
} else {
    echo "<p class='error'>✗ Session is not active</p>";
}

// Test 6: Check file permissions
echo "<h2>6. File Permissions</h2>";
$files_to_check = [
    '../config.php',
    'index.php',
    'login.php',
    'includes/sidebar.php',
    'includes/topbar.php'
];

foreach($files_to_check as $file) {
    if(file_exists($file)) {
        $perms = substr(sprintf('%o', fileperms($file)), -4);
        echo "<p class='success'>✓ {$file} - Permissions: {$perms}</p>";
    } else {
        echo "<p class='error'>✗ {$file} - NOT FOUND</p>";
    }
}

// Test 7: Check PHP version
echo "<h2>7. PHP Environment</h2>";
echo "<p class='info'>PHP Version: " . phpversion() . "</p>";
echo "<p class='info'>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p class='info'>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";

// Test 8: Test password verification
echo "<h2>8. Password Verification Test</h2>";
$test_password = 'admin123';
$test_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
if(password_verify($test_password, $test_hash)) {
    echo "<p class='success'>✓ Password verification working correctly</p>";
} else {
    echo "<p class='error'>✗ Password verification failed</p>";
}

// Test 9: Check SITE_URL
echo "<h2>9. Site Configuration</h2>";
echo "<p class='info'>SITE_URL: " . SITE_URL . "</p>";
echo "<p class='info'>Current URL: " . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}</p>";

// Test 10: Recommendations
echo "<h2>10. Recommendations</h2>";
echo "<ul>";
echo "<li>Admin Login URL: <a href='login.php'>http://localhost/coffee-shop/admin/login.php</a></li>";
echo "<li>Admin Dashboard URL: <a href='index.php'>http://localhost/coffee-shop/admin/index.php</a></li>";
echo "<li>Default Credentials: admin@aureliacoffee.com / admin123</li>";
echo "</ul>";

echo "<hr>";
echo "<p><strong>Debug completed!</strong> If you see any errors above, fix them first.</p>";
?>
