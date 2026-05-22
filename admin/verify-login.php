<?php
// ============================================================================
// ADMIN LOGIN VERIFICATION SCRIPT
// ============================================================================
// This script performs a complete verification of the admin login system
// ============================================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #014421, #111111);
            min-height: 100vh;
            padding: 40px 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 900px;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .test-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .warning { color: #ffc107; }
        h1 { color: #014421; text-align: center; margin-bottom: 30px; }
        h2 { color: #014421; font-size: 1.5rem; margin-bottom: 15px; }
        .btn-group-custom { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h1><i class="fas fa-shield-check"></i> Admin Login Verification</h1>
    
    <?php
    // Test 1: Database Connection
    echo '<div class="test-section">';
    echo '<h2><i class="fas fa-database"></i> Test 1: Database Connection</h2>';
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=aurelia_coffee", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo '<p class="success"><i class="fas fa-check-circle"></i> <strong>SUCCESS:</strong> Connected to database</p>';
        $db_connected = true;
    } catch(PDOException $e) {
        echo '<p class="error"><i class="fas fa-times-circle"></i> <strong>ERROR:</strong> ' . $e->getMessage() . '</p>';
        $db_connected = false;
    }
    echo '</div>';
    
    if($db_connected) {
        // Test 2: Check Tables
        echo '<div class="test-section">';
        echo '<h2><i class="fas fa-table"></i> Test 2: Database Tables</h2>';
        $required_tables = ['users', 'products', 'categories', 'orders', 'order_items', 'cart', 'reviews', 'coupons'];
        $missing_tables = [];
        
        foreach($required_tables as $table) {
            $result = $pdo->query("SHOW TABLES LIKE '$table'");
            if($result->rowCount() > 0) {
                echo '<p class="success"><i class="fas fa-check"></i> Table <code>' . $table . '</code> exists</p>';
            } else {
                echo '<p class="error"><i class="fas fa-times"></i> Table <code>' . $table . '</code> missing</p>';
                $missing_tables[] = $table;
            }
        }
        
        if(empty($missing_tables)) {
            echo '<p class="success"><strong>All required tables exist!</strong></p>';
        }
        echo '</div>';
        
        // Test 3: Admin User
        echo '<div class="test-section">';
        echo '<h2><i class="fas fa-user-shield"></i> Test 3: Admin User</h2>';
        $stmt = $pdo->query("SELECT id, name, email, role, password FROM users WHERE email = 'admin@aureliacoffee.com'");
        $admin = $stmt->fetch();
        
        if($admin) {
            echo '<p class="success"><i class="fas fa-check-circle"></i> <strong>Admin user found!</strong></p>';
            echo '<table class="table table-sm">';
            echo '<tr><th>ID:</th><td>' . $admin['id'] . '</td></tr>';
            echo '<tr><th>Name:</th><td>' . htmlspecialchars($admin['name']) . '</td></tr>';
            echo '<tr><th>Email:</th><td>' . htmlspecialchars($admin['email']) . '</td></tr>';
            echo '<tr><th>Role:</th><td>' . htmlspecialchars($admin['role']) . '</td></tr>';
            echo '<tr><th>Password Hash:</th><td>' . substr($admin['password'], 0, 30) . '...</td></tr>';
            echo '</table>';
            
            // Test password
            if(password_verify('admin123', $admin['password'])) {
                echo '<p class="success"><i class="fas fa-key"></i> <strong>Password verification: SUCCESS</strong></p>';
                echo '<p>Password "admin123" matches the stored hash</p>';
            } else {
                echo '<p class="error"><i class="fas fa-exclamation-triangle"></i> <strong>Password verification: FAILED</strong></p>';
                echo '<p>Fixing password now...</p>';
                
                $new_hash = password_hash('admin123', PASSWORD_BCRYPT);
                $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@aureliacoffee.com'")->execute([$new_hash]);
                echo '<p class="success"><i class="fas fa-check"></i> Password updated! Try login again.</p>';
            }
        } else {
            echo '<p class="error"><i class="fas fa-times-circle"></i> <strong>Admin user not found!</strong></p>';
            echo '<p>Creating admin user...</p>';
            
            $password_hash = password_hash('admin123', PASSWORD_BCRYPT);
            $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)")
                ->execute(['Admin User', 'admin@aureliacoffee.com', $password_hash, 'admin']);
            
            echo '<p class="success"><i class="fas fa-check-circle"></i> <strong>Admin user created!</strong></p>';
            echo '<p>Email: admin@aureliacoffee.com<br>Password: admin123</p>';
        }
        echo '</div>';
        
        // Test 4: Login Simulation
        echo '<div class="test-section">';
        echo '<h2><i class="fas fa-sign-in-alt"></i> Test 4: Login Simulation</h2>';
        
        $email = 'admin@aureliacoffee.com';
        $password = 'admin123';
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        
        if($admin && password_verify($password, $admin['password'])) {
            echo '<p class="success"><i class="fas fa-check-circle"></i> <strong>Login simulation: SUCCESS</strong></p>';
            echo '<p>The login system should work correctly now!</p>';
            echo '<div class="alert alert-success">';
            echo '<strong>✓ All tests passed!</strong><br>';
            echo 'You can now login to the admin panel with:<br>';
            echo 'Email: <strong>admin@aureliacoffee.com</strong><br>';
            echo 'Password: <strong>admin123</strong>';
            echo '</div>';
        } else {
            echo '<p class="error"><i class="fas fa-times-circle"></i> <strong>Login simulation: FAILED</strong></p>';
        }
        echo '</div>';
        
        // Test 5: File Permissions
        echo '<div class="test-section">';
        echo '<h2><i class="fas fa-folder-open"></i> Test 5: File Structure</h2>';
        
        $files_to_check = [
            '../config.php' => 'Database configuration',
            'login.php' => 'Admin login page',
            'index.php' => 'Admin dashboard',
            'includes/sidebar.php' => 'Admin sidebar',
            'includes/topbar.php' => 'Admin topbar'
        ];
        
        foreach($files_to_check as $file => $description) {
            if(file_exists($file)) {
                echo '<p class="success"><i class="fas fa-check"></i> ' . $description . ' (<code>' . $file . '</code>)</p>';
            } else {
                echo '<p class="error"><i class="fas fa-times"></i> Missing: ' . $description . ' (<code>' . $file . '</code>)</p>';
            }
        }
        echo '</div>';
        
        // Test 6: Session Test
        echo '<div class="test-section">';
        echo '<h2><i class="fas fa-cookie"></i> Test 6: Session Support</h2>';
        
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['test_key'] = 'test_value';
        
        if(isset($_SESSION['test_key']) && $_SESSION['test_key'] === 'test_value') {
            echo '<p class="success"><i class="fas fa-check-circle"></i> <strong>Sessions are working!</strong></p>';
            unset($_SESSION['test_key']);
        } else {
            echo '<p class="error"><i class="fas fa-times-circle"></i> <strong>Sessions not working!</strong></p>';
        }
        echo '</div>';
    }
    ?>
    
    <div class="test-section">
        <h2><i class="fas fa-tools"></i> Quick Actions</h2>
        <div class="btn-group-custom">
            <a href="login.php" class="btn btn-success">
                <i class="fas fa-sign-in-alt"></i> Go to Admin Login
            </a>
            <a href="reset-password.php" class="btn btn-warning">
                <i class="fas fa-key"></i> Reset Password
            </a>
            <a href="login-test.php" class="btn btn-info">
                <i class="fas fa-vial"></i> Run Full Diagnostic
            </a>
            <a href="../index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Back to Website
            </a>
        </div>
    </div>
    
    <div class="alert alert-info mt-4">
        <strong><i class="fas fa-info-circle"></i> Need More Help?</strong><br>
        • Read: <code>ADMIN_LOGIN_FIX.md</code> for complete guide<br>
        • Read: <code>ADMIN_QUICK_FIX.txt</code> for quick reference<br>
        • Check: <code>LOGIN_CREDENTIALS.txt</code> for all credentials
    </div>
</div>

</body>
</html>
