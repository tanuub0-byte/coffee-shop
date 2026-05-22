<?php
// ============================================================================
// ADMIN LOGIN DIAGNOSTIC TOOL
// ============================================================================
// This tool will help identify why admin login is not working
// ============================================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Admin Login Diagnostic Tool</h1>";
echo "<hr>";

// Test 1: Database Connection
echo "<h2>Test 1: Database Connection</h2>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=coffeeheaven", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ <strong style='color: green;'>SUCCESS:</strong> Database connected successfully!<br>";
} catch(PDOException $e) {
    echo "❌ <strong style='color: red;'>ERROR:</strong> " . $e->getMessage() . "<br>";
    die("Cannot proceed without database connection.");
}

// Test 2: Check if users table exists
echo "<h2>Test 2: Check Users Table</h2>";
try {
    $result = $pdo->query("SHOW TABLES LIKE 'users'");
    if($result->rowCount() > 0) {
        echo "✅ <strong style='color: green;'>SUCCESS:</strong> Users table exists!<br>";
    } else {
        echo "❌ <strong style='color: red;'>ERROR:</strong> Users table does not exist!<br>";
    }
} catch(PDOException $e) {
    echo "❌ <strong style='color: red;'>ERROR:</strong> " . $e->getMessage() . "<br>";
}

// Test 3: Check admin user exists
echo "<h2>Test 3: Check Admin User</h2>";
try {
    $stmt = $pdo->query("SELECT id, name, email, role FROM users WHERE email = 'admin@coffeeheaven.com'");
    $admin = $stmt->fetch();
    
    if($admin) {
        echo "✅ <strong style='color: green;'>SUCCESS:</strong> Admin user found!<br>";
        echo "<pre>";
        print_r($admin);
        echo "</pre>";
    } else {
        echo "❌ <strong style='color: red;'>ERROR:</strong> Admin user not found!<br>";
        echo "<strong>Creating admin user now...</strong><br>";
        
        // Create admin user
        $password_hash = password_hash('admin123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)")
            ->execute(['Admin User', 'admin@coffeeheaven.com', $password_hash, 'admin']);
        
        echo "✅ <strong style='color: green;'>Admin user created successfully!</strong><br>";
        echo "Email: admin@coffeeheaven.com<br>";
        echo "Password: admin123<br>";
    }
} catch(PDOException $e) {
    echo "❌ <strong style='color: red;'>ERROR:</strong> " . $e->getMessage() . "<br>";
}

// Test 4: Check password hash
echo "<h2>Test 4: Verify Password Hash</h2>";
try {
    $stmt = $pdo->query("SELECT password FROM users WHERE email = 'admin@coffeeheaven.com'");
    $user = $stmt->fetch();
    
    if($user) {
        $stored_hash = $user['password'];
        echo "Stored password hash: " . substr($stored_hash, 0, 30) . "...<br>";
        
        // Test password verification
        if(password_verify('admin123', $stored_hash)) {
            echo "✅ <strong style='color: green;'>SUCCESS:</strong> Password 'admin123' matches the hash!<br>";
        } else {
            echo "❌ <strong style='color: red;'>ERROR:</strong> Password does not match!<br>";
            echo "<strong>Updating password hash...</strong><br>";
            
            $new_hash = password_hash('admin123', PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@coffeeheaven.com'")
                ->execute([$new_hash]);
            
            echo "✅ <strong style='color: green;'>Password updated successfully!</strong><br>";
        }
    }
} catch(PDOException $e) {
    echo "❌ <strong style='color: red;'>ERROR:</strong> " . $e->getMessage() . "<br>";
}

// Test 5: Test complete login flow
echo "<h2>Test 5: Simulate Login</h2>";
try {
    $email = 'admin@coffeeheaven.com';
    $password = 'admin123';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    
    if($admin && password_verify($password, $admin['password'])) {
        echo "✅ <strong style='color: green;'>SUCCESS:</strong> Login simulation successful!<br>";
        echo "User ID: " . $admin['id'] . "<br>";
        echo "Name: " . $admin['name'] . "<br>";
        echo "Email: " . $admin['email'] . "<br>";
        echo "Role: " . $admin['role'] . "<br>";
    } else {
        echo "❌ <strong style='color: red;'>ERROR:</strong> Login simulation failed!<br>";
    }
} catch(PDOException $e) {
    echo "❌ <strong style='color: red;'>ERROR:</strong> " . $e->getMessage() . "<br>";
}

// Test 6: Session test
echo "<h2>Test 6: Session Test</h2>";
session_start();
$_SESSION['test'] = 'Session working!';
if(isset($_SESSION['test'])) {
    echo "✅ <strong style='color: green;'>SUCCESS:</strong> Sessions are working!<br>";
} else {
    echo "❌ <strong style='color: red;'>ERROR:</strong> Sessions not working!<br>";
}

echo "<hr>";
echo "<h2>Summary</h2>";
echo "<p>If all tests passed, your admin login should work now!</p>";
echo "<p><a href='login.php' style='padding: 10px 20px; background: #014421; color: white; text-decoration: none; border-radius: 5px;'>Go to Admin Login</a></p>";
?>
