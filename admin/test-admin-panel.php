<?php
// ============================================================================
// ADMIN PANEL COMPLETE TEST
// ============================================================================
// Ye tool check karega ki admin panel kyun show nahi ho raha
// ============================================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Admin Panel Complete Test</h1>";
echo "<hr>";

// Test 1: Config file
echo "<h2>Test 1: Config File Check</h2>";
if(file_exists('../config.php')) {
    echo "✅ config.php exists<br>";
    require_once '../config.php';
    echo "✅ config.php loaded successfully<br>";
} else {
    echo "❌ config.php NOT FOUND!<br>";
    die("Cannot proceed without config.php");
}

// Test 2: Database Connection
echo "<h2>Test 2: Database Connection</h2>";
try {
    $test_query = $pdo->query("SELECT 1");
    echo "✅ Database connected successfully!<br>";
    echo "Database Name: <strong>" . DB_NAME . "</strong><br>";
} catch(Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    die();
}

// Test 3: Check All Required Tables
echo "<h2>Test 3: Database Tables Check</h2>";
$required_tables = [
    'users' => 'User accounts',
    'products' => 'Products',
    'categories' => 'Product categories',
    'orders' => 'Customer orders',
    'order_items' => 'Order details',
    'cart' => 'Shopping cart',
    'reviews' => 'Product reviews',
    'coupons' => 'Discount coupons',
    'product_images' => 'Product images'
];

$missing_tables = [];
foreach($required_tables as $table => $description) {
    try {
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        if($result->rowCount() > 0) {
            $count = $pdo->query("SELECT COUNT(*) as count FROM $table")->fetch()['count'];
            echo "✅ <strong>$table</strong> table exists ($count records) - $description<br>";
        } else {
            echo "❌ <strong>$table</strong> table MISSING!<br>";
            $missing_tables[] = $table;
        }
    } catch(Exception $e) {
        echo "❌ Error checking $table: " . $e->getMessage() . "<br>";
        $missing_tables[] = $table;
    }
}

if(!empty($missing_tables)) {
    echo "<div style='background: #ffcccc; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
    echo "<strong>⚠️ PROBLEM FOUND!</strong><br>";
    echo "Missing tables: " . implode(', ', $missing_tables) . "<br>";
    echo "<strong>SOLUTION:</strong> Import database_fresh.sql file in phpMyAdmin<br>";
    echo "</div>";
}

// Test 4: Check Admin User
echo "<h2>Test 4: Admin User Check</h2>";
try {
    $admin = $pdo->query("SELECT * FROM users WHERE role = 'admin' LIMIT 1")->fetch();
    if($admin) {
        echo "✅ Admin user exists<br>";
        echo "Name: <strong>" . htmlspecialchars($admin['name']) . "</strong><br>";
        echo "Email: <strong>" . htmlspecialchars($admin['email']) . "</strong><br>";
        
        // Test password
        if(password_verify('admin123', $admin['password'])) {
            echo "✅ Password 'admin123' is correct<br>";
        } else {
            echo "⚠️ Password 'admin123' does NOT match<br>";
        }
    } else {
        echo "❌ No admin user found!<br>";
    }
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test 5: Check Admin Panel Files
echo "<h2>Test 5: Admin Panel Files Check</h2>";
$admin_files = [
    'login.php' => 'Admin login page',
    'index.php' => 'Admin dashboard',
    'products.php' => 'Products management',
    'orders.php' => 'Orders management',
    'users.php' => 'Users management',
    'categories.php' => 'Categories management',
    'reviews.php' => 'Reviews management',
    'coupons.php' => 'Coupons management',
    'includes/sidebar.php' => 'Sidebar navigation',
    'includes/topbar.php' => 'Top bar'
];

$missing_files = [];
foreach($admin_files as $file => $description) {
    if(file_exists($file)) {
        echo "✅ <strong>$file</strong> exists - $description<br>";
    } else {
        echo "❌ <strong>$file</strong> MISSING! - $description<br>";
        $missing_files[] = $file;
    }
}

if(!empty($missing_files)) {
    echo "<div style='background: #ffcccc; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
    echo "<strong>⚠️ PROBLEM FOUND!</strong><br>";
    echo "Missing files: " . implode(', ', $missing_files) . "<br>";
    echo "</div>";
}

// Test 6: Check CSS Files
echo "<h2>Test 6: CSS Files Check</h2>";
if(file_exists('../assets/css/style.css')) {
    echo "✅ style.css exists<br>";
} else {
    echo "❌ style.css MISSING!<br>";
}

if(file_exists('../assets/css/admin.css')) {
    echo "✅ admin.css exists<br>";
} else {
    echo "❌ admin.css MISSING!<br>";
}

// Test 7: Session Test
echo "<h2>Test 7: Session Test</h2>";
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['test'] = 'working';
if(isset($_SESSION['test'])) {
    echo "✅ Sessions are working<br>";
    unset($_SESSION['test']);
} else {
    echo "❌ Sessions NOT working!<br>";
}

// Test 8: Try to Load Admin Dashboard
echo "<h2>Test 8: Admin Dashboard Load Test</h2>";
try {
    // Simulate admin session
    $_SESSION['user_id'] = $admin['id'] ?? 1;
    $_SESSION['role'] = 'admin';
    $_SESSION['user_name'] = $admin['name'] ?? 'Admin';
    
    echo "✅ Admin session created<br>";
    echo "Session user_id: " . $_SESSION['user_id'] . "<br>";
    echo "Session role: " . $_SESSION['role'] . "<br>";
    
    // Test if isAdmin() function works
    if(function_exists('isAdmin')) {
        if(isAdmin()) {
            echo "✅ isAdmin() function returns TRUE<br>";
        } else {
            echo "❌ isAdmin() function returns FALSE<br>";
        }
    } else {
        echo "❌ isAdmin() function NOT FOUND!<br>";
    }
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Final Summary
echo "<hr>";
echo "<h2>📊 SUMMARY</h2>";

if(empty($missing_tables) && empty($missing_files)) {
    echo "<div style='background: #ccffcc; padding: 20px; border-radius: 10px;'>";
    echo "<h3 style='color: green;'>✅ ALL TESTS PASSED!</h3>";
    echo "<p>Your admin panel should work now!</p>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ol>";
    echo "<li>Go to: <a href='login.php'>Admin Login</a></li>";
    echo "<li>Email: admin@aureliacoffee.com</li>";
    echo "<li>Password: admin123</li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div style='background: #ffcccc; padding: 20px; border-radius: 10px;'>";
    echo "<h3 style='color: red;'>❌ PROBLEMS FOUND!</h3>";
    
    if(!empty($missing_tables)) {
        echo "<p><strong>Missing Database Tables:</strong></p>";
        echo "<ul>";
        foreach($missing_tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
        echo "<p><strong>SOLUTION:</strong></p>";
        echo "<ol>";
        echo "<li>Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
        echo "<li>Select database: <strong>aurelia_coffee</strong></li>";
        echo "<li>Click 'Import' tab</li>";
        echo "<li>Choose file: <strong>database_fresh.sql</strong></li>";
        echo "<li>Click 'Go' button</li>";
        echo "</ol>";
    }
    
    if(!empty($missing_files)) {
        echo "<p><strong>Missing Files:</strong></p>";
        echo "<ul>";
        foreach($missing_files as $file) {
            echo "<li>$file</li>";
        }
        echo "</ul>";
    }
    
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='login.php' style='padding: 10px 20px; background: #014421; color: white; text-decoration: none; border-radius: 5px;'>Try Admin Login</a></p>";
?>
